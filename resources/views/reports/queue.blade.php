@extends('layouts.app')

@section('title', 'Antrean Laporan — SchoolFix')
@section('breadcrumb', 'Laporan kerusakan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
            PENANGANAN / {{ strtoupper(now()->translatedFormat('d F Y')) }}
        </p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Antrean laporan kerusakan</h1>
        <p class="mt-1 text-[13px] text-[#65716f]">Verifikasi lokasi dan aset sebelum menetapkan keputusan penanganan.</p>
    </div>

    <a href="{{ route('reports.export') }}"
       class="h-[42px] px-5 rounded-[6px] bg-white border border-[#dfe3de] text-[12px] font-semibold text-[#202d32] inline-flex items-center justify-center hover:bg-[#f0f2ed] shrink-0">
        Ekspor laporan
    </a>
</div>

<div class="mt-6 grid grid-cols-2 sm:grid-cols-5 gap-3">
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-4">
        <p class="font-display font-medium text-[26px] text-[#202d32]">{{ $counts['terbuka'] }}</p>
        <p class="text-[11px] text-[#65716f]">Terbuka</p>
    </div>
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-4">
        <p class="font-display font-medium text-[26px] text-[#a4462d]">{{ $counts['menunggu'] }}</p>
        <p class="text-[11px] text-[#65716f]">Menunggu verifikasi</p>
    </div>
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-4">
        <p class="font-display font-medium text-[26px] text-[#202d32]">{{ $counts['menunggu_tindakan'] }}</p>
        <p class="text-[11px] text-[#65716f]">Menunggu tindakan</p>
    </div>
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-4">
        <p class="font-display font-medium text-[26px] text-[#202d32]">{{ $counts['diproses'] }}</p>
        <p class="text-[11px] text-[#65716f]">Diproses</p>
    </div>
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-4">
        <p class="font-display font-medium text-[26px] text-[#202d32]">{{ $counts['menunggu_pengadaan'] }}</p>
        <p class="text-[11px] text-[#65716f]">Menunggu pengadaan</p>
    </div>
</div>

{{-- Filter Tabs --}}
<div class="mt-6 flex flex-wrap items-center gap-2 border-b border-[#dfe3de] pb-3">
    @foreach([
        'menunggu' => "Menunggu · {$counts['menunggu']}",
        'semua' => 'Semua',
        'diproses' => "Diproses · {$counts['diproses']}",
        'pengadaan' => "Pengadaan · {$counts['menunggu_pengadaan']}",
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ] as $key => $label)
        <a href="{{ route('reports.queue', ['tab' => $key]) }}"
           class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab === $key ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<form method="GET" action="{{ route('reports.queue') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <input name="q" type="text" value="{{ request('q') }}" placeholder="Cari kode laporan atau judul…" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
    <select name="building" onchange="this.form.submit()" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
        <option value="">Gedung: Semua</option>
        @foreach($buildings as $b)
            <option value="{{ $b->id }}" @selected((int)$buildingId === $b->id)>{{ $b->name }}</option>
        @endforeach
    </select>
    <select name="priority" onchange="this.form.submit()" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
        <option value="">Prioritas: Semua</option>
        <option value="darurat" @selected($priority === 'darurat')>Darurat</option>
        <option value="tinggi" @selected($priority === 'tinggi')>Tinggi</option>
        <option value="sedang" @selected($priority === 'sedang')>Sedang</option>
        <option value="rendah" @selected($priority === 'rendah')>Rendah</option>
    </select>
    <select name="sort" onchange="this.form.submit()" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
        <option value="priority" @selected(request('sort', 'priority') === 'priority')>Urut: Prioritas</option>
        <option value="latest" @selected(request('sort') === 'latest')>Urut: Terbaru</option>
        <option value="oldest" @selected(request('sort') === 'oldest')>Urut: Terlama</option>
        <option value="code_asc" @selected(request('sort') === 'code_asc')>Urut: Kode (A-Z)</option>
    </select>
    <button type="submit" class="h-[40px] px-4 rounded-[5px] bg-white border border-[#dfe3de] text-[12px] font-semibold cursor-pointer">Filter</button>
</form>

<div class="mt-4 bg-white border border-[#dfe3de] rounded-[6px] overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[750px]">
        <thead>
            <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold uppercase text-[#65716f]">
                <th class="py-3 px-4">KODE / LAPORAN</th>
                <th class="py-3 px-4">LOKASI / ASET</th>
                <th class="py-3 px-4">PELAPOR</th>
                <th class="py-3 px-4">PRIORITAS</th>
                <th class="py-3 px-4">MASUK / AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#dfe3de] text-[12px]">
            @forelse($reports as $report)
                <tr class="hover:bg-[#fcfcf9]">
                    <td class="py-3.5 px-4 font-medium text-[#202d32]">
                        <p>{{ $report->code }}</p>
                        <p>{{ $report->title }}</p>
                    </td>
                    <td class="py-3.5 px-4 text-[#65716f]">
                        <p>{{ $report->building?->name }} · {{ $report->room?->name }}</p>
                        <p class="text-[11px]">{{ $report->asset?->code ?? $report->infrastructure?->code }}</p>
                    </td>
                    <td class="py-3.5 px-4 text-[#65716f]">
                        {{ $report->reporter?->name }}<br>
                        <span class="text-[11px]">{{ $report->reporter?->roleLabel() }}</span>
                    </td>
                    <td class="py-3.5 px-4 {{ $report->priority === 'darurat' ? 'text-[#a4462d] font-semibold' : 'text-[#65716f]' }}">
                        {{ $report->priorityLabel() }}
                    </td>
                    <td class="py-3.5 px-4">
                        <p class="text-[#65716f] text-[11px]">{{ $report->reported_at?->translatedFormat('d M, H.i') }}</p>
                        <div class="mt-1 flex items-center gap-3">
                            @if($report->status === 'menunggu' || $report->status === 'diverifikasi')
                                <a href="{{ route('reports.verify', $report) }}" class="text-[#a4462d] font-semibold hover:underline">Verifikasi →</a>
                            @elseif($report->status === 'diproses')
                                <a href="{{ route('reports.complete', $report) }}" class="text-[#55735d] font-semibold hover:underline">Selesaikan →</a>
                            @else
                                <a href="{{ route('reports.track', $report) }}" class="text-[#202d32] font-semibold hover:underline">Detail →</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-8 text-center text-[#65716f]">Tidak ada laporan pada filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $reports->links() }}</div>

@if($counts['menunggu'] > 0)
    <div class="mt-5 p-4 rounded-[6px] bg-[#f2e6dd] border border-[#a4462d]/30 text-[12px] text-[#a4462d]">
        <strong>DARURAT:</strong> Utamakan pengamanan area dan hubungi petugas untuk laporan berprioritas darurat.
    </div>
@endif
@endsection
