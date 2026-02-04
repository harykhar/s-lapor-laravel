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
    Schema::create('reports', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Pelapor
        
        // TAMBAHAN: Siapa teknisinya? (Boleh kosong di awal/nullable)
        $table->foreignId('technician_id')->nullable()->constrained('users')->onDelete('set null');
        
        $table->string('subject');
        $table->string('location');
        $table->text('description');
        $table->string('image')->nullable();
        $table->enum('status', ['pending', 'process', 'completed', 'rejected'])->default('pending');
        $table->text('admin_feedback')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
