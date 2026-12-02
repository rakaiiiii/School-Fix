<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Building;
use App\Models\Infrastructure;
use App\Models\Purchase;
use App\Models\Report;
use App\Models\Room;
use Illuminate\Http\Response;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $activeBuildingsCount = Building::where('is_active', true)->count();
        $roomsCount = Room::count();
        $assetsCount = Asset::count();
        $infrastructuresCount = Infrastructure::count();

        $openReportsCount = Report::whereNotIn('status', ['selesai', 'ditolak'])->count();
        $waitingVerificationCount = Report::where('status', 'menunggu')->count();

        $monthlyPurchaseTotal = Purchase::whereMonth('purchase_date', now()->month)
            ->whereYear('purchase_date', now()->year)
            ->sum('total_amount');

        if ($monthlyPurchaseTotal === 0) {
            $monthlyPurchaseTotal = Purchase::sum('total_amount');
        }

        $conditionCounts = [
            'baik' => Asset::where('condition', 'baik')->count(),
            'rusak_ringan' => Asset::where('condition', 'rusak_ringan')->count(),
            'rusak_berat' => Asset::where('condition', 'rusak_berat')->count(),
            'tidak_dapat_digunakan' => Asset::where('condition', 'tidak_dapat_digunakan')->count(),
        ];

        $queueCounts = [
            'menunggu' => Report::where('status', 'menunggu')->count(),
            'diproses' => Report::where('status', 'diproses')->count(),
            'menunggu_pengadaan' => Report::where('status', 'menunggu_pengadaan')->count(),
            'menunggu_tindakan' => Report::where('status', 'menunggu_tindakan')->count(),
        ];

        $priorityOrder = "CASE priority WHEN 'darurat' THEN 1 WHEN 'tinggi' THEN 2 WHEN 'sedang' THEN 3 ELSE 4 END";
        $todayReports = Report::with(['building', 'room', 'asset', 'infrastructure'])
            ->whereIn('status', ['menunggu', 'diverifikasi'])
            ->orderByRaw($priorityOrder)
            ->orderBy('reported_at')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'activeBuildingsCount',
            'roomsCount',
            'assetsCount',
            'infrastructuresCount',
            'openReportsCount',
            'waitingVerificationCount',
            'monthlyPurchaseTotal',
            'conditionCounts',
            'queueCounts',
            'todayReports'
        ));
    }

    public function export(): Response
    {
        $reports = Report::with(['building', 'room', 'reporter'])
            ->orderByDesc('reported_at')
            ->get();

        $lines = ["Kode,Judul,Gedung,Ruangan,Pelapor,Prioritas,Status,Tanggal Masuk"];
        foreach ($reports as $report) {
            $lines[] = sprintf(
                '"%s","%s","%s","%s","%s","%s","%s","%s"',
                $report->code,
                str_replace('"', '""', $report->title),
                $report->building?->name ?? '-',
                $report->room?->name ?? '-',
                $report->reporter?->name ?? '-',
                $report->priorityLabel(),
                $report->statusLabel(),
                $report->reported_at?->format('Y-m-d H:i') ?? ''
            );
        }

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="ringkasan-schoolfix.csv"',
        ]);
    }
}
