<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreIncidentCategoryRequest;
use App\Http\Requests\Api\UpdateIncidentCategoryRequest;
use App\Models\IncidentCategory;
use Illuminate\Http\JsonResponse;

class IncidentCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = IncidentCategory::with(['translations:id,incident_category_id,locale,name','riskType:id,key','riskType.translations:id,risk_type_id,locale,name',])->orderBy('sort_order')->get();

        return response()->json($categories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIncidentCategoryRequest $request): JsonResponse
    {
        $data = $request->validated();

        $category = IncidentCategory::create([
            'risk_type_id' => $data['risk_type_id'],
            'key' => $data['key'],
            'is_active' => $data['is_active'] ?? true,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        foreach ($data['translations'] as $locale => $translation ){
            $category->translations()->create([
                'locale' => $locale,
                'name' => $translation['name'],
            ]);
        }

        return response()->json([
            'message' => 'Incident category created successfully.',
            'data' => $category->load(['riskType.translations', 'translations'])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(IncidentCategory $incidentCategory): JsonResponse
    {
        return response()->json([
            'data' => $incidentCategory->load(['riskType.translations', 'translations']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIncidentCategoryRequest $request, IncidentCategory $incidentCategory): JsonResponse
    {
        $data = $request->validated();

        $incidentCategory->update([
            'risk_type_id' => $data['risk_type_id'] ?? $incidentCategory->risk_type_id,
            'key' => $data['key'] ?? $incidentCategory->key,
            'is_active' => $data['is_active'] ?? $incidentCategory->is_active,
            'sort_order' => $data['sort_order'] ?? $incidentCategory->sort_order,
        ]);

        if (isset($data['translations'])) {
            foreach ($data['translations'] as $locale => $translation) {
                $incidentCategory->translations()->updateOrCreate(
                    ['locale' => $locale],
                    ['name' => $translation['name']]
                );
            }
        }

        return response()->json([
            'message' => 'Incident category updated successfully.',
            'data' => $incidentCategory->load(['riskType.translations', 'translations']),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IncidentCategory $incidentCategory): JsonResponse
    {
        $incidentCategory->update(['is_active' => false]);

        return response()->json([
            'message' => 'Incident Category deactivated successfully.',
            'data' => $incidentCategory,
        ]);
    }
}
