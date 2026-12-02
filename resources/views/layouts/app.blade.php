<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SchoolFix')</title>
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
            h1, h2, h3, .font-display { font-family: 'IBM Plex Sans', sans-serif; letter-spacing: -0.015em; }
            .tabular-nums { font-variant-numeric: tabular-nums; }
        </style>
    @endif
</head>
<body class="min-h-screen bg-[#f5f6f2] text-[#202d32] antialiased">
@php
    $user = auth()->user();
    $navItems = [];

    if ($user->role === 'admin_sarpras') {
        $navItems = [
            ['num' => '01', 'label' => 'Ringkasan', 'route' => 'dashboard', 'match' => 'dashboard*'],
            ['num' => '02', 'label' => 'Lokasi & ruangan', 'route' => 'locations.index', 'match' => 'locations.*'],
            ['num' => '03', 'label' => 'Katalog sarpras', 'route' => 'catalog.index', 'match' => 'catalog.*'],
            ['num' => '04', 'label' => 'Inventaris', 'route' => 'inventory.index', 'match' => 'inventory.*'],
            ['num' => '05', 'label' => 'Laporan kerusakan', 'route' => 'reports.queue', 'match' => 'reports.queue|reports.verify*|reports.complete*'],
            ['num' => '06', 'label' => 'Pembelian', 'route' => 'purchases.index', 'match' => 'purchases.*'],
        ];
    } elseif ($user->role === 'pimpinan') {
        $navItems = [
            ['num' => '01', 'label' => 'Persetujuan', 'route' => 'approvals.index', 'match' => 'approvals.*'],
            ['num' => '02', 'label' => 'Rekap pembelian', 'route' => 'purchases.index', 'match' => 'purchases.*'],
        ];
    } elseif ($user->role === 'petugas') {
        $navItems = [
            ['num' => '01', 'label' => 'Pekerjaan saya', 'route' => 'tasks.index', 'match' => 'tasks.*'],
            ['num' => '02', 'label' => 'Riwayat pekerjaan', 'route' => 'tasks.index', 'params' => ['tab' => 'riwayat'], 'match' => 'tasks.history'],
        ];
    } elseif ($user->role === 'admin_sistem') {
        $navItems = [
            ['num' => '01', 'label' => 'Pengguna & akses', 'route' => 'users.index', 'match' => 'users.*'],
            ['num' => '02', 'label' => 'Pengaturan sistem', 'route' => 'settings.index', 'match' => 'settings.*'],
            ['num' => '03', 'label' => 'Ringkasan sarpras', 'route' => 'dashboard', 'match' => 'dashboard*'],
        ];
    } else {
        $navItems = [
            ['num' => '01', 'label' => 'Laporan saya', 'route' => 'reports.mine', 'match' => 'reports.mine|reports.create|reports.track'],
            ['num' => '02', 'label' => 'Panduan pelaporan', 'route' => 'reports.guide', 'match' => 'reports.guide'],
        ];
        if ($user->isRoomPic()) {
            array_unshift($navItems, ['num' => '00', 'label' => 'Ruangan saya', 'route' => 'my-rooms.index', 'match' => 'my-rooms.*']);
        }
    }
@endphp

