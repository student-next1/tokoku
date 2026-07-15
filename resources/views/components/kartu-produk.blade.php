<div>
    <h3>{{ $produk['nama'] }}</h3>
    <p>{{ $produk['kategori'] }}</p>
    <p>Harga: Rp {{ number_format($produk['harga'], 0, ',', '.') }}</p>
</div>
@if($produk['stok'] > 0)
    <p>Stok: {{ $produk['stok'] }}</p>
    <a href="{{ route('produk.show', ['id' => $produk['id']]) }}">Lihat Detail</a>
    <button type="button">Beli</button>
@else
    <p>Stok: Habis</p>
    <button type="button" disabled>Beli</button>
@endif
