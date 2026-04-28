<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Incident extends Model
{
    /** @use HasFactory<\Database\Factories\IncidentFactory> */
    use HasFactory, LogsActivity;

    protected $fillable = [
        'reference_number',
        'employee_id',
        'risk_type_id',
        'incident_item_id',
        'zone_id',
        'assigned_to_admin_id',
        'status',
        'custom_risk_description',
        'custom_incident_description',
        'custom_zone_description',
    ];

    public function employee():BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function riskType(): BelongsTo
    {
        return $this->belongsTo(RiskType::class);
    }

    public function incidentItem(): BelongsTo
    {
        return $this->belongsTo(IncidentItem::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function assignedAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_admin_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }
}
