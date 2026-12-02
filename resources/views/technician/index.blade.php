@extends('layouts.app')

@section('title', 'Pekerjaan Saya — SchoolFix')
@section('breadcrumb', 'Pekerjaan saya')

@section('content')
<div>
    <p class="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#a4462d]">
        PEKERJAAN SAYA / {{ strtoupper(auth()->user()->name) }} / {{ strtoupper(now()->translatedFormat('d F Y')) }}
    </p>
    <h1 class="mt-2 font-display font-medium text-[28px] lg:text-[32px] text-[#202d32]">Tuntaskan pekerjaan, catat hasilnya.</h1>
    <p class="mt-1 text-[13px] text-[#65716f]">
        {{ $activeAssignments->count() }} pekerjaan aktif · {{ $completedAssignments->count() }} selesai
    </p>
</div>

<div class="mt-6 flex items-center gap-2 border-b border-[#dfe3de] pb-3">
    <a href="{{ route('tasks.index', ['tab' => 'aktif']) }}"
       class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab !== 'riwayat' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
        Penugasan aktif · {{ $activeAssignments->count() }}
    </a>
    <a href="{{ route('tasks.index', ['tab' => 'riwayat']) }}"
       class="px-4 py-2 rounded-[5px] text-[12px] font-semibold {{ $tab === 'riwayat' ? 'bg-[#f2e6dd] text-[#a4462d]' : 'bg-white border border-[#dfe3de] text-[#202d32]' }}">
        Riwayat pekerjaan · {{ $completedAssignments->count() }}
    </a>
</div>

<div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-4 bg-white border border-[#dfe3de] rounded-[6px] p-4 space-y-2">
        <p class="px-2 pb-2 text-[10px] font-semibold uppercase text-[#65716f]">DAFTAR PENUGASAN</p>
        @forelse($list as $task)
            @php $active = $selectedTask && $selectedTask->id === $task->id; @endphp
            <a href="{{ route('tasks.index', ['tab' => $tab, 'task' => $task->id]) }}"
               class="block p-3.5 rounded-[5px] border {{ $active ? 'bg-[#f2e6dd] border-[#a4462d]/30' : 'bg-[#fcfcf9] border-transparent hover:bg-[#f0f2ed]' }}">
                <p class="text-[11px] font-semibold {{ $active ? 'text-[#a4462d]' : 'text-[#65716f]' }}">{{ $task->report?->code }}</p>
                <p class="mt-1 text-[13px] font-medium text-[#202d32]">{{ $task->report?->title }}</p>
                <p class="mt-1 text-[11px] text-[#65716f]">
                    {{ $task->report?->room?->name }} · {{ $task->report?->building?->name }}
                </p>
                <p class="mt-1 text-[11px] font-medium text-[#a4462d]">
                    {{ $task->statusLabel() }} · Target {{ $task->due_date?->translatedFormat('d M') ?? '-' }}
                </p>
            </a>
        @empty
            <p class="p-4 text-[12px] text-[#65716f]">Tidak ada penugasan pada daftar ini.</p>
        @endforelse
        <p class="pt-3 border-t border-[#dfe3de] px-2 text-[11px] text-[#65716f]">
            Anda hanya melihat penugasan yang diberikan kepada Anda.
        </p>
    </div>

    <div class="lg:col-span-8">
        @if($selectedTask)
            <div class="bg-white border border-[#dfe3de] rounded-[6px] p-6 space-y-5">
                <div class="border-b border-[#dfe3de] pb-4">
                    <p class="text-[11px] font-semibold text-[#65716f]">
                        {{ $selectedTask->code }} → {{ $selectedTask->decision?->code ?? '-' }} → {{ $selectedTask->report?->code }}
                    </p>
                    <h2 class="mt-1 font-display font-medium text-[22px] text-[#202d32]">
                        {{ $selectedTask->report?->asset?->name ?? $selectedTask->report?->infrastructure?->name ?? $selectedTask->report?->title }}
                    </h2>
                    <p class="mt-1 text-[12px] text-[#65716f]">
                        {{ $selectedTask->report?->building?->name }} · {{ $selectedTask->report?->room?->name }}
                    </p>
                </div>

                <div class="p-4 rounded-[5px] bg-[#e9ede5] border border-[#cad1c6]">
                    <p class="text-[10px] font-semibold uppercase text-[#65716f]">INSTRUKSI SARPRAS</p>
                    <p class="mt-1 text-[13px] text-[#202d32]">{{ $selectedTask->instruction }}</p>
                </div>

                <form method="POST" action="{{ route('tasks.update', $selectedTask) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[12px] font-medium mb-1">Status tugas *</label>
                            <select name="status" class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                                <option value="belum_dimulai" @selected($selectedTask->status === 'belum_dimulai')>Belum dimulai</option>
                                <option value="diproses" @selected($selectedTask->status === 'diproses')>Diproses</option>
                                <option value="selesai" @selected($selectedTask->status === 'selesai')>Selesai</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[12px] font-medium mb-1">Tanggal selesai</label>
                            <input name="completed_at" type="datetime-local" value="{{ now()->format('Y-m-d\TH:i') }}"
                                   class="w-full h-[42px] px-3 rounded-[5px] border border-[#dfe3de] text-[13px]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[12px] font-medium mb-1">Tindakan &amp; hasil pekerjaan *</label>
                        <textarea name="work_result" rows="3" required placeholder="Jelaskan tindakan perbaikan dan hasil pengujian..."
                                  class="w-full p-3 rounded-[5px] border border-[#dfe3de] text-[13px]">{{ old('work_result', $selectedTask->work_result) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-[12px] font-medium mb-1">Foto hasil perbaikan (opsional)</label>
                        <input name="result_photo" type="file" accept="image/*" class="w-full text-[12px]">
                    </div>

                    <p class="text-[11px] text-[#65716f]">
                        Status laporan tetap Diproses sampai hasil diperiksa oleh Admin Sarpras.
                    </p>

                    <button type="submit" class="h-[44px] px-6 rounded-[5px] bg-[#a4462d] text-white text-[13px] font-semibold hover:bg-[#8e3b24] cursor-pointer">
                        Simpan hasil pekerjaan
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
