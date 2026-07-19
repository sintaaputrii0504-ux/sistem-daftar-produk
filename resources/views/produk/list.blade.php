<h1>Daftar Produk</h1>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Nama Produk</th>
        <th>Harga (Rp)</th>
        <th>Stok</th>
    </tr>
    @foreach ($produks as $produk)
     <tr>
        <td>{{ $produk->nama_produk }}</td>
        <td>{{ number_format($produk->harga, 0, ',', '.') }}</td>
         <td>{{ $produk->stok }}</td>
     </tr>
@endforeach
    </table>
