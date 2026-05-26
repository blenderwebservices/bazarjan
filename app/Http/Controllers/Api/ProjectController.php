<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Return a JSON list of projects for the public frontend.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Project::query();

        // Filter by category
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Search by title or description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $projects = $query->orderByDesc('is_featured')
                          ->orderByDesc('created_at')
                          ->get()
                          ->map(function (Project $project) {
                              return [
                                  'id'          => $project->id,
                                  'title'       => $project->title,
                                  'description' => $project->description,
                                  'category'    => $project->category,
                                  'status'      => $project->status,
                                  'is_featured' => $project->is_featured,
                                  'url'         => $project->url,
                                  'image'       => $project->image_path
                                      ? asset('storage/' . $project->image_path)
                                      : asset('assets/' . $this->defaultImage($project->category)),
                                  'tags'        => $project->tags ?? [],
                              ];
                          });

        return response()->json($projects);
    }

    /**
     * Store a new project (used for quick add from the frontend modal).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|in:Hotelería,Residencial,Corporativo,Personalizado',
            'url'         => 'nullable|url',
            'tags'        => 'nullable|array',
            'tags.*'      => 'string',
        ]);

        $project = Project::create($validated);

        return response()->json([
            'id'          => $project->id,
            'title'       => $project->title,
            'description' => $project->description,
            'category'    => $project->category,
            'status'      => $project->status,
            'is_featured' => $project->is_featured,
            'url'         => $project->url,
            'image'       => asset('assets/' . $this->defaultImage($project->category)),
            'tags'        => $project->tags ?? [],
        ], 201);
    }

    /**
     * Return a default placeholder image per category.
     */
    private function defaultImage(string $category): string
    {
        return match ($category) {
            'Hotelería'     => 'suzanne-rushton-GZ7jGdfbC64-unsplash.jpg',
            'Residencial'   => 'toa-heftiba-vdkDyBti1Jo-unsplash.jpg',
            'Corporativo'   => 'laura-chouette-UyRWAcDaHlU-unsplash.jpg',
            'Personalizado' => 'sincerely-media-ak4gJjFJLIU-unsplash.jpg',
            default         => 'suzanne-rushton-GZ7jGdfbC64-unsplash.jpg',
        };
    }
}
