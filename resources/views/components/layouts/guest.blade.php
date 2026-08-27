<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Manpro-Abus - Manajemen Konstruksi & Pengadaan' }}</title>
    <meta name="description"
        content="Fondasi menyatukan RAB, pengadaan, keuangan, dan manajemen risiko proyek konstruksi dalam satu sistem multi-perusahaan.">

    <link rel="icon" href="{{ asset('logo.ico') }}" type="image/x-icon">
    <link
        href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600;700&amp;family=JetBrains+Mono:wght@500&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-body bg-paper text-ink antialiased">
    <x-top-loader />

    {{ $slot }}

    @livewireScripts
</body>

</html>
