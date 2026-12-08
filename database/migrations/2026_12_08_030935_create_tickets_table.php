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
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
        $table->string('ticket_code')->unique(); // Contoh: APT-20261208-001
        $table->string('reporter_name');
        $table->string('reporter_contact'); // No WA atau Email pelapor
        $table->string('agency_name'); // Nama OPD / Instansi / Masyarakat
        $table->enum('priority', ['rendah', 'sedang', 'tinggi'])->default('sedang');
        $table->string('title');
        $table->text('description');
        $table->string('attachment')->nullable(); // Path foto bukti screenshot
        $table->enum('status', ['menunggu', 'diproses', 'selesai'])->default('menunggu');
        $table->softDeletes(); // Arsip aman saat dihapus admin
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
