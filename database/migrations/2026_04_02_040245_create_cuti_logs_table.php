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
        Schema::create('cuti_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cuti_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained(); 
            $table->string('status_sesudah'); 
            $table->text('catatan')->nullable();
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuti_logs');
    }
};
