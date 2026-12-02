@extends('layouts.app')

@section('title', 'Penerimaan Barang — SchoolFix')
@section('breadcrumb', 'Pembelian / Penerimaan')

@section('content')
<div>
    <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
        PENGADAAN BARU / {{ $purchase->code }}
    </p>
    <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Barang diterima, inventaris bertambah.</h1>
    <p class="mt-1 text-[13px] text-[#65716f]">
        {{ $purchase->vendor_name }} · {{ $purchase->purchase_date?->translatedFormat('d F Y') }} · {{ $purchase->items->first()?->item_name }}
    </p>
</div>

<div class="mt-5 p-4 rounded-[6px] bg-[#e9ede5] border border-[#cad1c6] flex items-center gap-4 text-[12px]">
    <span class="text-[#55735d] font-semibold">✓ Pembelian tercatat</span>
    <span class="text-[#65716f]">→</span>
    <span class="text-[#a4462d] font-semibold">● Penerimaan &amp; inventaris baru</span>
</div>

<form method="POST" action="{{ route('purchases.receive.store', $purchase) }}" class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
    @csrf

    <div class="lg:col-span-7 bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-4">
        <h2 class="font-display font-medium text-[18px] text-[#202d32]">Catat unit yang benar-benar diterima</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[12px] font-medium mb-1">Master alat *</label>
                <select name="catalog_item_id" required class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                    @foreach($catalogItems as $c)
                        <option value="{{ $c->id }}">{{ $c->code }} · {{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Kode inventaris baru *</label>
                <input name="code" type="text" required placeholder="INV-PRN-013" class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[12px] font-medium mb-1">Nomor seri</label>
                <input name="serial_number" type="text" placeholder="X8PL321026013" class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Tanggal perolehan *</label>
                <input name="acquisition_date" type="date" value="{{ date('Y-m-d') }}" required class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[12px] font-medium mb-1">Gedung *</label>
                <select name="building_id" required class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                    @foreach($buildings as $b)
                        <option value="{{ $b->id }}" @selected($purchase->decision?->report?->building_id === $b->id)>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Ruangan penempatan *</label>
                <select name="room_id" required class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                    @foreach($rooms as $r)
                        <option value="{{ $r->id }}" @selected($purchase->decision?->report?->room_id === $r->id)>
                            {{ $r->building?->name }} — {{ $r->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-[12px] font-medium mb-1">Harga perolehan *</label>
                <input name="acquisition_price" type="number" value="{{ $purchase->total_amount }}" required class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Kondisi awal *</label>
                <select name="condition" class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak ringan</option>
                </select>
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Status penggunaan *</label>
                <select name="usage_status" class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                    <option value="digunakan">Digunakan</option>
                    <option value="tersedia">Tersedia</option>
                </select>
            </div>
        </div>
    </div>

    <div class="lg:col-span-5 bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-4">
        <h2 class="font-display font-medium text-[18px] text-[#202d32]">Aset yang diganti (opsional)</h2>
        @php $oldAsset = $purchase->decision?->report?->asset; @endphp

        @if($oldAsset)
            <input type="hidden" name="old_asset_id" value="{{ $oldAsset->id }}">
            <div class="p-3.5 rounded-[5px] bg-[#fcfcf9] border border-[#dfe3de] text-[12px]">
                <p class="font-semibold text-[#202d32]">{{ $oldAsset->code }} · {{ $oldAsset->name }}</p>
                <p class="text-[#65716f]">{{ $oldAsset->room?->name }} · {{ $oldAsset->building?->name }}</p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Kondisi aset lama</label>
                    <select name="old_asset_condition" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        <option value="tidak_dapat_digunakan">Tidak dapat digunakan</option>
                        <option value="rusak_berat">Rusak berat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Status aset lama</label>
                    <select name="old_asset_status" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        <option value="dihapuskan">Dihapuskan</option>
                        <option value="tersedia">Tersedia</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Keterangan penggantian</label>
                <textarea name="replacement_notes" rows="2" class="w-full p-3 rounded-[5px] border border-[#dfe3de] text-[12px]">Unit lama tidak layak diperbaiki. Diganti berdasarkan {{ $purchase->code }}.</textarea>
            </div>
        @else
            <p class="text-[12px] text-[#65716f]">Tidak ada aset lama yang digantikan pada transaksi ini.</p>
        @endif

        <p class="text-[11px] text-[#65716f]">Catatan lama tetap tersimpan. Jangan menimpa kode inventaris aset lama.</p>

        <div class="pt-2 flex flex-col gap-2">
            <button type="submit" class="w-full h-[44px] rounded-[5px] bg-[#a4462d] text-white text-[13px] font-semibold hover:bg-[#8e3b24] cursor-pointer">
                Simpan inventaris &amp; pembaruan aset lama
            </button>
            <a href="{{ route('purchases.index') }}" class="w-full h-[40px] rounded-[5px] bg-white border border-[#dfe3de] text-[12px] font-semibold inline-flex items-center justify-center">
                Batal
            </a>
        </div>
    </div>
</form>
@endsection
