<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('key', 40)->unique();
            $table->string('name');
            $table->string('label');
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->enum('category', ['corporal', 'pack', 'facial', 'makeup'])->index();
            $table->unsignedTinyInteger('sessions')->default(1);
            $table->decimal('price', 8, 2);
            $table->decimal('regular_price', 8, 2)->nullable();
            $table->text('description')->nullable();
            $table->json('includes')->nullable();
            $table->json('zones')->nullable();
            $table->string('technology')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_package')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
