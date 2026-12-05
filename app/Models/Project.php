<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'description',
        'status',
        'stack',
        'features',
        'icon',
        'accent',
        'cover_image',
        'repo_url',
        'demo_url',
        'sort_order',
        'is_published',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'stack'        => 'array',
            'features'     => 'array',
            'is_published' => 'boolean',
            'is_featured'  => 'boolean',
            'sort_order'   => 'integer',
        ];
    }

    /**
     * Get route key name for implicit binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Project gallery images relationship.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order', 'asc');
    }

    /**
     * Scope a query to only include published projects.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope a query to only include featured projects.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Accessor for full cover image URL.
     */
    public function getCoverUrlAttribute(): ?string
    {
        if (empty($this->cover_image)) {
            return null;
        }

        if (Str::startsWith($this->cover_image, ['http://', 'https://'])) {
            return $this->cover_image;
        }

        if (Storage::disk('public')->exists($this->cover_image)) {
            return Storage::disk('public')->url($this->cover_image);
        }

        return asset('storage/' . ltrim($this->cover_image, '/'));
    }

    /**
     * Accessor to get accent configuration.
     */
    public function getAccentConfigAttribute(): array
    {
        $accents = config('project.accents', []);
        return $accents[$this->accent] ?? ($accents['blue'] ?? [
            'name'      => 'Blue',
            'bg'        => '#E6F1FB',
            'text'      => '#0C447C',
            'primary'   => '#1E7FE0',
            'border'    => '#B5D8F7',
            'badge_bg'  => 'bg-blue-50',
            'badge_txt' => 'text-blue-700',
            'badge_bdr' => 'border-blue-200',
        ]);
    }

    /**
     * Accessor to get status configuration.
     */
    public function getStatusConfigAttribute(): array
    {
        $statuses = config('project.statuses', []);
        return $statuses[$this->status] ?? [
            'label' => $this->status ?? 'Direncanakan',
            'badge' => 'bg-gray-100 text-gray-700 border-gray-300',
            'dot'   => 'bg-gray-400',
        ];
    }

    /**
     * Generate unique slug for a project.
     */
    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        if (empty($baseSlug)) {
            $baseSlug = 'proyek-' . Str::random(6);
        }

        $slug = $baseSlug;
        $counter = 1;

        while (static::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $counter++;
            $slug = "{$baseSlug}-{$counter}";
        }

        return $slug;
    }
}
