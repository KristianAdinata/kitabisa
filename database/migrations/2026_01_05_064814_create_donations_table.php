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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique(); // Kode unik: INV-001
            $table->foreignId('campaign_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Donatur
            $table->decimal('amount', 15, 2); // Jumlah donasi
            $table->enum('status', ['pending', 'paid', 'failed'])->default('pending'); 
            $table->string('payment_method')->nullable(); // Transfer, E-wallet, dll
            $table->text('notes')->nullable(); // Doa donatur
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
