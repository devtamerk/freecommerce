<?php

namespace App\Livewire\Shop;

use App\Support\Cart;
use Livewire\Component;

class CartCount extends Component
{
    protected $listeners = [
        'cart-updated' => '$refresh',
    ];

    public function render()
    {
        return view('livewire.shop.cart-count', [
            'count' => Cart::count(),
        ]);
    }
}
