<?php

namespace App\Http\Controllers;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user dengan pagination.
     */
    public function index(Request $request): View
    {
        $users = User::paginate(10);

        return view('user.index', compact('users'));
    }

    /**
     * Menampilkan form tambah user.
     */
    public function create(): View
    {
        $targetForm = route('user.store');
        $methodForm = 'POST';

        return view('user.form', compact('targetForm', 'methodForm'));
    }

    /**
     * Menyimpan user baru dengan validasi.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('user.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Menampilkan form edit user.
     */
    public function edit(int $id): View
    {
        $user = User::findOrFail($id);
        $targetForm = route('user.update', $id);
        $methodForm = 'PUT';

        return view('user.form', compact('user', 'targetForm', 'methodForm'));
    }

    /**
     * Memperbarui data user dengan validasi.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (! empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }
        $user->save();

        return redirect()->route('user.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Menghapus data user via AJAX.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()
            ->json(['success' => true, 'message' => 'User deleted successfully.']);
    }

    /**
     * Export data user ke format Excel (.xlsx) menggunakan PhpSpreadsheet.
     */
    public function exportExcel(): void
    {
        $users = User::all();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Email');
        $sheet->setCellValue('D1', 'Created At');

        $row = 2;
        foreach ($users as $user) {
            $sheet->setCellValue('A' . $row, $user->id);
            $sheet->setCellValue('B' . $row, $user->name);
            $sheet->setCellValue('C' . $row, $user->email);
            $sheet->setCellValue('D' . $row, $user->created_at);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'users.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        $writer->save('php://output');
    }

    /**
     * Export Member Card user ke format PDF menggunakan laravel-dompdf.
     */
    public function exportMemberCard(int $id)
    {
        $user = User::findOrFail($id);
        $pdf = Pdf::loadView('pdf.member', compact('user'));

        return $pdf->download('member-card.pdf');
    }

    /**
     * Menampilkan grafik jumlah user terdaftar per tahun menggunakan Chart.js.
     */
    public function showChart(): View
    {
        $users = User::selectRaw('YEAR(created_at) as year, COUNT(*) as count')
            ->groupBy('year')
            ->orderBy('year', 'asc')
            ->get();

        $years = $users->pluck('year');
        $counts = $users->pluck('count');

        return view('user.chart', compact('years', 'counts'));
    }
}
