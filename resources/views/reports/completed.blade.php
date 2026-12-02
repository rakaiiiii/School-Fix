@extends('layouts.app')

@section('title', 'Laporan Selesai ' . $report->code . ' — SchoolFix')
@section('breadcrumb', 'Laporan saya / ' . $report->code)

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
            LAPORAN SAYA / {{ $report->code }} / {{ strtoupper($report->closed_at?->translatedFormat('d F Y') ?? '') }}
        </p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">
            {{ $report->title }} — selesai ditangani.
        </h1>
        <p class="mt-1 text-[13px] text-[#65716f]">
            Laporan ditutup oleh {{ $report->closer?->name ?? 'Admin Sarpras' }} · Admin Sarpras
        </p>
    </div>

    <span class="px-3 py-1 rounded-[4px] border border-[#cad1c6] text-[12px] font-semibold bg-[#e9ede5] text-[#55735d] shrink-0">
        ✓ SELESAI
    </span>
</div>

<div class="mt-6 p-6 rounded-[6px] bg-[#e9ede5] border border-[#cad1c6]">
    <p class="font-display font-medium text-[20px] text-[#202d32]">Terima kasih sudah ikut menjaga fasilitas sekolah.</p>
    <p class="mt-1 text-[13px] text-[#65716f]">
        {{ $report->asset?->code ?? $report->infrastructure?->code }} · {{ $report->asset?->name ?? $report->infrastructure?->name }} · {{ $report->room?->name }}
    </p>
</div>

<div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-6 space-y-5">
        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6">
            <h2 class="font-display font-medium text-[18px] text-[#202d32]">Yang telah dikerjakan</h2>
            @php $assignment = $report->assignments->first(); @endphp
            <p class="mt-3 text-[13px] text-[#202d32] leading-relaxed">
                {{ $assignment?->work_result ?? $report->closing_notes }}
            </p>
            @if($assignment)
                <div class="mt-5 pt-4 border-t border-[#dfe3de] grid grid-cols-2 gap-4 text-[12px]">
                    <div>
                        <p class="text-[10px] font-semibold uppercase text-[#65716f]">PETUGAS</p>
                        <p class="mt-1 font-medium text-[#202d32]">{{ $assignment->technician?->name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold uppercase text-[#65716f]">HASIL PEMERIKSAAN</p>
                        <p class="mt-1 font-medium text-[#55735d]">
                            {{ $report->asset?->conditionLabel() ?? $report->infrastructure?->conditionLabel() ?? 'Baik' }}
                        </p>
                    </div>
                </div>
            @endif
        </div>

        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6">
            <h2 class="font-display font-medium text-[16px] text-[#202d32]">Catatan penutupan</h2>
            <p class="mt-2 text-[13px] text-[#65716f]">{{ $report->closing_notes ?? 'Fasilitas kembali berfungsi normal.' }}</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('reports.mine') }}" class="h-[42px] px-5 rounded-[5px] bg-white border border-[#dfe3de] text-[12px] font-semibold inline-flex items-center">
                Kembali ke laporan saya
            </a>
            <a href="{{ route('reports.create') }}" class="h-[42px] px-5 rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold inline-flex items-center">
                + Buat laporan lain
            </a>
        </div>
    </div>

    <div class="lg:col-span-6 bg-white border border-[#dfe3de] rounded-[6px] p-6">
        <h2 class="font-display font-medium text-[18px] text-[#202d32]">Riwayat status</h2>
        <div class="mt-5 space-y-4 border-l-2 border-[#dfe3de] pl-5">
            @foreach($report->histories as $history)
                <div class="relative">
                    <span class="absolute -left-[25px] top-1 size-2.5 rounded-full {{ $loop->first ? 'bg-[#55735d]' : 'bg-[#cad1c6]' }}"></span>
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[13px] font-semibold text-[#202d32]">{{ ucfirst(str_replace('_', ' ', $history->status)) }}</p>
                        <p class="text-[11px] text-[#65716f]">{{ $history->logged_at?->translatedFormat('d M, H.i') }} · {{ $history->user?->name }}</p>
                    </div>
                    <p class="mt-1 text-[12px] text-[#65716f]">{{ $history->notes }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
