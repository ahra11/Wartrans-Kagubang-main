<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * table data petani
     */
    public function up(): void
    {
        Schema::create('farmers', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->string('name')->unique();
            $table->string('email')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('nik');
            $table->string('ktp');
            $table->string('kk');
            $table->string('address')->nullable();
            $table->string('age_level')->nullable();
            $table->string('education_level')->nullable();
            $table->string('livelihood')->nullable();
            $table->string('total_population')->nullable();
            $table->string('gender')->nullable();
            $table->string('ethnic')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('farmer_group')->nullable();
            $table->enum('status', ['true', 'false']);
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};
