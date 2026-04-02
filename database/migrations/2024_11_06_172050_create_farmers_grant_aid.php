<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * petani yang mendapatkan hibah dan status nya apa
     */
    public function up(): void
    {
        Schema::dropIfExists('farmers_grant_aids');
        Schema::create('farmers_grant_aids', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('farmer')->constrained(
                table: 'farmers',
                indexName: 'farmer_grant_aid_farmer_id'
            );
            $table->foreignId('grant_aid')->constrained(
                table: 'grant_aids',
                indexName: 'farmer_grant_aid_grant_aids_id'
            );
            $table->enum('status', ['true', 'false']);
            $table->date('date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmers_grant_aids');
    }
};
