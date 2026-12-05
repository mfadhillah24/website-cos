<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProjectUploadService
{
    protected string $disk = 'public';

    /**
     * Upload cover image and delete old cover if provided.
     */
    public function uploadCover(UploadedFile $file, ?string $oldPath = null): string
    {
        $path = $file->store('projects/covers', $this->disk);

        if ($oldPath && Storage::disk($this->disk)->exists($oldPath)) {
            Storage::disk($this->disk)->delete($oldPath);
        }

        return $path;
    }

    /**
     * Upload multiple gallery images and associate with project.
     *
     * @param Project $project
     * @param UploadedFile[] $files
     * @param array $captions
     * @return ProjectImage[]
     * @throws Throwable
     */
    public function uploadGallery(Project $project, array $files, array $captions = []): array
    {
        $storedPaths = [];
        $createdImages = [];

        try {
            $maxOrder = (int) $project->images()->max('sort_order');

            foreach ($files as $index => $file) {
                if (!$file instanceof UploadedFile) {
                    continue;
                }

                $path = $file->store('projects/gallery', $this->disk);
                $storedPaths[] = $path;

                $caption = $captions[$index] ?? null;
                $maxOrder++;

                $image = $project->images()->create([
                    'path'       => $path,
                    'caption'    => $caption,
                    'sort_order' => $maxOrder,
                ]);

                $createdImages[] = $image;
            }

            return $createdImages;
        } catch (Throwable $e) {
            // Cleanup any files uploaded during this failed batch
            foreach ($storedPaths as $failedPath) {
                if (Storage::disk($this->disk)->exists($failedPath)) {
                    Storage::disk($this->disk)->delete($failedPath);
                }
            }
            throw $e;
        }
    }

    /**
     * Delete a single cover file.
     */
    public function deleteCover(?string $path): void
    {
        if ($path && Storage::disk($this->disk)->exists($path)) {
            Storage::disk($this->disk)->delete($path);
        }
    }

    /**
     * Delete a single gallery image file and database record.
     */
    public function deleteImage(ProjectImage $image): void
    {
        if ($image->path && Storage::disk($this->disk)->exists($image->path)) {
            Storage::disk($this->disk)->delete($image->path);
        }

        $image->delete();
    }

    /**
     * Delete all storage files for a project (cover + gallery).
     */
    public function deleteAllProjectFiles(Project $project): void
    {
        if ($project->cover_image && Storage::disk($this->disk)->exists($project->cover_image)) {
            Storage::disk($this->disk)->delete($project->cover_image);
        }

        foreach ($project->images as $image) {
            if ($image->path && Storage::disk($this->disk)->exists($image->path)) {
                Storage::disk($this->disk)->delete($image->path);
            }
        }
    }
}
