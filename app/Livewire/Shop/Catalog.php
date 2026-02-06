<?php

namespace App\Livewire\Shop;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use App\Support\Cart;
use Livewire\Component;
use Livewire\WithPagination;

class Catalog extends Component
{
    use WithPagination;

    public string $category = 'all';
    public string $search = '';
    public string $sort = 'newest';
    public int $perPage = 9;

    protected $queryString = [
        'category' => ['except' => 'all'],
        'search' => ['except' => ''],
        'sort' => ['except' => 'newest'],
        'page' => ['except' => 1],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function addToCart(int $productId): void
    {
        $product = Product::query()
            ->whereKey($productId)
            ->where('is_active', true)
            ->first();

        if (! $product) {
            $this->addError('cart', 'Ürün bulunamadı.');
            return;
        }

        Cart::add($product, 1);
        session()->flash('message', 'Ürün sepete eklendi.');
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $query = Product::query()
            ->where('is_active', true)
            ->with(['category', 'images']);

        if ($this->category !== 'all') {
            $query->whereHas('category', function ($builder) {
                $builder->where('slug', $this->category);
            });
        }

        if ($this->search !== '') {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->sort === 'price_asc') {
            $query->orderBy('price');
        } elseif ($this->sort === 'price_desc') {
            $query->orderByDesc('price');
        } else {
            $query->orderByDesc('created_at');
        }

        return view('livewire.shop.catalog', [
            'categories' => $categories,
            'products' => $query->paginate($this->perPage),
            'sliders' => Slider::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'brands' => Brand::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ])->layout('layouts.shop');
    }
}
