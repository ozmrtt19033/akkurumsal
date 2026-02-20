<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'etkin_urun_id',
        'category_id',
        'kategori_adi',
        'urun_kodu',
        'urun_kodgrup',
        'urun_isim',
        'urun_baslik',
        'urun_aciklama',
        'urun_renk',
        'urun_ebat',
        'sira',
        'ozellik',
        'imalat',
        'toplam_stok',
        'urun_fiyat',
        'urun_fiyat_virgul',
        'fiyat_kdv',
        'kirmiziurun',
        'urun_trase',
        'urun_trase_dosya_isim',
        'urun_trase_dosya_boyut',
        'katalog_sayfa_no',
        'resim1', 'resim2', 'resim3', 'resim4', 'resim5',
        'resim6', 'resim7', 'resim8', 'resim9',
        'md5',
    ];

    protected $casts = [
        'imalat' => 'boolean',
        'kirmiziurun' => 'boolean',
        'urun_fiyat' => 'decimal:2',
        'fiyat_kdv' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getAnaResimAttribute(): ?string
    {
        return $this->resim1 ?: $this->resim2;
    }

    public function getFiyatKdvliAttribute(): float
    {
        $fiyat = (float) $this->urun_fiyat;
        $kdv = (float) ($this->fiyat_kdv ?? 0);
        return round($fiyat * (1 + $kdv / 100), 2);
    }
}