<div class="min-h-screen flex flex-col lg:flex-row">
    {{-- Sidebar --}}
    <aside class="w-full lg:w-[232px] shrink-0 bg-[#fcfcf9] border-b lg:border-b-0 lg:border-r border-[#dfe3de] flex flex-col justify-between">
        <div>
            <div class="px-7 pt-7 pb-6">
                <a href="{{ route('workspace') }}" class="block font-display font-semibold text-[28px] leading-[1.2] text-[#202d32] tracking-tight">
                    SchoolFix
                </a>
                <p class="mt-2 text-[10px] font-medium tracking-[0.06em] uppercase text-[#65716f]">
                    SARANA &amp; PRASARANA
                </p>
            </div>

            <div class="px-4 pb-6">
                <p class="px-3 mb-2.5 text-[10px] font-semibold tracking-[0.06em] uppercase text-[#65716f]">
                    RUANG KERJA
                </p>
                <nav class="space-y-1">
                    @foreach($navItems as $item)
                        @php
                            $isActive = request()->routeIs($item['match']);
                            if (isset($item['params']['tab']) && request('tab') === $item['params']['tab']) {
                                $isActive = true;
                            }
                            $url = route($item['route'], $item['params'] ?? []);
                        @endphp
                        <a href="{{ $url }}"
                           class="flex items-center gap-3 h-[42px] px-3.5 rounded-[5px] text-[13px] transition-colors {{ $isActive ? 'bg-[#f2e6dd] text-[#a4462d] font-semibold' : 'bg-[#fcfcf9] text-[#202d32] hover:bg-[#f0f2ed]' }}">
                            <span class="text-[10px] font-medium w-5 {{ $isActive ? 'text-[#a4462d]' : 'text-[#65716f]' }}">
                                {{ $item['num'] }}
                            </span>
                            <span class="truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>

        <div class="px-6 py-5 border-t border-[#dfe3de] hidden lg:block">
            <p class="text-[12px] font-medium text-[#202d32]">Lingkungan simulasi</p>
            <p class="text-[11px] text-[#65716f] mt-0.5">Data contoh, bukan data sekolah.</p>

            <div class="mt-5 flex items-center justify-between text-[12px] text-[#65716f]">
                <a href="{{ route('reports.guide') }}" class="hover:text-[#202d32]">Bantuan ↗</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="hover:text-[#a4462d] cursor-pointer">Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main Column --}}
    <div class="flex-1 min-w-0 flex flex-col">
        {{-- Top Bar --}}
        <header class="h-[80px] bg-[#fcfcf9] border-b border-[#dfe3de] px-6 lg:px-10 flex items-center justify-between gap-4">
            <div class="text-[13px] text-[#65716f] truncate">
                <span class="text-[#65716f]">SchoolFix</span>
                <span class="mx-2">/</span>
                <span class="text-[#202d32] font-medium">@yield('breadcrumb', 'Ringkasan')</span>
            </div>

            <details class="relative">
                <summary aria-label="Buka menu profil" class="list-none flex items-center gap-3 text-right cursor-pointer rounded-[5px] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#a4462d]">
                    <span>
                        <span class="block text-[12px] font-semibold text-[#202d32]">{{ $user->workspaceSubtitle() }}</span>
                        <span class="block text-[11px] text-[#65716f]">{{ $user->name }} · Akun terverifikasi</span>
                    </span>
                    <svg class="w-4 h-4 text-[#65716f]" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </summary>
                <div class="absolute right-0 top-full z-50 mt-2 w-56 rounded-[6px] border border-[#dfe3de] bg-white p-2 text-left shadow-lg">
                    <div class="border-b border-[#dfe3de] px-3 py-2">
                        <p class="truncate text-[12px] font-semibold text-[#202d32]">{{ $user->name }}</p>
                        <p class="truncate text-[11px] text-[#65716f]">{{ $user->email }}</p>
                    </div>
                    <a href="{{ route('profile.show') }}" class="mt-1 block rounded-[4px] px-3 py-2 text-[12px] text-[#202d32] hover:bg-[#f0f2ed]">
                        Profil saya
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-[4px] px-3 py-2 text-left text-[12px] text-[#a4462d] hover:bg-[#f2e6dd] cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
            </details>
        </header>

        {{-- Content --}}
        <main class="flex-1 p-6 lg:p-10 max-w-[1240px] w-full">
            @if (session('status'))
                <div class="mb-6 px-4 py-3 rounded-[6px] bg-[#e9ede5] border border-[#cad1c6] text-[13px] text-[#202d32] flex items-center justify-between">
                    <span>{{ session('status') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-[#65716f] hover:text-[#202d32] text-xs cursor-pointer">Tutup</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 px-4 py-3 rounded-[6px] bg-[#f2e6dd] border border-[#a4462d]/30 text-[13px] text-[#a4462d]">
                    <p class="font-semibold mb-1">Periksa kembali data yang dikirim:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-[12px]">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
