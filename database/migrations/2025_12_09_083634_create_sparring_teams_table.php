<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sparring_teams', function (Blueprint $table) {
            $table->id();
            $table->string('team_name');
            $table->integer('level'); // 1-5
            $table->string('skill_level'); // Beginner, Intermediate, Advanced
            $table->date('match_date');
            $table->string('match_time'); // Format: "9:00 - 17:00"
            $table->string('location');
            $table->text('description')->nullable();
            $table->integer('member_count')->default(0);
            $table->integer('max_members')->default(5);
            $table->boolean('is_active')->default(true);
            $table->string('contact_method')->default('whatsapp');
            $table->string('contact_info');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sparring_teams');
    }
};