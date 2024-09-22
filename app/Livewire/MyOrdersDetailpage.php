<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use Livewire\Attributes\Title;
use Livewire\Component;
#[Title('Order Details')]
class MyOrdersDetailpage extends Component
{
    public $order_id;
    public function mount($order_id){
        $this->order_id=$order_id;
    }
    public function render()
    {
        $order_items=OrderItem::with(['products', 'orders'])->where('order_id',$this->order_id)->get();
        $order = Order::where('id',$this->order_id)->first();
        // $item = $order_items->first();
        return view('livewire.my-orders-detailpage',[
            'order_items'=>$order_items,
            'order'=>$order,
            // 'item' => $item
        ]);
    }
}
