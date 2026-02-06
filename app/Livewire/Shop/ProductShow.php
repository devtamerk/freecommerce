<?php

namespace App\Livewire\Shop;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ProductReviewImage;
use App\Models\Setting;
use App\Support\Cart;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductShow extends Component
{
    use WithFileUploads;

    public Product $product;
    public int $quantity = 1;
    public string $tab = 'description';
    public ?string $selectedImage = null;
    public int $reviewRating = 5;
    public string $reviewTitle = '';
    public string $reviewBody = '';
    public array $reviewImages = [];

    public function mount(Product $product): void
    {
        $this->product = $product->load(['category', 'brand', 'images']);
        $gallery = $this->product->gallery_images;
        $this->selectedImage = $gallery[0] ?? $this->product->display_image_url;
    }

    public function addToCart(): void
    {
        if (! $this->product->is_active) {
            $this->addError('cart', 'Ürün satışta değil.');
            return;
        }

        Cart::add($this->product, $this->quantity);
        session()->flash('message', 'Ürün sepete eklendi.');
        $this->dispatch('cart-updated');
    }

    public function submitReview(): void
    {
        if (! auth()->check()) {
            $this->addError('review', 'Yorum yapmak için giriş yapmalısınız.');
            return;
        }

        $exists = ProductReview::query()
            ->where('product_id', $this->product->id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($exists) {
            $this->addError('review', 'Bu ürün için zaten yorum yaptınız.');
            return;
        }

        $data = $this->validate([
            'reviewRating' => ['required', 'integer', 'min:1', 'max:5'],
            'reviewTitle' => ['nullable', 'string', 'max:120'],
            'reviewBody' => ['required', 'string', 'min:10', 'max:2000'],
            'reviewImages' => ['nullable', 'array', 'max:5'],
            'reviewImages.*' => ['image', 'max:2048'],
        ]);

        $review = ProductReview::query()->create([
            'product_id' => $this->product->id,
            'user_id' => auth()->id(),
            'rating' => $data['reviewRating'],
            'title' => $data['reviewTitle'] !== '' ? $data['reviewTitle'] : null,
            'body' => $data['reviewBody'],
            'is_approved' => true,
        ]);

        if (! empty($this->reviewImages)) {
            foreach (array_values($this->reviewImages) as $index => $image) {
                $path = $image->store('review-images', 'public');
                ProductReviewImage::query()->create([
                    'product_review_id' => $review->id,
                    'path' => $path,
                    'sort_order' => $index,
                ]);
            }
        }

        $this->reviewRating = 5;
        $this->reviewTitle = '';
        $this->reviewBody = '';
        $this->reviewImages = [];

        session()->flash('review_message', 'Yorumunuz alındı. Teşekkürler!');
    }

    public function incrementQuantity(): void
    {
        $this->quantity++;
    }

    public function decrementQuantity(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
    }

    public function selectImage(string $url): void
    {
        $this->selectedImage = $url;
    }

    public function render()
    {
        $relatedProducts = Product::query()
            ->where('is_active', true)
            ->whereKeyNot($this->product->id)
            ->when($this->product->category_id, function ($query) {
                $query->where('category_id', $this->product->category_id);
            })
            ->with(['category', 'images'])
            ->latest()
            ->limit(4)
            ->get();

        if ($relatedProducts->isEmpty()) {
            $relatedProducts = Product::query()
                ->where('is_active', true)
                ->whereKeyNot($this->product->id)
                ->with(['category', 'images'])
                ->latest()
                ->limit(4)
                ->get();
        }

        $shippingFreeThreshold = (float) (Setting::getValue('shipping_free_threshold', '1000') ?? 1000);
        $shippingFlatFee = (float) (Setting::getValue('shipping_flat_fee', '79') ?? 79);
        $reviews = ProductReview::query()
            ->with(['user', 'images'])
            ->where('product_id', $this->product->id)
            ->where('is_approved', true)
            ->latest()
            ->get();
        $reviewCount = $reviews->count();
        $averageRating = $reviewCount > 0 ? round($reviews->avg('rating'), 1) : 0;

        return view('livewire.shop.product-show', [
            'relatedProducts' => $relatedProducts,
            'shippingFreeThreshold' => $shippingFreeThreshold,
            'shippingFlatFee' => $shippingFlatFee,
            'reviews' => $reviews,
            'reviewCount' => $reviewCount,
            'averageRating' => $averageRating,
        ])->layout('layouts.shop');
    }
}
