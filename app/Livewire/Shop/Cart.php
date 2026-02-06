<?php

namespace App\Livewire\Shop;

use App\Support\Cart as CartStore;
use Livewire\Component;

class Cart extends Component
{
    public array $items = [];

    protected $listeners = [
        'cart-updated' => 'refreshCart',
    ];

    public function mount(): void
    {
        $this->refreshCart();
    }

    public function refreshCart(): void
    {
        $this->items = array_values(CartStore::all());
    }

    public function increment(int $productId): void
    {
        $item = $this->findItem($productId);
        if (! $item) {
            return;
        }

        CartStore::setQuantity($productId, $item['quantity'] + 1);
        $this->refreshCart();
    }

    public function decrement(int $productId): void
    {
        $item = $this->findItem($productId);
        if (! $item) {
            return;
        }

        CartStore::setQuantity($productId, $item['quantity'] - 1);
        $this->refreshCart();
    }

    public function remove(int $productId): void
    {
        CartStore::remove($productId);
        $this->refreshCart();
    }

    public function clear(): void
    {
        CartStore::clear();
        $this->refreshCart();
    }

    public function getTotalProperty(): float
    {
        return CartStore::total();
    }

    private function findItem(int $productId): ?array
    {
        foreach ($this->items as $item) {
            if ((int) $item['product_id'] === $productId) {
                return $item;
            }
        }

        return null;
    }

    public function render()
    {
        return view('livewire.shop.cart')->layout('layouts.shop');
    }
}
