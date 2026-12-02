<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetMutation;
use App\Models\Building;
use App\Models\CatalogItem;
use App\Models\FacilityCategory;
use App\Models\Infrastructure;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'sarana');
        $search = $request->query('q');
        $buildingId = $request->query('building');
        $roomId = $request->query('room');
        $categoryId = $request->query('category');
        $condition = $request->query('condition');
        $scope = $request->query('scope');

        $saranaCount = Asset::count();
        $prasaranaCount = Infrastructure::count();

        $buildings = Building::orderBy('code')->get();
        $rooms = Room::with('building')->orderBy('code')->get();
        $categories = FacilityCategory::orderBy('name')->get();
        $catalogSarana = CatalogItem::whereHas('category', fn ($q) => $q->where('facility_type', 'sarana'))->orderBy('name')->get();
        $catalogPrasarana = CatalogItem::whereHas('category', fn ($q) => $q->where('facility_type', 'prasarana'))->orderBy('name')->get();

        $assets = Asset::with(['building', 'room', 'catalogItem.category'])
            ->when($search, fn ($q) => $q->where(fn ($sub) => $sub->where('code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('serial_number', 'like', "%{$search}%")))
            ->when($buildingId, fn ($q) => $q->where('building_id', $buildingId))
            ->when($roomId, fn ($q) => $q->where('room_id', $roomId))
            ->when($categoryId, fn ($q) => $q->whereHas('catalogItem', fn ($c) => $c->where('facility_category_id', $categoryId)))
            ->when($condition, fn ($q) => $q->where('condition', $condition))
            ->orderBy('code')
            ->paginate(8, ['*'], 'assets_page')
            ->withQueryString();

        $infrastructures = Infrastructure::with(['building', 'room', 'catalogItem.category'])
            ->when($search, fn ($q) => $q->where(fn ($sub) => $sub->where('code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")))
            ->when($buildingId, fn ($q) => $q->where('building_id', $buildingId))
            ->when($scope, fn ($q) => $q->where('scope', $scope))
            ->when($categoryId, fn ($q) => $q->whereHas('catalogItem', fn ($c) => $c->where('facility_category_id', $categoryId)))
            ->when($condition, fn ($q) => $q->where('condition', $condition))
            ->orderBy('code')
            ->paginate(8, ['*'], 'infra_page')
            ->withQueryString();

        $mutations = AssetMutation::with(['asset', 'fromRoom.building', 'toRoom.building', 'recorder'])
            ->orderByDesc('moved_at')
            ->paginate(10, ['*'], 'mutasi_page')
            ->withQueryString();

        return view('inventory.index', compact(
            'tab',
            'search',
            'buildingId',
            'roomId',
            'categoryId',
            'condition',
            'scope',
            'saranaCount',
            'prasaranaCount',
            'buildings',
            'rooms',
            'categories',
            'catalogSarana',
            'catalogPrasarana',
            'assets',
            'infrastructures',
            'mutations'
        ));
    }

    public function storeSarana(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'catalog_item_id' => ['required', 'exists:catalog_items,id'],
            'building_id' => ['required', 'exists:buildings,id'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'code' => ['required', 'string', 'max:40', 'unique:assets,code'],
            'name' => ['required', 'string', 'max:160'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'acquisition_date' => ['nullable', 'date'],
            'acquisition_price' => ['required', 'integer', 'min:0'],
            'condition' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'tidak_dapat_digunakan'])],
            'usage_status' => ['required', Rule::in(['digunakan', 'tersedia', 'dalam_perbaikan', 'dihapuskan'])],
        ]);

        Asset::create($validated + ['acquisition_source' => 'pembelian']);

        return redirect()->route('inventory.index', ['tab' => 'sarana'])
            ->with('status', 'Unit sarana berhasil ditambahkan.');
    }

    public function storePrasarana(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'catalog_item_id' => ['required', 'exists:catalog_items,id'],
            'building_id' => ['required', 'exists:buildings,id'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'code' => ['required', 'string', 'max:40', 'unique:infrastructures,code'],
            'name' => ['required', 'string', 'max:160'],
            'scope' => ['required', Rule::in(['gedung', 'ruangan'])],
            'quantity_label' => ['required', 'string', 'max:60'],
            'condition' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'tidak_dapat_digunakan'])],
        ]);

        if ($validated['scope'] === 'gedung') {
            $validated['room_id'] = null;
        }

        Infrastructure::create($validated);

        return redirect()->route('inventory.index', ['tab' => 'prasarana'])
            ->with('status', 'Komponen prasarana berhasil ditambahkan.');
    }

    public function show(Asset $asset): View
    {
        $asset->load(['catalogItem.category', 'building', 'room.rayon', 'room.pic', 'mutations.fromRoom.building', 'mutations.toRoom.building', 'mutations.recorder', 'reports']);
        $rooms = Room::with('building')->orderBy('code')->get();
        $activeReport = $asset->reports->whereNotIn('status', ['selesai', 'ditolak'])->first();

        return view('inventory.show', compact('asset', 'rooms', 'activeReport'));
    }

    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'condition' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'tidak_dapat_digunakan'])],
            'usage_status' => ['required', Rule::in(['digunakan', 'tersedia', 'dalam_perbaikan', 'dihapuskan'])],
        ]);

        $asset->update($validated);

        return back()->with('status', 'Data aset berhasil diperbarui.');
    }

    public function mutate(Request $request, Asset $asset): RedirectResponse
    {
        $validated = $request->validate([
            'to_room_id' => ['required', 'exists:rooms,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $targetRoom = Room::findOrFail($validated['to_room_id']);
        $fromRoomId = $asset->room_id;

        AssetMutation::create([
            'asset_id' => $asset->id,
            'from_room_id' => $fromRoomId,
            'to_room_id' => $targetRoom->id,
            'recorded_by' => $request->user()->id,
            'moved_at' => now(),
            'notes' => $validated['notes'] ?? 'Pemindahan lokasi aset',
        ]);

        $asset->update([
            'building_id' => $targetRoom->building_id,
            'room_id' => $targetRoom->id,
        ]);

        return back()->with('status', "Aset {$asset->code} dipindahkan ke {$targetRoom->name}.");
    }

    public function export(): Response
    {
        $assets = Asset::with(['building', 'room', 'catalogItem'])->orderBy('code')->get();
        $lines = ["Kode,Nama,Master,Gedung,Ruangan,Kondisi,Status,Harga Perolehan"];
        foreach ($assets as $asset) {
            $lines[] = sprintf(
                '"%s","%s","%s","%s","%s","%s","%s","%s"',
                $asset->code,
                str_replace('"', '""', $asset->name),
                $asset->catalogItem?->name ?? '-',
                $asset->building?->name ?? '-',
                $asset->room?->name ?? '-',
                $asset->conditionLabel(),
                $asset->usageStatusLabel(),
                $asset->acquisition_price
            );
        }

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="inventaris-schoolfix.csv"',
        ]);
    }
}
