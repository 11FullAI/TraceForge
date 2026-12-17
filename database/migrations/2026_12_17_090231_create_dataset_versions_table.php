<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dataset_versions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dataset_id')
                ->constrained('datasets')
                ->cascadeOnDelete();

            $table->unsignedInteger('version_number');

            $table->string('stored_path', 500);

            $table->unsignedBigInteger('file_size')->default(0);

            $table->json('schema_snapshot')->nullable();
            $table->json('metadata')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('change_summary')->nullable();

            $table->timestamps();

            $table->unique(['dataset_id', 'version_number']);
            $table->index(['dataset_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataset_versions');
    }
};
