<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskTypeTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'risk_type_id',
        'locale',
        'name',
    ];

    public function riskType(): BelongsTo
    {
        return $this->belongsTo(RiskType::class);
    }
}
