@extends('layouts.public')

@section('title', 'Daftar Akun Pelapor — SchoolFix')

@section('nav-right')
    <span class="hidden sm:inline text-[13px] text-[#65716f]">Sudah punya akun?</span>
    <a href="{{ route('login') }}"
       class="h-[46px] px-8 rounded-[5px] bg-white border border-[#dfe3de] text-[#202d32] text-[13px] font-semibold inline-flex items-center justify-center hover:bg-[#f0f2ed] transition-colors">
        Masuk
    </a>
@endsection

@section('content')
<div class="min-h-[calc(100vh-89px)] grid grid-cols-1 lg:grid-cols-12">
    {{-- Left Dark Panel --}}
    <div class="lg:col-span-5 bg-[#202d32] text-white px-8 lg:px-16 py-14 flex flex-col justify-between">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.08em] uppercase text-[#cad1c6]">
                MULAI DARI KEPEDULIAN
            </p>
            <h1 class="mt-6 font-display font-medium text-[36px] lg:text-[44px] leading-[1.2]">
                Fasilitas terjaga,<br>
                belajar lebih nyaman.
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

    {{-- Right Register Form --}}
    <div class="lg:col-span-7 bg-[#f5f6f2] px-8 lg:px-24 py-12 flex items-center">
        <div class="w-full max-w-[520px]">
            <h2 class="font-display font-medium text-[32px] text-[#202d32]">Buat akun pelapor</h2>
            <p class="mt-1.5 text-[14px] text-[#65716f]">Akun mandiri hanya untuk siswa dan guru.</p>

            @if ($errors->any())
                <div class="mt-4 p-3.5 rounded-[5px] bg-[#f2e6dd] border border-[#a4462d]/30 text-[12px] text-[#a4462d]">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-[12px] font-medium text-[#202d32] mb-1.5">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                           placeholder="Masukkan nama lengkap"
                           class="w-full h-[46px] px-3.5 rounded-[5px] bg-white border border-[#dfe3de] text-[13px] focus:outline-none focus:border-[#a4462d]">
                </div>

                <div>
                    <label for="email" class="block text-[12px] font-medium text-[#202d32] mb-1.5">Email sekolah</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                           placeholder="nama@sekolah.sch.id"
                           class="w-full h-[46px] px-3.5 rounded-[5px] bg-white border border-[#dfe3de] text-[13px] focus:outline-none focus:border-[#a4462d]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="username" class="block text-[12px] font-medium text-[#202d32] mb-1.5">Username</label>
                        <input id="username" name="username" type="text" value="{{ old('username') }}" required
                               placeholder="Pilih username unik"
                               class="w-full h-[46px] px-3.5 rounded-[5px] bg-white border border-[#dfe3de] text-[13px] focus:outline-none focus:border-[#a4462d]">
                    </div>
                    <div>
                        <label for="role" class="block text-[12px] font-medium text-[#202d32] mb-1.5">Jenis akun</label>
                        <select id="role" name="role"
                                onchange="document.getElementById('kelas-wrapper').classList.toggle('hidden', this.value !== 'siswa')"
                                class="w-full h-[46px] px-3.5 rounded-[5px] bg-white border border-[#dfe3de] text-[13px] focus:outline-none focus:border-[#a4462d]">
                            <option value="guru" @selected(old('role') === 'guru')>Guru</option>
                            <option value="siswa" @selected(old('role') === 'siswa')>Siswa</option>
                        </select>
                    </div>
                </div>

                <div id="kelas-wrapper" class="{{ old('role') === 'siswa' ? '' : 'hidden' }}">
                    <label for="kelas" class="block text-[12px] font-medium text-[#202d32] mb-1.5">Kelas</label>
                    <input id="kelas" name="kelas" type="text" value="{{ old('kelas') }}"
                           placeholder="Contoh: XI-2"
                           class="w-full h-[46px] px-3.5 rounded-[5px] bg-white border border-[#dfe3de] text-[13px] focus:outline-none focus:border-[#a4462d]">
                </div>

                <div>
                    <label for="phone" class="block text-[12px] font-medium text-[#202d32] mb-1.5">Nomor HP · opsional</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                           placeholder="08xxxxxxxxxx"
                           class="w-full h-[46px] px-3.5 rounded-[5px] bg-white border border-[#dfe3de] text-[13px] focus:outline-none focus:border-[#a4462d]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-[12px] font-medium text-[#202d32] mb-1.5">Kata sandi</label>
                        <input id="password" name="password" type="password" required
                               placeholder="Minimal 8 karakter"
                               class="w-full h-[46px] px-3.5 rounded-[5px] bg-white border border-[#dfe3de] text-[13px] focus:outline-none focus:border-[#a4462d]">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-[12px] font-medium text-[#202d32] mb-1.5">Konfirmasi kata sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               placeholder="Ulangi kata sandi"
                               class="w-full h-[46px] px-3.5 rounded-[5px] bg-white border border-[#dfe3de] text-[13px] focus:outline-none focus:border-[#a4462d]">
                    </div>
                </div>

                <p class="text-[11px] text-[#65716f]">
                    Untuk siswa, kolom kelas wajib diisi setelah memilih jenis akun.
                </p>

                <label class="flex items-center gap-2.5 text-[12px] text-[#65716f] cursor-pointer">
                    <input type="checkbox" name="agree" value="1" required class="rounded border-[#dfe3de] text-[#a4462d]">
                    <span>Saya menyetujui penggunaan data untuk pelaporan sekolah.</span>
                </label>

                <button type="submit"
                        class="w-full h-[46px] rounded-[5px] bg-[#a4462d] text-white text-[13px] font-semibold hover:bg-[#8e3b24] transition-colors cursor-pointer">
                    Daftar akun &nbsp;→
                </button>

                <p class="text-[11px] text-[#65716f]">
                    Akun admin, pimpinan, dan petugas dibuat oleh Admin Sistem. Jangan bagikan kata sandi akun Anda.
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
