@extends('layouts.app')

@section('title', 'Pengaturan Sistem — SchoolFix')
@section('breadcrumb', 'Pengaturan sistem')

@section('content')
<div>
    <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">ADMIN SISTEM / KONFIGURASI</p>
    <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Pengaturan sistem</h1>
    <p class="mt-1 text-[13px] text-[#65716f]">Informasi lingkungan aplikasi dan kebijakan operasional SchoolFix.</p>
</div>

<div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-3">
        <h2 class="font-display font-medium text-[18px] text-[#202d32]">Identitas aplikasi</h2>
        <div class="text-[13px] space-y-2">
            <p class="flex justify-between"><span class="text-[#65716f]">Nama sistem</span><span class="font-medium">SchoolFix</span></p>
            <p class="flex justify-between"><span class="text-[#65716f]">Tahun ajaran aktif</span><span class="font-medium">2026 / 2027</span></p>
            <p class="flex justify-between"><span class="text-[#65716f]">Format kode laporan</span><span class="font-medium">SF-YYMM-XXX</span></p>
        </div>
    </div>

    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-3">
        <h2 class="font-display font-medium text-[18px] text-[#202d32]">Kebijakan persetujuan</h2>
        <p class="text-[13px] text-[#65716f] leading-relaxed">
            Setiap keputusan pengadaan barang baru atau pembelian sparepart dapat diajukan ke Pimpinan Sekolah sebelum pencatatan nota pembelian dilakukan.
        </p>
    </div>
</div>
@endsection
