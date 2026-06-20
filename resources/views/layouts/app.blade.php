<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $name }} – {{ $title }}">
    <title>{{ $name }} · Portfolio</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    {{-- Main CSS --}}
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body>

    {{-- ───── Cursor glow ───── --}}
    <div class="cursor-glow" id="cursorGlow"></div>

    {{-- ───── Navigation ───── --}}
    @include('partials.nav')

    {{-- ───── Main content ───── --}}
    <main>
        @yield('content')
    </main>

    {{-- ───── Footer ───── --}}
    @include('partials.footer')

    <script src="{{ asset('js/portfolio.js') }}"></script>
    <script>lucide.createIcons();</script>
</body>
</html>
