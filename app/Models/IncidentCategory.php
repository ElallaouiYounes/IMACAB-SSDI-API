<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class IncidentCategory extends Model
{
    /** @use HasFactory<\Database\Factories\IncidentCategoryFactory> */
    use HasFactory, LogsActivity;

    protected $fillable = [
        'risk_type_id',
        'key',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function riskType(): BelongsTo
    {
        return $this->belongsTo(RiskType::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(IncidentCategoryTranslation::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(IncidentItem::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }
}
