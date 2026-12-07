<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cabins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 60);
            $table->unsignedBigInteger('price_per_night');
            $table->unsignedTinyInteger('max_guests')->default(2);
            $table->unsignedSmallInteger('size_sqm')->default(35);
            $table->string('view_type', 100);
            $table->text('description');
            $table->json('facilities')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cabins');
    }
};
