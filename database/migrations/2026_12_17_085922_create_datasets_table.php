<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('datasets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('uploaded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->string('original_filename', 255);
            $table->string('stored_path', 500);

            $table->enum('format', [
                'csv',
                'json',
            ]);

            $table->unsignedBigInteger('file_size')->default(0);

            $table->enum('status', [
                'uploaded',
                'processing',
                'ready',
                'failed',
            ])->default('uploaded');

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['project_id', 'created_at']);
            $table->index(['project_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('datasets');
    }
};
