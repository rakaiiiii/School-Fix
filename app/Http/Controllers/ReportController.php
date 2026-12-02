<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Building;
use App\Models\Infrastructure;
use App\Models\Report;
use App\Models\ReportDecision;
use App\Models\ReportHistory;
use App\Models\Room;
use App\Models\User;
use App\Models\WorkAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function myReports(Request $request): View
    {
        $user = $request->user();
        $filter = $request->query('filter', 'semua');

        $baseQuery = Report::with(['building', 'room', 'asset', 'infrastructure', 'assignments.technician', 'histories'])
            ->where('reporter_id', $user->id)
            ->orderByDesc('reported_at');

        $allReports = (clone $baseQuery)->get();
        $activeCount = $allReports->whereNotIn('status', ['selesai', 'ditolak'])->count();
        $doneCount = $allReports->where('status', 'selesai')->count();
        $rejectedCount = $allReports->where('status', 'ditolak')->count();
        $waitingCount = $allReports->where('status', 'menunggu')->count();
        $processingCount = $allReports->whereIn('status', ['diproses', 'diverifikasi', 'menunggu_tindakan', 'menunggu_pengadaan'])->count();

        $reports = match ($filter) {
            'aktif' => $allReports->whereNotIn('status', ['selesai', 'ditolak']),
            'selesai' => $allReports->where('status', 'selesai'),
            default => $allReports,
        };

        $latestActive = $allReports->whereNotIn('status', ['selesai', 'ditolak'])->first();

        return view('reports.mine', compact(
            'filter',
            'allReports',
            'reports',
            'activeCount',
            'doneCount',
            'rejectedCount',
            'waitingCount',
            'processingCount',
            'latestActive'
        ));
    }

    public function create(Request $request): View
    {
        $buildings = Building::where('is_active', true)->orderBy('code')->get();
        $rooms = Room::with('building')->where('is_active', true)->orderBy('code')->get();
        $assets = Asset::orderBy('code')->get();
        $infrastructures = Infrastructure::orderBy('code')->get();
        $preselectedRoomId = $request->query('room');

        return view('reports.create', compact('buildings', 'rooms', 'assets', 'infrastructures', 'preselectedRoomId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'facility_type' => ['required', Rule::in(['sarana', 'prasarana'])],
            'asset_id' => ['nullable', 'required_if:facility_type,sarana', 'exists:assets,id'],
            'infrastructure_id' => ['nullable', 'required_if:facility_type,prasarana', 'exists:infrastructures,id'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:2000'],
            'priority' => ['required', Rule::in(['rendah', 'sedang', 'tinggi', 'darurat'])],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        $nextNumber = Report::count() + 1;
        $code = 'SF-'.now()->format('ym').'-'.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        $report = Report::create([
            'code' => $code,
            'reporter_id' => $request->user()->id,
            'building_id' => $validated['building_id'],
            'room_id' => $validated['room_id'],
            'facility_type' => $validated['facility_type'],
            'asset_id' => $validated['facility_type'] === 'sarana' ? $validated['asset_id'] : null,
            'infrastructure_id' => $validated['facility_type'] === 'prasarana' ? $validated['infrastructure_id'] : null,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'menunggu',
            'photo_path' => $photoPath,
            'reported_at' => now(),
        ]);

        ReportHistory::create([
            'report_id' => $report->id,
            'user_id' => $request->user()->id,
            'status' => 'menunggu',
            'notes' => "Laporan diterima dengan kode {$report->code}.",
            'logged_at' => now(),
        ]);

        return redirect()->route('reports.track', $report)
            ->with('status', "Laporan {$report->code} berhasil dikirim.");
    }

    public function track(Report $report): View
    {
        $report->load([
            'reporter', 'building', 'room', 'asset', 'infrastructure', 'closer',
            'decision.approver', 'assignments.technician', 'histories.user',
        ]);

        if ($report->status === 'selesai') {
            return view('reports.completed', compact('report'));
        }

        return view('reports.track', compact('report'));
    }

    public function queue(Request $request): View
    {
        $tab = $request->input('tab', 'menunggu');
        $search = $request->input('q');
        $buildingId = $request->input('building');
        $priority = $request->input('priority');
        $sort = $request->input('sort', 'priority');

        $counts = [
            'terbuka' => Report::whereNotIn('status', ['selesai', 'ditolak'])->count(),
            'menunggu' => Report::where('status', 'menunggu')->count(),
            'menunggu_tindakan' => Report::where('status', 'menunggu_tindakan')->count(),
            'diproses' => Report::where('status', 'diproses')->count(),
            'menunggu_pengadaan' => Report::where('status', 'menunggu_pengadaan')->count(),
        ];

        $priorityOrder = "CASE priority WHEN 'darurat' THEN 1 WHEN 'tinggi' THEN 2 WHEN 'sedang' THEN 3 ELSE 4 END";

        $reportsQuery = Report::with(['reporter', 'building', 'room', 'asset', 'infrastructure', 'assignments']);

        // 1. Filter Tab Status
        if ($tab === 'menunggu') {
            $reportsQuery->where('status', 'menunggu');
        } elseif ($tab === 'diproses') {
            $reportsQuery->where('status', 'diproses');
        } elseif ($tab === 'pengadaan') {
            $reportsQuery->where('status', 'menunggu_pengadaan');
        } elseif ($tab === 'selesai') {
            $reportsQuery->where('status', 'selesai');
        } elseif ($tab === 'ditolak') {
            $reportsQuery->where('status', 'ditolak');
        }

        // 2. Search dengan LIKE
        if ($search) {
            $reportsQuery->where(function ($query) use ($search): void {
                $query->where('code', 'LIKE', '%'.$search.'%')
                    ->orWhere('title', 'LIKE', '%'.$search.'%');
            });
        }

        // 3. Filter Gedung & Prioritas
        if ($buildingId) {
            $reportsQuery->where('building_id', $buildingId);
        }
        if ($priority) {
            $reportsQuery->where('priority', $priority);
        }

        // 4. Sort dengan orderBy
        if ($sort === 'latest') {
            $reportsQuery->orderBy('reported_at', 'desc');
        } elseif ($sort === 'oldest') {
            $reportsQuery->orderBy('reported_at', 'asc');
        } elseif ($sort === 'code_asc') {
            $reportsQuery->orderBy('code', 'asc');
        } else {
            $reportsQuery->orderByRaw($priorityOrder)->orderBy('reported_at', 'desc');
        }

        $reports = $reportsQuery->paginate(8)->withQueryString();

        $buildings = Building::orderBy('code', 'asc')->get();

        return view('reports.queue', compact('tab', 'search', 'buildingId', 'priority', 'sort', 'counts', 'reports', 'buildings'));
    }

    public function verifyForm(Report $report): View
    {
        $report->load(['reporter', 'building', 'room', 'asset', 'infrastructure', 'decision']);
        $technicians = User::where('role', 'petugas')->where('is_active', true)->orderBy('name')->get();

        return view('reports.verify', compact('report', 'technicians'));
    }

    public function verifyStore(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'location_verified' => ['accepted'],
            'damage_confirmed' => ['accepted'],
            'decision_type' => ['required', Rule::in(['perbaikan', 'pengadaan_baru', 'perbaikan_sparepart', 'tidak_ditindaklanjuti'])],
            'verification_reason' => ['required', 'string', 'max:1000'],
            'estimated_cost' => ['nullable', 'integer', 'min:0'],
            'approval_mode' => ['required', Rule::in(['langsung', 'ajukan_pimpinan'])],
            'planned_item_name' => ['nullable', 'string', 'max:160'],
            'technician_id' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'instruction' => ['nullable', 'string', 'max:1000'],
        ]);

        $needsApproval = $validated['approval_mode'] === 'ajukan_pimpinan'
            && in_array($validated['decision_type'], ['pengadaan_baru', 'perbaikan_sparepart'], true);

        $decisionCode = str_replace('SF-', 'KEP-', $report->code);

        $decision = ReportDecision::updateOrCreate(
            ['report_id' => $report->id],
            [
                'code' => $decisionCode,
                'decided_by' => $request->user()->id,
                'location_verified' => true,
                'damage_confirmed' => true,
                'decision_type' => $validated['decision_type'],
                'verification_reason' => $validated['verification_reason'],
                'estimated_cost' => $validated['estimated_cost'] ?? 0,
                'approval_mode' => $validated['approval_mode'],
                'approval_status' => $needsApproval ? 'menunggu_persetujuan' : 'tidak_perlu',
                'planned_item_name' => $validated['planned_item_name'] ?? $report->title,
                'planned_qty' => 1,
            ]
        );

        ReportHistory::create([
            'report_id' => $report->id,
            'user_id' => $request->user()->id,
            'status' => 'diverifikasi',
            'notes' => $validated['verification_reason'],
            'logged_at' => now(),
        ]);

        if ($validated['decision_type'] === 'tidak_ditindaklanjuti') {
            $report->update(['status' => 'ditolak', 'closed_by' => $request->user()->id, 'closed_at' => now()]);
        } elseif ($needsApproval) {
            $report->update(['status' => 'menunggu_pengadaan']);
            ReportHistory::create([
                'report_id' => $report->id,
                'user_id' => $request->user()->id,
                'status' => 'menunggu_pengadaan',
                'notes' => "{$decision->decisionTypeLabel()} diajukan ke pimpinan.",
                'logged_at' => now()->addSecond(),
            ]);
        } else {
            $newStatus = ! empty($validated['technician_id']) ? 'diproses' : 'menunggu_tindakan';
            $report->update(['status' => $newStatus]);

            if (! empty($validated['technician_id'])) {
                WorkAssignment::create([
                    'code' => 'TGS-'.now()->format('ym').'-'.str_pad((string) (WorkAssignment::count() + 1), 3, '0', STR_PAD_LEFT),
                    'report_id' => $report->id,
                    'decision_id' => $decision->id,
                    'technician_id' => $validated['technician_id'],
                    'assigned_by' => $request->user()->id,
                    'instruction' => $validated['instruction'] ?? $validated['verification_reason'],
                    'due_date' => $validated['due_date'] ?? now()->addDays(3),
                    'status' => 'belum_dimulai',
                ]);
            }
        }

        return redirect()->route('reports.queue')->with('status', "Keputusan {$decisionCode} disimpan.");
    }

    public function reject(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $report->update([
            'status' => 'ditolak',
            'closed_by' => $request->user()->id,
            'closed_at' => now(),
            'closing_notes' => $validated['reason'],
        ]);

        ReportHistory::create([
            'report_id' => $report->id,
            'user_id' => $request->user()->id,
            'status' => 'ditolak',
            'notes' => $validated['reason'],
            'logged_at' => now(),
        ]);

        return redirect()->route('reports.queue')->with('status', "Laporan {$report->code} ditolak.");
    }

    public function completeForm(Report $report): View
    {
        $report->load(['building', 'room', 'asset', 'infrastructure', 'decision.purchases.items', 'assignments.technician']);

        return view('reports.complete', compact('report'));
    }

    public function completeStore(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'condition' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'tidak_dapat_digunakan'])],
            'usage_status' => ['nullable', Rule::in(['digunakan', 'tersedia', 'dalam_perbaikan', 'dihapuskan'])],
            'closing_notes' => ['required', 'string', 'max:1000'],
            'confirmed' => ['accepted'],
        ]);

        if ($report->facility_type === 'sarana' && $report->asset) {
            $report->asset->update([
                'condition' => $validated['condition'],
                'usage_status' => $validated['usage_status'] ?? 'digunakan',
            ]);
        } elseif ($report->facility_type === 'prasarana' && $report->infrastructure) {
            $report->infrastructure->update([
                'condition' => $validated['condition'],
            ]);
        }

        $report->update([
            'status' => 'selesai',
            'closed_by' => $request->user()->id,
            'closed_at' => now(),
            'closing_notes' => $validated['closing_notes'],
        ]);

        ReportHistory::create([
            'report_id' => $report->id,
            'user_id' => $request->user()->id,
            'status' => 'selesai',
            'notes' => $validated['closing_notes'],
            'logged_at' => now(),
        ]);

        return redirect()->route('reports.track', $report)
            ->with('status', "Laporan {$report->code} telah diselesaikan dan kondisi aset diperbarui.");
    }

    public function export(): Response
    {
        return app(DashboardController::class)->export();
    }
}
