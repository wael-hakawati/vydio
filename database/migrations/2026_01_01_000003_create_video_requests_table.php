<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('provider_slug', 64)->nullable()->index();
            $table->string('normalized_url', 2048);
            $table->string('url_hash', 64)->index();
            $table->string('action_type', 32)->default('inspect')->index();
            $table->string('status', 32)->index();
            $table->string('error_code', 64)->nullable()->index();
            $table->string('error_message', 500)->nullable();
            $table->unsignedInteger('response_time_ms')->default(0);
            $table->string('ip_hash', 64)->index();
            $table->string('locale', 8)->default('en');
            $table->json('metadata_summary')->nullable();
            $table->timestamps();

            $table->index(['created_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_requests');
    }
};
