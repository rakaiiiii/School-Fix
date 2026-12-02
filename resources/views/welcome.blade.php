@extends('layouts.public')

@section('title', 'SchoolFix — Sarana Terdata. Sekolah Terjaga.')

@section('nav-right')
    <a href="#cara-kerja" class="text-[13px] text-[#202d32] hover:text-[#a4462d] transition-colors">Cara kerja</a>
    <a href="#tentang" class="text-[13px] text-[#202d32] hover:text-[#a4462d] transition-colors">Tentang SchoolFix</a>
    @auth
        <a href="{{ route('workspace') }}"
           class="h-[46px] px-6 rounded-[5px] bg-[#a4462d] text-white text-[13px] font-semibold inline-flex items-center justify-center hover:bg-[#8e3b24] transition-colors">
            Ruang kerja
        </a>
    @else
        <a href="{{ route('login') }}"
           class="h-[46px] px-8 rounded-[5px] bg-[#a4462d] text-white text-[13px] font-semibold inline-flex items-center justify-center hover:bg-[#8e3b24] transition-colors">
            Masuk
        </a>
    @endauth
@endsection

@section('content')
<div class="max-w-[1440px] mx-auto px-6 lg:px-16 pt-14 pb-12">
    {{-- Hero Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-7">
            <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
                PENGELOLAAN FASILITAS SEKOLAH
            </p>
            <h1 class="mt-4 font-display font-medium text-[40px] sm:text-[52px] lg:text-[58px] leading-[1.2] text-[#202d32]">
                Ruang belajar yang baik<br>
                dimulai dari fasilitas<br>
                yang terawat.
            </h1>
            <p class="mt-6 text-[17px] leading-[1.55] text-[#65716f] max-w-[615px]">
                Dari pendataan ruang hingga laporan kerusakan. SchoolFix membantu setiap fasilitas tercatat, ditangani, dan siap digunakan kembali.
            </p>

            <div class="mt-10 flex flex-wrap items-center gap-4">
                <a href="{{ auth()->check() ? route('workspace') : route('login') }}"
                   class="h-[46px] px-7 rounded-[5px] bg-[#a4462d] text-white text-[13px] font-semibold inline-flex items-center justify-center hover:bg-[#8e3b24] transition-colors">
                    Masuk ke SchoolFix &nbsp;→
                </a>
                <a href="{{ route('register') }}"
                   class="h-[46px] px-7 rounded-[5px] bg-white border border-[#dfe3de] text-[#202d32] text-[13px] font-semibold inline-flex items-center justify-center hover:bg-[#f0f2ed] transition-colors">
                    Daftar sebagai pelapor
                </a>
            </div>
            <p class="mt-4 text-[12px] text-[#65716f]">
                Untuk siswa, guru, dan pengelola sarana prasarana.
            </p>
        </div>

        {{-- Right Warm Panel --}}
        <div class="lg:col-span-5 bg-[#e9ede5] p-8 rounded-[4px]">
            <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#65716f]">
                SATU ASET, RIWAYAT YANG JELAS
            </p>
            <h2 class="mt-4 font-display font-medium text-[32px] lg:text-[38px] leading-[1.25] text-[#202d32]">
                Kenali ruangnya.<br>
                Rawat isinya.
            </h2>

            <div class="mt-8 divide-y divide-[#cad1c6] border-t border-[#cad1c6]">
                <div class="py-4 flex items-start gap-6">
                    <span class="text-[12px] font-semibold text-[#a4462d] pt-0.5">01</span>
                    <div>
                        <p class="text-[10px] font-semibold tracking-[0.06em] uppercase text-[#65716f]">LOKASI</p>
                        <p class="mt-1 text-[17px] text-[#202d32]">Gedung A / Lab PPLG 1</p>
                    </div>
                </div>
                <div class="py-4 flex items-start gap-6">
                    <span class="text-[12px] font-semibold text-[#a4462d] pt-0.5">02</span>
                    <div>
                        <p class="text-[10px] font-semibold tracking-[0.06em] uppercase text-[#65716f]">INVENTARIS</p>
                        <p class="mt-1 text-[17px] text-[#202d32]">Proyektor · INV-PRJ-024</p>
                    </div>
                </div>
                <div class="py-4 flex items-start gap-6">
                    <span class="text-[12px] font-semibold text-[#a4462d] pt-0.5">03</span>
                    <div>
                        <p class="text-[10px] font-semibold tracking-[0.06em] uppercase text-[#65716f]">TINDAK LANJUT</p>
                        <p class="mt-1 text-[17px] text-[#202d32]">Laporan → Keputusan → Hasil</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Divider --}}
    <div id="cara-kerja" class="mt-16 pt-8 border-t border-[#dfe3de]">
        <h2 class="font-display font-medium text-[28px] lg:text-[30px] text-[#202d32]">
            Bagaimana fasilitas ditangani?
        </h2>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-10">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">01 / DATA</p>
                <h3 class="mt-2 font-display font-medium text-[20px] text-[#202d32]">Inventaris terhubung</h3>
                <p class="mt-2 text-[14px] leading-[1.55] text-[#65716f]">
                    Setiap barang punya kode, lokasi, dan penanggung jawab.
                </p>
            </div>
            <div>
                <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">02 / LAPOR</p>
                <h3 class="mt-2 font-display font-medium text-[20px] text-[#202d32]">Kerusakan tercatat</h3>
                <p class="mt-2 text-[14px] leading-[1.55] text-[#65716f]">
                    Pilih ruang dan aset yang tepat, lalu jelaskan kendalanya.
                </p>
            </div>
            <div>
                <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">03 / TANGANI</p>
                <h3 class="mt-2 font-display font-medium text-[20px] text-[#202d32]">Tindak lanjut terlacak</h3>
                <p class="mt-2 text-[14px] leading-[1.55] text-[#65716f]">
                    Verifikasi, perbaikan atau pengadaan, hingga selesai.
                </p>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer id="tentang" class="mt-16 pt-6 border-t border-[#dfe3de] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-[12px]">
        <span class="font-semibold text-[#202d32]">SchoolFix</span>
        <span class="text-[#65716f]">Sistem informasi sarana &amp; prasarana sekolah &nbsp;/&nbsp; Manajemen fasilitas terintegrasi</span>
    </footer>
</div>
@endsection
