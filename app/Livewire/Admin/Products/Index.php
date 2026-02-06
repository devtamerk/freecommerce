<?php

namespace App\Livewire\Admin\Products;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    use WithFileUploads;

    public string $search = '';
    public ?int $categoryId = null;
    public ?int $brandId = null;
    public string $status = 'all';
    public string $sortField = 'created_at';
    public string $sortDirection = 'desc';
    public int $perPage = 10;
    public bool $selectPage = false;
    public array $selected = [];

    public bool $drawerOpen = false;
    public ?int $editingId = null;
    public bool $slugTouched = false;

    public ?int $category_id = null;
    public ?int $brand_id = null;
    public string $name = '';
    public string $slug = '';
    public $price = null;
    public $sale_price = null;
    public $stock = 0;
    public string $short_description = '';
    public string $long_description = '';
    public string $nutrition_description = '';
    public string $usage_description = '';
    public string $seo_title = '';
    public string $seo_description = '';
    public string $seo_keywords = '';
    public bool $is_active = true;
    public string $current_image_url = '';

    public $image;
    public array $gallery = [];
    public array $existingImages = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'categoryId' => ['except' => null],
        'brandId' => ['except' => null],
        'status' => ['except' => 'all'],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
        'page' => ['except' => 1],
    ];

    public function updated($property): void
    {
        if ($property === 'name' && ! $this->slugTouched) {
            $this->slug = Str::slug($this->name);
        }

        if ($property === 'slug') {
            $this->slugTouched = true;
        }

        if (in_array($property, [
            'category_id',
            'brand_id',
            'name',
            'slug',
            'price',
            'sale_price',
            'stock',
            'short_description',
            'nutrition_description',
            'usage_description',
            'seo_title',
            'seo_description',
        ], true)) {
            $this->validateOnly($property, $this->rules());
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryId(): void
    {
        $this->resetPage();
    }

    public function updatingBrandId(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatedPage(): void
    {
        $this->selectPage = false;
        $this->selected = [];
    }

    public function updatedSelectPage(bool $value): void
    {
        if ($value) {
            $this->selected = $this->products->pluck('id')->map(fn ($id) => (string) $id)->toArray();
            return;
        }

        $this->selected = [];
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
            return;
        }

        $this->sortField = $field;
        $this->sortDirection = 'asc';
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->drawerOpen = true;
        $this->dispatch('editor-set', key: 'long_description', content: '');
        $this->dispatch('editor-set', key: 'nutrition_description', content: '');
        $this->dispatch('editor-set', key: 'usage_description', content: '');
    }

    public function openEdit(int $productId): void
    {
        $product = Product::query()->with('images')->findOrFail($productId);

        $this->editingId = $product->id;
        $this->category_id = $product->category_id;
        $this->brand_id = $product->brand_id;
        $this->name = $product->name;
        $this->slug = $product->slug;
        $this->price = $product->price;
        $this->sale_price = $product->sale_price;
        $this->stock = $product->stock;
        $this->short_description = $product->short_description ?? '';
        $this->long_description = $product->long_description ?? '';
        $this->nutrition_description = $product->nutrition_description ?? '';
        $this->usage_description = $product->usage_description ?? '';
        $this->seo_title = $product->seo_title ?? '';
        $this->seo_description = $product->seo_description ?? '';
        $this->seo_keywords = $product->seo_keywords ?? '';
        $this->current_image_url = $product->display_image_url ?? '';
        $this->is_active = $product->is_active;
        $this->existingImages = $product->images->map(fn ($image) => [
            'id' => $image->id,
            'url' => $image->url,
        ])->toArray();

        $this->drawerOpen = true;
        $this->slugTouched = true;
        $this->dispatch('editor-set', key: 'long_description', content: $this->long_description);
        $this->dispatch('editor-set', key: 'nutrition_description', content: $this->nutrition_description);
        $this->dispatch('editor-set', key: 'usage_description', content: $this->usage_description);
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen = false;
    }

    public function save(): void
    {
        $data = $this->validate($this->rules());
        $data['is_active'] = $this->is_active;
        $data['sale_price'] = $data['sale_price'] !== '' ? $data['sale_price'] : null;
        $data['short_description'] = $data['short_description'] !== '' ? $data['short_description'] : null;
        $data['long_description'] = $data['long_description'] !== '' ? $data['long_description'] : null;
        $data['nutrition_description'] = $data['nutrition_description'] !== '' ? $data['nutrition_description'] : null;
        $data['usage_description'] = $data['usage_description'] !== '' ? $data['usage_description'] : null;
        $data['seo_title'] = $data['seo_title'] !== '' ? $data['seo_title'] : null;
        $data['seo_description'] = $data['seo_description'] !== '' ? $data['seo_description'] : null;
        $data['seo_keywords'] = $data['seo_keywords'] !== '' ? $data['seo_keywords'] : null;

        if ($this->editingId) {
            $product = Product::query()->findOrFail($this->editingId);
            $data['image_path'] = $this->storeMainImage($product->image_path) ?? $product->image_path;
            $product->update($data);
        } else {
            $data['image_path'] = $this->storeMainImage(null);
            $product = Product::create($data);
        }

        $this->storeGalleryImages($product);

        $this->dispatch('toast', message: 'Ürün kaydedildi.');
        $this->resetForm();
        $this->drawerOpen = false;
    }

    public function delete(int $productId): void
    {
        $product = Product::query()->with('images')->findOrFail($productId);

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $product->delete();
        $this->dispatch('toast', message: 'Ürün silindi.');
    }

    public function deleteSelected(): void
    {
        $ids = array_map('intval', $this->selected);
        $products = Product::query()->with('images')->whereIn('id', $ids)->get();

        foreach ($products as $product) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->image_path);
            }
            $product->delete();
        }

        $this->selected = [];
        $this->selectPage = false;
        $this->dispatch('toast', message: 'Seçilen ürünler silindi.');
    }

    public function toggleSelectedStatus(bool $active): void
    {
        $ids = array_map('intval', $this->selected);
        Product::query()->whereIn('id', $ids)->update(['is_active' => $active]);

        $this->dispatch('toast', message: 'Seçilen ürünler güncellendi.');
    }

    public function removeGalleryImage(int $imageId): void
    {
        $image = ProductImage::query()->findOrFail($imageId);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        $this->existingImages = array_values(array_filter($this->existingImages, fn ($item) => $item['id'] !== $imageId));
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'name' => ['required', 'string', 'min:2'],
            'slug' => ['required', 'string', 'min:2', 'unique:products,slug,' . $this->editingId],
            'price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'long_description' => ['nullable', 'string'],
            'nutrition_description' => ['nullable', 'string'],
            'usage_description' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:70'],
            'seo_description' => ['nullable', 'string', 'max:160'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'max:2048'],
        ];
    }

    #[Computed]
    public function products()
    {
        $query = Product::query()->with(['category', 'brand', 'images']);

        if ($this->search !== '') {
            $query->where(function ($builder) {
                $builder->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('slug', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        if ($this->brandId) {
            $query->where('brand_id', $this->brandId);
        }

        if ($this->status === 'active') {
            $query->where('is_active', true);
        } elseif ($this->status === 'inactive') {
            $query->where('is_active', false);
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        return $query->paginate($this->perPage);
    }

    #[Computed]
    public function categories()
    {
        return Category::query()->orderBy('name')->get();
    }

    #[Computed]
    public function brands()
    {
        return Brand::query()->orderBy('name')->get();
    }

    #[Computed]
    public function discountPercent(): ?int
    {
        if (! $this->price || ! $this->sale_price) {
            return null;
        }

        $price = (float) $this->price;
        $sale = (float) $this->sale_price;
        if ($sale <= 0 || $sale >= $price) {
            return null;
        }

        return (int) round((($price - $sale) / $price) * 100);
    }

    public function render()
    {
        return view('livewire.admin.products.index')->layout('admin.layouts.app');
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId',
            'category_id',
            'brand_id',
            'name',
            'slug',
            'price',
            'sale_price',
            'stock',
            'short_description',
            'long_description',
            'nutrition_description',
            'usage_description',
            'seo_title',
            'seo_description',
            'seo_keywords',
            'current_image_url',
            'image',
            'gallery',
            'existingImages',
        ]);

        $this->is_active = true;
        $this->slugTouched = false;
    }

    private function storeMainImage(?string $currentPath): ?string
    {
        if (! $this->image) {
            return null;
        }

        $path = $this->image->store('products', 'public');

        if ($currentPath) {
            Storage::disk('public')->delete($currentPath);
        }

        return $path;
    }

    private function storeGalleryImages(Product $product): void
    {
        if (! $this->gallery) {
            return;
        }

        foreach ($this->gallery as $file) {
            if (! $file) {
                continue;
            }

            $path = $file->store('products', 'public');
            $product->images()->create([
                'image_path' => $path,
                'sort_order' => 0,
            ]);
        }
    }
}
