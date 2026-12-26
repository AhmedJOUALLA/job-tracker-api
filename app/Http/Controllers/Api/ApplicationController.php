<?php

namespace App\Http\Controllers\Api;
use App\Http\Resources\ApplicationResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApplicationRequest;
use App\Models\Application;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            "status" => "nullable|in:applied,interview,offer,rejected",
            "search" => "nullable|string|max:100",
        ]);
        $applications = $request
            ->user()
            ->applications()
            ->when($request->status, function ($query, $status) {
                $query->where("status", $status);
            })
            ->when($request->search, function ($query, $search) {
                $query->where("company", "like", "%{$search}%");
            })
            ->latest()
            ->get();
        return ApplicationResource::collection($applications);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ApplicationRequest $request)
    {
        $application = $request
            ->user()
            ->applications()
            ->create($request->validated());
        return new ApplicationResource($application)
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Application $application)
    {
        Gate::authorize("view", $application);
        return new ApplicationResource($application);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        ApplicationRequest $request,
        Application $application,
    ) {
        Gate::authorize("update", $application);
        $application->update($request->validated());
        return new ApplicationResource($application);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application)
    {
        Gate::authorize("delete", $application);
        $application->delete();
        return response()->noContent();
    }

    public function stats(Request $request)
    {
        $counts = $request
            ->user()
            ->applications()
            ->selectRaw("status, count(*) as total")
            ->groupBy("status")
            ->pluck("total", "status");
        $byStatus = [
            "applied" => $counts->get("applied", 0),
            "interview" => $counts->get("interview", 0),
            "offer" => $counts->get("offer", 0),
            "rejected" => $counts->get("rejected", 0),
        ];
        return response()->json([
            "total" => array_sum($byStatus),
            "by_status" => $byStatus,
        ]);
    }
}
