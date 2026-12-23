<?php

namespace App\Http\Controllers\Api;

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
        $applications = $request->user()->applications()->latest()->get();
        return response()->json([
            "applications" => $applications,
        ]);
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
        return response()->json(["data" => $application], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Application $application)
    {
        Gate::authorize('view', $application);
        return response()->json([
            "application" => $application,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ApplicationRequest $request, Application $application)
    {
        Gate::authorize('update', $application);
        $application->update($request->validated());
        return response()->json([
            "application" => $application,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application)
    {
        Gate::authorize('delete', $application);
        $application->delete();
        return response()->noContent();
    }
}
