<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul')</title>
</head>
<body>
    <section>
        @include('partials.navbar')
    </section>
    <section>
        @yield('konten')
    </section>
    <section>
        @include('partials.footer')
    </section>
</body>
</html>