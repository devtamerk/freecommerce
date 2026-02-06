<?php

namespace App\Livewire\Shop;

use App\Models\Category;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CatalogPage extends Component
{
    public string $category = 'all';
    public string $search = '';
    public string $sort = 'smart';
    public int $perPage = 12;
    public int $pageStep = 12;
    public ?int $priceMax = null;

    protected $queryString = [
        'category' => ['except' => 'all'],
        'search' => ['except' => ''],
        'sort' => ['except' => 'smart'],
        'priceMax' => ['except' => null],
    ];

    public function mount(): void
    {
        if ($this->priceMax === null) {
            $this->priceMax = $this->getMaxAvailablePrice();
        }
    }

    public function updatingCategory(): void
    {
        $this->resetLoad();
    }

    public function updatingSearch(): void
    {
        $this->resetLoad();
    }

    public function updatingSort(): void
    {
        $this->resetLoad();
    }

    public function updatingPriceMax(): void
    {
        $this->resetLoad();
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

    public function loadMore(): void
    {
        $this->perPage += $this->pageStep;
    }

    public function render()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }])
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

        if ($this->priceMax !== null && $this->priceMax > 0) {
            $query->whereRaw('COALESCE(sale_price, price) <= ?', [$this->priceMax]);
        }

        if ($this->sort === 'price_asc') {
            $query->orderBy(DB::raw('COALESCE(sale_price, price)'), 'asc');
        } elseif ($this->sort === 'price_desc') {
            $query->orderBy(DB::raw('COALESCE(sale_price, price)'), 'desc');
        } elseif ($this->sort === 'newest') {
            $query->orderByDesc('created_at');
        } else {
            $query->orderByDesc('created_at');
        }

        $countQuery = clone $query;
        $totalCount = $countQuery->count();
        $products = $query->limit($this->perPage)->get();
        $hasMore = $products->count() < $totalCount;
        $maxAvailablePrice = $this->getMaxAvailablePrice();

        return view('livewire.shop.catalog-page', [
            'categories' => $categories,
            'products' => $products,
            'totalCount' => $totalCount,
            'hasMore' => $hasMore,
            'maxAvailablePrice' => $maxAvailablePrice,
        ])->layout('layouts.shop');
    }

    private function resetLoad(): void
    {
        $this->perPage = $this->pageStep;
    }

    private function getMaxAvailablePrice(): int
    {
        $max = Product::query()
            ->where('is_active', true)
            ->selectRaw('MAX(COALESCE(sale_price, price)) as max_price')
            ->value('max_price');

        return (int) ceil((float) ($max ?? 0));
    }
}
