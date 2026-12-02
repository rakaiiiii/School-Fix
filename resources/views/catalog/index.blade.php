@extends('layouts.app')

@section('title', 'Katalog Sarpras — SchoolFix')
@section('breadcrumb', 'Katalog sarpras')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">MASTER DATA / TAKSONOMI SARPRAS</p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Katalog sarana &amp; prasarana</h1>
        <p class="mt-1 text-[13px] text-[#65716f]">Katalog mendefinisikan jenis barang. Setiap unit fisik dicatat di Inventaris.</p>
    </div>

    <button type="button" onclick="document.getElementById('modal-katalog').classList.remove('hidden')"
            class="h-[42px] px-5 rounded-[6px] bg-[#a4462d] text-white text-[12px] font-semibold hover:bg-[#8e3b24] cursor-pointer shrink-0">
        + Tambah master alat
    </button>
</div>

<div class="mt-6 flex flex-wrap items-center gap-2 border-b border-[#dfe3de] pb-3">
    <a href="{{ route('catalog.index', ['tab' => 'master']) }}"
       class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab === 'master' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
        Master alat
    </a>
    <a href="{{ route('catalog.index', ['tab' => 'prasarana']) }}"
       class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab === 'prasarana' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
        Komponen prasarana
    </a>
    <a href="{{ route('catalog.index', ['tab' => 'kategori']) }}"
       class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab === 'kategori' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
        Jenis &amp; kategori
    </a>
</div>

