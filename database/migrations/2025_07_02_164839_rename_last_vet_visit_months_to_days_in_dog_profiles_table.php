<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('dog_profiles', function (Blueprint $table) {
            $table->integer('last_vet_visit_days')->after('activity_level')->nullable();
            $table->dropColumn('last_vet_visit_months');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dog_profiles', function (Blueprint $table) {
            $table->integer('last_vet_visit_months')->after('activity_level')->nullable();
            $table->dropColumn('last_vet_visit_days');
        });
    }
};
