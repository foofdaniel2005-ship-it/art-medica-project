@props([
'title' => 'Арт-Медика — медицинский центр',
'description' => 'Медико-косметологический центр Арт-Медика: пластическая хирургия, косметология, врачи, прайс и запись на приём.',
'keywords' => 'Арт-Медика, медицинский центр, пластическая хирургия, косметология, врачи, Челябинск',
'ogImage' => asset('images/png/hero-1.png'),
])

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="keywords" content="{{ $keywords }}">

    <!-- Favicons -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Арт-Медика">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen bg-white text-[#212529] antialiased flex flex-col">
    @include('partials.art-medica.header')

    <main class="flex-1 w-full max-w-[2000px] mx-auto">
        {{ $slot }}
    </main>

    @include('partials.art-medica.footer')

    @livewireScripts
</body>

</html>