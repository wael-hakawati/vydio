<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('page_type', 32)->default('legal')->index();
            $table->boolean('is_published')->default(true)->index();
            $table->boolean('allow_ads')->default(false);
            $table->string('title_en', 180);
            $table->string('title_ar', 180);
            $table->string('meta_title_en', 180)->nullable();
            $table->string('meta_title_ar', 180)->nullable();
            $table->string('meta_description_en', 320)->nullable();
            $table->string('meta_description_ar', 320)->nullable();
            $table->longText('content_en');
            $table->longText('content_ar');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
