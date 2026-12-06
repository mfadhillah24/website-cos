<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ArticleImage;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Services\ArticleGalleryStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(protected ArticleGalleryStorageService $storageService)
    {
    }

    public function index(): View
    {
        $this->authorize('view_news');
        $articles = Article::with(['category', 'author'])->orderBy('created_at', 'desc')->get();
        return view('admin.articles.index', compact('articles'));
    }

    public function create(): View
    {
        $this->authorize('manage_news');
        $categories = ArticleCategory::all();
        $storageStats = $this->storageService->getStorageStats();
        return view('admin.articles.create', compact('categories', 'storageStats'));
    }

    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['author_id'] = Auth::id();
        // Slug dibuat otomatis oleh model (Article::boot → creating event)
        // tanpa timestamp, berdasarkan judul saja.

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        // Single thumbnail upload fallback
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = \Illuminate\Support\Str::random(40) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/articles'), $filename);
            $data['thumbnail'] = 'articles/' . $filename;
        }

        $article = Article::create($data);

        $this->attachGalleryItems($article, $request, true);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function show(Article $article): View
    {
        $this->authorize('view_news');
        $article->load(['category', 'author', 'images']);
        return view('admin.articles.show', compact('article'));
    }

    public function edit(Article $article): View
    {
        $this->authorize('manage_news');
        $categories = ArticleCategory::all();
        $article->load('images');
        $storageStats = $this->storageService->getStorageStats();
        return view('admin.articles.edit', compact('article', 'categories', 'storageStats'));
    }

    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->validated();

        // Perbarui slug ketika judul berubah (model juga menanganinya via
        // updating event, tetapi kita set eksplisit agar $data konsisten)
        if (isset($data['title']) && $data['title'] !== $article->title) {
            $data['slug'] = \App\Models\Article::generateUniqueSlug($data['title'], $article->id);
        }

        if ($data['status'] === 'published' && !$article->published_at) {
            $data['published_at'] = now();
        } elseif ($data['status'] === 'draft') {
            $data['published_at'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            // Optional: delete old thumbnail if it was NOT part of gallery
            // To be safe, we just update the path.
            $file = $request->file('thumbnail');
            $filename = \Illuminate\Support\Str::random(40) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/articles'), $filename);
            $data['thumbnail'] = 'articles/' . $filename;
        }

        $article->update($data);

        // Handle deleted images
        if ($request->has('deleted_images')) {
            $imagesToDelete = ArticleImage::where('article_id', $article->id)
                ->whereIn('id', $request->input('deleted_images'))
                ->get();
            
            foreach ($imagesToDelete as $img) {
                \Illuminate\Support\Facades\File::delete(public_path('images/' . $img->image_path));
                $img->delete();
            }
        }

        // Handle existing captions
        if ($request->has('existing_captions')) {
            foreach ($request->input('existing_captions') as $id => $caption) {
                ArticleImage::where('id', $id)->where('article_id', $article->id)->update(['caption' => $caption]);
            }
        }

        // Handle new gallery images (both chunked tokens and direct file fallback)
        $this->attachGalleryItems($article, $request, false);

        // Handle existing cover image change
        if ($request->filled('cover_image_id')) {
            $coverId = $request->input('cover_image_id');
            ArticleImage::where('article_id', $article->id)->update(['is_cover' => false]);
            $newCover = ArticleImage::where('article_id', $article->id)->where('id', $coverId)->first();
            if ($newCover) {
                $newCover->update(['is_cover' => true]);
                $article->update(['thumbnail' => $newCover->image_path]);
            }
        }

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->authorize('manage_news');
        
        $images = ArticleImage::where('article_id', $article->id)->get();
        foreach ($images as $img) {
            \Illuminate\Support\Facades\File::delete(public_path('images/' . $img->image_path));
            $img->delete();
        }

        if ($article->thumbnail) {
            \Illuminate\Support\Facades\File::delete(public_path('images/' . $article->thumbnail));
        }
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    public function uploadImage(Request $request)
    {
        $this->authorize('manage_news');
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,webp|max:20480',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = \Illuminate\Support\Str::random(40) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/articles/inline'), $filename);
            $path = 'articles/inline/' . $filename;
            return response()->json(['location' => asset('images/' . $path)]);
        }

        return response()->json(['error' => 'File not found'], 400);
    }

    public function galleryStorageStats(): JsonResponse
    {
        $this->authorize('manage_news');
        return response()->json($this->storageService->getStorageStats());
    }

    public function uploadGalleryChunk(Request $request): JsonResponse
    {
        $this->authorize('manage_news');

        $validated = $request->validate([
            'upload_id'     => ['required', 'string', 'max:64', 'regex:/^[A-Za-z0-9_-]+$/'],
            'chunk_index'   => ['required', 'integer', 'min:0'],
            'total_chunks'  => ['required', 'integer', 'min:1', 'max:100'],
            'total_size'    => ['required', 'integer', 'min:1', 'max:' . ArticleGalleryStorageService::MAX_FILE_SIZE_BYTES],
            'original_name' => ['required', 'string', 'max:255'],
            'chunk'         => ['required', 'file', 'max:5120'],
        ], [
            'total_size.max' => 'Ukuran foto melebihi batas maksimal 20 MB.',
            'chunk.required' => 'Bagian file (chunk) tidak ditemukan.',
        ]);

        $uploadId    = $validated['upload_id'];
        $chunkIndex  = (int) $validated['chunk_index'];
        $totalChunks = (int) $validated['total_chunks'];
        $totalSize   = (int) $validated['total_size'];

        if ($chunkIndex === 0) {
            $capacity = $this->storageService->hasCapacityFor($totalSize);
            if (!$capacity['allowed']) {
                return response()->json([
                    'message'       => $capacity['message'],
                    'storage_stats' => $capacity['stats'],
                ], 422);
            }
        }

        $chunkDir = storage_path('app/temp_chunks/' . $uploadId);
        File::ensureDirectoryExists($chunkDir);

        $request->file('chunk')->move($chunkDir, 'chunk_' . $chunkIndex);

        if ($chunkIndex + 1 < $totalChunks) {
            return response()->json([
                'status'      => 'chunk_received',
                'chunk_index' => $chunkIndex,
            ]);
        }

        // All chunks received — verify all parts exist
        for ($i = 0; $i < $totalChunks; $i++) {
            if (!File::exists($chunkDir . '/chunk_' . $i)) {
                File::deleteDirectory($chunkDir);
                return response()->json([
                    'message' => 'Upload gagal: bagian file tidak lengkap.',
                ], 422);
            }
        }

        $assembledPath = $chunkDir . '/assembled';
        $out = fopen($assembledPath, 'wb');
        if ($out === false) {
            File::deleteDirectory($chunkDir);
            return response()->json(['message' => 'Gagal menggabungkan bagian file di server.'], 500);
        }

        for ($i = 0; $i < $totalChunks; $i++) {
            $partPath = $chunkDir . '/chunk_' . $i;
            $in = fopen($partPath, 'rb');
            if ($in !== false) {
                stream_copy_to_stream($in, $out);
                fclose($in);
            }
        }
        fclose($out);

        $actualSize = File::size($assembledPath);
        if ($actualSize <= 0 || $actualSize > ArticleGalleryStorageService::MAX_FILE_SIZE_BYTES) {
            File::deleteDirectory($chunkDir);
            return response()->json([
                'message' => 'Ukuran foto hasil penggabungan melebihi batas maksimal 20 MB atau korup.',
            ], 422);
        }

        // Validate real MIME & image integrity
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($assembledPath);
        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowedMimes[$mime]) || @getimagesize($assembledPath) === false) {
            File::deleteDirectory($chunkDir);
            return response()->json([
                'message' => 'Format file tidak didukung. Gunakan gambar JPG, JPEG, PNG, atau WEBP yang valid.',
            ], 422);
        }

        $capacity = $this->storageService->hasCapacityFor($actualSize);
        if (!$capacity['allowed']) {
            File::deleteDirectory($chunkDir);
            return response()->json([
                'message'       => $capacity['message'],
                'storage_stats' => $capacity['stats'],
            ], 422);
        }

        $galleryDir = public_path('images/articles/gallery');
        File::ensureDirectoryExists($galleryDir);

        $ext = $allowedMimes[$mime];
        $filename = Str::random(40) . '.' . $ext;
        $relativePath = 'articles/gallery/' . $filename;
        $destPath = $galleryDir . '/' . $filename;

        if (!File::move($assembledPath, $destPath)) {
            File::deleteDirectory($chunkDir);
            return response()->json(['message' => 'Gagal menyimpan file gambar ke penyimpanan galeri.'], 500);
        }

        File::deleteDirectory($chunkDir);

        $token = Crypt::encryptString(json_encode([
            'path'          => $relativePath,
            'size'          => $actualSize,
            'original_name' => $validated['original_name'],
        ]));

        return response()->json([
            'status'        => 'completed',
            'token'         => $token,
            'path'          => $relativePath,
            'url'           => asset('images/' . $relativePath),
            'size'          => $actualSize,
            'original_name' => $validated['original_name'],
            'storage_stats' => $this->storageService->getStorageStats(),
        ]);
    }

    public function deleteTempGalleryFile(Request $request): JsonResponse
    {
        $this->authorize('manage_news');

        if ($request->filled('upload_id')) {
            $uploadId = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $request->input('upload_id'));
            if ($uploadId !== '') {
                File::deleteDirectory(storage_path('app/temp_chunks/' . $uploadId));
            }
        }

        if ($request->filled('token')) {
            try {
                $payload = json_decode(Crypt::decryptString($request->input('token')), true);
                $path = $payload['path'] ?? null;

                if ($path && Str::startsWith($path, 'articles/gallery/')) {
                    $isAttached = ArticleImage::where('image_path', $path)->exists();
                    if (!$isAttached) {
                        File::delete(public_path('images/' . $path));
                    }
                }
            } catch (\Throwable) {
                // Ignore invalid token
            }
        }

        return response()->json([
            'ok'            => true,
            'storage_stats' => $this->storageService->getStorageStats(),
        ]);
    }

    protected function attachGalleryItems(Article $article, Request $request, bool $isCreate): void
    {
        $coverIndex = $request->input('cover_image_index');
        if ($isCreate && ($coverIndex === null || $coverIndex === '')) {
            $coverIndex = 0;
        }

        $captions = $request->input('gallery_captions', []);
        $maxSort = $isCreate ? -1 : (ArticleImage::where('article_id', $article->id)->max('sort_order') ?? -1);

        $tokens = $request->input('uploaded_gallery_tokens', []);
        if (is_array($tokens) && count($tokens) > 0) {
            foreach ($tokens as $index => $token) {
                try {
                    $payload = json_decode(Crypt::decryptString($token), true);
                } catch (\Throwable) {
                    continue;
                }

                $path = $payload['path'] ?? null;
                if (!$path || !Str::startsWith($path, 'articles/gallery/') || !File::exists(public_path('images/' . $path))) {
                    continue;
                }

                $fileSize = (int) ($payload['size'] ?? File::size(public_path('images/' . $path)));
                $isCover = ($coverIndex !== null && $coverIndex !== '' && (int) $index === (int) $coverIndex);
                $maxSort++;

                $newImage = ArticleImage::create([
                    'article_id' => $article->id,
                    'image_path' => $path,
                    'file_size'  => $fileSize,
                    'is_cover'   => $isCover,
                    'caption'    => $captions[$index] ?? null,
                    'sort_order' => $maxSort,
                ]);

                if ($isCover) {
                    ArticleImage::where('article_id', $article->id)->where('id', '!=', $newImage->id)->update(['is_cover' => false]);
                    $article->update(['thumbnail' => $path]);
                }
            }
            return;
        }

        // Direct multipart fallback (when chunked upload was not used)
        if ($request->hasFile('gallery_images')) {
            File::ensureDirectoryExists(public_path('images/articles/gallery'));
            foreach ($request->file('gallery_images') as $index => $file) {
                $fileSize = (int) $file->getSize();
                $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/articles/gallery'), $filename);
                $path = 'articles/gallery/' . $filename;
                $isCover = ($coverIndex !== null && $coverIndex !== '' && (int) $index === (int) $coverIndex);
                $maxSort++;

                $newImage = ArticleImage::create([
                    'article_id' => $article->id,
                    'image_path' => $path,
                    'file_size'  => $fileSize,
                    'is_cover'   => $isCover,
                    'caption'    => $captions[$index] ?? null,
                    'sort_order' => $maxSort,
                ]);

                if ($isCover) {
                    ArticleImage::where('article_id', $article->id)->where('id', '!=', $newImage->id)->update(['is_cover' => false]);
                    $article->update(['thumbnail' => $path]);
                }
            }
        }
    }
}
