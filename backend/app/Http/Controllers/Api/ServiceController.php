<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Models\Service;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\ApiResponseResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Get all active services
     */
    public function index(): JsonResponse
    {
        $services = Service::active()->get();

        return (new ApiResponseResource(
            ServiceResource::collection($services),
            'Services retrieved successfully'
        ))->response();
    }

    /**
     * Get a specific service
     */
    public function show($id): JsonResponse
    {
        $service = Service::active()->findOrFail($id);

        return (new ApiResponseResource(
            new ServiceResource($service),
            'Service retrieved successfully'
        ))->response();
    }

    /**
     * Create a new service (Admin only)
     */
    public function store(StoreServiceRequest $request): JsonResponse
    {
        $service = Service::create($request->validated());

        return (new ApiResponseResource(
            new ServiceResource($service),
            'Service created successfully!',
            201
        ))->response();
    }

    /**
     * Update a service (Admin only)
     */
    public function update(StoreServiceRequest $request, $id): JsonResponse
    {
        $service = Service::findOrFail($id);
        $service->update($request->validated());

        return (new ApiResponseResource(
            new ServiceResource($service),
            'Service updated successfully!'
        ))->response();
    }

    /**
     * Delete a service (Admin only)
     */
    public function destroy($id): JsonResponse
    {
        $service = Service::findOrFail($id);
        
        if ($service->appointments()->active()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete service with active appointments. Please cancel appointments first.'
            ], 400);
        }

        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service deleted successfully!',
            'data' => null
        ]);
    }
}
