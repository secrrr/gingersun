<?php

use App\Models\Testimoni;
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
        Schema::create('testimoni_items', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Testimoni::class)->constrained()->cascadeOnDelete();
            $table->integer('jumlah_bintang');
            $table->text('deskripsi');
            $table->string('nama_testimoni');
            $table->string('jabatan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimoni_items');
    }
};
