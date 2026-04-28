<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentItemTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'incident_item_id',
        'locale',
        'name',
        'description',
    ];

    public function incidentItem(): BelongsTo
    {
        return $this->belongsTo(IncidentItem::class);
    }
}
