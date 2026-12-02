@extends('layouts.public')

@section('title', 'Masuk — SchoolFix')

@section('nav-right')
    <span class="hidden sm:inline text-[13px] text-[#65716f]">Belum punya akun?</span>
    <a href="{{ route('register') }}"
       class="h-[46px] px-6 rounded-[5px] bg-white border border-[#dfe3de] text-[#202d32] text-[13px] font-semibold inline-flex items-center justify-center hover:bg-[#f0f2ed] transition-colors">
        Daftar akun
    </a>
@endsection

@section('content')
<div class="min-h-[calc(100vh-89px)] grid grid-cols-1 lg:grid-cols-12">
    {{-- Left Dark Panel --}}
    <div class="lg:col-span-5 bg-[#202d32] text-white px-8 lg:px-16 py-14 flex flex-col justify-between">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.08em] uppercase text-[#cad1c6]">
                SELAMAT DATANG KEMBALI
            </p>
            <h1 class="mt-6 font-display font-medium text-[36px] lg:text-[44px] leading-[1.2]">
                Satu tempat untuk<br>
                merawat sekolah.
            </h1>
            <p class="mt-5 text-[15px] leading-[1.6] text-[#cad1c6] max-w-[440px]">
                Laporkan kendala di ruang belajar Anda. Pantau penanganannya sampai tuntas.
            </p>

            <div class="mt-14 divide-y divide-white/15 border-t border-white/15">
                <div class="py-5 flex items-start gap-6">
                    <span class="text-[12px] font-semibold text-[#c59956]">01</span>
                    <div>
                        <p class="text-[15px] font-medium text-white">Lokasi yang pasti</p>
                        <p class="mt-1 text-[13px] text-[#cad1c6]">Gedung, ruangan, dan aset saling terhubung.</p>
                    </div>
                </div>
                <div class="py-5 flex items-start gap-6">
                    <span class="text-[12px] font-semibold text-[#c59956]">02</span>
                    <div>
                        <p class="text-[15px] font-medium text-white">Proses yang terbuka</p>
                        <p class="mt-1 text-[13px] text-[#cad1c6]">Lihat keputusan dan perkembangan laporan.</p>
                    </div>
                </div>
                <div class="py-5 flex items-start gap-6">
                    <span class="text-[12px] font-semibold text-[#c59956]">03</span>
                    <div>
                        <p class="text-[15px] font-medium text-white">Riwayat yang utuh</p>
                        <p class="mt-1 text-[13px] text-[#cad1c6]">Setiap perubahan status tersimpan.</p>
                    </div>
                </div>
            </div>
        </div>

        <p class="mt-10 text-[12px] text-[#cad1c6]">
            Akses dikelola sesuai peran pengguna.
        </p>
    </div>

    {{-- Right Login Form --}}
    <div class="lg:col-span-7 bg-[#f5f6f2] px-8 lg:px-24 py-14 flex items-center">
        <div class="w-full max-w-[500px]">
            <h2 class="font-display font-medium text-[32px] text-[#202d32]">Masuk ke SchoolFix</h2>
            <p class="mt-1.5 text-[14px] text-[#65716f]">Gunakan akun sekolah untuk melanjutkan.</p>

            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="login" class="block text-[12px] font-medium text-[#202d32] mb-2">
                        Email atau username
                    </label>
                    <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
                           placeholder="Masukkan email atau username"
                           class="w-full h-[48px] px-3.5 rounded-[5px] bg-white border border-[#dfe3de] text-[13px] text-[#202d32] placeholder:text-[#65716f]/70 focus:outline-none focus:border-[#a4462d]">
                </div>

                <div>
                    <label for="password" class="block text-[12px] font-medium text-[#202d32] mb-2">
                        Kata sandi
                    </label>
                    <input id="password" name="password" type="password" required
                           placeholder="Masukkan kata sandi"
                           class="w-full h-[48px] px-3.5 rounded-[5px] bg-white border border-[#dfe3de] text-[13px] text-[#202d32] placeholder:text-[#65716f]/70 focus:outline-none focus:border-[#a4462d]">
                </div>

                <div class="flex items-center justify-between text-[13px]">
                    <label class="inline-flex items-center gap-2 text-[#202d32] cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-[#dfe3de] text-[#a4462d] focus:ring-[#a4462d]">
                        <span>Ingat saya</span>
                    </label>
                    <span class="text-[12px] text-[#65716f]">Lupa kata sandi? Hubungi admin.</span>
                </div>

                <button type="submit"
                        class="w-full h-[46px] rounded-[5px] bg-[#a4462d] text-white text-[13px] font-semibold hover:bg-[#8e3b24] transition-colors cursor-pointer">
                    Masuk &nbsp;→
                </button>

                <p class="text-[12px] text-[#65716f] leading-relaxed">
                    Peran dan ruang kerja mengikuti akun Anda. Tidak perlu memilih peran secara manual.
                </p>

                @if ($errors->has('login'))
                    <div class="p-4 rounded-[5px] bg-[#f2e6dd] border border-[#a4462d]/30">
                        <p class="text-[12px] font-semibold text-[#a4462d]">Tidak dapat masuk</p>
                        <p class="mt-1 text-[12px] text-[#a4462d]">{{ $errors->first('login') }}</p>
                    </div>
                @endif
            </form>

            {{-- Understated collapsible demo accounts --}}
            <details class="mt-8 border-t border-[#dfe3de] pt-4 text-[12px] text-[#65716f]">
                <summary class="cursor-pointer select-none hover:text-[#202d32] transition-colors">
                    Akun simulasi untuk pengujian <span class="text-[11px] opacity-75">(kata sandi: password)</span>
                </summary>
                <div class="mt-3 grid grid-cols-2 gap-x-4 gap-y-1.5 text-[11px]">
                    @foreach([
                        ['Admin Sarpras', 'dimas.sarpras'],
                        ['Pimpinan', 'ratna.pimpinan'],
                        ['Petugas', 'budi.petugas'],
                        ['Guru / PJ', 'rina.guru'],
                        ['Siswa', 'fajar.xi2'],
                        ['Admin Sistem', 'admin.sistem'],
                    ] as [$roleName, $uname])
                        <button type="button"
                                onclick="document.getElementById('login').value='{{ $uname }}'; document.getElementById('password').value='password';"
                                class="text-left py-1 hover:text-[#a4462d] transition-colors cursor-pointer">
                            {{ $roleName }} · <span class="font-medium text-[#202d32]">{{ $uname }}</span>
                        </button>
                    @endforeach
                </div>
            </details>
        </div>
    </div>
</div>
@endsection
