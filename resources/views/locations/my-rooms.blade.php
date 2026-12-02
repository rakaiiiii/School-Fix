@extends('layouts.app')

@section('title', 'Ruangan Saya — SchoolFix')
@section('breadcrumb', 'Ruangan saya')

@section('content')
@if(!$selectedRoom)
    <div class="bg-white border border-[#dfe3de] rounded-[6px] p-10 text-center">
        <h1 class="font-display font-medium text-[22px] text-[#202d32]">Belum ada ruangan yang ditugaskan</h1>
        <p class="mt-2 text-[13px] text-[#65716f]">Anda belum ditetapkan sebagai Penanggung Jawab ruangan mana pun.</p>
    </div>
@else
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">RUANGAN SAYA / PENANGGUNG JAWAB</p>
            <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">{{ $selectedRoom->name }}</h1>
            <p class="mt-1 text-[13px] text-[#65716f]">
                {{ $selectedRoom->code }} / {{ $selectedRoom->building?->name }} / Lantai {{ $selectedRoom->floor }} / {{ $selectedRoom->is_active ? 'Aktif' : 'Nonaktif' }}
            </p>
        </div>

        <a href="{{ route('reports.create', ['room' => $selectedRoom->id]) }}"
           class="h-[42px] px-5 rounded-[6px] bg-[#a4462d] text-white text-[12px] font-semibold inline-flex items-center justify-center hover:bg-[#8e3b24] shrink-0">
            + Laporkan kerusakan
        </a>
    </div>

    @if($rooms->count() > 1)
        <div class="mt-5 flex flex-wrap gap-2">
            @foreach($rooms as $r)
                <a href="{{ route('my-rooms.index', ['room' => $r->id]) }}"
                   class="px-3.5 py-2 rounded-[5px] text-[12px] font-medium {{ $r->id === $selectedRoom->id ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
                    {{ $r->name }}
                </a>
            @endforeach
        </div>
    @endif

    <div class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-4">
            <p class="text-[10px] font-semibold uppercase text-[#65716f]">PENANGGUNG JAWAB</p>
            <p class="mt-1.5 text-[14px] font-medium text-[#202d32]">{{ $selectedRoom->pic?->name }}</p>
        </div>
        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-4">
            <p class="text-[10px] font-semibold uppercase text-[#65716f]">RAYON</p>
            <p class="mt-1.5 text-[14px] font-medium text-[#202d32]">{{ $selectedRoom->rayon?->name ?? '—' }}</p>
        </div>
        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-4">
            <p class="text-[10px] font-semibold uppercase text-[#65716f]">FUNGSI</p>
            <p class="mt-1.5 text-[14px] font-medium text-[#202d32]">{{ $selectedRoom->function_type ?? 'Ruang belajar' }}</p>
        </div>
        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-4">
            <p class="text-[10px] font-semibold uppercase text-[#65716f]">KAPASITAS</p>
            <p class="mt-1.5 text-[14px] font-medium text-[#202d32]">{{ $selectedRoom->capacity }} orang</p>
        </div>
    </div>

    <div class="mt-5 flex items-center gap-3 text-[12px]">
        <span class="px-3 py-1.5 rounded-[5px] bg-[#f2e6dd] text-[#a4462d] font-semibold">Sarana · {{ $selectedRoom->assets_count }}</span>
        <span class="px-3 py-1.5 rounded-[5px] bg-white border border-[#dfe3de] text-[#202d32]">Prasarana · {{ $selectedRoom->infrastructures_count }}</span>
        <span class="px-3 py-1.5 rounded-[5px] bg-white border border-[#dfe3de] text-[#202d32]">Laporan · {{ $selectedRoom->reports_count }}</span>
    </div>

    @if($selectedRoom->reports_count > 0)
        <div class="mt-5 p-4 rounded-[6px] bg-[#e9ede5] border border-[#cad1c6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-[13px] font-semibold text-[#202d32]">Ada {{ $selectedRoom->reports_count }} laporan aktif di ruangan ini</p>
                <p class="text-[12px] text-[#65716f]">Periksa laporan yang sudah ada sebelum membuat laporan baru untuk aset yang sama.</p>
            </div>
            <a href="{{ route('reports.mine') }}" class="text-[12px] font-semibold text-[#a4462d] hover:underline shrink-0">Lihat laporan →</a>
        </div>
    @endif

    <div class="mt-5 bg-white border border-[#dfe3de] rounded-[6px] overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[650px]">
            <thead>
                <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold uppercase text-[#65716f]">
                    <th class="py-3 px-4">KODE INVENTARIS</th>
                    <th class="py-3 px-4">NAMA / MASTER ALAT</th>
                    <th class="py-3 px-4">KATEGORI</th>
                    <th class="py-3 px-4">KONDISI</th>
                    <th class="py-3 px-4">STATUS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#dfe3de] text-[12px]">
                @forelse($assets as $asset)
                    <tr>
                        <td class="py-3.5 px-4 font-medium text-[#202d32]">{{ $asset->code }}</td>
                        <td class="py-3.5 px-4">
                            <p class="font-medium text-[#202d32]">{{ $asset->name }}</p>
                            <p class="text-[11px] text-[#65716f]">Master: {{ $asset->catalogItem?->name }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-[#65716f]">{{ $asset->catalogItem?->category?->name }}</td>
                        <td class="py-3.5 px-4 {{ $asset->condition === 'baik' ? 'text-[#55735d]' : 'text-[#a4462d] font-medium' }}">
                            {{ $asset->conditionLabel() }}
                        </td>
                        <td class="py-3.5 px-4 text-[#65716f]">{{ $asset->usageStatusLabel() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-[#65716f]">Belum ada aset sarana di ruangan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection
