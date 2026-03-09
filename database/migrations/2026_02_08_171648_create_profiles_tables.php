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
    // 1. Student Profiles (Linked to User)
    Schema::create('student_profiles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // If user is deleted, delete profile
        $table->string('university')->nullable();
        $table->decimal('cgpa', 3, 2)->nullable(); // e.g., 3.50
        $table->date('graduation_date')->nullable();
        $table->text('bio')->nullable();
        $table->string('resume_path')->nullable(); // For PDF uploads
        $table->string('portfolio_url')->nullable();
        $table->timestamps();
    });

    // 2. Company Profiles (Linked to User)
    Schema::create('company_profiles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('company_name');
        $table->string('registration_number')->nullable(); // SSM Number
        $table->string('industry')->nullable(); // e.g., "Software"
        $table->text('address')->nullable();
        $table->string('website_url')->nullable();
        $table->string('logo_path')->nullable();
        $table->boolean('is_verified')->default(false); // Admin must approve later
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles_tables');
    }
};
