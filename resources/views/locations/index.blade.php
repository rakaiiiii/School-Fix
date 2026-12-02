@extends('layouts.app')

@section('title', 'Lokasi & Ruangan — SchoolFix')
@section('breadcrumb', 'Lokasi & ruangan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">MASTER DATA / LOKASI</p>
        <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Gedung &amp; ruangan</h1>
        <p class="mt-1 text-[13px] text-[#65716f]">Kelola hubungan lokasi, penanggung jawab, dan rayon.</p>
    </div>

    <button type="button" onclick="document.getElementById('modal-gedung').classList.remove('hidden')"
            class="h-[42px] px-5 rounded-[6px] bg-[#a4462d] text-white text-[12px] font-semibold hover:bg-[#8e3b24] cursor-pointer shrink-0">
        + Tambah gedung
    </button>
</div>

{{-- Tabs --}}
<div class="mt-6 flex items-center gap-2 border-b border-[#dfe3de] pb-3">
    <a href="{{ route('locations.index', ['tab' => 'gedung']) }}"
       class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab !== 'rayon' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
        Gedung &amp; ruangan
    </a>
    <a href="{{ route('locations.index', ['tab' => 'rayon']) }}"
       class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab === 'rayon' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
        Rayon
    </a>
</div>

@if($tab === 'rayon')
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white border border-[#dfe3de] rounded-[6px] overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold uppercase text-[#65716f]">
                        <th class="py-3 px-4">KODE / RAYON</th>
                        <th class="py-3 px-4">KETERANGAN</th>
                        <th class="py-3 px-4">RUANGAN TERHUBUNG</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#dfe3de] text-[12px]">
                    @foreach($rayons as $rayon)
                        <tr>
                            <td class="py-3.5 px-4 font-medium text-[#202d32]">
                                <span class="text-[#65716f] mr-1">{{ $rayon->code }}</span> · {{ $rayon->name }}
                            </td>
                            <td class="py-3.5 px-4 text-[#65716f]">{{ $rayon->description ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-[#202d32] font-medium">{{ $rayon->rooms_count }} ruangan</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="lg:col-span-4 bg-white border border-[#dfe3de] rounded-[6px] p-5">
            <h2 class="font-display font-medium text-[18px] text-[#202d32]">Tambah rayon</h2>
            <form method="POST" action="{{ route('locations.rayons.store') }}" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label class="block text-[12px] font-medium text-[#202d32] mb-1">Kode rayon</label>
                    <input name="code" type="text" required placeholder="RYN-BRU" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-[#202d32] mb-1">Nama rayon</label>
                    <input name="name" type="text" required placeholder="Rayon Baru" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium text-[#202d32] mb-1">Keterangan</label>
                    <textarea name="description" rows="2" class="w-full p-3 rounded-[5px] border border-[#dfe3de] text-[12px]"></textarea>
                </div>
                <button type="submit" class="w-full h-[40px] rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold cursor-pointer">
                    Simpan rayon
                </button>
            </form>
        </div>
    </div>
@else
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Building List --}}
        <div class="lg:col-span-4 bg-white border border-[#dfe3de] rounded-[6px] p-4">
            <p class="px-2 pb-3 text-[10px] font-semibold tracking-[0.06em] uppercase text-[#65716f]">GEDUNG SEKOLAH</p>
            <div class="space-y-1.5">
                @foreach($buildings as $b)
                    @php $active = $selectedBuilding && $selectedBuilding->id === $b->id; @endphp
                    <a href="{{ route('locations.index', ['building' => $b->id]) }}"
                       class="block p-3.5 rounded-[5px] border transition-colors {{ $active ? 'bg-[#f2e6dd] border-[#a4462d]/30' : 'bg-[#fcfcf9] border-transparent hover:bg-[#f0f2ed]' }}">
                        <div class="flex items-center justify-between">
                            <span class="text-[13px] font-semibold {{ $active ? 'text-[#a4462d]' : 'text-[#202d32]' }}">{{ $b->name }}</span>
                            <span class="text-[12px] {{ $active ? 'text-[#a4462d]' : 'text-[#65716f]' }}">{{ $active ? '⌄' : '›' }}</span>
                        </div>
                        <p class="mt-1 text-[11px] text-[#65716f]">{{ $b->rooms_count }} ruangan · {{ $b->floors_count }} lantai</p>
                    </a>
                @endforeach
            </div>
            <p class="mt-4 pt-3 border-t border-[#dfe3de] text-[11px] text-[#65716f] px-2">
                {{ $buildings->count() }} gedung · {{ $buildings->sum('rooms_count') }} ruangan
            </p>
        </div>

        {{-- Right Selected Building & Rooms Table --}}
        <div class="lg:col-span-8 space-y-4">
            @if($selectedBuilding)
                <div class="bg-white border border-[#dfe3de] rounded-[6px] p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <h2 class="font-display font-medium text-[22px] text-[#202d32]">{{ $selectedBuilding->name }}</h2>
                            <span class="px-2 py-0.5 rounded-[4px] border border-[#cad1c6] text-[11px] font-medium bg-[#e9ede5] text-[#55735d]">
                                {{ $selectedBuilding->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="mt-1 text-[12px] text-[#65716f]">
                            {{ $selectedBuilding->code }} · {{ $selectedBuilding->area ?? 'Area sekolah' }} · {{ $selectedBuilding->floors_count }} lantai
                        </p>
                    </div>

                    <button type="button" onclick="document.getElementById('modal-ruangan').classList.remove('hidden')"
                            class="h-[40px] px-4 rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold hover:bg-[#8e3b24] cursor-pointer">
                        + Tambah ruangan
                    </button>
                </div>

                <div class="bg-white border border-[#dfe3de] rounded-[6px] overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[600px]">
                        <thead>
                            <tr class="bg-[#f0f2ed] border-b border-[#dfe3de] text-[10px] font-semibold uppercase text-[#65716f]">
                                <th class="py-3 px-4">KODE / RUANGAN</th>
                                <th class="py-3 px-4">LANTAI</th>
                                <th class="py-3 px-4">PJ / RAYON</th>
                                <th class="py-3 px-4">SARANA</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#dfe3de] text-[12px]">
                            @forelse($rooms as $room)
                                <tr class="hover:bg-[#fcfcf9]">
                                    <td class="py-3.5 px-4 font-medium text-[#202d32]">
                                        <span class="text-[#65716f] block text-[11px]">{{ $room->code }}</span>
                                        {{ $room->name }}
                                    </td>
                                    <td class="py-3.5 px-4 text-[#65716f]">{{ $room->floor }}</td>
                                    <td class="py-3.5 px-4">
                                        <p class="text-[#202d32]">{{ $room->pic?->name ?? 'Belum ditetapkan' }}</p>
                                        <p class="text-[11px] text-[#65716f]">{{ $room->rayon?->name ?? '—' }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 text-[#202d32] font-medium">
                                        <a href="{{ route('inventory.index', ['room' => $room->id]) }}" class="hover:text-[#a4462d]">
                                            {{ $room->assets_count }} unit →
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-8 text-center text-[#65716f]">Belum ada ruangan di gedung ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($rooms->hasPages())
                    <div class="pt-2">{{ $rooms->links() }}</div>
                @endif

                <p class="text-[11px] text-[#65716f]">
                    Setiap ruangan terhubung ke satu gedung. PJ individu atau rayon bersifat opsional.
                </p>
            @endif
        </div>
    </div>
@endif

{{-- Modal Tambah Gedung --}}
<div id="modal-gedung" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-[6px] border border-[#dfe3de] w-full max-w-[440px] p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-medium text-[18px] text-[#202d32]">Tambah gedung</h3>
            <button type="button" onclick="document.getElementById('modal-gedung').classList.add('hidden')" class="text-[#65716f] cursor-pointer">✕</button>
        </div>
        <form method="POST" action="{{ route('locations.buildings.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-[12px] font-medium mb-1">Kode gedung *</label>
                <input name="code" type="text" required placeholder="GD-E" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Nama gedung *</label>
                <input name="name" type="text" required placeholder="Gedung E" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Area</label>
                    <input name="area" type="text" placeholder="Area timur" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Jumlah lantai *</label>
                    <input name="floors_count" type="number" value="2" min="1" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-gedung').classList.add('hidden')" class="h-[40px] px-4 rounded-[5px] border border-[#dfe3de] text-[12px] cursor-pointer">Batal</button>
                <button type="submit" class="h-[40px] px-4 rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold cursor-pointer">Simpan gedung</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Tambah Ruangan --}}
@if($selectedBuilding)
<div id="modal-ruangan" class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4">
    <div class="bg-white rounded-[6px] border border-[#dfe3de] w-full max-w-[460px] p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-medium text-[18px] text-[#202d32]">Tambah ruangan di {{ $selectedBuilding->name }}</h3>
            <button type="button" onclick="document.getElementById('modal-ruangan').classList.add('hidden')" class="text-[#65716f] cursor-pointer">✕</button>
        </div>
        <form method="POST" action="{{ route('locations.rooms.store') }}" class="space-y-3.5">
            @csrf
            <input type="hidden" name="building_id" value="{{ $selectedBuilding->id }}">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Kode ruangan *</label>
                    <input name="code" type="text" required placeholder="A-KLS-03" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Lantai *</label>
                    <input name="floor" type="number" value="1" min="1" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-medium mb-1">Nama ruangan *</label>
                <input name="name" type="text" required placeholder="Kelas X-3" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Penanggung jawab</label>
                    <select name="pic_user_id" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        <option value="">Belum ditetapkan</option>
                        @foreach($picCandidates as $pic)
                            <option value="{{ $pic->id }}">{{ $pic->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Rayon</label>
                    <select name="rayon_id" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                        <option value="">—</option>
                        @foreach($rayons as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Fungsi</label>
                    <input name="function_type" type="text" placeholder="Ruang kelas" class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Kapasitas *</label>
                    <input name="capacity" type="number" value="36" min="1" required class="w-full h-[40px] px-3 rounded-[5px] border border-[#dfe3de] text-[12px]">
                </div>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-ruangan').classList.add('hidden')" class="h-[40px] px-4 rounded-[5px] border border-[#dfe3de] text-[12px] cursor-pointer">Batal</button>
                <button type="submit" class="h-[40px] px-4 rounded-[5px] bg-[#a4462d] text-white text-[12px] font-semibold cursor-pointer">Simpan ruangan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
