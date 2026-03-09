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
        Schema::create('internship_skill', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internship_id')->constrained()->onDelete('cascade');
            $table->foreignId('skill_id')->constrained()->onDelete('cascade');
            $table->boolean('is_mandatory')->default(false); // TRUE = Dealbreaker, FALSE = Bonus points
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('internship_skill');
    }
};
