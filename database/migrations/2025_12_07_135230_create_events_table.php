<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('category'); // Mini Soccer, Pulsai, dll
            $table->string('level'); // Beginner, Intermediate, Pro
            $table->date('event_date');
            $table->string('event_time'); // Format: "9:00 – 17:00"
            $table->string('location');
            $table->text('description');
            $table->string('image')->nullable();
            $table->integer('participant_count')->default(0);
            $table->integer('max_participants')->default(20);
            $table->decimal('price', 10, 2)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};