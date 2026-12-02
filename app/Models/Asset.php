<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'acquisition_date' => 'date',
        ];
    }

    public function catalogItem(): BelongsTo
    {
        return $this->belongsTo(CatalogItem::class);
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function mutations(): HasMany
    {
        return $this->hasMany(AssetMutation::class)->orderByDesc('moved_at');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class)->orderByDesc('reported_at');
    }

    public function conditionLabel(): string
    {
        return match ($this->condition) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak ringan',
            'rusak_berat' => 'Rusak berat',
            'tidak_dapat_digunakan' => 'Tidak dapat digunakan',
            default => ucfirst($this->condition),
        };
    }

    public function usageStatusLabel(): string
    {
        return match ($this->usage_status) {
            'digunakan' => 'Digunakan',
            'tersedia' => 'Tersedia',
            'dalam_perbaikan' => 'Dalam perbaikan',
            'dihapuskan' => 'Dihapuskan',
            default => ucfirst($this->usage_status),
        };
    }
}
