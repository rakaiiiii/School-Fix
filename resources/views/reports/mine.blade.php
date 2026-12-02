@extends('layouts.app')

@section('title', 'Laporan Saya — SchoolFix')
@section('breadcrumb', 'Laporan saya')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
            RUANG KERJA PELAPOR / {{ strtoupper(auth()->user()->name) }}
        </p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Laporan saya</h1>
        <p class="mt-1 text-[13px] text-[#65716f]">Pantau laporan yang Anda kirim, dari pemeriksaan sampai selesai.</p>
    </div>

    <a href="{{ route('reports.create') }}"
       class="h-[42px] px-5 rounded-[6px] bg-[#a4462d] text-white text-[12px] font-semibold inline-flex items-center justify-center hover:bg-[#8e3b24] shrink-0">
        + Buat laporan
    </a>
</div>

<div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-5">
        <p class="font-display font-medium text-[30px] text-[#202d32]">{{ $activeCount }}</p>
        <p class="mt-1 text-[13px] font-medium text-[#202d32]">Sedang ditangani</p>
        <p class="mt-1 text-[11px] text-[#65716f]">{{ $processingCount }} diproses · {{ $waitingCount }} menunggu</p>
    </div>
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-5">
        <p class="font-display font-medium text-[30px] text-[#55735d]">{{ $doneCount }}</p>
        <p class="mt-1 text-[13px] font-medium text-[#202d32]">Selesai</p>
        <p class="mt-1 text-[11px] text-[#65716f]">Fasilitas dapat digunakan</p>
    </div>
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-5">
        <p class="font-display font-medium text-[30px] text-[#65716f]">{{ $rejectedCount }}</p>
        <p class="mt-1 text-[13px] font-medium text-[#202d32]">Ditolak</p>
        <p class="mt-1 text-[11px] text-[#65716f]">{{ $rejectedCount === 0 ? 'Tidak ada laporan ditolak' : 'Periksa catatan penolakan' }}</p>
    </div>
</div>

@if($latestActive)
    <div class="mt-5 p-5 rounded-[6px] bg-[#e9ede5] border border-[#cad1c6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-[10px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
                PERKEMBANGAN TERBARU · {{ strtoupper($latestActive->updated_at->translatedFormat('d F')) }}
            </p>
            <p class="mt-1 text-[15px] font-medium text-[#202d32]">
                {{ $latestActive->histories->first()?->notes ?? $latestActive->title }}
            </p>
            <p class="mt-1 text-[12px] text-[#65716f]">
                {{ $latestActive->code }} · {{ $latestActive->room?->name }} · Status: {{ $latestActive->statusLabel() }}
            </p>
        </div>
        <a href="{{ route('reports.track', $latestActive) }}" class="text-[12px] font-semibold text-[#a4462d] hover:underline shrink-0">
            Lacak laporan →
        </a>
    </div>
@endif

<div class="mt-6 flex items-center gap-2">
    <a href="{{ route('reports.mine', ['filter' => 'semua']) }}"
       class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $filter === 'semua' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
        Semua · {{ $allReports->count() }}
    </a>
    <a href="{{ route('reports.mine', ['filter' => 'aktif']) }}"
       class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $filter === 'aktif' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
        Aktif · {{ $activeCount }}
    </a>
    <a href="{{ route('reports.mine', ['filter' => 'selesai']) }}"
       class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $filter === 'selesai' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
        Selesai · {{ $doneCount }}
    </a>
</div>

<div class="mt-4 bg-white border border-[#dfe3de] rounded-[6px] overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[650px]">
        <thead>
            <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold uppercase text-[#65716f]">
                <th class="py-3 px-4">LAPORAN</th>
                <th class="py-3 px-4">LOKASI / ASET</th>
                <th class="py-3 px-4">STATUS TERAKHIR</th>
                <th class="py-3 px-4">DIPERBARUI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#dfe3de] text-[12px]">
            @forelse($reports as $report)
                <tr class="hover:bg-[#fcfcf9] cursor-pointer" onclick="window.location='{{ route('reports.track', $report) }}'">
                    <td class="py-3.5 px-4 font-medium text-[#202d32]">
                        <p>{{ $report->code }}</p>
                        <p>{{ $report->title }}</p>
                    </td>
                    <td class="py-3.5 px-4 text-[#65716f]">
                        <p>{{ $report->building?->name }} · {{ $report->room?->name }}</p>
                        <p class="text-[11px]">{{ $report->asset?->code ?? $report->infrastructure?->code }}</p>
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="font-semibold {{ $report->status === 'selesai' ? 'text-[#55735d]' : ($report->status === 'ditolak' ? 'text-[#a4462d]' : 'text-[#202d32]') }}">
                            {{ $report->statusLabel() }}
                        </span>
                        <p class="text-[11px] text-[#65716f] truncate max-w-[240px]">{{ $report->histories->first()?->notes }}</p>
                    </td>
                    <td class="py-3.5 px-4 text-[#65716f]">{{ $report->updated_at->translatedFormat('d M Y') }} →</td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-8 text-center text-[#65716f]">Belum ada laporan. Klik "+ Buat laporan" untuk mengirim laporan baru.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<p class="mt-3 text-[11px] text-[#65716f]">Hanya laporan milik Anda yang ditampilkan.</p>
@endsection