@if($tab === 'kategori')
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white border border-[#dfe3de] rounded-[6px] overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold uppercase text-[#65716f]">
                        <th class="py-3 px-4">JENIS FASILITAS</th>
                        <th class="py-3 px-4">NAMA KATEGORI</th>
                        <th class="py-3 px-4">MASTER ITEM</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#dfe3de] text-[12px]">
                    @foreach($allCategories as $cat)
                        <tr>
                            <td class="py-3.5 px-4 uppercase text-[11px] font-semibold {{ $cat->facility_type === 'sarana' ? 'text-[#a4462d]' : 'text-[#55735d]' }}">{{ $cat->facility_type }}</td>
                            <td class="py-3.5 px-4 font-medium text-[#202d32]">{{ $cat->name }}</td>
                            <td class="py-3.5 px-4 text-[#65716f]">{{ $cat->catalogItems()->count() }} item</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="lg:col-span-4 bg-white border border-[#dfe3de] rounded-[6px] p-5">
            <h2 class="font-display font-medium text-[18px] text-[#202d32]">Tambah kategori</h2>
            <form method="POST" action="{{ route('catalog.categories.store') }}" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label class="block text-[12px] font-medium mb-1">Jenis fasilitas</label>
                    <select name="facility_type" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        <option value="sarana">Sarana</option>
                        <option value="prasarana">Prasarana</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Nama kategori</label>
                    <input name="name" type="text" required placeholder="Contoh: Audio Visual" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <button type="submit" class="w-full h-[40px] rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold cursor-pointer">
                    Simpan kategori
                </button>
            </form>
        </div>
    </div>
@else
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Category Tree --}}
        <div class="lg:col-span-4 bg-white border border-[#dfe3de] rounded-[6px] p-4 space-y-3">
            <p class="px-2 text-[10px] font-semibold tracking-[0.06em] uppercase text-[#65716f]">JENIS &amp; KATEGORI</p>
            <div>
                <a href="{{ route('catalog.index', ['tab' => 'master']) }}"
                   class="block px-3 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab === 'master' && !$categoryId ? 'bg-[#f2e6dd] text-[#a4462d]' : 'text-[#202d32]' }}">
                    ⌄ Sarana
                </a>
                <div class="pl-4 mt-1 space-y-1">
                    @foreach($saranaCategories as $cat)
                        <a href="{{ route('catalog.index', ['tab' => 'master', 'category' => $cat->id]) }}"
                           class="flex items-center justify-between px-3 py-1.5 rounded-[5px] text-[12px] {{ (int)$categoryId === $cat->id ? 'bg-[#f2e6dd] text-[#a4462d] font-medium' : 'text-[#65716f] hover:bg-[#f0f2ed]' }}">
                            <span>{{ $cat->name }}</span>
                            <span>{{ $cat->catalog_items_count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="pt-2 border-t border-[#dfe3de]">
                <a href="{{ route('catalog.index', ['tab' => 'prasarana']) }}"
                   class="block px-3 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab === 'prasarana' && !$categoryId ? 'bg-[#f2e6dd] text-[#a4462d]' : 'text-[#202d32]' }}">
                    ⌄ Prasarana
                </a>
                <div class="pl-4 mt-1 space-y-1">
                    @foreach($prasaranaCategories as $cat)
                        <a href="{{ route('catalog.index', ['tab' => 'prasarana', 'category' => $cat->id]) }}"
                           class="flex items-center justify-between px-3 py-1.5 rounded-[5px] text-[12px] {{ (int)$categoryId === $cat->id ? 'bg-[#f2e6dd] text-[#a4462d] font-medium' : 'text-[#65716f] hover:bg-[#f0f2ed]' }}">
                            <span>{{ $cat->name }}</span>
                            <span>{{ $cat->catalog_items_count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Items Table --}}
        <div class="lg:col-span-8 space-y-4">
            <form method="GET" action="{{ route('catalog.index') }}" class="flex flex-wrap gap-3">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input name="q" type="text" value="{{ request('q') }}" placeholder="Cari nama atau kode alat…"
                       class="flex-1 min-w-[200px] h-[40px] px-3.5 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
                <select name="sort" onchange="this.form.submit()" class="h-[40px] px-3 rounded-[5px] bg-white border border-[#dfe3de] text-[12px]">
                    <option value="code_asc" @selected(request('sort', 'code_asc') === 'code_asc')>Urut: Kode (A-Z)</option>
                    <option value="name_asc" @selected(request('sort') === 'name_asc')>Urut: Nama (A-Z)</option>
                    <option value="name_desc" @selected(request('sort') === 'name_desc')>Urut: Nama (Z-A)</option>
                    <option value="latest" @selected(request('sort') === 'latest')>Urut: Terbaru</option>
                </select>
                <button type="submit" class="h-[40px] px-4 rounded-[5px] bg-white border border-[#dfe3de] text-[12px] font-semibold cursor-pointer">
                    Cari
                </button>
            </form>

            <div class="bg-white border border-[#dfe3de] rounded-[6px] overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[550px]">
                    <thead>
                        <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold uppercase text-[#65716f]">
                            <th class="py-3 px-4">KODE / MASTER</th>
                            <th class="py-3 px-4">KATEGORI</th>
                            <th class="py-3 px-4">SATUAN</th>
                            <th class="py-3 px-4">UNIT TERCATAT</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#dfe3de] text-[12px]">
                        @forelse($items as $item)
                            <tr>
                                <td class="py-3.5 px-4">
                                    <p class="font-medium text-[#202d32]">{{ $item->code }} · {{ $item->name }}</p>
                                    <p class="text-[11px] text-[#65716f]">{{ $item->specification }}</p>
                                </td>
                                <td class="py-3.5 px-4 text-[#65716f]">{{ $item->category?->name }}</td>
                                <td class="py-3.5 px-4 text-[#65716f]">{{ $item->unit }}</td>
                                <td class="py-3.5 px-4 font-medium text-[#202d32]">
                                    {{ $tab === 'prasarana' ? $item->infrastructures_count : $item->assets_count }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-[#65716f]">Tidak ada item katalog ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>{{ $items->links() }}</div>
        </div>
    </div>
@endif

{{-- Modal Tambah Master Alat --}}
<div id="modal-katalog" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-[6px] border border-[#dfe3de] w-full max-w-[460px] p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-medium text-[18px] text-[#202d32]">Tambah master alat / komponen</h3>
            <button type="button" onclick="document.getElementById('modal-katalog').classList.add('hidden')" class="text-[#65716f] cursor-pointer">✕</button>
        </div>
        <form method="POST" action="{{ route('catalog.items.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium mb-1">Kategori *</label>
                <select name="facility_category_id" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                    @foreach($allCategories as $cat)
                        <option value="{{ $cat->id }}">{{ ucfirst($cat->facility_type) }} — {{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Kode master *</label>
                    <input name="code" type="text" required placeholder="ALT-AC" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Satuan *</label>
                    <input name="unit" type="text" required value="unit" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Nama item *</label>
                <input name="name" type="text" required placeholder="AC Split" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Spesifikasi</label>
                <input name="specification" type="text" placeholder="1 PK · Inverter" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-katalog').classList.add('hidden')" class="h-[40px] px-4 rounded-[5px] border border-[#dfe3de] text-[12px] cursor-pointer">Batal</button>
                <button type="submit" class="h-[40px] px-4 rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold cursor-pointer">Simpan master</button>
            </div>
        </form>
    </div>
</div>
@endsection
