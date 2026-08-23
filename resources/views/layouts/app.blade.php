<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Proyek Aplikasi Kita' }}</title>

    <!-- Memuat Tailwind CSS dan JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 antialiased">

    <div class="container mx-auto p-4">
        {{ $slot }}
    </div>

</body>
</html>
