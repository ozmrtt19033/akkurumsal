<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\EtkinPromosyonService;
use Livewire\Component;

class ProductDetailPage extends Component
{
    public Product $product;

    public ?int $liveToplamStok = null;
    public ?float $liveFiyat = null;
    public bool $loadingLive = false;

    public function mount(Product $product)
    {
        $this->product = $product;
        $this->liveToplamStok = $product->toplam_stok;
        $this->liveFiyat = (float) $product->urun_fiyat;
    }

    public function refreshStokFiyat(EtkinPromosyonService $api)
    {
        $this->loadingLive = true;
        $data = $api->getTekilStokFiyat((int) $this->product->etkin_urun_id);
        $this->loadingLive = false;

        if (! empty($data['toplam_stok'])) {
            $this->liveToplamStok = (int) $data['toplam_stok'];
        }
        if (isset($data['urun_fiyat'])) {
            $this->liveFiyat = (float) $data['urun_fiyat'];
        }
    }

    public function render()
    {
        return view('livewire.product-detail-page')
            ->layout('layouts.app', ['title' => $this->product->urun_isim]);
    }
}
