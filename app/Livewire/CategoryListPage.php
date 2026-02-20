<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;

class CategoryListPage extends Component
{
    public function render()
    {
        $categories = Category::ustKategoriler()->with('children')->get();

        return view('livewire.category-list-page', [
            'categories' => $categories,
        ])->layout('layouts.app', ['title' => 'Kategoriler']);
    }
}
