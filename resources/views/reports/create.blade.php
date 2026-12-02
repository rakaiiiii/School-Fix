@extends('layouts.app')

@section('title', 'Buat Laporan — SchoolFix')
@section('breadcrumb', 'Laporan saya / Buat laporan')

@section('content')
<div>
    <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">PELAPORAN / LAPORAN BARU</p>
    <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Apa yang perlu diperbaiki?</h1>
    <p class="mt-1 text-[13px] text-[#65716f]">Pilih lokasi dan satu aset atau komponen. Kolom bertanda * wajib diisi.</p>
</div>

<form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" class="mt-7 grid grid-cols-1 lg:grid-cols-12 gap-6">
    @csrf

    <div class="lg:col-span-7 space-y-6">
        {{-- 01 Lokasi & fasilitas --}}
        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-4">
            <p class="text-[12px] font-semibold text-[#a4462d]">01 &nbsp; Lokasi &amp; fasilitas</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[12px] font-medium mb-1">Gedung *</label>
                    <select id="building_id" name="building_id" required class="w-full h-[44px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                        @foreach($buildings as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-medium mb-1">Ruangan *</label>
                    <select id="room_id" name="room_id" required class="w-full h-[44px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}" data-building="{{ $r->building_id }}" @selected((int)$preselectedRoomId === $r->id)>
                                {{ $r->name }} · {{ $r->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-[12px] font-medium mb-2">Jenis fasilitas *</label>
                <div class="flex items-center gap-6 text-[13px]">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="facility_type" value="sarana" checked onchange="toggleFacilityType(this.value)" class="text-[#a4462d]">
                        <span>Sarana</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="facility_type" value="prasarana" onchange="toggleFacilityType(this.value)" class="text-[#a4462d]">
                        <span>Prasarana</span>
                    </label>
                </div>
            </div>

            <div id="sarana-select-wrap">
                <label class="block text-[12px] font-medium mb-1">Aset sarana *</label>
                <select name="asset_id" class="w-full h-[44px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                    <option value="">Pilih aset sarana...</option>
                    @foreach($assets as $a)
                        <option value="{{ $a->id }}">{{ $a->code }} · {{ $a->name }}</option>
                    @endforeach
                </select>
            </div>

            <div id="prasarana-select-wrap" class="hidden">
                <label class="block text-[12px] font-medium mb-1">Komponen prasarana *</label>
                <select name="infrastructure_id" class="w-full h-[44px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                    <option value="">Pilih komponen prasarana...</option>
                    @foreach($infrastructures as $inf)
                        <option value="{{ $inf->id }}">{{ $inf->code }} · {{ $inf->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- 02 Ceritakan kendalanya --}}
        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-4">
            <p class="text-[12px] font-semibold text-[#a4462d]">02 &nbsp; Ceritakan kendalanya</p>

            <div>
                <label class="block text-[12px] font-medium mb-1">Judul laporan *</label>
                <input name="title" type="text" required value="{{ old('title') }}" placeholder="Contoh: Proyektor tidak menampilkan gambar"
                       class="w-full h-[44px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
            </div>

            <div>
                <label class="block text-[12px] font-medium mb-1">Deskripsi kerusakan *</label>
                <textarea name="description" rows="4" required placeholder="Jelaskan gejala, kondisi saat ditemukan, dan dampaknya..."
                          class="w-full p-3 rounded-[5px] border border-[#dfe3de] text-[13px]">{{ old('description') }}</textarea>
            </div>

            <p class="text-[11px] text-[#65716f]">Dilaporkan pada {{ now()->translatedFormat('d F Y, H.i') }} · waktu otomatis</p>
        </div>
    </div>

    <div class="lg:col-span-5 space-y-6">
        {{-- 03 Prioritas --}}
        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-3">
            <p class="text-[12px] font-semibold text-[#a4462d]">03 &nbsp; Prioritas</p>
            @foreach([
                'rendah' => ['Rendah', 'Tidak menghambat aktivitas'],
                'sedang' => ['Sedang', 'Mengganggu sebagian aktivitas'],
                'tinggi' => ['Tinggi', 'Kegiatan belajar terhenti'],
                'darurat' => ['Darurat', 'Ada risiko keselamatan'],
            ] as $val => [$label, $desc])
                <label class="flex items-start gap-3 p-3 rounded-[5px] border border-[#dfe3de] cursor-pointer hover:bg-[#fcfcf9]">
                    <input type="radio" name="priority" value="{{ $val }}" @checked($val === 'sedang') class="mt-0.5 text-[#a4462d]">
                    <div>
                        <p class="text-[13px] font-semibold text-[#202d32]">{{ $label }}</p>
                        <p class="text-[11px] text-[#65716f]">{{ $desc }}</p>
                    </div>
                </label>
            @endforeach
        </div>

        {{-- Foto kerusakan --}}
        <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-3">
            <p class="text-[12px] font-semibold text-[#202d32]">Foto kerusakan · opsional</p>
            <p class="text-[11px] text-[#65716f]">JPG / PNG · maksimal 5 MB</p>
            <input type="file" name="photo" accept="image/*" class="w-full text-[12px] text-[#65716f]">
        </div>

        <div class="flex items-center justify-between gap-3">
            <a href="{{ route('reports.mine') }}" class="h-[44px] px-5 rounded-[5px] bg-white border border-[#dfe3de] text-[13px] font-semibold inline-flex items-center">
                Batal
            </a>
            <button type="submit" class="h-[44px] px-6 rounded-[5px] bg-[#a4462d] text-white text-[13px] font-semibold hover:bg-[#8e3b24] cursor-pointer">
                Kirim laporan →
            </button>
        </div>
        <p class="text-[11px] text-[#65716f]">Kode laporan dibuat otomatis setelah dikirim.</p>
    </div>
</form>

<script>
function toggleFacilityType(val) {
    document.getElementById('sarana-select-wrap').classList.toggle('hidden', val !== 'sarana');
    document.getElementById('prasarana-select-wrap').classList.toggle('hidden', val !== 'prasarana');
}
</script>
@endsection
