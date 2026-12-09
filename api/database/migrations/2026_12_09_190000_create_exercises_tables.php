<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('difficulty');
            $table->text('description')->nullable();
            $table->json('steps')->nullable();
            $table->json('tips')->nullable();
            $table->json('common_mistakes')->nullable();
            $table->string('image_url')->nullable();
            $table->string('image_author')->nullable();
            $table->string('image_license')->nullable();
            $table->string('source')->default('neoforce');
            $table->unsignedInteger('source_id')->nullable();
            $table->timestamps();

            $table->unique(['source', 'source_id']);
        });

        Schema::create('exercise_muscle', function (Blueprint $table) {
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->foreignId('muscle_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_primary')->default(true);
            $table->primary(['exercise_id', 'muscle_id']);
        });

        Schema::create('exercise_equipment', function (Blueprint $table) {
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->primary(['exercise_id', 'equipment_id']);
        });

        Schema::create('exercise_body_zone', function (Blueprint $table) {
            $table->foreignId('exercise_id')->constrained()->cascadeOnDelete();
            $table->foreignId('body_zone_id')->constrained()->cascadeOnDelete();
            $table->primary(['exercise_id', 'body_zone_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercise_body_zone');
        Schema::dropIfExists('exercise_equipment');
        Schema::dropIfExists('exercise_muscle');
        Schema::dropIfExists('exercises');
    }
};
