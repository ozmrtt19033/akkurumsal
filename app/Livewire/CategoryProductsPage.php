<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryProductsPage extends Component
{
    use WithPagination;

    public Category $category;

    public function mount(Category $category)
    {
        $this->category = $category;
    }

    public function render()
    {
        $products = Product::where('category_id', $this->category->id)
            ->orderBy('sira')
            ->paginate(12);

        $sidebarCategories = Category::ustKategoriler()->with('children')->get();

        return view('livewire.category-products-page', [
            'products' => $products,
            'sidebarCategories' => $sidebarCategories,
        ])->layout('layouts.app', ['title' => $this->category->isim]);
    }
}
