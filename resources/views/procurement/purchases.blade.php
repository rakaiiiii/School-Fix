@extends('layouts.app')

@section('title', 'Transaksi Pembelian — SchoolFix')
@section('breadcrumb', 'Pembelian')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
            PEMBELIAN / {{ strtoupper(now()->translatedFormat('F Y')) }}
        </p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Pembelian barang &amp; sparepart</h1>
        <p class="mt-1 text-[13px] text-[#65716f]">Setiap pembelian terhubung ke keputusan penanganan yang disetujui pimpinan.</p>
    </div>

    @if(auth()->user()->role !== 'pimpinan')
        <button type="button" onclick="document.getElementById('modal-pembelian').classList.remove('hidden')"
                class="h-[42px] px-5 rounded-[6px] bg-[#a4462d] text-white text-[12px] font-semibold hover:bg-[#8e3b24] cursor-pointer shrink-0">
            + Catat pembelian
        </button>
    @endif
</div>

<div class="mt-6 p-5 rounded-[6px] bg-white border border-[#dfe3de] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <p class="text-[10px] font-semibold uppercase text-[#65716f]">TOTAL PEMBELIAN TERCATAT</p>
        <p class="mt-1 font-display font-medium text-[28px] text-[#202d32]">Rp{{ number_format($monthlyTotal, 0, ',', '.') }}</p>
    </div>
    <div class="text-[12px] text-[#65716f] flex flex-wrap gap-4">
        <span>{{ $purchases->count() }} transaksi</span>
        <span>/</span>
        <span>Barang baru: <strong class="text-[#202d32]">Rp{{ number_format($newGoodsTotal, 0, ',', '.') }}</strong></span>
        <span>/</span>
        <span>Sparepart: <strong class="text-[#202d32]">Rp{{ number_format($sparepartTotal, 0, ',', '.') }}</strong></span>
    </div>
</div>

<div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-5 bg-white border border-[#dfe3de] rounded-[6px] overflow-hidden">
        <div class="p-4 border-b border-[#dfe3de] bg-[#f0f2ed] text-[10px] font-semibold uppercase text-[#65716f]">
            DAFTAR TRANSAKSI
        </div>
        <div class="divide-y divide-[#dfe3de]">
            @forelse($purchases as $p)
                @php $active = $selectedPurchase && $selectedPurchase->id === $p->id; @endphp
                <a href="{{ route('purchases.index', ['purchase' => $p->id]) }}"
                   class="block p-4 hover:bg-[#fcfcf9] {{ $active ? 'bg-[#f2e6dd]/60' : '' }}">
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] font-semibold text-[#202d32]">{{ $p->code }}</span>
                        <span class="text-[12px] font-semibold text-[#a4462d]">Rp{{ number_format($p->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <p class="mt-1 text-[12px] text-[#65716f]">{{ $p->vendor_name }} · {{ $p->purchase_date?->translatedFormat('d M Y') }}</p>
                </a>
            @empty
                <p class="p-6 text-[12px] text-[#65716f] text-center">Belum ada transaksi pembelian.</p>
            @endforelse
        </div>
    </div>

    <div class="lg:col-span-7">
        @if($selectedPurchase)
            <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-5">
                <div class="flex items-center justify-between border-b border-[#dfe3de] pb-4">
                    <div>
                        <h2 class="font-display font-medium text-[20px] text-[#202d32]">{{ $selectedPurchase->code }} · Detail pembelian</h2>
                        <p class="text-[12px] text-[#65716f]">
                            {{ $selectedPurchase->vendor_name }} · Nota {{ $selectedPurchase->invoice_number ?? '-' }} · {{ $selectedPurchase->purchase_date?->translatedFormat('d F Y') }}
                        </p>
                    </div>
                    @if($selectedPurchase->purchase_type === 'barang_baru' && !$selectedPurchase->is_received && auth()->user()->role !== 'pimpinan')
                        <a href="{{ route('purchases.receive', $selectedPurchase) }}"
                           class="h-[38px] px-4 rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold inline-flex items-center">
                            Terima &amp; catat inventaris →
                        </a>
                    @endif
                </div>

                <table class="w-full text-left border-collapse text-[12px]">
                    <thead>
                        <tr class="bg-[#f0f2ed] text-[10px] font-semibold uppercase text-[#65716f]">
                            <th class="py-2.5 px-3">NAMA ITEM</th>
                            <th class="py-2.5 px-3">QTY</th>
                            <th class="py-2.5 px-3">HARGA SATUAN</th>
                            <th class="py-2.5 px-3">SUBTOTAL</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#dfe3de]">
                        @foreach($selectedPurchase->items as $item)
                            <tr>
                                <td class="py-3 px-3 font-medium text-[#202d32]">{{ $item->item_name }}</td>
                                <td class="py-3 px-3 text-[#65716f]">{{ $item->qty }}</td>
                                <td class="py-3 px-3 text-[#65716f]">Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="py-3 px-3 font-medium text-[#202d32]">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($selectedPurchase->decision)
                    <div class="p-4 rounded-[5px] bg-[#e9ede5] text-[12px]">
                        <p class="text-[10px] font-semibold uppercase text-[#65716f]">TERHUBUNG KE</p>
                        <p class="mt-1 font-medium text-[#202d32]">
                            {{ $selectedPurchase->decision->report?->code }} · {{ $selectedPurchase->decision->report?->asset?->code ?? '' }} · {{ $selectedPurchase->decision->report?->room?->name }}
                        </p>
                        <p class="mt-0.5 text-[#65716f]">
                            Disetujui {{ $selectedPurchase->decision->approver?->name ?? 'Pimpinan' }}
                        </p>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>

{{-- Modal Catat Pembelian --}}
<div id="modal-pembelian" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-[6px] border border-[#dfe3de] w-full max-w-[500px] p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-medium text-[18px]">Catat transaksi pembelian</h3>
            <button type="button" onclick="document.getElementById('modal-pembelian').classList.add('hidden')" class="text-[#65716f] cursor-pointer">✕</button>
        </div>
        <form method="POST" action="{{ route('purchases.store') }}" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium mb-1">Keputusan terkait (opsional)</label>
                <select name="decision_id" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                    <option value="">Pembelian umum</option>
                    @foreach($approvedDecisions as $dec)
                        <option value="{{ $dec->id }}">{{ $dec->code }} · {{ $dec->planned_item_name ?? $dec->report?->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Jenis pembelian *</label>
                    <select name="purchase_type" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        <option value="sparepart">Pembelian sparepart</option>
                        <option value="barang_baru">Pengadaan barang baru</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Tanggal pembelian *</label>
                    <input name="purchase_date" type="date" value="{{ date('Y-m-d') }}" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Nama toko / penyedia *</label>
                    <input name="vendor_name" type="text" required placeholder="Toko Sinar Elektronik" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Nomor nota</label>
                    <input name="invoice_number" type="text" placeholder="SE-001" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Nama barang / sparepart *</label>
                <input name="item_name" type="text" required placeholder="Printer Epson L3210" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Qty *</label>
                    <input name="qty" type="number" min="1" value="1" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Harga satuan (Rp) *</label>
                    <input name="unit_price" type="number" min="0" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Bukti nota (JPG/PNG/PDF)</label>
                <input name="receipt" type="file" class="w-full text-[12px]">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-pembelian').classList.add('hidden')" class="h-[40px] px-4 rounded-[5px] border border-[#dfe3de] text-[12px] cursor-pointer">Batal</button>
                <button type="submit" class="h-[40px] px-4 rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold cursor-pointer">Simpan pembelian</button>
            </div>
        </form>
    </div>
</div>
@endsection
