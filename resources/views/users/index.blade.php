@extends('layouts.app')

@section('title', 'Pengguna & Hak Akses — SchoolFix')
@section('breadcrumb', 'Pengguna & akses')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">ADMIN SISTEM / AKUN &amp; OTORISASI</p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Pengguna &amp; hak akses</h1>
        <p class="mt-1 text-[13px] text-[#65716f]">Akses operasional mengikuti peran. Penugasan PJ ruang tidak membuat role akun baru.</p>
    </div>

    <button type="button" onclick="document.getElementById('modal-pengguna').classList.remove('hidden')"
            class="h-[42px] px-5 rounded-[6px] bg-[#a4462d] text-white text-[12px] font-semibold hover:bg-[#8e3b24] cursor-pointer shrink-0">
        + Tambah pengguna
    </button>
</div>

<div class="mt-6 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('users.index', ['status' => 'semua', 'role' => $roleFilter]) }}"
           class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $statusFilter === 'semua' ? 'bg-[#a4462d] text-white' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
            Semua pengguna · {{ $totalCount }}
        </a>
        <a href="{{ route('users.index', ['status' => 'aktif', 'role' => $roleFilter]) }}"
           class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $statusFilter === 'aktif' ? 'bg-[#a4462d] text-white' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
            Aktif · {{ $activeCount }}
        </a>
        <a href="{{ route('users.index', ['status' => 'nonaktif', 'role' => $roleFilter]) }}"
           class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $statusFilter === 'nonaktif' ? 'bg-[#a4462d] text-white' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
            Nonaktif · {{ $inactiveCount }}
        </a>
    </div>

    <form method="GET" action="{{ route('users.index') }}">
        <input type="hidden" name="status" value="{{ $statusFilter }}">
        <select name="role" onchange="this.form.submit()" class="h-[38px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
            <option value="semua" @selected($roleFilter === 'semua')>Peran: Semua</option>
            <option value="admin_sistem" @selected($roleFilter === 'admin_sistem')>Admin Sistem</option>
            <option value="admin_sarpras" @selected($roleFilter === 'admin_sarpras')>Admin Sarpras</option>
            <option value="pimpinan" @selected($roleFilter === 'pimpinan')>Pimpinan Sekolah</option>
            <option value="petugas" @selected($roleFilter === 'petugas')>Petugas</option>
            <option value="guru" @selected($roleFilter === 'guru')>Guru</option>
            <option value="siswa" @selected($roleFilter === 'siswa')>Siswa</option>
        </select>
    </form>
</div>

<div class="mt-4 bg-white border border-[#dfe3de] rounded-[6px] overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[650px]">
        <thead>
            <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold uppercase text-[#65716f]">
                <th class="py-3 px-4">PENGGUNA</th>
                <th class="py-3 px-4">USERNAME / EMAIL</th>
                <th class="py-3 px-4">PERAN</th>
                <th class="py-3 px-4">STATUS</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#dfe3de] text-[12px]">
            @foreach($users as $u)
                <tr>
                    <td class="py-3.5 px-4 font-medium text-[#202d32]">{{ $u->name }}</td>
                    <td class="py-3.5 px-4 text-[#65716f]">
                        <p>{{ $u->username }}</p>
                        <p class="text-[11px]">{{ $u->email }}</p>
                    </td>
                    <td class="py-3.5 px-4 text-[#202d32]">{{ $u->roleLabel() }}</td>
                    <td class="py-3.5 px-4">
                        <form method="POST" action="{{ route('users.toggle', $u) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-[12px] font-medium cursor-pointer {{ $u->is_active ? 'text-[#55735d]' : 'text-[#a4462d]' }}">
                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }} →
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $users->links() }}</div>

{{-- Role Boundaries --}}
<div class="mt-8">
    <h2 class="font-display font-medium text-[20px] text-[#202d32]">Batas akses per peran</h2>
    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach([
            ['Admin Sistem', 'Akun, peran, dan pengaturan sistem.'],
            ['Admin Sarpras', 'Data master, inventaris, dan penanganan.'],
            ['Pimpinan Sekolah', 'Persetujuan usulan dan ringkasan pengajuan.'],
            ['Petugas', 'Penugasan sendiri dan hasil pekerjaan.'],
            ['Siswa / Guru', 'Laporan sendiri dan riwayat penanganan.'],
            ['Penanggung jawab ruangan', 'Guru/staf dengan relasi PJ ke ruangan.'],
        ] as [$title, $desc])
            <div class="bg-white border border-[#dfe3de] rounded-[6px] p-4">
                <p class="text-[13px] font-semibold text-[#202d32]">{{ $title }}</p>
                <p class="mt-1 text-[12px] text-[#65716f]">{{ $desc }}</p>
            </div>
        @endforeach
    </div>
</div>

{{-- Modal Tambah Pengguna --}}
<div id="modal-pengguna" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-[6px] border border-[#dfe3de] w-full max-w-[460px] p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-medium text-[18px]">Tambah pengguna baru</h3>
            <button type="button" onclick="document.getElementById('modal-pengguna').classList.add('hidden')" class="text-[#65716f] cursor-pointer">✕</button>
        </div>
        <form method="POST" action="{{ route('users.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium mb-1">Nama lengkap *</label>
                <input name="name" type="text" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Username *</label>
                    <input name="username" type="text" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Peran *</label>
                    <select name="role" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        <option value="admin_sarpras">Admin Sarpras</option>
                        <option value="pimpinan">Pimpinan Sekolah</option>
                        <option value="petugas">Petugas</option>
                        <option value="guru">Guru</option>
                        <option value="siswa">Siswa</option>
                        <option value="admin_sistem">Admin Sistem</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Email sekolah *</label>
                <input name="email" type="email" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Kata sandi *</label>
                <input name="password" type="password" required minlength="8" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-pengguna').classList.add('hidden')" class="h-[40px] px-4 rounded-[5px] border border-[#dfe3de] text-[12px] cursor-pointer">Batal</button>
                <button type="submit" class="h-[40px] px-4 rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold cursor-pointer">Simpan pengguna</button>
            </div>
        </form>
    </div>
</div>
@endsection
