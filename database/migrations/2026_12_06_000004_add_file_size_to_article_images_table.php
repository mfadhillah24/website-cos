<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('article_images', 'file_size')) {
            Schema::table('article_images', function (Blueprint $table) {
                $table->unsignedBigInteger('file_size')->default(0)->after('image_path');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('article_images', 'file_size')) {
            Schema::table('article_images', function (Blueprint $table) {
                $table->dropColumn('file_size');
            });
        }
    }
};
