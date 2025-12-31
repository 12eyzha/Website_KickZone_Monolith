<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->string('city');
            $table->string('province');
            $table->decimal('price_per_hour', 10, 2);
            $table->integer('rating')->default(0);
            $table->integer('review_count')->default(0);
            $table->integer('popularity')->default(0);
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->json('facilities')->nullable();
            $table->time('open_time');
            $table->time('close_time');
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venues');
    }
};