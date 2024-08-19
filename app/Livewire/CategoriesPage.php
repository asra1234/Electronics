<?php

namespace App\Livewire;

use App\Models\catergory;
use Livewire\Attributes\Title;
use Livewire\Component;
#[Title('Catogories - A & S Electronic Shop')]
class CategoriesPage extends Component
{
    public function render()
    {
        $categories=catergory::where('is_active',1)->get();
        return view('livewire.categories-page',[
            'categories'=>$categories
        ]);
    }
}
