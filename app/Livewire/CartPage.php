<?php

namespace App\Livewire;


use App\Http\Controllers\CartController;
use App\Livewire\Reusable\Navbar;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Cart - A & S Electronics')]
class CartPage extends Component
{
    public $cart_items=[];
    public $grand_total;
    public function mount(){
        $this->cart_items=CartController::getCartItemsFromCookie();
        $this->grand_total=CartController::calculateGrandtotal($this->cart_items);
    }
    public function increaseQty($product_id){
        $this->cart_items=CartController::increamentQuantityToCartItem($product_id);
        $this->grand_total=CartController::calculateGrandtotal($this->cart_items);
    }
    public function decreaseQty($product_id){
        $this->cart_items=CartController::decreamentQuantityToCartItem($product_id);
        $this->grand_total=CartController::calculateGrandtotal($this->cart_items);
    }
    public function removeItem($product_id){
        $this->cart_items=CartController::removeCartItem($product_id);
        $this->grand_total=CartController::calculateGrandtotal($this->cart_items);
        $this->dispatch('update-cart-count',total_count:count($this->cart_items))->to(Navbar::class);
    }
    public function render()
    {
        return view('livewire.cart-page');
    }
}
