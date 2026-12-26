<div>
    <h1>Semua Kategori</h1>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Created At</th>
                <th>Updated At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategoris as $key => $obj)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $obj->kategori }}</td>
                    <td>{{ $obj->keterangan }}</td>
                    <td>{{ $obj->created_at }}</td>
                    <td>{{ $obj->updated_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
