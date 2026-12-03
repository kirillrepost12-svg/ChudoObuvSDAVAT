<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Чудо Обувь') }}</title>
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Calibri:wght@400;500;600;700&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
        <style>
            body { font-family:Calibri,Arial,sans-serif; background:#f6f8f7; color:#303d3c; }
            .auth-panel { width:100%; max-width:440px; background:#fff; border:1px solid #e5eae8; border-radius:12px; box-shadow:0 5px 22px rgba(36,55,52,.06); }
            .auth-panel input { border:1px solid #d5dfdc; border-radius:7px; width:100%; padding:10px 12px; }
            .auth-panel input:focus { outline:2px solid #dce9e7; border-color:#789d9c; }
            .auth-panel button { background:#638b8d; border-radius:7px; color:#fff; padding:9px 18px; }
            .auth-panel button:hover { background:#527779; }
            .auth-panel a { color:#527e80; }
            .auth-panel label { color:#465553; }
        </style>
    </head>
    <body class="antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">
            <a href="{{ route('catalog') }}" class="flex items-center gap-3 mb-6">
                <img src="{{ asset('images/logo.png') }}" alt="Чудо Обувь" class="h-12 w-auto object-contain">
                <span class="text-xl font-bold tracking-tight text-gray-800">Чудо Обувь</span>
            </a>
            <div class="auth-panel px-6 py-7 sm:px-8">
                {{ $slot }}
            </div>
            <a href="{{ route('catalog') }}" class="mt-5 text-sm text-gray-500 hover:text-gray-700">Вернуться в каталог</a>
        </div>
    </body>
</html>
