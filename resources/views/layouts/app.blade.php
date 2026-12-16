<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('meta')
    @vite(['resources/css/app.css', 'resources/js/prema-app.js'])
    @stack('head')
</head>
<body class="@yield('bodyClass', 'bg-bg-canvas font-sans')">
@yield('content')
@stack('scripts')
</body>
</html>
