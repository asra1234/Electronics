<?php

namespace App\Livewire;

use App\Http\Controllers\CartController;
use App\Mail\Orderplaced;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Title;
use Livewire\Component;
use Stripe\Checkout\Session;
use Stripe\Stripe;

#[Title('Checkout')]
class CheckoutPage extends Component
{
    public $first_name;
    public $last_name;
    public $phone;
    public $street_address;
    public $city;
    public $state;
    public $zip_code;
    public $payment_method;

    public function mount(){
        $cart_items=CartController::getCartItemsFromCookie();
        if (count($cart_items)==0) {
            return redirect('/products');
        }
        if (!Auth::check()) {
            // User is logged in, redirect to the checkout page
            return redirect()->route('login');
             // Assuming you have a checkout Blade view

        }
    }
    public function placeOrder(){

        $this->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'phone' => 'required',
            'street_address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'zip_code' => 'required',
            'payment_method' => 'required',

        ]);

        $cart_items=CartController::getCartItemsFromCookie();
        $line_items=[];
        foreach ($cart_items as $item) {
            $line_items[]=[
                'price_data'=>[
                    'currency'=>'LKR',
                    'unit_amount'=>$item['unit_amount']*100,
                    'product_data'=>[
                        'name'=>$item['name'],
                    ]
                ],
                'quantity'=>$item['quantity'],
            ];
        }
        $order=new Order();
        $order->user_id=auth()->user()->id;
        $order->grand_total=CartController::calculateGrandtotal($cart_items);
        $order->payment_method=$this->payment_method;
        $order->payment_status='pending';
        $order->status='new';
        $order->currency='LKR';
        $order->shipping_amount=0;
        $order->shipping_method='none';
        $order->notes='Order placed by '.auth()->user()->name;

        $redirect_url='';
        if ($this->payment_method=='stripe') {
           Stripe::setApiKey(env('STRIPE_SECRET'));
           $sessionCheckout=Session::create([
            'payment_method_types'=>['card'],
            'customer_email'=>auth()->user()->email,
            'line_items'=>$line_items,
            'mode'=>'payment',
            'success_url'=>route('success'). '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'=>route('cancel'),
           ]);
           $redirect_url=$sessionCheckout->url;
        } else {
            $redirect_url=route('success');
        }
        $order->save();
        $order->items()->createMany($cart_items);
        CartController::clearCartItems();
        // Mail::to(request()->user())->send(new Orderplaced($order));
        return redirect($redirect_url);

        }


    public function render()
    {
        $cart_items=CartController::getCartItemsFromCookie();
        $grand_total=CartController::calculateGrandtotal($cart_items);
        return view('livewire.checkout-page',[
            'cart_items'=> $cart_items,
            'grand_total'=> $grand_total
        ]);
    }
}
