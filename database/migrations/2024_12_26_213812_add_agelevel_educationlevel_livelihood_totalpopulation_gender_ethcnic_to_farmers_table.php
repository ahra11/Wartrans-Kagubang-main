<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            $table->string('age_level')->nullable()->after('address');
            $table->string('education_level')->nullable()->after('address');
            $table->string('livelihood')->nullable()->after('address');
            $table->string('total_population')->nullable()->after('address');
            $table->string('gender')->nullable()->after('address');
            $table->string('ethnic')->nullable()->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            $table->dropColumn('age_level');
            $table->dropColumn('education_level');
            $table->dropColumn('livelihood');
            $table->dropColumn('total_population');
            $table->dropColumn('gender');
            $table->dropColumn('ethnic');
        });
    }
};
