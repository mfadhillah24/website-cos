<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\ProjectUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class ProjectController extends Controller
{
    public function __construct(
        protected ProjectUploadService $uploadService
    ) {}

    /**
     * Display a listing of projects.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $projects = Project::query()
            ->withCount('images')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('summary', 'like', "%{$search}%");
                });
            })
            ->when($status, fn($q, $status) => $q->where('status', $status))
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $statuses = config('project.statuses', []);

        return view('admin.projects.index', compact('projects', 'search', 'status', 'statuses'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create(): View
    {
        $project  = new Project([
            'status'       => 'Dikembangkan',
            'accent'       => 'blue',
            'icon'         => 'code',
            'is_published' => true,
            'is_featured'  => true,
            'sort_order'   => (int) Project::max('sort_order') + 1,
            'stack'        => [],
            'features'     => [],
        ]);

        $accents  = config('project.accents', []);
        $icons    = config('project.icons', []);
        $statuses = config('project.statuses', []);

        return view('admin.projects.create', compact('project', 'accents', 'icons', 'statuses'));
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Project::generateUniqueSlug($data['title']);

        try {
            DB::beginTransaction();

            if ($request->hasFile('cover_image')) {
                $data['cover_image'] = $this->uploadService->uploadCover($request->file('cover_image'));
            }

            $project = Project::create($data);

            if ($request->hasFile('gallery')) {
                $this->uploadService->uploadGallery(
                    $project,
                    $request->file('gallery'),
                    $request->input('gallery_captions', [])
                );
            }

            DB::commit();

            return redirect()
                ->route('admin.proyek.index')
                ->with('success', "Proyek '{$project->title}' berhasil ditambahkan.");
        } catch (Throwable $e) {
            DB::rollBack();

            if (!empty($data['cover_image'])) {
                $this->uploadService->deleteCover($data['cover_image']);
            }

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan proyek: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project): View
    {
        $project->load('images');
        $accents  = config('project.accents', []);
        $icons    = config('project.icons', []);
        $statuses = config('project.statuses', []);

        return view('admin.projects.edit', compact('project', 'accents', 'icons', 'statuses'));
    }

    /**
     * Update the specified project in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->validated();

        // Update slug if title changed
        if ($project->title !== $data['title']) {
            $data['slug'] = Project::generateUniqueSlug($data['title'], $project->id);
        }

        try {
            DB::beginTransaction();

            // Handle cover removal request
            if ($request->boolean('remove_cover')) {
                $this->uploadService->deleteCover($project->cover_image);
                $data['cover_image'] = null;
            }

            // Handle new cover upload
            if ($request->hasFile('cover_image')) {
                $data['cover_image'] = $this->uploadService->uploadCover(
                    $request->file('cover_image'),
                    $project->cover_image
                );
            }

            $project->update($data);

            // Handle additional gallery uploads
            if ($request->hasFile('gallery')) {
                $this->uploadService->uploadGallery(
                    $project,
                    $request->file('gallery'),
                    $request->input('gallery_captions', [])
                );
            }

            DB::commit();

            return redirect()
                ->route('admin.proyek.index')
                ->with('success', "Proyek '{$project->title}' berhasil diperbarui.");
        } catch (Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui proyek: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified project from storage (Soft Delete & file cleanup).
     */
    public function destroy(Project $project): RedirectResponse
    {
        $title = $project->title;

        try {
            DB::beginTransaction();

            // Delete storage files (cover and all gallery images)
            $this->uploadService->deleteAllProjectFiles($project);

            // Delete gallery records
            $project->images()->delete();

            // Soft delete project
            $project->delete();

            DB::commit();

            return redirect()
                ->route('admin.proyek.index')
                ->with('success', "Proyek '{$title}' dan seluruh berkasnya berhasil dihapus.");
        } catch (Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menghapus proyek: ' . $e->getMessage());
        }
    }

    /**
     * Upload additional gallery images via AJAX or Form.
     */
    public function uploadImages(Request $request, Project $project): JsonResponse|RedirectResponse
    {
        $request->validate([
            'images'   => ['required', 'array', 'max:25'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'captions' => ['nullable', 'array'],
        ]);

        try {
            $uploaded = $this->uploadService->uploadGallery(
                $project,
                $request->file('images'),
                $request->input('captions', [])
            );

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => count($uploaded) . ' gambar berhasil diunggah.',
                    'images'  => $uploaded,
                ]);
            }

            return back()->with('success', count($uploaded) . ' gambar berhasil ditambahkan ke galeri.');
        } catch (Throwable $e) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }

            return back()->with('error', 'Gagal mengunggah gambar: ' . $e->getMessage());
        }
    }

    /**
     * Delete a single gallery image.
     */
    public function destroyImage(ProjectImage $image): JsonResponse|RedirectResponse
    {
        try {
            $this->uploadService->deleteImage($image);

            if (request()->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Gambar berhasil dihapus.']);
            }

            return back()->with('success', 'Gambar galeri berhasil dihapus.');
        } catch (Throwable $e) {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }

            return back()->with('error', 'Gagal menghapus gambar: ' . $e->getMessage());
        }
    }

    /**
     * Toggle a boolean field (is_published or is_featured).
     */
    public function toggle(Request $request, Project $project): JsonResponse|RedirectResponse
    {
        $field = $request->input('field', 'is_published');

        if (!in_array($field, ['is_published', 'is_featured'], true)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Field tidak valid.'], 400);
            }
            return back()->with('error', 'Field tidak valid.');
        }

        $project->{$field} = !$project->{$field};
        $project->save();

        $label = $field === 'is_published' ? 'Status Publikasi' : 'Status Unggulan';
        $statusStr = $project->{$field} ? 'diaktifkan' : 'dinonaktifkan';

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'field'   => $field,
                'value'   => $project->{$field},
                'message' => "{$label} berhasil {$statusStr}.",
            ]);
        }

        return back()->with('success', "{$label} berhasil {$statusStr}.");
    }

    /**
     * Reorder projects.
     */
    public function reorder(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'items'              => ['required', 'array'],
            'items.*.id'         => ['required', 'exists:projects,id'],
            'items.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($request->input('items') as $item) {
            Project::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Urutan proyek berhasil diperbarui.']);
        }

        return back()->with('success', 'Urutan proyek berhasil diperbarui.');
    }
}
