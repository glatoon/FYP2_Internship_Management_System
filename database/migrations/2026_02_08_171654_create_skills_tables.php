<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    // 1. The Master List of Skills (e.g., "Java", "Communication")
    Schema::create('skills', function (Blueprint $table) {
        $table->id();
        $table->string('name')->unique(); // No duplicates allowed
        $table->string('category')->default('General'); // e.g., 'Language', 'Framework'
        $table->timestamps();
    });

    // 2. The Pivot Table (Links Students <-> Skills)
    Schema::create('skill_user', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('skill_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skills_tables');
    }
};
