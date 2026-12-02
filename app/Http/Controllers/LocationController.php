<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Rayon;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'gedung');
        $buildings = Building::withCount('rooms')->orderBy('code')->get();
        $selectedBuildingId = (int) $request->query('building', $buildings->first()?->id ?? 0);
        $selectedBuilding = $buildings->firstWhere('id', $selectedBuildingId) ?? $buildings->first();

        $rooms = $selectedBuilding
            ? Room::with(['rayon', 'pic'])
                ->withCount('assets')
                ->where('building_id', $selectedBuilding->id)
                ->orderBy('code')
                ->paginate(6)
                ->withQueryString()
            : collect();

        $rayons = Rayon::withCount('rooms')->orderBy('code')->get();
        $picCandidates = User::whereIn('role', ['guru', 'admin_sarpras', 'petugas'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('locations.index', compact(
            'tab',
            'buildings',
            'selectedBuilding',
            'rooms',
            'rayons',
            'picCandidates'
        ));
    }

    public function storeBuilding(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:buildings,code'],
            'name' => ['required', 'string', 'max:120'],
            'area' => ['nullable', 'string', 'max:120'],
            'floors_count' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $building = Building::create($validated + ['is_active' => true]);

        return redirect()->route('locations.index', ['building' => $building->id])
            ->with('status', 'Gedung berhasil ditambahkan.');
    }

    public function updateBuilding(Request $request, Building $building): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'area' => ['nullable', 'string', 'max:120'],
            'floors_count' => ['required', 'integer', 'min:1', 'max:20'],
            'is_active' => ['boolean'],
        ]);

        $building->update([
            'name' => $validated['name'],
            'area' => $validated['area'] ?? null,
            'floors_count' => $validated['floors_count'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('status', 'Data gedung diperbarui.');
    }

    public function storeRoom(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'rayon_id' => ['nullable', 'exists:rayons,id'],
            'pic_user_id' => ['nullable', 'exists:users,id'],
            'code' => ['required', 'string', 'max:30', 'unique:rooms,code'],
            'name' => ['required', 'string', 'max:120'],
            'floor' => ['required', 'integer', 'min:1', 'max:20'],
            'function_type' => ['nullable', 'string', 'max:120'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        Room::create($validated + ['is_active' => true]);

        return redirect()->route('locations.index', ['building' => $validated['building_id']])
            ->with('status', 'Ruangan berhasil ditambahkan.');
    }

    public function updateRoom(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'floor' => ['required', 'integer', 'min:1', 'max:20'],
            'rayon_id' => ['nullable', 'exists:rayons,id'],
            'pic_user_id' => ['nullable', 'exists:users,id'],
            'function_type' => ['nullable', 'string', 'max:120'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $room->update($validated);

        return back()->with('status', 'Data ruangan diperbarui.');
    }

    public function storeRayon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:rayons,code'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Rayon::create($validated);

        return redirect()->route('locations.index', ['tab' => 'rayon'])
            ->with('status', 'Rayon berhasil ditambahkan.');
    }

    public function myRooms(Request $request): View
    {
        $user = $request->user();
        $rooms = Room::with(['building', 'rayon', 'pic'])
            ->withCount(['assets', 'infrastructures', 'reports' => fn ($q) => $q->whereNotIn('status', ['selesai', 'ditolak'])])
            ->where('pic_user_id', $user->id)
            ->orderBy('code')
            ->get();

        $selectedRoomId = (int) $request->query('room', $rooms->first()?->id ?? 0);
        $selectedRoom = $rooms->firstWhere('id', $selectedRoomId) ?? $rooms->first();

        $assets = $selectedRoom
            ? $selectedRoom->assets()->with('catalogItem.category')->orderBy('code')->get()
            : collect();

        return view('locations.my-rooms', compact('rooms', 'selectedRoom', 'assets'));
    }
}
