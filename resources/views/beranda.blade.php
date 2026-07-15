<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @extends('layout.app')
    @section('judul', 'Beranda')
    @section('konten')
    <h1>Beranda</h1>

    @foreach($Produk as $item)
        <x-kartu-produk :produk="$item" />
    @endforeach
    @endsection
</body>
</html>