@extends('layouts.app')

@section('title', 'Panduan Pelaporan — SchoolFix')
@section('breadcrumb', 'Panduan pelaporan')

@section('content')
<div>
    <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">PANDUAN PENGGUNA</p>
    <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Panduan pelaporan kerusakan</h1>
    <p class="mt-1 text-[13px] text-[#65716f]">Langkah singkat agar laporan cepat diverifikasi dan ditindaklanjuti.</p>
</div>

<div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-5">
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6">
        <p class="text-[11px] font-semibold text-[#a4462d]">01 / PILIH LOKASI &amp; ASET</p>
        <h2 class="mt-2 font-display font-medium text-[18px] text-[#202d32]">Pastikan kode aset tepat</h2>
        <p class="mt-2 text-[13px] text-[#65716f] leading-relaxed">Pilih gedung, ruangan, lalu tentukan apakah kendala terjadi pada sarana (barang bergerak) atau prasarana (komponen gedung).</p>
    </div>
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6">
        <p class="text-[11px] font-semibold text-[#a4462d]">02 / JELASKAN GEJALA</p>
        <h2 class="mt-2 font-display font-medium text-[18px] text-[#202d32]">Tulis deskripsi yang jelas</h2>
        <p class="mt-2 text-[13px] text-[#65716f] leading-relaxed">Sertakan gejala kerusakan dan pilih tingkat prioritas sesuai dampak ke kegiatan belajar.</p>
    </div>
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6">
        <p class="text-[11px] font-semibold text-[#a4462d]">03 / PANTAU PROGRES</p>
        <h2 class="mt-2 font-display font-medium text-[18px] text-[#202d32]">Lacak hingga selesai</h2>
        <p class="mt-2 text-[13px] text-[#65716f] leading-relaxed">Setiap keputusan sarpras, pengadaan, hingga perbaikan petugas akan tercatat di halaman Lacak Laporan.</p>
    </div>
</div>
@endsection
