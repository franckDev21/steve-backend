<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Models\ServiceItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $limit = min($request->input('limit', 10), 100); // Default to 10, max 100
        $services = Service::with('serviceItems')
            ->latest()
            ->take($limit)
            ->get();
            
        return ServiceResource::collection($services);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceRequest $request): JsonResponse
    {
        $service = Service::create($request->validated());

        // Create service items
        foreach ($request->input('service_items', []) as $item) {
            $service->serviceItems()->create([
                'title' => $item['title']
            ]);
        }

        return response()->json([
            'data' => new ServiceResource($service->load('serviceItems')),
            'message' => 'Service created successfully.'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service): ServiceResource
    {
        return new ServiceResource($service->load('serviceItems'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServiceRequest $request, Service $service): JsonResponse
    {
        $service->update($request->validated());

        // Handle service items
        if ($request->has('service_items')) {
            $itemIds = [];
            
            foreach ($request->input('service_items', []) as $item) {
                if (isset($item['_delete'])) {
                    // Delete the item if marked for deletion
                    $service->serviceItems()->where('id', $item['id'])->delete();
                } elseif (isset($item['id'])) {
                    // Update existing item
                    $serviceItem = $service->serviceItems()->find($item['id']);
                    if ($serviceItem) {
                        $serviceItem->update(['title' => $item['title']]);
                        $itemIds[] = $serviceItem->id;
                    }
                } else {
                    // Create new item
                    $newItem = $service->serviceItems()->create([
                        'title' => $item['title']
                    ]);
                    $itemIds[] = $newItem->id;
                }
            }

            // Delete items not included in the request
            $service->serviceItems()->whereNotIn('id', $itemIds)->delete();
        }

        return response()->json([
            'data' => new ServiceResource($service->load('serviceItems')),
            'message' => 'Service updated successfully.'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service): JsonResponse
    {
        $service->delete();
        
        return response()->json([
            'message' => 'Service deleted successfully.'
        ], 204);
    }
}
