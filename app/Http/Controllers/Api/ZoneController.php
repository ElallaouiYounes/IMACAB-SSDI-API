<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreZoneRequest;
use App\Http\Requests\Api\UpdateZoneRequest;
use App\Models\Zone;
use Illuminate\Http\JsonResponse;

class ZoneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():JsonResponse
    {
        $zones = Zone::select(['id','key','icon','is_active','sort_order'])->with('translations:id,zone_id,locale,name,description')->orderBy('sort_order')->paginate();

        return response()->json($zones);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreZoneRequest $request): JsonResponse
    {
        $data = $request->validated();

        $zone = Zone::create([
            'key' => $data['key'],
            'icon' => $data['icon'],
            'is_active' => $data['is_active'] ?? true,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        foreach ($data['translations'] as $locale => $translation) {
            $zone->translations()->create([
                'locale' => $locale,
                'name' => $translation['name'],
                'description' => $translation['description'] ?? null,
            ]);
        }

        return response()->json([
            'message' => 'Zone created successfully.',
            'data' => $zone->load('translations:id,zone_id,locale,name,description'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Zone $zone):JsonResponse
    {
        $zone->setRawAttributes($zone->only(['id', 'key', 'icon', 'is_active', 'sort_order', 'created_at']))
             ->load(['translations' => fn ($query) =>
                 $query->select('id', 'zone_id', 'locale', 'name', 'description')
        ]);

        return response()->json([
            'data' => $zone,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateZoneRequest $request, Zone $zone): JsonResponse
    {
        $data = $request->validated();

        $zone->update([
            'key' => $data['key'] ?? $zone->key,
            'icon' => $data['icon'] ?? $zone->icon,
            'is_active' => $data['is_active'] ?? $zone->is_active,
            'sort_order' => $data['sort_order'] ?? $zone->sort_order,
        ]);

        if (isset($data['translations'])) {
            foreach ($data['translations'] as $locale => $translation) {
                $zone->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'name' => $translation['name'],
                        'description' => $translation['description'] ?? null,
                    ]
                );
            }
        }

        return response()->json([
            'message' => 'Zone updated successfully.',
            'data' => $zone->load('translations:id,zone_id,locale,name,description'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Zone $zone)
    {
        $zone->update([
            'is_active' => false,
        ]);

        return response()->json([
            'message' => 'Zone deactivated successfully.',
            'data' => $zone->load('translations:id,zone_id,locale,name,description'),
        ]);
    }

    public function activeZones(): JsonResponse
    {
        $locale = request('locale', 'fr');

        $zones = Zone::select(['id', 'key', 'icon'])
            ->with([
                'translations' => fn ($query) => $query
                    ->select('id', 'zone_id', 'locale', 'name', 'description')
                    ->where('locale', $locale),
            ])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return response()->json($zones);
    }
}
