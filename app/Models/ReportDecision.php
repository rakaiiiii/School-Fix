<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportDecision extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'location_verified' => 'boolean',
            'damage_confirmed' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class, 'decision_id');
    }

    public function decisionTypeLabel(): string
    {
        return match ($this->decision_type) {
            'perbaikan' => 'Perbaikan',
            'pengadaan_baru' => 'Pengadaan baru',
            'perbaikan_sparepart' => 'Perbaikan + sparepart',
            'tidak_ditindaklanjuti' => 'Tidak ditindaklanjuti',
            default => ucfirst($this->decision_type),
        };
    }

    public function approvalStatusLabel(): string
    {
        return match ($this->approval_status) {
            'tidak_perlu' => 'Tidak perlu persetujuan',
            'menunggu_persetujuan' => 'Menunggu persetujuan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            default => ucfirst($this->approval_status),
        };
    }
}
