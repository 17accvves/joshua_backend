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
        Schema::create('qa_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('modality_id')->constrained('modalities')->onDelete('cascade');
            $table->string('status'); // Lulus, Kalibrasi Ulang, Pemeliharaan, dll
            $table->text('notes')->nullable();
            $table->string('person')->nullable(); // Or user_id if we want to link to users
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qa_logs');
    }
};
