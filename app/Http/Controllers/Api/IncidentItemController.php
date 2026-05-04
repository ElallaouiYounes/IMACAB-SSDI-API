<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreIncidentItemRequest;
use App\Http\Requests\Api\UpdateIncidentItemRequest;
use App\Models\IncidentItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IncidentItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $items = IncidentItem::select(['id','incident_category_id','key','icon','priority','is_active','sort_order'])->with(['translations' => fn ($query) => $query->select('id','incident_item_id','locale','name','description'),'category:id,risk_type_id,key', 'category.translations' => fn ($query) => $query->select('id','incident_category_id','locale','name')->where('locale', 'fr'),'category.riskType:id,key', 'category.riskType.translations' => fn ($query) => $query->select('id','risk_type_id','locale','name')->where('locale', 'fr'),])->orderBy('sort_order')->paginate(10);

        return response()->json($items);
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIncidentItemRequest $request): JsonResponse
    {
        $data = $request->validated();

        $item = IncidentItem::create([
            'incident_category_id' => $data['incident_category_id'],
            'key' => $data['key'],
            'icon' => $data['icon'],
            'priority' => $data['priority'],
            'is_active' => $data['is_active'] ?? true,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        foreach ($data['translations'] as $locale => $translation) {
            $item->translations()->create([
                'locale' => $locale,
                'name' => $translation['name'],
                'description' => $translation['description'] ?? null,
            ]);
        }

        return response()->json([
            'message' => 'Incident item created successfully.',
            'data' => $item->load([
                'translations:id,incident_item_id,locale,name,description',
                'category:id,risk_type_id,key',
                'category.translations:id,incident_category_id,locale,name',
            ]),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(IncidentItem $incidentItem): JsonResponse
    {
        return response()->json([
            'data' => $incidentItem->load([
                'translations:id,incident_item_id,locale,name,description',
                'category:id,risk_type_id,key',
                'category.translations:id,incident_category_id,locale,name',
            ]),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIncidentItemRequest $request, IncidentItem $incidentItem): JsonResponse
    {
        $data = $request->validated();

        $incidentItem->update([
            'incident_category_id' => $data['incident_category_id'] ?? $incidentItem->incident_category_id,
            'key' => $data['key'] ?? $incidentItem->key,
            'icon' => $data['icon'] ?? $incidentItem->icon,
            'priority' => $data['priority'] ?? $incidentItem->priority,
            'is_active' => $data['is_active'] ?? $incidentItem->is_active,
            'sort_order' => $data['sort_order'] ?? $incidentItem->sort_order,
        ]);

        if (isset($data['translations'])) {
            foreach ($data['translations'] as $locale => $translation) {
                $incidentItem->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'name' => $translation['name'],
                        'description' => $translation['description'] ?? null,
                    ]
                );
            }
        }

        return response()->json([
            'message' => 'Incident item updated successfully.',
            'data' => $incidentItem->load([
                'translations:id,incident_item_id,locale,name,description',
                'category:id,risk_type_id,key',
                'category.translations:id,incident_category_id,locale,name',
            ]),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IncidentItem $incidentItem): JsonResponse
    {
        $incidentItem->update([
            'is_active' => false,
        ]);

        return response()->json([
            'message' => 'Incident item deactivated successfully.',
            'data' => $incidentItem->load('translations'),
        ]);
    }
}
