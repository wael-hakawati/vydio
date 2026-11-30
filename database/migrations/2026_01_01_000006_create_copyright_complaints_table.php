<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('copyright_complaints', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 32)->unique();
            $table->string('claimant_name', 150);
            $table->string('claimant_email', 180);
            $table->string('organization', 180)->nullable();
            $table->string('target_url', 2048);
            $table->text('copyrighted_work_description');
            $table->boolean('good_faith_statement')->default(false);
            $table->boolean('accuracy_statement')->default(false);
            $table->string('signature', 150);
            $table->string('status', 32)->default('pending')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip_hash', 64)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('copyright_complaints');
    }
};
