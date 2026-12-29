<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login Panel Admin — Universitas Islam Nusantara')</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-light-primary-container text-light-on-background font-body antialiased overflow-x-hidden">
    <main class="min-h-screen flex flex-col items-center justify-center px-4 py-10 sm:py-12">
        <div class="w-full max-w-md mb-4">
            <x-flash-message />
        </div>

        @yield('content')

        <p class="mt-6 font-body text-body-sm text-light-on-primary-container text-center">
            &copy; 2026 Universitas Islam Nusantara
        </p>
    </main>
</body>
</html>
