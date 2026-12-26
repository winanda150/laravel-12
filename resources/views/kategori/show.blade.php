<div>
    <h1>Daftar Produk kategori {{ $kategori->kategori }}</h1>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Qty</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategori->products as $key => $obj)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $obj->nama }}</td>
                    <td>{{ $obj->qty }}</td>
                    <td>{{ $obj->harga_beli }}</td>
                    <td>{{ $obj->harga_jual }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
