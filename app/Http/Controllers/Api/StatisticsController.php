<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use Illuminate\Http\JsonResponse;

class StatisticsController extends Controller
{
    public function statistics(): JsonResponse
    {
        return response()->json([
            'Incidents' => [
                'total' => Incident::count(),
                'in_progress' => Incident::where('status','in_progress')->count(),
                'clesed' => Incident::where('status','closed')->count(),
                'cancelled' =>Incident::where('status','cancelled')->count(),
                'critical' => Incident::whereRelation('incidentItem', 'priority', 'critical')->count(),
            ]
        ]);
    }
}
