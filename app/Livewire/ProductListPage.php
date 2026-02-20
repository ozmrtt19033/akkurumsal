<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ProductListPage extends Component
{
    use WithPagination;

    public function render()
    {
        $query = Product::with('category')->orderBy('sira');
        if ($q = request('q')) {
            $query->where(function ($qry) use ($q) {
                $qry->where('urun_isim', 'like', '%' . $q . '%')
                    ->orWhere('urun_kodu', 'like', '%' . $q . '%');
            });
        }
        $products = $query->paginate(12)->withQueryString();
        $sidebarCategories = Category::ustKategoriler()->with('children')->get();

        return view('livewire.product-list-page', [
            'products' => $products,
            'sidebarCategories' => $sidebarCategories,
        ])->layout('layouts.app', ['title' => 'Tüm Ürünler']);
    }
}
