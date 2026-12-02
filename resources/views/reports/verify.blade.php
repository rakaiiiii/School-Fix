@extends('layouts.app')

@section('title', 'Verifikasi ' . $report->code . ' — SchoolFix')
@section('breadcrumb', 'Laporan kerusakan / Verifikasi')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
            VERIFIKASI / {{ $report->code }} / {{ strtoupper(now()->translatedFormat('d F Y')) }}
        </p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Tentukan penanganan yang tepat.</h1>
        <p class="mt-1 text-[13px] text-[#65716f]">
            {{ $report->title }} · Dilaporkan {{ $report->reporter?->name }}
        </p>
    </div>

    <span class="px-3 py-1 rounded-[4px] border border-[#a4462d]/20 text-[12px] font-semibold bg-[#f2e6dd] text-[#a4462d] shrink-0">
        {{ $report->statusLabel() }}
    </span>
</div>

<div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    {{-- Left: Report & Asset Info + Reject --}}
    <div class="lg:col-span-5 space-y-5">
        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6">
            <h2 class="font-display font-medium text-[18px] text-[#202d32]">Laporan &amp; aset</h2>
            <dl class="mt-4 divide-y divide-[#dfe3de] text-[13px]">
                <div class="py-3">
                    <dt class="text-[11px] text-[#65716f]">Lokasi</dt>
                    <dd class="mt-1 font-medium text-[#202d32]">{{ $report->building?->name }} · {{ $report->room?->name }}</dd>
                </div>
                <div class="py-3">
                    <dt class="text-[11px] text-[#65716f]">{{ $report->facility_type === 'sarana' ? 'Aset sarana' : 'Komponen prasarana' }}</dt>
                    <dd class="mt-1 font-medium text-[#202d32]">
                        {{ $report->asset?->code ?? $report->infrastructure?->code }} · {{ $report->asset?->name ?? $report->infrastructure?->name }}
                    </dd>
                </div>
                <div class="py-3">
                    <dt class="text-[11px] text-[#65716f]">Kondisi tercatat</dt>
                    <dd class="mt-1 font-medium text-[#a4462d]">
                        {{ $report->asset?->conditionLabel() ?? $report->infrastructure?->conditionLabel() ?? '-' }}
                    </dd>
                </div>
                <div class="py-3">
                    <dt class="text-[11px] text-[#65716f]">Deskripsi pelapor</dt>
                    <dd class="mt-1 text-[#202d32]">{{ $report->description }}</dd>
                </div>
            </dl>
        </div>

        <form method="POST" action="{{ route('reports.reject', $report) }}" class="bg-white border border-[#dfe3de] rounded-[6px] p-5 space-y-3">
            @csrf
            <p class="text-[12px] font-semibold text-[#202d32]">Tolak laporan</p>
            <input name="reason" type="text" required placeholder="Alasan penolakan (mis. duplikat atau bukan aset sekolah)..."
                   class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
            <button type="submit" class="h-[38px] px-4 rounded-[5px] bg-white border border-[#a4462d]/40 text-[#a4462d] text-[12px] font-semibold hover:bg-[#f2e6dd] cursor-pointer">
                Tolak laporan…
            </button>
        </form>
    </div>

    {{-- Right: Verification & Decision Form --}}
    <form method="POST" action="{{ route('reports.verify.store', $report) }}" class="lg:col-span-7 bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-5">
        @csrf

        <div class="space-y-2 pb-4 border-b border-[#dfe3de] text-[13px]">
            <label class="flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" name="location_verified" value="1" checked required class="rounded border-[#dfe3de] text-[#a4462d]">
                <span>Lokasi dan aset cocok</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" name="damage_confirmed" value="1" checked required class="rounded border-[#dfe3de] text-[#a4462d]">
                <span>Kerusakan dikonfirmasi petugas</span>
            </label>
        </div>

        <div>
            <h2 class="font-display font-medium text-[18px] text-[#202d32]">Keputusan penanganan</h2>
            <p class="text-[12px] text-[#65716f]">Satu laporan hanya memiliki satu keputusan aktif.</p>

            <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3 text-[13px]">
                @foreach([
                    'perbaikan' => 'Perbaikan',
                    'pengadaan_baru' => 'Pengadaan baru',
                    'perbaikan_sparepart' => 'Perbaikan + sparepart',
                    'tidak_ditindaklanjuti' => 'Tidak ditindaklanjuti',
                ] as $val => $label)
                    <label class="flex items-center gap-2.5 p-3 rounded-[5px] border border-[#dfe3de] cursor-pointer hover:bg-[#fcfcf9]">
                        <input type="radio" name="decision_type" value="{{ $val }}" @checked($val === 'perbaikan_sparepart') class="text-[#a4462d]">
                        <span class="font-medium text-[#202d32]">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-[12px] font-medium mb-1">Alasan / hasil verifikasi *</label>
            <textarea name="verification_reason" rows="3" required placeholder="Jelaskan hasil pengecekan teknis dan rekomendasi..."
                      class="w-full p-3 rounded-[5px] border border-[#dfe3de] text-[13px]">{{ old('verification_reason', $report->decision?->verification_reason) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[12px] font-medium mb-1">Nama barang / sparepart usulan</label>
                <input name="planned_item_name" type="text" placeholder="Contoh: Lampu proyektor ELPLP97"
                       class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Estimasi pembelian barang / sparepart (Rp)</label>
                <input name="estimated_cost" type="number" min="0" value="0"
                       class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
            </div>
        </div>

        <div>
            <label class="block text-[12px] font-medium mb-1">Persetujuan sesuai kebijakan</label>
            <select name="approval_mode" class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                <option value="ajukan_pimpinan">Ajukan ke pimpinan</option>
                <option value="langsung">Tangani langsung tanpa persetujuan pimpinan</option>
            </select>
            <p class="mt-1 text-[11px] text-[#65716f]">Estimasi bukan biaya jasa. Tanpa pembelian, tidak perlu persetujuan pimpinan.</p>
        </div>

        <div class="pt-4 border-t border-[#dfe3de] space-y-4">
            <h3 class="font-display font-medium text-[16px] text-[#202d32]">Rencana penugasan (opsional jika langsung ditangani)</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Petugas</label>
                    <select name="technician_id" class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                        <option value="">Tugaskan nanti</option>
                        @foreach($technicians as $tech)
                            <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Target selesai</label>
                    <input name="due_date" type="date" value="{{ now()->addDays(3)->format('Y-m-d') }}"
                           class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Instruksi petugas</label>
                <input name="instruction" type="text" placeholder="Instruksi pengerjaan untuk petugas..."
                       class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
            </div>
        </div>

        <div class="pt-2 flex justify-end gap-3">
            <a href="{{ route('reports.queue') }}" class="h-[44px] px-5 rounded-[5px] bg-white border border-[#dfe3de] text-[13px] font-semibold inline-flex items-center">Batal</a>
            <button type="submit" class="h-[44px] px-6 rounded-[5px] bg-[#a4462d] text-white text-[13px] font-semibold hover:bg-[#8e3b24] cursor-pointer">
                Verifikasi &amp; simpan keputusan
            </button>
        </div>
    </form>
</div>
@endsection
