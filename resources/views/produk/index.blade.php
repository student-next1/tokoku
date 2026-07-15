<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>produk</title>
</head>
<body>
    @extends('layout.app')
    @section ('judul', 'Produk')
    Beranda
    @section('konten')
    <h1>Semua Produk</h1>
        @foreach($produk as $item)
        <x-kartu-produk :produk="$item" />
        @endforeach
    @endsection;
</body>
</html>