<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'code', 'contact_email', 'contact_phone', 'is_active'])]
class Carrier extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // ── Helpers ──────────────────────────────────────────────
    public function getCategoryAttribute(): string
    {
        $sessionCategory = session('carrier_categories.' . $this->code);
        if (in_array($sessionCategory, ['maritime', 'land'], true)) {
            return $sessionCategory;
        }

        $landCodes = ['JNE', 'POS', 'LLM', 'TKI', 'SCT'];
        if (in_array(strtoupper((string) $this->code), $landCodes, true)) {
            return 'land';
        }

        $lowerName = strtolower((string) $this->name);
        foreach (['cargo', 'pos ', 'fleet', 'express', 'truck', 'land', 'kurir', 'darat'] as $kw) {
            if (str_contains($lowerName, $kw)) {
                return 'land';
            }
        }

        return 'maritime';
    }

    // ── Relationships ────────────────────────────────────────
    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'carrier_id');
    }
}

