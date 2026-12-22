<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
