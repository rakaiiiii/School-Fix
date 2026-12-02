@extends('layouts.app')

@section('title', 'Inventaris — SchoolFix')
@section('breadcrumb', 'Inventaris')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
            {{ $tab === 'prasarana' ? 'INVENTARIS / KOMPONEN TETAP' : 'INVENTARIS / SELURUH LOKASI' }}
        </p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">
            {{ $tab === 'prasarana' ? 'Prasarana gedung & ruangan' : 'Setiap unit, jelas keberadaannya.' }}
        </h1>
        <p class="mt-1 text-[13px] text-[#65716f]">
            {{ $saranaCount }} sarana dan {{ $prasaranaCount }} komponen prasarana tercatat di seluruh gedung.
        </p>
    </div>

    <div class="flex items-center gap-2 shrink-0">
        @if($tab === 'prasarana')
            <button type="button" onclick="document.getElementById('modal-prasarana').classList.remove('hidden')"
                    class="h-[42px] px-5 rounded-[6px] bg-[#a4462d] text-white text-[12px] font-semibold hover:bg-[#8e3b24] cursor-pointer">
                + Tambah prasarana
            </button>
        @else
            <button type="button" onclick="document.getElementById('modal-sarana').classList.remove('hidden')"
                    class="h-[42px] px-5 rounded-[6px] bg-[#a4462d] text-white text-[12px] font-semibold hover:bg-[#8e3b24] cursor-pointer">
                + Tambah inventaris
            </button>
        @endif
    </div>
</div>

