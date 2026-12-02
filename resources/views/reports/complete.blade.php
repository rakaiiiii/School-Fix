@extends('layouts.app')

@section('title', 'Penyelesaian ' . $report->code . ' — SchoolFix')
@section('breadcrumb', 'Laporan kerusakan / Penyelesaian')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
            PENYELESAIAN / {{ $report->code }} / {{ strtoupper(now()->translatedFormat('d F Y')) }}
        </p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Periksa hasil. Perbarui kondisi.</h1>
        <p class="mt-1 text-[13px] text-[#65716f]">Tugas petugas selesai · Laporan masih Diproses sampai hasil diperiksa Sarpras.</p>
    </div>

    <span class="px-3 py-1 rounded-[4px] border border-[#a4462d]/20 text-[12px] font-semibold bg-[#f2e6dd] text-[#a4462d] shrink-0">
        {{ $report->statusLabel() }}
    </span>
</div>

<div class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-6 space-y-5">
        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6">
            <h2 class="font-display font-medium text-[18px] text-[#202d32]">Hasil pekerjaan petugas</h2>
            @php $assignment = $report->assignments->first(); @endphp
            @if($assignment)
                <p class="mt-2 text-[12px] text-[#65716f]">
                    {{ $assignment->technician?->name }} · {{ $assignment->code }} · {{ $assignment->statusLabel() }}
                </p>
                <p class="mt-3 text-[13px] text-[#202d32] leading-relaxed">
                    {{ $assignment->work_result ?? 'Pekerjaan telah diselesaikan oleh petugas.' }}
                </p>
                @if($assignment->result_photo_path)
                    <a href="{{ asset('storage/' . $assignment->result_photo_path) }}" target="_blank" class="inline-block mt-3 text-[12px] font-semibold text-[#a4462d] hover:underline">
                        Lihat foto hasil ↗
                    </a>
                @endif
            @else
                <p class="mt-3 text-[13px] text-[#65716f]">Belum ada catatan penugasan petugas.</p>
            @endif
        </div>

        @if($report->decision && $report->decision->purchases->isNotEmpty())
            <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6">
                <h2 class="font-display font-medium text-[18px] text-[#202d32]">Pembelian terkait keputusan</h2>
                @foreach($report->decision->purchases as $purchase)
                    <div class="mt-3 pt-3 border-t border-[#dfe3de] text-[13px]">
                        <p class="font-semibold text-[#202d32]">{{ $purchase->code }} · {{ $purchase->purchase_date?->translatedFormat('d F Y') }}</p>
                        <p class="mt-1 text-[#65716f]">{{ $purchase->vendor_name }} · Nota {{ $purchase->invoice_number ?? '-' }}</p>
                        <p class="mt-1 font-medium text-[#202d32]">Total pembelian: Rp{{ number_format($purchase->total_amount, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <form method="POST" action="{{ route('reports.complete.store', $report) }}" class="lg:col-span-6 bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-4">
        @csrf
        <h2 class="font-display font-medium text-[18px] text-[#202d32]">Kondisi setelah perbaikan</h2>
        <p class="text-[12px] text-[#65716f]">
            {{ $report->asset?->code ?? $report->infrastructure?->code }} · {{ $report->asset?->name ?? $report->infrastructure?->name }}
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[12px] font-medium mb-1">Kondisi aset *</label>
                <select name="condition" required class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak ringan</option>
                    <option value="rusak_berat">Rusak berat</option>
                    <option value="tidak_dapat_digunakan">Tidak dapat digunakan</option>
                </select>
            </div>
            @if($report->facility_type === 'sarana')
                <div>
                    <label class="block text-[12px] font-medium mb-1">Status penggunaan *</label>
                    <select name="usage_status" required class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                        <option value="digunakan">Digunakan</option>
                        <option value="tersedia">Tersedia</option>
                        <option value="dalam_perbaikan">Dalam perbaikan</option>
                    </select>
                </div>
            @endif
        </div>

        <div>
            <label class="block text-[12px] font-medium mb-1">Catatan penutupan *</label>
            <textarea name="closing_notes" rows="3" required placeholder="Hasil diuji bersama PJ ruangan. Fasilitas kembali normal."
                      class="w-full p-3 rounded-[5px] border border-[#dfe3de] text-[13px]">{{ old('closing_notes') }}</textarea>
        </div>

        <label class="flex items-start gap-2.5 text-[12px] text-[#202d32] cursor-pointer">
            <input type="checkbox" name="confirmed" value="1" required class="mt-0.5 rounded border-[#dfe3de] text-[#a4462d]">
            <span>Saya sudah memeriksa hasil pekerjaan dan kondisi akhir fasilitas.</span>
        </label>

        <button type="submit" class="w-full h-[44px] rounded-[5px] bg-[#a4462d] text-white text-[13px] font-semibold hover:bg-[#8e3b24] cursor-pointer">
            Perbarui aset &amp; tutup laporan
        </button>
    </form>
</div>
@endsection
