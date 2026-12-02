<?php

namespace App\Http\Controllers;

use App\Models\CatalogItem;
use App\Models\FacilityCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'master');
        $categoryId = $request->input('category');
        $search = $request->input('q');
        $sort = $request->input('sort', 'code_asc');

        $saranaCategories = FacilityCategory::where('facility_type', 'sarana')
            ->withCount('catalogItems')
            ->orderBy('name', 'asc')
            ->get();
        $prasaranaCategories = FacilityCategory::where('facility_type', 'prasarana')
            ->withCount('catalogItems')
            ->orderBy('name', 'asc')
            ->get();

        $itemsQuery = CatalogItem::with('category')
            ->withCount(['assets', 'infrastructures'])
            ->whereHas('category', function ($query) use ($tab): void {
                if ($tab === 'prasarana') {
                    $query->where('facility_type', 'prasarana');
                } elseif ($tab === 'master') {
                    $query->where('facility_type', 'sarana');
                }
            });

        // 1. Filter Kategori
        if ($categoryId) {
            $itemsQuery->where('facility_category_id', $categoryId);
        }

        // 2. Search dengan LIKE
        if ($search) {
            $itemsQuery->where(function ($query) use ($search): void {
                $query->where('name', 'LIKE', '%'.$search.'%')
                    ->orWhere('code', 'LIKE', '%'.$search.'%')
                    ->orWhere('specification', 'LIKE', '%'.$search.'%');
            });
        }

        // 3. Sort dengan orderBy
        if ($sort === 'name_asc') {
            $itemsQuery->orderBy('name', 'asc');
        } elseif ($sort === 'name_desc') {
            $itemsQuery->orderBy('name', 'desc');
        } elseif ($sort === 'latest') {
            $itemsQuery->orderBy('created_at', 'desc');
        } else {
            $itemsQuery->orderBy('code', 'asc');
        }

        $items = $itemsQuery->paginate(10)->withQueryString();
        $allCategories = FacilityCategory::orderBy('facility_type', 'asc')->orderBy('name', 'asc')->get();

        return view('catalog.index', compact(
            'tab',
            'categoryId',
            'search',
            'sort',
            'saranaCategories',
            'prasaranaCategories',
            'items',
            'allCategories'
        ));
    }

    public function storeItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'facility_category_id' => ['required', 'exists:facility_categories,id'],
            'code' => ['required', 'string', 'max:30', 'unique:catalog_items,code'],
            'name' => ['required', 'string', 'max:120'],
            'specification' => ['nullable', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:30'],
        ]);

        $item = CatalogItem::create($validated);
        $type = $item->category?->facility_type === 'prasarana' ? 'prasarana' : 'master';

        return redirect()->route('catalog.index', ['tab' => $type])
            ->with('status', 'Item katalog berhasil ditambahkan.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'facility_type' => ['required', Rule::in(['sarana', 'prasarana'])],
            'name' => ['required', 'string', 'max:100'],
        ]);

        FacilityCategory::create([
            'facility_type' => $validated['facility_type'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['facility_type'].'-'.$validated['name']).'-'.Str::random(4),
        ]);

        return redirect()->route('catalog.index', ['tab' => 'kategori'])
            ->with('status', 'Kategori fasilitas berhasil ditambahkan.');
    }
}
