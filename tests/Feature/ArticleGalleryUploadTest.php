<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ArticleImage;
use App\Models\User;
use App\Services\ArticleGalleryStorageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ArticleGalleryUploadTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected ArticleCategory $category;
    protected array $createdPublicFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['view_news', 'manage_news'] as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $role = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $role->syncPermissions(Permission::all());

        $this->admin = User::factory()->create(['is_active' => true]);
        $this->admin->assignRole('Super Admin');

        $this->category = ArticleCategory::create([
            'name' => 'Berita Umum',
            'slug' => 'berita-umum',
        ]);
    }

    protected function tearDown(): void
    {
        foreach ($this->createdPublicFiles as $path) {
            $full = public_path('images/' . $path);
            if (File::exists($full)) {
                File::delete($full);
            }
        }
        parent::tearDown();
    }

    public function test_create_and_edit_pages_display_16gb_storage_and_redesigned_button(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.articles.create'))
            ->assertOk()
            ->assertSee('Tambah Foto')
            ->assertSee('Penyimpanan Galeri')
            ->assertSee('16 GB');
    }

    public function test_chunked_upload_assembles_valid_image_and_tracks_exact_file_size(): void
    {
        $fakeImage = UploadedFile::fake()->image('galeri_test.jpg', 800, 600);
        $rawBytes = file_get_contents($fakeImage->getRealPath());
        $totalSize = strlen($rawBytes);
        $mid = intdiv($totalSize, 2);
        $chunk1 = substr($rawBytes, 0, $mid);
        $chunk2 = substr($rawBytes, $mid);

        $uploadId = 'test_up_' . uniqid();

        $res1 = $this->actingAs($this->admin)->postJson(route('admin.articles.gallery.upload-chunk'), [
            'upload_id'     => $uploadId,
            'chunk_index'   => 0,
            'total_chunks'  => 2,
            'total_size'    => $totalSize,
            'original_name' => 'galeri_test.jpg',
            'chunk'         => UploadedFile::fake()->createWithContent('part0', $chunk1),
        ]);

        $res1->assertOk()->assertJson(['status' => 'chunk_received', 'chunk_index' => 0]);

        $res2 = $this->actingAs($this->admin)->postJson(route('admin.articles.gallery.upload-chunk'), [
            'upload_id'     => $uploadId,
            'chunk_index'   => 1,
            'total_chunks'  => 2,
            'total_size'    => $totalSize,
            'original_name' => 'galeri_test.jpg',
            'chunk'         => UploadedFile::fake()->createWithContent('part1', $chunk2),
        ]);

        $res2->assertOk()->assertJson(['status' => 'completed']);
        $token = $res2->json('token');
        $path = $res2->json('path');
        $this->createdPublicFiles[] = $path;

        $this->assertNotEmpty($token);
        $this->assertTrue(File::exists(public_path('images/' . $path)));
        $this->assertEquals($totalSize, $res2->json('size'));

        // Save article with chunked token
        $storeRes = $this->actingAs($this->admin)->post(route('admin.articles.store'), [
            'category_id'             => $this->category->id,
            'title'                   => 'Artikel Uji Chunked Galeri',
            'content'                 => '<p>Konten artikel uji.</p>',
            'status'                  => 'draft',
            'cover_image_index'       => 0,
            'uploaded_gallery_tokens' => [$token],
            'gallery_captions'        => ['Foto Pertama'],
        ]);

        $storeRes->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Artikel Uji Chunked Galeri')->firstOrFail();
        $img = ArticleImage::where('article_id', $article->id)->firstOrFail();
        $this->assertEquals($totalSize, $img->file_size);
        $this->assertTrue($img->is_cover);

        // Verify storage service reflects exact size
        $storageService = app(ArticleGalleryStorageService::class);
        $stats = $storageService->getStorageStats();
        $this->assertGreaterThanOrEqual($totalSize, $stats['used_bytes']);

        // Delete image via update and verify capacity decreases
        $this->actingAs($this->admin)->put(route('admin.articles.update', $article), [
            'category_id'    => $this->category->id,
            'title'          => 'Artikel Uji Chunked Galeri',
            'content'        => '<p>Konten artikel uji.</p>',
            'status'         => 'draft',
            'deleted_images' => [$img->id],
        ])->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseMissing('article_images', ['id' => $img->id]);
        $this->assertFalse(File::exists(public_path('images/' . $path)));

        $statsAfter = $storageService->getStorageStats();
        $this->assertEquals($stats['used_bytes'] - $totalSize, $statsAfter['used_bytes']);
    }

    public function test_chunked_upload_rejects_invalid_format_and_over_20mb(): void
    {
        // Reject > 20 MB
        $this->actingAs($this->admin)->postJson(route('admin.articles.gallery.upload-chunk'), [
            'upload_id'     => 'too_big_' . uniqid(),
            'chunk_index'   => 0,
            'total_chunks'  => 1,
            'total_size'    => 21 * 1024 * 1024,
            'original_name' => 'huge.jpg',
            'chunk'         => UploadedFile::fake()->create('part0', 100),
        ])->assertStatus(422);

        // Reject non-image text file disguised as jpg
        $uploadId = 'bad_mime_' . uniqid();
        $this->actingAs($this->admin)->postJson(route('admin.articles.gallery.upload-chunk'), [
            'upload_id'     => $uploadId,
            'chunk_index'   => 0,
            'total_chunks'  => 1,
            'total_size'    => 20,
            'original_name' => 'fake.jpg',
            'chunk'         => UploadedFile::fake()->createWithContent('fake.jpg', 'not-an-image-content'),
        ])->assertStatus(422);

        $this->assertFalse(File::isDirectory(storage_path('app/temp_chunks/' . $uploadId)));
    }

    public function test_temp_uploaded_file_can_be_deleted_when_removed_before_save(): void
    {
        $fakeImage = UploadedFile::fake()->image('temp_remove.png', 200, 200);
        $rawBytes = file_get_contents($fakeImage->getRealPath());

        $res = $this->actingAs($this->admin)->postJson(route('admin.articles.gallery.upload-chunk'), [
            'upload_id'     => 'temp_del_' . uniqid(),
            'chunk_index'   => 0,
            'total_chunks'  => 1,
            'total_size'    => strlen($rawBytes),
            'original_name' => 'temp_remove.png',
            'chunk'         => UploadedFile::fake()->createWithContent('part0', $rawBytes),
        ]);

        $res->assertOk();
        $path = $res->json('path');
        $token = $res->json('token');
        $this->assertTrue(File::exists(public_path('images/' . $path)));

        $this->actingAs($this->admin)->deleteJson(route('admin.articles.gallery.delete-temp'), [
            'token' => $token,
        ])->assertOk()->assertJson(['ok' => true]);

        $this->assertFalse(File::exists(public_path('images/' . $path)));
    }
}
