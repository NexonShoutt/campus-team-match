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
        Schema::create('team_requests', function (Blueprint $table) {
            $table->id();
            // Siapa yang mengajak
            $table->unsignedBigInteger('from_user_id');
            // Siapa yang diajak
            $table->unsignedBigInteger('to_user_id');
            
            // Status ajakan: 'pending', 'accepted', 'rejected'
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            
            // Pesan singkat (opsional)
            $table->string('message')->nullable(); 
            
            $table->timestamps();

            // Relasi manual
            $table->foreign('from_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('to_user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_requests');
    }
};
