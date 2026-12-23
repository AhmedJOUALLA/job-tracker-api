<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplicationRequest;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $candidatures = $request->user()->applications()->latest()->get();
        return response()->json([
            "candidatures" => $candidatures,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ApplicationRequest $request)
    {
        $candidature = $request
            ->user()
            ->applications()
            ->create($request->validated());
        return response()->json(["data" => $candidature], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $candidature = $request->user()->applications()->findOrFail($id);
        return response()->json([
            "candidature" => $candidature,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ApplicationRequest $request, string $id)
    {
        $candidature = $request->user()->applications()->findOrFail($id);
        $candidature->update($request->validated());

        return response()->json([
            "candidature" => $candidature,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $request->user()->applications()->findOrFail($id)->delete();
        return response()->noContent();
    }
}
