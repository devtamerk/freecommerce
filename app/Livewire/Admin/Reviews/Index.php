<?php

namespace App\Livewire\Admin\Reviews;

use App\Models\ProductReview;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = 'all';
    public int $perPage = 10;

    public bool $drawerOpen = false;
    public ?int $viewingId = null;
    public array $review = [];
    public array $images = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => 'all'],
        'page' => ['except' => 1],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function openView(int $id): void
    {
        $review = ProductReview::query()
            ->with(['product', 'user', 'images'])
            ->findOrFail($id);

        $this->viewingId = $review->id;
        $this->review = [
            'id' => $review->id,
            'product_name' => $review->product?->name ?? '-',
            'user_name' => $review->user?->name ?? 'Misafir',
            'user_email' => $review->user?->email ?? '',
            'rating' => $review->rating,
            'title' => $review->title,
            'body' => $review->body,
            'status' => $review->is_approved ? 'Onaylı' : 'Beklemede',
            'created_at' => $review->created_at?->format('d.m.Y H:i'),
        ];
        $this->images = $review->images->map(fn ($image) => $image->url)->toArray();
        $this->drawerOpen = true;
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen = false;
    }

    public function approve(): void
    {
        if (! $this->viewingId) {
            return;
        }

        ProductReview::query()->whereKey($this->viewingId)->update(['is_approved' => true]);
        $this->openView($this->viewingId);
        $this->dispatch('toast', message: 'Yorum onaylandı.');
    }

    public function reject(): void
    {
        if (! $this->viewingId) {
            return;
        }

        ProductReview::query()->whereKey($this->viewingId)->update(['is_approved' => false]);
        $this->openView($this->viewingId);
        $this->dispatch('toast', message: 'Yorum reddedildi.');
    }

    public function delete(): void
    {
        if (! $this->viewingId) {
            return;
        }

        ProductReview::query()->whereKey($this->viewingId)->delete();
        $this->drawerOpen = false;
        $this->dispatch('toast', message: 'Yorum silindi.');
    }

    #[Computed]
    public function reviews()
    {
        $query = ProductReview::query()->with(['product', 'user'])->latest();

        if ($this->search !== '') {
            $query->where(function ($builder) {
                $builder->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('body', 'like', '%' . $this->search . '%')
                    ->orWhereHas('product', function ($productQuery) {
                        $productQuery->where('name', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('user', function ($userQuery) {
                        $userQuery->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                    });
            });
        }

        if ($this->status === 'approved') {
            $query->where('is_approved', true);
        } elseif ($this->status === 'pending') {
            $query->where('is_approved', false);
        }

        return $query->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.admin.reviews.index')->layout('admin.layouts.app');
    }
}
