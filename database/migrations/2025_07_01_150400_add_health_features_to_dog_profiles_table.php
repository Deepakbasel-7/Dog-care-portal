<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('dog_profiles', function (Blueprint $table) {
            $table->string('eating_habit')->nullable();
            $table->string('activity_level')->nullable();
            $table->integer('last_vet_visit_months')->nullable(); // Months since last vet visit
        });
    }

    public function down()
    {
        Schema::table('dog_profiles', function (Blueprint $table) {
            $table->dropColumn(['eating_habit', 'activity_level', 'last_vet_visit_months']);
        });
    }

};
