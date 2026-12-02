<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Building;
use App\Models\CatalogItem;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\ReportDecision;
use App\Models\ReportHistory;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProcurementController extends Controller
{
    public function approvals(Request $request): View
    {
        $decisions = ReportDecision::with(['report.building', 'report.room', 'report.asset', 'report.infrastructure', 'decider', 'approver'])
            ->where('approval_mode', 'ajukan_pimpinan')
            ->orderByRaw("CASE approval_status WHEN 'menunggu_persetujuan' THEN 1 WHEN 'disetujui' THEN 2 ELSE 3 END")
            ->orderByDesc('created_at')
            ->get();

        $selectedId = (int) $request->query('decision', $decisions->first()?->id ?? 0);
        $selectedDecision = $decisions->firstWhere('id', $selectedId) ?? $decisions->first();

        return view('procurement.approvals', compact('decisions', 'selectedDecision'));
    }

    public function decide(Request $request, ReportDecision $decision): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['setujui', 'tolak'])],
            'approval_notes' => ['nullable', 'required_if:action,tolak', 'string', 'max:1000'],
        ], [
            'approval_notes.required_if' => 'Catatan wajib diisi jika usulan ditolak.',
        ]);

        $approved = $validated['action'] === 'setujui';

        $decision->update([
            'approval_status' => $approved ? 'disetujui' : 'ditolak',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'approval_notes' => $validated['approval_notes'] ?? ($approved ? 'Usulan disetujui pimpinan.' : null),
        ]);

        $report = $decision->report;
        if ($report) {
            $report->update([
                'status' => $approved ? 'menunggu_pengadaan' : 'ditolak',
            ]);

            ReportHistory::create([
                'report_id' => $report->id,
                'user_id' => $request->user()->id,
                'status' => $approved ? 'menunggu_pengadaan' : 'ditolak',
                'notes' => $approved
                    ? 'Pengadaan disetujui pimpinan.'
                    : 'Pengadaan ditolak: '.($validated['approval_notes'] ?? '-'),
                'logged_at' => now(),
            ]);
        }

        return redirect()->route('approvals.index', ['decision' => $decision->id])
            ->with('status', $approved ? "Usulan {$decision->code} disetujui." : "Usulan {$decision->code} ditolak.");
    }

    public function purchases(Request $request): View
    {
        $purchases = Purchase::with(['decision.report.building', 'decision.report.room', 'decision.report.asset', 'decision.approver', 'items', 'recorder'])
            ->orderByDesc('purchase_date')
            ->get();

        $selectedId = (int) $request->query('purchase', $purchases->first()?->id ?? 0);
        $selectedPurchase = $purchases->firstWhere('id', $selectedId) ?? $purchases->first();

        $approvedDecisions = ReportDecision::with('report')
            ->where('approval_status', 'disetujui')
            ->orderByDesc('approved_at')
            ->get();

        $monthlyTotal = $purchases->sum('total_amount');
        $newGoodsTotal = $purchases->where('purchase_type', 'barang_baru')->sum('total_amount');
        $sparepartTotal = $purchases->where('purchase_type', 'sparepart')->sum('total_amount');

        return view('procurement.purchases', compact(
            'purchases',
            'selectedPurchase',
            'approvedDecisions',
            'monthlyTotal',
            'newGoodsTotal',
            'sparepartTotal'
        ));
    }

    public function storePurchase(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'decision_id' => ['nullable', 'exists:report_decisions,id'],
            'purchase_type' => ['required', Rule::in(['barang_baru', 'sparepart'])],
            'purchase_date' => ['required', 'date'],
            'vendor_name' => ['required', 'string', 'max:160'],
            'invoice_number' => ['nullable', 'string', 'max:80'],
            'item_name' => ['required', 'string', 'max:160'],
            'qty' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'integer', 'min:0'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $receiptPath = $request->hasFile('receipt')
            ? $request->file('receipt')->store('receipts', 'public')
            : null;

        $subtotal = $validated['qty'] * $validated['unit_price'];
        $code = 'TRX-'.now()->format('ym').'-'.str_pad((string) (Purchase::count() + 17), 3, '0', STR_PAD_LEFT);

        $purchase = Purchase::create([
            'code' => $code,
            'decision_id' => $validated['decision_id'] ?? null,
            'recorded_by' => $request->user()->id,
            'purchase_type' => $validated['purchase_type'],
            'purchase_date' => $validated['purchase_date'],
            'vendor_name' => $validated['vendor_name'],
            'invoice_number' => $validated['invoice_number'] ?? null,
            'total_amount' => $subtotal,
            'receipt_path' => $receiptPath,
            'is_received' => false,
        ]);

        PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'item_name' => $validated['item_name'],
            'qty' => $validated['qty'],
            'unit_price' => $validated['unit_price'],
            'subtotal' => $subtotal,
        ]);

        return redirect()->route('purchases.index', ['purchase' => $purchase->id])
            ->with('status', "Transaksi {$purchase->code} berhasil dicatat.");
    }

    public function receiveForm(Purchase $purchase): View
    {
        $purchase->load(['decision.report.asset', 'decision.report.room', 'decision.report.building', 'items']);
        $catalogItems = CatalogItem::whereHas('category', fn ($q) => $q->where('facility_type', 'sarana'))->orderBy('name')->get();
        $buildings = Building::orderBy('code')->get();
        $rooms = Room::with('building')->orderBy('code')->get();

        return view('procurement.receive', compact('purchase', 'catalogItems', 'buildings', 'rooms'));
    }

    public function receiveStore(Request $request, Purchase $purchase): RedirectResponse
    {
        $validated = $request->validate([
            'catalog_item_id' => ['required', 'exists:catalog_items,id'],
            'code' => ['required', 'string', 'max:40', 'unique:assets,code'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'building_id' => ['required', 'exists:buildings,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'acquisition_date' => ['required', 'date'],
            'acquisition_price' => ['required', 'integer', 'min:0'],
            'condition' => ['required', Rule::in(['baik', 'rusak_ringan'])],
            'usage_status' => ['required', Rule::in(['digunakan', 'tersedia'])],
            'old_asset_id' => ['nullable', 'exists:assets,id'],
            'old_asset_condition' => ['nullable', Rule::in(['tidak_dapat_digunakan', 'rusak_berat'])],
            'old_asset_status' => ['nullable', Rule::in(['dihapuskan', 'tersedia'])],
            'replacement_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $catalog = CatalogItem::findOrFail($validated['catalog_item_id']);
        $firstItemName = $purchase->items->first()?->item_name ?? $catalog->name;

        $newAsset = Asset::create([
            'catalog_item_id' => $catalog->id,
            'building_id' => $validated['building_id'],
            'room_id' => $validated['room_id'],
            'code' => $validated['code'],
            'name' => $firstItemName,
            'serial_number' => $validated['serial_number'] ?? null,
            'acquisition_date' => $validated['acquisition_date'],
            'acquisition_source' => 'pembelian',
            'acquisition_price' => $validated['acquisition_price'],
            'condition' => $validated['condition'],
            'usage_status' => $validated['usage_status'],
            'notes' => "Diterima dari transaksi {$purchase->code}",
        ]);

        if (! empty($validated['old_asset_id'])) {
            Asset::where('id', $validated['old_asset_id'])->update([
                'condition' => $validated['old_asset_condition'] ?? 'tidak_dapat_digunakan',
                'usage_status' => $validated['old_asset_status'] ?? 'dihapuskan',
                'notes' => $validated['replacement_notes'] ?? "Digantikan oleh {$newAsset->code}",
            ]);
        }

        $purchase->update(['is_received' => true]);

        return redirect()->route('inventory.show', $newAsset)
            ->with('status', "Unit baru {$newAsset->code} dicatat ke inventaris.");
    }
}
