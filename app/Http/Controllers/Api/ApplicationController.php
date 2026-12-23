<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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
            'candidatures' => $candidatures,
        ]);
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            "company" => "required|string|min:2",
            "position" => "required|string",
            "status" => "required|string|in:applied,interview,offer,rejected",
            "applied_at" => "required|date",
            "link" => "nullable|url",
            "notes" => "nullable|string",
        ]);
        $candidature = $request->user()->applications()->create($data);
        return response()->json([
            'message' => 'Candidature creee avec succes',
            'data' => $candidature,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $candidature = $request->user()->applications()->findOrFail($id);
        return response()->json([
            'candidature' => $candidature,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            "company" => "sometimes|required|string|min:2",
            "position" => "sometimes|required|string",
            "status" => "sometimes|required|string|in:applied,interview,offer,rejected",
            "applied_at" => "sometimes|required|date",
            "link" => "sometimes|nullable|url",
            "notes" => "sometimes|nullable|string",
        ]);
        $candidature = $request->user()->applications()->findOrFail($id);
        $candidature->update($data);

        return response()->json([
            'candidature' => $candidature,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( Request $request, string $id)
    {
        $request->user()->applications()->findOrFail($id)->delete();
        return response()->noContent();
    }
}
