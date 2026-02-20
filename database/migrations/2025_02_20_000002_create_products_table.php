<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('etkin_urun_id')->unique();
            $table->unsignedBigInteger('category_id');
            $table->string('kategori_adi')->nullable();
            $table->string('urun_kodu')->nullable();
            $table->string('urun_kodgrup')->nullable();
            $table->string('urun_isim');
            $table->string('urun_baslik')->nullable();
            $table->text('urun_aciklama')->nullable();
            $table->string('urun_renk')->nullable();
            $table->string('urun_ebat')->nullable();
            $table->unsignedInteger('sira')->default(0);
            $table->string('ozellik')->nullable();
            $table->boolean('imalat')->default(false);
            $table->unsignedInteger('toplam_stok')->default(0);
            $table->decimal('urun_fiyat', 12, 2)->default(0);
            $table->string('urun_fiyat_virgul')->nullable();
            $table->decimal('fiyat_kdv', 5, 2)->nullable();
            $table->boolean('kirmiziurun')->default(false);
            $table->string('urun_trase')->nullable();
            $table->string('urun_trase_dosya_isim')->nullable();
            $table->unsignedBigInteger('urun_trase_dosya_boyut')->nullable();
            $table->unsignedInteger('katalog_sayfa_no')->nullable();
            $table->string('resim1')->nullable();
            $table->string('resim2')->nullable();
            $table->string('resim3')->nullable();
            $table->string('resim4')->nullable();
            $table->string('resim5')->nullable();
            $table->string('resim6')->nullable();
            $table->string('resim7')->nullable();
            $table->string('resim8')->nullable();
            $table->string('resim9')->nullable();
            $table->string('md5', 32)->nullable();
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->index(['category_id', 'sira']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
