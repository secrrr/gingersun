<?php

use App\Models\Portofolio;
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
        Schema::create('portofolio_items', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Portofolio::class)->constrained()->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi');
            $table->text('url_youtube');
            $table->text('url_konten');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portofolio_items');
    }
};
