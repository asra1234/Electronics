<?php

namespace App\Livewire;

use App\Models\Brand;
use App\Models\catergory;
use App\Models\Product;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Products-A & S Electronics')]
class ProductsPage extends Component
{
    use WithPagination;
    public function render()
    {
        $productQuery= Product::query()->where('is_active',1);
        return view('livewire.products-page',[
            'products'=> $productQuery->paginate(6),
            'brands'=> Brand::where('is_active',1)->get(['id','name','slug']),
            'categories'=> catergory::where('is_active',1)->get(['id','name','slug']),
        ]);
    }
}
