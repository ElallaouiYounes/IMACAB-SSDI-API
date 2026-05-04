<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreIncidentRequest;
use App\Http\Requests\Api\UpdateIncidentRequest;
use App\Http\Requests\Api\AssignIncidentRequest;
use App\Models\Incident;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class IncidentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():JsonResponse
    {
        $incidents = Incident::with([
            'employee:id,matricule,fullname',
            'riskType:id,key',
            'riskType.translations:id,risk_type_id,locale,name',
            'incidentItem:id,incident_category_id,key,priority',
            'incidentItem.translations:id,incident_item_id,locale,name,description',
            'zone:id,key',
            'zone.translations:id,zone_id,locale,name,description',
            'assignedAdmin:id,fullname,matricule,email,role'
        ])->latest()->paginate(10);

        return response()->json($incidents);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIncidentRequest $request)
    {
        $data = $request->validated();

        $employee = Employee::query()->where('matricule', trim($data['employee_matricule']))->where('is_active', true)->firstOrFail();

        $incident = Incident::create([
            'reference_number' => $this->generateReferenceNumber(),
            'employee_id' => $employee->id,
            'risk_type_id' => $data['risk_type_id'] ?? null,
            'incident_item_id' => $data['incident_item_id'] ?? null,
            'zone_id' => $data['zone_id'] ?? null,
            'assigned_to_admin_id' => null,
            'status' => 'in_progress',
            'custom_risk_description' => $data['custom_risk_description'] ?? null,
            'custom_incident_description' => $data['custom_incident_description'] ?? null,
            'custom_zone_description' => $data['custom_zone_description'] ?? null,
        ]);

        return response()->json([
            'message' => 'Incident reported successfully.',
            'data' => $incident->load([
                'employee:id,fullname,matricule',
                'riskType.translations',
                'incidentItem.translations',
                'zone.translations',
            ]),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Incident $incident)
    {
        return response()->json([
            'data' => $incident->load([
                'employee:id,fullname,matricule',
                'riskType:id,key',
                'riskType.translations:id,risk_type_id,locale,name',
                'incidentItem:id,incident_category_id,key,priority',
                'incidentItem.translations:id,incident_item_id,locale,name,description',
                'zone:id,key',
                'zone.translations:id,zone_id,locale,name,description',
                'assignedAdmin:id,fullname,matricule,email,role',
            ]),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIncidentRequest $request, Incident $incident)
    {
        $data = $request->validated();

        $incident->update([
            'status' => $data['status'],
        ]);

        return response()->json([
            'message' => 'Incident status updated successfully.',
            'data' => $incident->load([
                'employee:id,fullname,matricule',
                'assignedAdmin:id,fullname,matricule,email,role',
            ]),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Incident $incident)
    {
        return response()->json([
            'message' => 'Incidents should not be deleted. Change status instead.',
        ], 405);
    }

    public function assign(AssignIncidentRequest $request, Incident $incident): JsonResponse
    {
        $data = $request->validated();

        $incident->update([
            'assigned_to_admin_id' => $data['assigned_to_admin_id'],
        ]);

        return response()->json([
            'message' => 'Incident assigned successfully.',
            'data' => $incident->load('assignedAdmin:id,fullname,matricule,email,role'),
        ]);
    }

    private function generateReferenceNumber(): string
    {
        do {
            $reference = 'INC-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Incident::query()->where('reference_number', $reference)->exists());

        return $reference;
    }
}
