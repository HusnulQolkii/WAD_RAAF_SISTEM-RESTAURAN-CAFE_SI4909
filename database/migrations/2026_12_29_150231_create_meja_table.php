
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meja', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_meja', 20)->unique();
            $table->unsignedTinyInteger('kapasitas');
            $table->enum('area', ['Indoor', 'VIP']);
            $table->enum('status', ['Tersedia', 'Digunakan', 'Reserved']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meja');
    }
};
