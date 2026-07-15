<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @extends('layout.app')
    @section('judul', 'Produk')
    Detail Produk
    @section('konten')
    <h1>produk {{$id}}</h1>
    <p>
        Kategori :

        {{$produk['kategori']}}
    </p>
    <p>
        {{$produk['deskripsi']}}
    </p>
    @endsection
</body>
</html>