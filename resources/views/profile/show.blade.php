@extends('layouts.app')

@section('title', 'Profil Saya — SchoolFix')
@section('breadcrumb', 'Profil saya')

@section('content')
<div>
    <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">AKUN / PROFIL</p>
    <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Profil saya</h1>
    <p class="mt-1 text-[13px] text-[#65716f]">Perbarui informasi dasar akun Anda.</p>
</div>

<div class="mt-6 grid grid-cols-1 lg:grid-cols-[minmax(0,2fr)_minmax(240px,1fr)] gap-5">
    <form method="POST" action="{{ route('profile.update') }}" class="space-y-5 rounded-[6px] border border-[#dfe3de] bg-white p-5 lg:p-6">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="mb-1.5 block text-[12px] font-medium text-[#202d32]">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name"
                   class="h-[42px] w-full rounded-[5px] border border-[#dfe3de] px-3 text-[13px] focus:border-[#a4462d] focus:outline-none">
        </div>

        <div>
            <label for="username" class="mb-1.5 block text-[12px] font-medium text-[#202d32]">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" required maxlength="64" autocomplete="username"
                   class="h-[42px] w-full rounded-[5px] border border-[#dfe3de] px-3 text-[13px] focus:border-[#a4462d] focus:outline-none">
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-[12px] font-medium text-[#202d32]">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email"
                   class="h-[42px] w-full rounded-[5px] border border-[#dfe3de] px-3 text-[13px] focus:border-[#a4462d] focus:outline-none">
        </div>

        <div>
            <label for="phone" class="mb-1.5 block text-[12px] font-medium text-[#202d32]">Nomor telepon <span class="font-normal text-[#65716f]">(opsional)</span></label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" maxlength="30" autocomplete="tel"
                   class="h-[42px] w-full rounded-[5px] border border-[#dfe3de] px-3 text-[13px] focus:border-[#a4462d] focus:outline-none">
        </div>

        @if ($user->role === 'siswa')
            <div>
                <label for="kelas" class="mb-1.5 block text-[12px] font-medium text-[#202d32]">Kelas</label>
                <input id="kelas" name="kelas" type="text" value="{{ old('kelas', $user->kelas) }}" required maxlength="50"
                       class="h-[42px] w-full rounded-[5px] border border-[#dfe3de] px-3 text-[13px] focus:border-[#a4462d] focus:outline-none">
            </div>
        @endif

        <div class="flex justify-end border-t border-[#dfe3de] pt-5">
            <button type="submit" class="h-[42px] rounded-[5px] bg-[#a4462d] px-5 text-[12px] font-semibold text-white hover:bg-[#8e3b24] cursor-pointer">
                Simpan perubahan
            </button>
        </div>
    </form>

    <aside class="h-fit rounded-[6px] border border-[#dfe3de] bg-white p-5 lg:p-6">
        <h2 class="font-display text-[17px] font-medium text-[#202d32]">Informasi akun</h2>
        <dl class="mt-4 space-y-3 text-[12px]">
            <div>
                <dt class="text-[#65716f]">Peran</dt>
                <dd class="mt-0.5 font-medium text-[#202d32]">{{ $user->roleLabel() }}</dd>
            </div>
            <div>
                <dt class="text-[#65716f]">Status akun</dt>
                <dd class="mt-0.5 font-medium {{ $user->is_active ? 'text-[#55735d]' : 'text-[#a4462d]' }}">
                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                </dd>
            </div>
        </dl>
        <p class="mt-4 border-t border-[#dfe3de] pt-4 text-[11px] leading-relaxed text-[#65716f]">
            Peran dan status akun dikelola oleh Admin Sistem dan tidak dapat diubah dari halaman profil.
        </p>
    </aside>
</div>
@endsection
