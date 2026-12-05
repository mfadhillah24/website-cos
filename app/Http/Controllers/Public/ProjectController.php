<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a paginated listing of published projects.
     */
    public function index(): View
    {
        $projects = Project::published()
            ->with('images')
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        return view('public.projects.index', compact('projects'));
    }

    /**
     * Display the specified published project details.
     */
    public function show(string $slug): View
    {
        $project = Project::published()
            ->with(['images' => fn($q) => $q->orderBy('sort_order', 'asc')])
            ->where('slug', $slug)
            ->firstOrFail();

        // Related projects (same status/accent or latest)
        $relatedProjects = Project::published()
            ->where('id', '!=', $project->id)
            ->orderBy('sort_order', 'asc')
            ->take(3)
            ->get();

        return view('public.projects.show', compact('project', 'relatedProjects'));
    }
}
