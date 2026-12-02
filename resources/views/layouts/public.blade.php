<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SchoolFix — Sarana Terdata. Sekolah Terjaga.')</title>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
                --font-display: 'IBM Plex Sans', 'Inter', ui-sans-serif, system-ui, sans-serif;
            }
            body { background-color: #f5f6f2; color: #202d32; font-family: 'Inter', sans-serif; }
            h1, h2, h3, .font-display { font-family: 'IBM Plex Sans', sans-serif; letter-spacing: -0.02em; }
        </style>
    @endif
</head>
<body class="min-h-screen bg-[#f5f6f2] text-[#202d32] antialiased">
    <header class="bg-[#fcfcf9] border-b border-[#dfe3de]">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-16 h-[88px] flex items-center justify-between gap-6">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="font-display font-semibold text-[27px] leading-none text-[#202d32] tracking-tight">
                    SchoolFix
                </a>
                <span class="hidden md:inline-block text-[10px] font-medium tracking-[0.06em] uppercase text-[#65716f]">
                    SARANA TERDATA. SEKOLAH TERJAGA.
                </span>
            </div>

            <nav class="flex items-center gap-6 lg:gap-8">
                @yield('nav-right')
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
