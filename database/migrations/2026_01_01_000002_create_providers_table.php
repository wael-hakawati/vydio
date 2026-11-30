<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('providers', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 64)->unique();
            $table->string('name', 100);
            $table->boolean('is_enabled')->default(true)->index();
            $table->boolean('downloads_enabled')->default(false);
            $table->boolean('requires_authorization')->default(true);
            $table->json('allowed_domains');
            $table->text('compliance_notice_en')->nullable();
            $table->text('compliance_notice_ar')->nullable();
            $table->json('config')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('providers');
    }
};
