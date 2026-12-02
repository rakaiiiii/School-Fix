@extends('layouts.app')

@section('title', $asset->code . ' — SchoolFix')
@section('breadcrumb', 'Inventaris / ' . $asset->code)

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">INVENTARIS / {{ $asset->code }}</p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">{{ $asset->name }}</h1>
        <p class="mt-1 text-[13px] text-[#65716f]">
            Sarana / {{ $asset->catalogItem?->category?->name }} / Master alat: {{ $asset->catalogItem?->code }} · {{ $asset->catalogItem?->name }}
        </p>
    </div>

    <div class="flex items-center gap-2 shrink-0">
        <span class="px-2.5 py-1 rounded-[4px] border text-[11px] font-semibold {{ $asset->condition === 'baik' ? 'bg-[#e9ede5] border-[#cad1c6] text-[#55735d]' : 'bg-[#f2e6dd] border-[#a4462d]/20 text-[#a4462d]' }}">
            {{ $asset->conditionLabel() }}
        </span>
        <span class="px-2.5 py-1 rounded-[4px] text-[11px] font-medium bg-white border border-[#dfe3de] text-[#202d32]">
            {{ $asset->usageStatusLabel() }}
        </span>
    </div>
</div>

<div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- Identity & Acquisition --}}
    <div class="lg:col-span-6 bg-white border border-[#dfe3de] rounded-[6px] p-6">
        <h2 class="font-display font-medium text-[18px] text-[#202d32]">Identitas &amp; perolehan</h2>
        <dl class="mt-5 divide-y divide-[#dfe3de] text-[13px]">
            <div class="py-3 flex justify-between gap-4">
                <dt class="text-[#65716f]">Kode inventaris</dt>
                <dd class="font-medium text-[#202d32]">{{ $asset->code }}</dd>
            </div>
            <div class="py-3 flex justify-between gap-4">
                <dt class="text-[#65716f]">Nomor seri</dt>
                <dd class="font-medium text-[#202d32]">{{ $asset->serial_number ?? '—' }}</dd>
            </div>
            <div class="py-3 flex justify-between gap-4">
                <dt class="text-[#65716f]">Tanggal perolehan</dt>
                <dd class="font-medium text-[#202d32]">{{ $asset->acquisition_date?->translatedFormat('d F Y') ?? '—' }}</dd>
            </div>
            <div class="py-3 flex justify-between gap-4">
                <dt class="text-[#65716f]">Sumber perolehan</dt>
                <dd class="font-medium text-[#202d32]">{{ ucfirst($asset->acquisition_source) }}</dd>
            </div>
            <div class="py-3 flex justify-between gap-4">
                <dt class="text-[#65716f]">Harga perolehan</dt>
                <dd class="font-medium text-[#202d32]">Rp{{ number_format($asset->acquisition_price, 0, ',', '.') }}</dd>
            </div>
        </dl>
    </div>

    {{-- Current Location & Move --}}
    <div class="lg:col-span-6 space-y-5">
        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6">
            <h2 class="font-display font-medium text-[18px] text-[#202d32]">Lokasi saat ini</h2>
            <p class="mt-3 text-[16px] font-medium text-[#202d32]">
                {{ $asset->building?->name }} · {{ $asset->room?->name ?? 'Gudang' }} · Lantai {{ $asset->room?->floor ?? '-' }}
            </p>
            <p class="mt-1 text-[12px] text-[#65716f]">
                PJ: {{ $asset->room?->pic?->name ?? 'Belum ditetapkan' }} &nbsp;·&nbsp; Rayon: {{ $asset->room?->rayon?->name ?? '—' }}
            </p>

            <form method="POST" action="{{ route('inventory.mutate', $asset) }}" class="mt-5 pt-4 border-t border-[#dfe3de] space-y-3">
                @csrf
                <p class="text-[12px] font-semibold text-[#202d32]">Pindahkan lokasi</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <select name="to_room_id" required class="h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}" @selected($asset->room_id === $r->id)>
                                {{ $r->building?->name }} — {{ $r->name }}
                            </option>
                        @endforeach
                    </select>
                    <input name="notes" type="text" placeholder="Catatan perpindahan" class="h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <button type="submit" class="h-[40px] px-4 rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold cursor-pointer">
                    Pindahkan lokasi →
                </button>
            </form>
        </div>

        @if($activeReport)
            <div class="p-5 rounded-[6px] bg-[#f2e6dd] border border-[#a4462d]/30 flex items-center justify-between gap-4">
                <div>
                    <p class="text-[12px] font-semibold text-[#a4462d]">Aset memiliki laporan aktif</p>
                    <p class="mt-1 text-[13px] text-[#202d32]">{{ $activeReport->code }} · {{ $activeReport->title }}</p>
                </div>
                <a href="{{ route('reports.verify', $activeReport) }}" class="text-[12px] font-semibold text-[#a4462d] hover:underline shrink-0">
                    Lihat laporan →
                </a>
            </div>
        @endif
    </div>
</div>

{{-- Mutation History --}}
<div class="mt-7 bg-white border border-[#dfe3de] rounded-[6px] overflow-x-auto">
    <div class="p-5 border-b border-[#dfe3de]">
        <h2 class="font-display font-medium text-[18px] text-[#202d32]">Riwayat perpindahan</h2>
    </div>
    <table class="w-full text-left border-collapse min-w-[600px]">
        <thead>
            <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold uppercase text-[#65716f]">
                <th class="py-3 px-4">TANGGAL</th>
                <th class="py-3 px-4">ASAL</th>
                <th class="py-3 px-4">TUJUAN</th>
                <th class="py-3 px-4">DICATAT OLEH</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#dfe3de] text-[12px]">
            @forelse($asset->mutations as $mutation)
                <tr>
                    <td class="py-3.5 px-4 text-[#65716f]">{{ $mutation->moved_at?->translatedFormat('d M Y, H.i') }}</td>
                    <td class="py-3.5 px-4 text-[#65716f]">{{ $mutation->fromRoom?->name ?? '—' }} · {{ $mutation->fromRoom?->building?->name }}</td>
                    <td class="py-3.5 px-4 font-medium text-[#202d32]">{{ $mutation->toRoom?->name ?? '—' }} · {{ $mutation->toRoom?->building?->name }}</td>
                    <td class="py-3.5 px-4 text-[#65716f]">{{ $mutation->recorder?->name }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-6 text-center text-[#65716f]">Belum ada riwayat perpindahan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<p class="mt-3 text-[11px] text-[#65716f]">Mutasi menyimpan ruang asal, ruang tujuan, waktu, dan pencatat.</p>
@endsection
