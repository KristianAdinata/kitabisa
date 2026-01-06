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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Pembuat campaign
            $table->string('title');
            $table->string('slug')->unique(); // Untuk link (misal: kitabisa.com/bantu-anak)
            $table->text('description');
            $table->decimal('target_amount', 15, 2); // Target donasi (Rp)
            $table->date('deadline'); // Batas waktu
            $table->enum('status', ['active', 'closed'])->default('active');
            $table->string('image')->nullable(); // Foto banner
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
