<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('etkin_kategori_id')->unique();
            $table->unsignedBigInteger('ustkategori_id')->default(0);
            $table->boolean('anasayfa_gosterim')->default(false);
            $table->unsignedInteger('anasayfa_sira')->default(0);
            $table->string('isim');
            $table->unsignedInteger('sira')->default(0);
            $table->text('aciklama')->nullable();
            $table->string('resim')->nullable();
            $table->string('kat_icon')->nullable();
            $table->string('md5', 32)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
