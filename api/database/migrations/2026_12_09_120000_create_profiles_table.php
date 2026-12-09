<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('goal');
            $table->string('level');
            $table->unsignedTinyInteger('sessions_per_week');
            $table->unsignedSmallInteger('session_duration_minutes');
            $table->date('birth_date');
            $table->decimal('weight_kg', 5, 1);
            $table->unsignedSmallInteger('height_cm');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
