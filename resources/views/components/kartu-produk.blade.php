<div>
    <h3>{{ $produk['nama'] }}</h3>
    <p>{{ $produk['kategori'] }}</p>
    <p>Harga: Rp {{ number_format($produk['harga'], 0, ',', '.') }}</p>
</div>