<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Le titre de la page (peut être remplacé par chaque vue) --}}
    <title>@yield('title', 'En Kinmin - Night Show')</title>

    {{-- Inclusion du CSS compilé par Tailwind/Vite --}}
    @vite('resources/css/app.css')

</head>
<body class="antialiased bg-[#1E211E] text-gray-900 min-h-screen">

{{-- 1. HEADER / NAVBAR --}}
@include('components.navbar')

{{-- 2. CONTENU PRINCIPAL --}}
<main id="content">
    @yield('content')
</main>

{{-- 3. FOOTER --}}
@include('components.footer')


</body>
</html>
