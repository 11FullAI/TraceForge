<?php

namespace App\Http\Controllers;

use App\Modules\Pipeline\Models\Pipeline;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PipelineController extends Controller
{
    public function index()
    {
        return response()->json(Pipeline::latest()->paginate(10));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:active,inactive',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $pipeline = Pipeline::create($validated);

        return response()->json([
            'message' => 'Pipeline created successfully',
            'data' => $pipeline,
        ], 201);
    }

    public function show(Pipeline $pipeline)
    {
        return response()->json($pipeline);
    }

    public function update(Request $request, Pipeline $pipeline)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:active,inactive',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $pipeline->update($validated);

        return response()->json([
            'message' => 'Pipeline updated successfully',
            'data' => $pipeline,
        ]);
    }

    public function destroy(Pipeline $pipeline)
    {
        $pipeline->delete();

        return response()->json([
            'message' => 'Pipeline deleted successfully',
        ]);
    }
}
