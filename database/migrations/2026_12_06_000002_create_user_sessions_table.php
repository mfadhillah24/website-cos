<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('session_hash', 64)->index();
            $table->string('username', 150);
            $table->string('user_role', 150)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('browser', 100)->nullable();
            $table->string('os', 100)->nullable();
            $table->timestamp('login_at')->index();
            $table->timestamp('last_activity_at')->index();
            $table->timestamp('logout_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->string('status', 30)->default('active')->index(); // active, logged_out, expired, terminated
            $table->foreignId('terminated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_sessions');
    }
};
