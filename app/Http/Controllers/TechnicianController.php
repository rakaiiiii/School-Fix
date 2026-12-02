<?php

namespace App\Http\Controllers;

use App\Models\ReportHistory;
use App\Models\WorkAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TechnicianController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $tab = $request->query('tab', 'aktif');

        $allAssignments = WorkAssignment::with(['report.building', 'report.room', 'report.asset', 'report.infrastructure', 'decision'])
            ->where('technician_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        $activeAssignments = $allAssignments->where('status', '!=', 'selesai');
        $completedAssignments = $allAssignments->where('status', 'selesai');

        $list = $tab === 'riwayat' ? $completedAssignments : $activeAssignments;
        $selectedId = (int) $request->query('task', $list->first()?->id ?? 0);
        $selectedTask = $list->firstWhere('id', $selectedId) ?? $list->first();

        return view('technician.index', compact(
            'tab',
            'activeAssignments',
            'completedAssignments',
            'list',
            'selectedTask'
        ));
    }

    public function update(Request $request, WorkAssignment $assignment): RedirectResponse
    {
        if ($assignment->technician_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['belum_dimulai', 'diproses', 'selesai'])],
            'completed_at' => ['nullable', 'date'],
            'work_result' => ['required', 'string', 'max:1500'],
            'result_photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $photoPath = $assignment->result_photo_path;
        if ($request->hasFile('result_photo')) {
            $photoPath = $request->file('result_photo')->store('work-results', 'public');
        }

        $assignment->update([
            'status' => $validated['status'],
            'completed_at' => $validated['status'] === 'selesai' ? ($validated['completed_at'] ?? now()) : null,
            'work_result' => $validated['work_result'],
            'result_photo_path' => $photoPath,
        ]);

        if ($assignment->report) {
            ReportHistory::create([
                'report_id' => $assignment->report->id,
                'user_id' => $request->user()->id,
                'status' => 'diproses',
                'notes' => $validated['work_result'],
                'logged_at' => now(),
            ]);
        }

        return redirect()->route('tasks.index', ['task' => $assignment->id])
            ->with('status', "Hasil pekerjaan {$assignment->code} disimpan.");
    }
}
