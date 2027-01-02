<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | PadelPro</title>
    <!-- <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"> -->
     <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v=2">
</head>
<body>
    <header>
        @include('_partials.nav')
        @yield('header')
    </header>

    <main>
        @include('_partials.messages')
        @yield('content')
    </main>

    @include('_partials.footer')
</body>
</html>