{{-- Tabs --}}
<div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-b border-[#dfe3de] pb-3">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('inventory.index', ['tab' => 'sarana']) }}"
           class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab === 'sarana' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
            Sarana · {{ $saranaCount }}
        </a>
        <a href="{{ route('inventory.index', ['tab' => 'prasarana']) }}"
           class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab === 'prasarana' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
            Prasarana · {{ $prasaranaCount }}
        </a>
        <a href="{{ route('inventory.index', ['tab' => 'mutasi']) }}"
           class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab === 'mutasi' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
            Riwayat mutasi
        </a>
    </div>

    <a href="{{ route('inventory.export') }}" class="text-[12px] font-medium text-[#202d32] hover:text-[#a4462d]">
        Ekspor data ↗
    </a>
</div>

@if($tab === 'mutasi')
    <div class="mt-6 bg-white border border-[#dfe3de] rounded-[6px] overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[650px]">
            <thead>
                <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold uppercase text-[#65716f]">
                    <th class="py-3 px-4">TANGGAL</th>
                    <th class="py-3 px-4">ASET</th>
                    <th class="py-3 px-4">ASAL</th>
                    <th class="py-3 px-4">TUJUAN</th>
                    <th class="py-3 px-4">DICATAT OLEH</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#dfe3de] text-[12px]">
                @forelse($mutations as $m)
                    <tr>
                        <td class="py-3.5 px-4 text-[#65716f]">{{ $m->moved_at?->translatedFormat('d M Y, H.i') }}</td>
                        <td class="py-3.5 px-4 font-medium text-[#202d32]">
                            <a href="{{ route('inventory.show', $m->asset) }}" class="hover:text-[#a4462d]">
                                {{ $m->asset?->code }} · {{ $m->asset?->name }}
                            </a>
                        </td>
                        <td class="py-3.5 px-4 text-[#65716f]">{{ $m->fromRoom?->name ?? '—' }} · {{ $m->fromRoom?->building?->name }}</td>
                        <td class="py-3.5 px-4 text-[#202d32]">{{ $m->toRoom?->name ?? '—' }} · {{ $m->toRoom?->building?->name }}</td>
                        <td class="py-3.5 px-4 text-[#65716f]">{{ $m->recorder?->name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-[#65716f]">Belum ada riwayat mutasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $mutations->links() }}</div>
@elseif($tab === 'prasarana')
    <form method="GET" action="{{ route('inventory.index') }}" class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <input type="hidden" name="tab" value="prasarana">
        <select name="building" onchange="this.form.submit()" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
            <option value="">Gedung: Semua</option>
            @foreach($buildings as $b)
                <option value="{{ $b->id }}" @selected((int)$buildingId === $b->id)>{{ $b->name }}</option>
            @endforeach
        </select>
        <select name="scope" onchange="this.form.submit()" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
            <option value="">Cakupan: Semua</option>
            <option value="gedung" @selected($scope === 'gedung')>Gedung</option>
            <option value="ruangan" @selected($scope === 'ruangan')>Ruangan</option>
        </select>
        <select name="condition" onchange="this.form.submit()" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
            <option value="">Kondisi: Semua</option>
            <option value="baik" @selected($condition === 'baik')>Baik</option>
            <option value="rusak_ringan" @selected($condition === 'rusak_ringan')>Rusak ringan</option>
            <option value="rusak_berat" @selected($condition === 'rusak_berat')>Rusak berat</option>
        </select>
        <select name="sort" onchange="this.form.submit()" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
            <option value="code_asc" @selected(request('sort', 'code_asc') === 'code_asc')>Urut: Kode (A-Z)</option>
            <option value="name_asc" @selected(request('sort') === 'name_asc')>Urut: Nama (A-Z)</option>
            <option value="name_desc" @selected(request('sort') === 'name_desc')>Urut: Nama (Z-A)</option>
            <option value="latest" @selected(request('sort') === 'latest')>Urut: Terbaru</option>
        </select>
        <input name="q" type="text" value="{{ request('q') }}" placeholder="Cari kode atau komponen…" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
        <button type="submit" class="h-[40px] px-4 rounded-[5px] bg-white border border-[#dfe3de] text-[12px] font-semibold cursor-pointer">Filter</button>
    </form>

    <div class="mt-4 bg-white border border-[#dfe3de] rounded-[6px] overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[650px]">
            <thead>
                <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold uppercase text-[#65716f]">
                    <th class="py-3 px-4">KODE / KOMPONEN</th>
                    <th class="py-3 px-4">GEDUNG / RUANGAN</th>
                    <th class="py-3 px-4">CAKUPAN</th>
                    <th class="py-3 px-4">JUMLAH</th>
                    <th class="py-3 px-4">KONDISI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#dfe3de] text-[12px]">
                @forelse($infrastructures as $infra)
                    <tr>
                        <td class="py-3.5 px-4">
                            <p class="font-medium text-[#202d32]">{{ $infra->code }}</p>
                            <p class="text-[#65716f]">{{ $infra->name }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-[#65716f]">
                            {{ $infra->building?->name }} · {{ $infra->room?->name ?? '—' }}
                        </td>
                        <td class="py-3.5 px-4 text-[#65716f]">{{ ucfirst($infra->scope) }}</td>
                        <td class="py-3.5 px-4 text-[#202d32]">{{ $infra->quantity_label }}</td>
                        <td class="py-3.5 px-4 {{ $infra->condition === 'baik' ? 'text-[#55735d]' : 'text-[#a4462d] font-medium' }}">
                            {{ $infra->conditionLabel() }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-[#65716f]">Tidak ada komponen prasarana.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $infrastructures->links() }}</div>
    <p class="mt-3 text-[11px] text-[#65716f]">Komponen tidak selalu milik satu ruangan. Gedung wajib diisi; ruangan dapat dikosongkan untuk cakupan gedung.</p>
@else
    <form method="GET" action="{{ route('inventory.index') }}" class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <input type="hidden" name="tab" value="sarana">
        <input name="q" type="text" value="{{ request('q') }}" placeholder="Cari kode, nama, atau nomor seri…" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
        <select name="building" onchange="this.form.submit()" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
            <option value="">Gedung: Semua</option>
            @foreach($buildings as $b)
                <option value="{{ $b->id }}" @selected((int)$buildingId === $b->id)>{{ $b->name }}</option>
            @endforeach
        </select>
        <select name="room" onchange="this.form.submit()" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
            <option value="">Ruangan: Semua</option>
            @foreach($rooms as $r)
                <option value="{{ $r->id }}" @selected((int)$roomId === $r->id)>{{ $r->name }}</option>
            @endforeach
        </select>
        <select name="condition" onchange="this.form.submit()" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
            <option value="">Kondisi: Semua</option>
            <option value="baik" @selected($condition === 'baik')>Baik</option>
            <option value="rusak_ringan" @selected($condition === 'rusak_ringan')>Rusak ringan</option>
            <option value="rusak_berat" @selected($condition === 'rusak_berat')>Rusak berat</option>
        </select>
        <select name="sort" onchange="this.form.submit()" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
            <option value="code_asc" @selected(request('sort', 'code_asc') === 'code_asc')>Urut: Kode (A-Z)</option>
            <option value="name_asc" @selected(request('sort') === 'name_asc')>Urut: Nama (A-Z)</option>
            <option value="name_desc" @selected(request('sort') === 'name_desc')>Urut: Nama (Z-A)</option>
            <option value="latest" @selected(request('sort') === 'latest')>Urut: Terbaru</option>
        </select>
        <button type="submit" class="h-[40px] px-4 rounded-[5px] bg-white border border-[#dfe3de] text-[12px] font-semibold cursor-pointer">Terapkan</button>
    </form>

    <div class="mt-4 bg-white border border-[#dfe3de] rounded-[6px] overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[700px]">
            <thead>
                <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold uppercase text-[#65716f]">
                    <th class="py-3 px-4">KODE / ASET</th>
                    <th class="py-3 px-4">LOKASI</th>
                    <th class="py-3 px-4">KONDISI</th>
                    <th class="py-3 px-4">STATUS</th>
                    <th class="py-3 px-4">HARGA PEROLEHAN</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#dfe3de] text-[12px]">
                @forelse($assets as $asset)
                    <tr class="hover:bg-[#fcfcf9] cursor-pointer" onclick="window.location='{{ route('inventory.show', $asset) }}'">
                        <td class="py-3.5 px-4">
                            <p class="font-medium text-[#202d32]">{{ $asset->code }}</p>
                            <p class="text-[#65716f]">{{ $asset->name }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-[#65716f]">
                            {{ $asset->building?->name }} · {{ $asset->room?->name ?? 'Gudang' }}
                        </td>
                        <td class="py-3.5 px-4 {{ $asset->condition === 'baik' ? 'text-[#55735d]' : 'text-[#a4462d] font-medium' }}">
                            {{ $asset->conditionLabel() }}
                        </td>
                        <td class="py-3.5 px-4 text-[#65716f]">{{ $asset->usageStatusLabel() }}</td>
                        <td class="py-3.5 px-4 font-medium text-[#202d32]">
                            Rp{{ number_format($asset->acquisition_price, 0, ',', '.') }} →
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-[#65716f]">Tidak ada unit sarana ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $assets->links() }}</div>
@endif

{{-- Modal Tambah Sarana --}}
<div id="modal-sarana" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-[6px] border border-[#dfe3de] w-full max-w-[500px] p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-medium text-[18px]">Tambah unit sarana</h3>
            <button type="button" onclick="document.getElementById('modal-sarana').classList.add('hidden')" class="text-[#65716f] cursor-pointer">✕</button>
        </div>
        <form method="POST" action="{{ route('inventory.sarana.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium mb-1">Master alat *</label>
                <select name="catalog_item_id" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                    @foreach($catalogSarana as $c)
                        <option value="{{ $c->id }}">{{ $c->code }} · {{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Kode inventaris *</label>
                    <input name="code" type="text" required placeholder="INV-PRJ-025" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Nomor seri</label>
                    <input name="serial_number" type="text" placeholder="SN-2026-01" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Nama unit *</label>
                <input name="name" type="text" required placeholder="Proyektor Epson EB-X500" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Gedung *</label>
                    <select name="building_id" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        @foreach($buildings as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Ruangan</label>
                    <select name="room_id" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->building?->name }} — {{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Tanggal perolehan</label>
                    <input name="acquisition_date" type="date" value="{{ date('Y-m-d') }}" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Harga perolehan (Rp) *</label>
                    <input name="acquisition_price" type="number" min="0" value="0" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Kondisi *</label>
                    <select name="condition" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        <option value="baik">Baik</option>
                        <option value="rusak_ringan">Rusak ringan</option>
                        <option value="rusak_berat">Rusak berat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Status *</label>
                    <select name="usage_status" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        <option value="digunakan">Digunakan</option>
                        <option value="tersedia">Tersedia</option>
                    </select>
                </div>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-sarana').classList.add('hidden')" class="h-[40px] px-4 rounded-[5px] border border-[#dfe3de] text-[12px] cursor-pointer">Batal</button>
                <button type="submit" class="h-[40px] px-4 rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold cursor-pointer">Simpan sarana</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Tambah Prasarana --}}
<div id="modal-prasarana" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-[6px] border border-[#dfe3de] w-full max-w-[480px] p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-medium text-[18px]">Tambah komponen prasarana</h3>
            <button type="button" onclick="document.getElementById('modal-prasarana').classList.add('hidden')" class="text-[#65716f] cursor-pointer">✕</button>
        </div>
        <form method="POST" action="{{ route('inventory.prasarana.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium mb-1">Komponen katalog *</label>
                <select name="catalog_item_id" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                    @foreach($catalogPrasarana as $c)
                        <option value="{{ $c->id }}">{{ $c->code }} · {{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Kode komponen *</label>
                    <input name="code" type="text" required placeholder="PRS-LST-019" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Cakupan *</label>
                    <select name="scope" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        <option value="ruangan">Ruangan</option>
                        <option value="gedung">Gedung</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Nama komponen *</label>
                <input name="name" type="text" required placeholder="Stopkontak · Instalasi listrik" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Gedung *</label>
                    <select name="building_id" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        @foreach($buildings as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Ruangan (opsional)</label>
                    <select name="room_id" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        <option value="">Cakupan Gedung</option>
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->building?->name }} — {{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Jumlah / ukuran *</label>
                    <input name="quantity_label" type="text" required placeholder="6 titik" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Kondisi *</label>
                    <select name="condition" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        <option value="baik">Baik</option>
                        <option value="rusak_ringan">Rusak ringan</option>
                        <option value="rusak_berat">Rusak berat</option>
                    </select>
                </div>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-prasarana').classList.add('hidden')" class="h-[40px] px-4 rounded-[5px] border border-[#dfe3de] text-[12px] cursor-pointer">Batal</button>
                <button type="submit" class="h-[40px] px-4 rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold cursor-pointer">Simpan prasarana</button>
            </div>
        </form>
    </div>
</div>
@endsection
