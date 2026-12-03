<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Чудо Обувь') }}</title>

        <!-- Fonts -->
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Calibri:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- FontAwesome (иконки) -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">

        <!-- Tailwind CSS (Браузерная версия v4) -->
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        
        <!-- Настройка цветов и шрифтов для Tailwind v4 -->
        <style type="text/tailwindcss">
            @theme {
                --font-sans: 'Calibri', Arial, sans-serif;
                --color-primary: #397f78;
                --color-accent: #70B2AF;
            }
        </style>

        <style>
            :root {
                --brand: #638b8d;
                --brand-dark: #527779;
                --page: #f7f8f7;
                --line: #e4e9e7;
                --ink: #35413f;
            }
            body { font-family: Calibri, Arial, sans-serif !important; background: var(--page) !important; color: var(--ink); }
            nav { background: #fff !important; border-bottom: 1px solid var(--line) !important; box-shadow: none !important; }
            header { background: #f0f4f2 !important; border: 0 !important; box-shadow: none !important; }
            header h1, header h2 { color: #354b49 !important; }
            main { background: var(--page); }
            footer { background: #fff !important; border-color: var(--line) !important; }
            .bg-primary, .bg-blue-600, .bg-accent { background-color: var(--brand) !important; }
            .text-primary, .text-blue-600 { color: var(--brand-dark) !important; }
            .product-card { background: #fff !important; border: 1px solid var(--line) !important; border-radius: 10px !important; box-shadow: none !important; }
            .product-card:hover { box-shadow: 0 4px 12px rgba(35, 55, 52, .07) !important; }
            .product-card > div:first-child { background: #f1f4f2 !important; }
            .product-card h3 { color: #344442 !important; }
            .product-card .text-xl { color: var(--brand-dark) !important; }
            .product-card button[type="submit"] { background: var(--brand) !important; box-shadow: none !important; }
            .product-card button[type="submit"]:hover, .bg-blue-600:hover { background: var(--brand-dark) !important; }
            input, select, textarea { border-color: #d5dfdc !important; border-radius: 7px !important; }
            input:focus, select:focus, textarea:focus { border-color: #789d9c !important; --tw-ring-color: #789d9c !important; }
            .shadow-sm { box-shadow: 0 2px 8px rgba(36, 55, 52, .05) !important; }
            table { border-color: var(--line) !important; }
            th { color: #53615e; font-weight: 600; }
            td, th { padding-top: 10px; padding-bottom: 10px; }
            .product-low-stock { background: #fffafa !important; border-color: #eadbd8 !important; }
            .product-low-stock > div:first-child { background: #f7eeee !important; }
            .product-low-stock h3, .product-low-stock p { color: #5c4542 !important; }
            @media (max-width: 640px) { .product-card > div:first-child { height: 190px !important; } }
        </style>

        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-800">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white shadow-sm border-b border-gray-100">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-1">
                {{ $slot }}
            </main>
        </div>

        <footer class="bg-white border-t border-gray-200 py-8 text-center text-gray-500 text-sm mt-auto">
            &copy; {{ date('Y') }} Чудо Обувь. Все права защищены.
        </footer>

        @stack('scripts')
    </body>
</html>