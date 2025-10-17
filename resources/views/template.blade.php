<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>laravelApp</title>

    {{-- Memanggil Bootstrap. Komentar ini tidak akan tampak di browser. --}}
    <link href="{{ asset('bootstrap-5-3-8/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

    <div class="container">
        @yield('main')
    </div>

    @yield('footer')

    <script src="{{ asset('js/jquery_2_3_1.min.js') }}"></script>
    <script src="{{ asset('bootstrap-5-3-8/js/bootstrap.min.js') }}"></script>
</body>
</html>
