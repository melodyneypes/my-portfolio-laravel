<!DOCTYPE html>
<html>
<head>
    <title>MELODY'S PORTFOLIO</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
    </style>
</head>
<body>
    @include('partials.nav')
    <div class="content">
        @yield('content')
    </div>
    @include('partials.footer')
</body>
</html>
