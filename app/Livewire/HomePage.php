<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class HomePage extends Component
{
    use WithPagination;

    public function render()
    {
        $categories = Category::anasayfa()->take(12)->get();
        $featuredProducts = Product::with('category')
            ->where('toplam_stok', '>', 0)
            ->orderBy('sira')
            ->take(8)
            ->get();

        return view('livewire.home-page', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
        ])->layout('layouts.app', ['title' => 'Anasayfa']);
    }
}
