<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use App\Http\Requests\StoreWorkingHourRequest;
use App\Models\WorkingHour;
use App\Http\Resources\WorkingHourResource;
use App\Http\Resources\ApiResponseResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkingHourController extends Controller
{
    /**
     * Get all working hours
     */
    public function index(): JsonResponse
    {
        $workingHours = WorkingHour::orderBy('day_of_week')->orderBy('start_time')->get();

        return (new ApiResponseResource(
            WorkingHourResource::collection($workingHours),
            'Working hours retrieved successfully'
        ))->response();
    }

    /**
     * Get working hours for a specific day
     */
    public function show($dayOfWeek): JsonResponse
    {
        $workingHours = WorkingHour::forDay($dayOfWeek)->get();

        return (new ApiResponseResource(
            WorkingHourResource::collection($workingHours),
            'Working hours for day retrieved successfully'
        ))->response();
    }

    /**
     * Create a new working hour rule (Admin only)
     */
    public function store(StoreWorkingHourRequest $request): JsonResponse
    {
        $workingHour = WorkingHour::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Working hour rule created successfully!',
            'data' => $workingHour
        ], 201);
    }

    /**
     * Update a working hour rule (Admin only)
     */
    public function update(StoreWorkingHourRequest $request, $id): JsonResponse
    {
        $workingHour = WorkingHour::findOrFail($id);
        $workingHour->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Working hour rule updated successfully!',
            'data' => $workingHour
        ]);
    }

    /**
     * Delete a working hour rule (Admin only)
     */
    public function destroy($id): JsonResponse
    {
        $workingHour = WorkingHour::findOrFail($id);
        $workingHour->delete();

        return response()->json([
            'success' => true,
            'message' => 'Working hour rule deleted successfully!'
        ]);
    }

    /**
     * Toggle working hour status (Admin only)
     */
    public function toggle($id): JsonResponse
    {
        $workingHour = WorkingHour::findOrFail($id);
        $workingHour->update(['is_active' => !$workingHour->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Working hour status updated successfully!',
            'data' => $workingHour
        ]);
    }
}
