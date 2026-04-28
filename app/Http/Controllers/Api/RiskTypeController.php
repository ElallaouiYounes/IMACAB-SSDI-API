<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreRiskTypeRequest;
use App\Http\Requests\Api\UpdateRiskTypeRequest;
use App\Models\RiskType;
use Illuminate\Http\JsonResponse;

class RiskTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $riskTypes = RiskType::with('translations')->orderBy('sort_order')->get();

        return response()->json($riskTypes);
    }

    public function activeRiskTypes(): JsonResponse
    {
        $locale = request('locale', 'fr');

        $riskTypes = RiskType::select('id', 'key', 'icon')
            ->with(['translations' => fn ($query) => $query->select('id', 'risk_type_id', 'locale', 'name')->where('locale', $locale),])->where('is_active', true)->orderBy('sort_order')->get();

        return response()->json($riskTypes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRiskTypeRequest $request): JsonResponse
    {
        $data = $request->validated();

        $riskType = RiskType::create([
            'key' => $data['key'],
            'icon' => $data['icon'],
            'is_active' => $data['is_active'] ?? true,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        foreach ($data['translations'] as $locale => $translation){
            $riskType->translations()->create([
                'locale' => $locale,
                'name' => $translation['name'],
            ]);
        }

        return response()->json([
            'message' => 'Risk type created successfully.',
            'data' => $riskType->load('translations'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(RiskType $riskType): JsonResponse
    {
        return response()->json([
            'data' => $riskType->load('translations'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRiskTypeRequest $request, RiskType $riskType): JsonResponse
    {
        $data = $request->validated();

        $riskType->update([
            'key' => $data['key'] ?? $riskType->key,
            'icon' => $data['icon'] ?? $riskType->icon,
            'is_active' => $data['is_active'] ?? $riskType->is_active,
            'sort_order' => $data['sort_order'] ?? $riskType->sort_order,
        ]);
        if (isset($data['translations'])) {
            foreach ($data['translations'] as $locale => $translation){
                $riskType->translations()->updateOrCreate(
                    ['locale' => $locale],
                    ['name' => $translation['name']],
                );
            }
        }

        return response()->json([
            'message' => 'Risk type updated successfully.',
            'data' => $riskType->load('translations'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RiskType $riskType): JsonResponse
    {
        $riskType->update(['is_active' => false,]);

        return response()->json([
            'message' => 'Risk Type deactivated successfully.',
            'data' => $riskType,
        ]);
    }
}
