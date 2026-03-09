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
        Schema::table('company_profiles', function (Blueprint $table) {
            // Only add 'website' if it doesn't already exist
            if (!Schema::hasColumn('company_profiles', 'website')) {
                $table->string('website')->nullable()->after('address');
            }

            // Only add 'logo_path' if it doesn't already exist
            if (!Schema::hasColumn('company_profiles', 'logo_path')) {
                $table->string('logo_path')->nullable()->after('website');
            }
        });
    }

    public function down()
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('company_profiles', 'website')) {
                $table->dropColumn('website');
            }
            // We won't drop logo_path here since it belonged to your original migration
        });
    }
};
