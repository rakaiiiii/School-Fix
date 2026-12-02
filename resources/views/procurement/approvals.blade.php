@extends('layouts.app')

@section('title', 'Persetujuan Pengadaan — SchoolFix')
@section('breadcrumb', 'Persetujuan')

@section('content')
<div>
    <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">PIMPINAN SEKOLAH / PERSETUJUAN</p>
    <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Tinjau usulan pembelian.</h1>
    <p class="mt-1 text-[13px] text-[#65716f]">Setujui atau tolak usulan pengadaan barang dan sparepart dari Admin Sarpras.</p>
</div>

<div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    {{-- Left List --}}
    <div class="lg:col-span-4 bg-white border border-[#dfe3de] rounded-[6px] p-4 space-y-2">
        <p class="px-2 pb-2 text-[10px] font-semibold uppercase text-[#65716f]">DAFTAR USULAN</p>
        @forelse($decisions as $dec)
            @php $active = $selectedDecision && $selectedDecision->id === $dec->id; @endphp
            <a href="{{ route('approvals.index', ['decision' => $dec->id]) }}"
               class="block p-3.5 rounded-[5px] border {{ $active ? 'bg-[#f2e6dd] border-[#a4462d]/30' : 'bg-[#fcfcf9] border-transparent hover:bg-[#f0f2ed]' }}">
                <div class="flex items-center justify-between">
                    <span class="text-[12px] font-semibold {{ $active ? 'text-[#a4462d]' : 'text-[#202d32]' }}">{{ $dec->code }}</span>
                    <span class="text-[10px] font-semibold {{ $dec->approval_status === 'disetujui' ? 'text-[#55735d]' : ($dec->approval_status === 'ditolak' ? 'text-[#a4462d]' : 'text-[#c59956]') }}">
                        {{ $dec->approvalStatusLabel() }}
                    </span>
                </div>
                <p class="mt-1 text-[12px] text-[#202d32] truncate">{{ $dec->planned_item_name ?? $dec->report?->title }}</p>
                <p class="mt-0.5 text-[11px] text-[#65716f]">Rp{{ number_format($dec->estimated_cost, 0, ',', '.') }}</p>
            </a>
        @empty
            <p class="p-4 text-[12px] text-[#65716f]">Belum ada usulan pembelian.</p>
        @endforelse
    </div>

    {{-- Right Detail --}}
    <div class="lg:col-span-8">
        @if($selectedDecision)
            <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#dfe3de]">
                    <div>
                        <p class="text-[11px] font-semibold text-[#a4462d]">{{ $selectedDecision->code }}</p>
                        <h2 class="mt-1 font-display font-medium text-[22px] text-[#202d32]">
                            {{ $selectedDecision->report?->title }}
                        </h2>
                        <p class="text-[12px] text-[#65716f]">
                            Diajukan {{ $selectedDecision->decider?->name }} · Admin Sarpras · {{ $selectedDecision->created_at?->translatedFormat('d F Y') }}
                        </p>
                    </div>
                    <span class="px-2.5 py-1 rounded-[4px] border text-[11px] font-semibold {{ $selectedDecision->approval_status === 'disetujui' ? 'bg-[#e9ede5] border-[#cad1c6] text-[#55735d]' : 'bg-[#f2e6dd] border-[#a4462d]/20 text-[#a4462d]' }}">
                        {{ $selectedDecision->approvalStatusLabel() }}
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-[12px]">
                    <div>
                        <p class="text-[10px] font-semibold uppercase text-[#65716f]">LAPORAN TERKAIT</p>
                        <p class="mt-1 font-medium text-[#202d32]">{{ $selectedDecision->report?->code }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold uppercase text-[#65716f]">TINDAKAN</p>
                        <p class="mt-1 font-medium text-[#202d32]">{{ $selectedDecision->decisionTypeLabel() }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold uppercase text-[#65716f]">LOKASI</p>
                        <p class="mt-1 font-medium text-[#202d32]">{{ $selectedDecision->report?->building?->name }} · {{ $selectedDecision->report?->room?->name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold uppercase text-[#65716f]">ASET</p>
                        <p class="mt-1 font-medium text-[#202d32]">{{ $selectedDecision->report?->asset?->code ?? $selectedDecision->report?->infrastructure?->code }}</p>
                    </div>
                </div>

                <div class="bg-[#fcfcf9] border border-[#dfe3de] rounded-[5px] p-4">
                    <p class="text-[11px] font-semibold uppercase text-[#65716f] mb-3">RENCANA PEMBELIAN</p>
                    <div class="flex items-center justify-between text-[13px]">
                        <div>
                            <p class="font-medium text-[#202d32]">{{ $selectedDecision->planned_item_name ?? $selectedDecision->report?->title }}</p>
                            <p class="text-[11px] text-[#65716f]">{{ $selectedDecision->planned_qty }} unit</p>
                        </div>
                        <p class="font-semibold text-[#202d32]">Rp{{ number_format($selectedDecision->estimated_cost, 0, ',', '.') }}</p>
                    </div>
                    <p class="mt-3 pt-3 border-t border-[#dfe3de] text-[11px] text-[#65716f]">
                        Tidak termasuk jasa perbaikan. Nilai aktual mengikuti nota pembelian.
                    </p>
                </div>

                @if($selectedDecision->approval_status === 'menunggu_persetujuan')
                    <form method="POST" action="{{ route('approvals.decide', $selectedDecision) }}" class="space-y-4 pt-2 border-t border-[#dfe3de]">
                        @csrf
                        <div>
                            <label class="block text-[12px] font-medium mb-1">Catatan keputusan pimpinan</label>
                            <textarea name="approval_notes" rows="3" placeholder="Catatan persetujuan atau alasan penolakan (wajib jika ditolak)..."
                                      class="w-full p-3 rounded-[5px] border border-[#dfe3de] text-[13px]"></textarea>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <button type="submit" name="action" value="setujui"
                                    class="h-[42px] px-6 rounded-[5px] bg-[#a4462d] text-white text-[13px] font-semibold hover:bg-[#8e3b24] cursor-pointer">
                                Setujui usulan
                            </button>
                            <button type="submit" name="action" value="tolak"
                                    class="h-[42px] px-6 rounded-[5px] bg-white border border-[#dfe3de] text-[#202d32] text-[13px] font-semibold hover:bg-[#f0f2ed] cursor-pointer">
                                Tolak usulan…
                            </button>
                        </div>
                        <p class="text-[11px] text-[#65716f]">Keputusan dicatat atas nama {{ auth()->user()->name }} · Pimpinan Sekolah.</p>
                    </form>
                @else
                    <div class="p-4 rounded-[5px] bg-[#e9ede5] text-[12px] text-[#202d32]">
                        <p class="font-semibold">Catatan pimpinan ({{ $selectedDecision->approver?->name }}):</p>
                        <p class="mt-1 text-[#65716f]">{{ $selectedDecision->approval_notes ?? '-' }}</p>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
