<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="bg-light">

<div class="d-flex">

    @include('layouts.admin.sidebar')

    <div class="flex-grow-1">

        @include('layouts.admin.navbar')

        <div class="container-fluid p-4">

            @yield('content')

        </div>

        @include('layouts.admin.footer')

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@stack('scripts')

</body>

</html>