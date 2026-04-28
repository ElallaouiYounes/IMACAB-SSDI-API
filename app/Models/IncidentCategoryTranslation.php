<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentCategoryTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'incident_category_id',
        'locale',
        'name',
    ];

    public function incidentCategory(): BelongsTo
    {
        return $this->belongsTo(IncidentCategory::class);
    }
}
