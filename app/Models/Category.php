<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'etkin_kategori_id',
        'ustkategori_id',
        'anasayfa_gosterim',
        'anasayfa_sira',
        'isim',
        'sira',
        'aciklama',
        'resim',
        'kat_icon',
        'md5',
    ];

    protected $casts = [
        'anasayfa_gosterim' => 'boolean',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function parent(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class, 'ustkategori_id', 'etkin_kategori_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'ustkategori_id', 'etkin_kategori_id');
    }

    public function scopeAnasayfa($query)
    {
        return $query->where('anasayfa_gosterim', true)->orderBy('anasayfa_sira');
    }

    public function scopeUstKategoriler($query)
    {
        return $query->where('ustkategori_id', 0)->orderBy('sira');
    }
}
