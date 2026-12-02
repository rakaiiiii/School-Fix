@extends('layouts.app')

@section('title', 'Lacak ' . $report->code . ' — SchoolFix')
@section('breadcrumb', 'Laporan saya / ' . $report->code)

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">LAPORAN SAYA / {{ $report->code }}</p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">{{ $report->title }}</h1>
        <p class="mt-1 text-[13px] text-[#65716f]">
            {{ $report->reported_at?->translatedFormat('d F Y, H.i') }} / {{ $report->reporter?->name }} / Prioritas: {{ $report->priorityLabel() }}
        </p>
    </div>

    <span class="px-3 py-1 rounded-[4px] border border-[#a4462d]/20 text-[12px] font-semibold bg-[#f2e6dd] text-[#a4462d] shrink-0">
        {{ $report->statusLabel() }}
    </span>
</div>

@php
    $latestHistory = $report->histories->first();
    $latestAssignment = $report->assignments->first();
@endphp

@if($latestHistory)
    <div class="mt-6 p-5 rounded-[6px] bg-[#e9ede5] border border-[#cad1c6]">
        <p class="text-[10px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
            {{ strtoupper($latestHistory->logged_at?->translatedFormat('d F')) }} · {{ strtoupper($report->statusLabel()) }}
        </p>
        <p class="mt-1.5 text-[16px] font-medium text-[#202d32]">{{ $latestHistory->notes }}</p>
        @if($latestAssignment)
            <p class="mt-1 text-[12px] text-[#65716f]">
                Petugas: {{ $latestAssignment->technician?->name }} · Target selesai: {{ $latestAssignment->due_date?->translatedFormat('d F Y') ?? '-' }}
            </p>
        @endif
    </div>
@endif

<div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- Detail fasilitas --}}
    <div class="lg:col-span-6 bg-white border border-[#dfe3de] rounded-[6px] p-6">
        <h2 class="font-display font-medium text-[18px] text-[#202d32]">Detail fasilitas</h2>
        <dl class="mt-4 divide-y divide-[#dfe3de] text-[13px]">
            <div class="py-3">
                <dt class="text-[11px] text-[#65716f]">Lokasi</dt>
                <dd class="mt-1 font-medium text-[#202d32]">{{ $report->building?->name }} · Lantai {{ $report->room?->floor }} · {{ $report->room?->name }}</dd>
            </div>
            <div class="py-3">
                <dt class="text-[11px] text-[#65716f]">{{ $report->facility_type === 'sarana' ? 'Aset sarana' : 'Komponen prasarana' }}</dt>
                <dd class="mt-1 font-medium text-[#202d32]">
                    @if($report->asset)
                        {{ $report->asset->code }} · {{ $report->asset->name }}
                    @elseif($report->infrastructure)
                        {{ $report->infrastructure->code }} · {{ $report->infrastructure->name }}
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div class="py-3">
                <dt class="text-[11px] text-[#65716f]">Deskripsi</dt>
                <dd class="mt-1 text-[#202d32]">{{ $report->description }}</dd>
            </div>
            <div class="py-3">
                <dt class="text-[11px] text-[#65716f]">Foto awal</dt>
                <dd class="mt-1">
                    @if($report->photo_path)
                        <a href="{{ asset('storage/' . $report->photo_path) }}" target="_blank" class="text-[#a4462d] font-medium hover:underline">Lihat foto kerusakan ↗</a>
                    @else
                        <span class="text-[#65716f]">Tidak dilampirkan</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>

    {{-- Riwayat penanganan --}}
    <div class="lg:col-span-6 bg-white border border-[#dfe3de] rounded-[6px] p-6">
        <h2 class="font-display font-medium text-[18px] text-[#202d32]">Riwayat penanganan</h2>
        <div class="mt-5 space-y-5 border-l-2 border-[#dfe3de] pl-5">
            @foreach($report->histories as $history)
                <div class="relative">
                    <span class="absolute -left-[25px] top-1 size-2.5 rounded-full {{ $loop->first ? 'bg-[#a4462d]' : 'bg-[#cad1c6]' }}"></span>
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[13px] font-semibold text-[#202d32]">{{ ucfirst(str_replace('_', ' ', $history->status)) }}</p>
                        <p class="text-[11px] text-[#65716f]">{{ $history->logged_at?->translatedFormat('d M, H.i') }} · {{ $history->user?->name }}</p>
                    </div>
                    <p class="mt-1 text-[12px] text-[#65716f]">{{ $history->notes }}</p>
                </div>
            @endforeach
        </div>
        <p class="mt-6 pt-4 border-t border-[#dfe3de] text-[11px] text-[#65716f]">
            Semua perubahan disertai waktu, pengguna, dan catatan.
        </p>
    </div>
</div>
@endsection
