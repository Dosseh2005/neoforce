<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('body_zones', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('user_sensitive_zones', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('body_zone_id')->constrained()->cascadeOnDelete();
            $table->primary(['user_id', 'body_zone_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_sensitive_zones');
        Schema::dropIfExists('body_zones');
    }
};
