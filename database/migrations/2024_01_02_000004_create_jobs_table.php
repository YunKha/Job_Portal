<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs_listing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('recruiter_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->string('location')->nullable();
            $table->enum('type', ['full-time', 'part-time', 'contract', 'internship'])->default('full-time');
            $table->enum('experience_level', ['entry', 'junior', 'mid', 'senior', 'lead'])->default('entry');
            $table->decimal('salary_min', 15, 2)->nullable();
            $table->decimal('salary_max', 15, 2)->nullable();
            $table->enum('status', ['open', 'closed', 'draft'])->default('open');
            $table->date('deadline')->nullable();
            $table->timestamps();

            $table->index('company_id');
            $table->index('recruiter_id');
            $table->index('status');
            $table->index('type');
            $table->index('location');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs_listing');
    }
};
