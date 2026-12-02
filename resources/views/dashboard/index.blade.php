@extends('layouts.app')

@section('title', 'Ringkasan — SchoolFix')
@section('breadcrumb', 'Ringkasan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
            OPERASIONAL / {{ strtoupper(now()->translatedFormat('d F Y')) }}
        </p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] leading-[1.3] text-[#202d32]">
            Fasilitas terpantau. Tindakan terarah.
        </h1>
        <p class="mt-1.5 text-[13px] text-[#65716f]">
            Ringkasan sarana dan prasarana sekolah · Tahun ajaran 2026/2027
        </p>
    </div>

    <a href="{{ route('dashboard.export') }}"
       class="h-[42px] px-5 rounded-[6px] bg-white border border-[#dfe3de] text-[12px] font-semibold text-[#202d32] inline-flex items-center justify-center hover:bg-[#f0f2ed] shrink-0">
        Ekspor ringkasan
    </a>
</div>

{{-- 4 KPI Cards --}}
<div class="mt-7 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 tabular-nums">
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-5 flex flex-col justify-between min-h-[136px]">
        <p class="text-[12px] text-[#65716f]">Gedung aktif</p>
        <p class="font-display font-medium text-[34px] text-[#202d32] leading-none my-2">{{ $activeBuildingsCount }}</p>
        <p class="text-[11px] text-[#65716f]">{{ $roomsCount }} ruangan terdata</p>
    </div>

    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-5 flex flex-col justify-between min-h-[136px]">
        <p class="text-[12px] text-[#65716f]">Unit sarana</p>
        <p class="font-display font-medium text-[34px] text-[#202d32] leading-none my-2">{{ number_format($assetsCount, 0, ',', '.') }}</p>
        <p class="text-[11px] text-[#65716f]">{{ $infrastructuresCount }} komponen prasarana</p>
    </div>

    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-5 flex flex-col justify-between min-h-[136px]">
        <p class="text-[12px] text-[#65716f]">Laporan terbuka</p>
        <p class="font-display font-medium text-[34px] text-[#202d32] leading-none my-2">{{ $openReportsCount }}</p>
        <p class="text-[11px] text-[#a4462d] font-medium">{{ $waitingVerificationCount }} menunggu verifikasi</p>
    </div>

    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-5 flex flex-col justify-between min-h-[136px]">
        <p class="text-[12px] text-[#65716f]">Pembelian bulan ini</p>
        <p class="font-display font-medium text-[26px] text-[#202d32] leading-none my-2">Rp{{ number_format($monthlyPurchaseTotal, 0, ',', '.') }}</p>
        <p class="text-[11px] text-[#65716f]">Barang &amp; sparepart saja</p>
    </div>
</div>

{{-- Condition Distribution & Queue --}}
@php
    $totalUnits = max(1, array_sum($conditionCounts));
    $pctBaik = round(($conditionCounts['baik'] / $totalUnits) * 100, 1);
    $pctRingan = round(($conditionCounts['rusak_ringan'] / $totalUnits) * 100, 1);
    $pctBerat = round(($conditionCounts['rusak_berat'] / $totalUnits) * 100, 1);
    $pctTidak = max(0, 100 - $pctBaik - $pctRingan - $pctBerat);
@endphp

<div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-5">
    <div class="lg:col-span-7 bg-white border border-[#dfe3de] rounded-[6px] p-6">
        <h2 class="font-display font-medium text-[18px] text-[#202d32]">Kondisi sarana</h2>
        <p class="mt-1 text-[12px] text-[#65716f]">{{ number_format($assetsCount, 0, ',', '.') }} unit · seluruh lokasi</p>

        <div class="mt-6 h-[20px] w-full rounded-[4px] overflow-hidden flex bg-[#f0f2ed]">
            @if($pctBaik > 0)<div class="bg-[#55735d] h-full" style="width: {{ $pctBaik }}%"></div>@endif
            @if($pctRingan > 0)<div class="bg-[#c59956] h-full" style="width: {{ $pctRingan }}%"></div>@endif
            @if($pctBerat > 0)<div class="bg-[#b85a41] h-full" style="width: {{ $pctBerat }}%"></div>@endif
            @if($pctTidak > 0)<div class="bg-[#778187] h-full" style="width: {{ $pctTidak }}%"></div>@endif
        </div>

        <div class="mt-6 grid grid-cols-2 gap-y-3 gap-x-8 text-[12px]">
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center gap-2 text-[#65716f]">
                    <span class="size-2 rounded-full bg-[#55735d]"></span> Baik
                </span>
                <span class="font-semibold text-[#202d32]">{{ $conditionCounts['baik'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center gap-2 text-[#65716f]">
                    <span class="size-2 rounded-full bg-[#c59956]"></span> Rusak ringan
                </span>
                <span class="font-semibold text-[#202d32]">{{ $conditionCounts['rusak_ringan'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center gap-2 text-[#65716f]">
                    <span class="size-2 rounded-full bg-[#b85a41]"></span> Rusak berat
                </span>
                <span class="font-semibold text-[#202d32]">{{ $conditionCounts['rusak_berat'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center gap-2 text-[#65716f]">
                    <span class="size-2 rounded-full bg-[#778187]"></span> Tidak dapat digunakan
                </span>
                <span class="font-semibold text-[#202d32]">{{ $conditionCounts['tidak_dapat_digunakan'] }}</span>
            </div>
        </div>
    </div>

    <div class="lg:col-span-5 bg-white border border-[#dfe3de] rounded-[6px] p-6">
        <h2 class="font-display font-medium text-[18px] text-[#202d32]">Antrian penanganan</h2>
        <div class="mt-5 space-y-3.5 text-[12px]">
            <div class="flex items-center justify-between">
                <span class="text-[#65716f]">Menunggu</span>
                <span class="font-semibold text-[#202d32]">{{ $queueCounts['menunggu'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[#65716f]">Diproses</span>
                <span class="font-semibold text-[#202d32]">{{ $queueCounts['diproses'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[#65716f]">Menunggu pengadaan</span>
                <span class="font-semibold text-[#202d32]">{{ $queueCounts['menunggu_pengadaan'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[#65716f]">Menunggu tindakan</span>
                <span class="font-semibold text-[#202d32]">{{ $queueCounts['menunggu_tindakan'] }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Today's Priority Reports --}}
<div class="mt-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="font-display font-medium text-[22px] text-[#202d32]">Perlu ditinjau hari ini</h2>
        <p class="mt-0.5 text-[12px] text-[#65716f]">Urut berdasarkan prioritas, lalu waktu masuk.</p>
    </div>
    <a href="{{ route('reports.queue') }}"
       class="h-[42px] px-5 rounded-[6px] bg-white border border-[#dfe3de] text-[12px] font-semibold text-[#202d32] inline-flex items-center justify-center hover:bg-[#f0f2ed] shrink-0">
        Semua laporan &nbsp;→
    </a>
</div>

<div class="mt-4 bg-white border border-[#dfe3de] rounded-[6px] overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[700px]">
        <thead>
            <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold tracking-[0.04em] uppercase text-[#65716f]">
                <th class="py-3 px-4">LAPORAN / ASET</th>
                <th class="py-3 px-4">LOKASI</th>
                <th class="py-3 px-4">PRIORITAS</th>
                <th class="py-3 px-4">STATUS</th>
                <th class="py-3 px-4">MASUK</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#dfe3de] text-[12px]">
            @forelse($todayReports as $report)
                <tr class="hover:bg-[#fcfcf9] cursor-pointer" onclick="window.location='{{ route('reports.verify', $report) }}'">
                    <td class="py-3.5 px-4 font-medium text-[#202d32]">
                        <p>{{ $report->code }}</p>
                        <p class="text-[#202d32]">{{ $report->title }}</p>
                    </td>
                    <td class="py-3.5 px-4 text-[#65716f]">
                        {{ $report->building?->name }} · {{ $report->room?->name }}
                    </td>
                    <td class="py-3.5 px-4 {{ $report->priority === 'darurat' ? 'text-[#a4462d] font-semibold' : 'text-[#65716f]' }}">
                        {{ $report->priorityLabel() }}
                    </td>
                    <td class="py-3.5 px-4 text-[#65716f]">
                        {{ $report->statusLabel() }}
                    </td>
                    <td class="py-3.5 px-4 text-[#65716f]">
                        {{ $report->reported_at?->translatedFormat('d M, H.i') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-[#65716f]">Tidak ada laporan menunggu verifikasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
