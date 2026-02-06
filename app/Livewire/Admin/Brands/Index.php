<?php

namespace App\Livewire\Admin\Brands;

use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    use WithFileUploads;

    public string $search = '';
    public int $perPage = 10;
    public string $sortField = 'sort_order';
    public string $sortDirection = 'asc';
    public bool $selectPage = false;
    public array $selected = [];

    public bool $drawerOpen = false;
    public ?int $editingId = null;
    public bool $slugTouched = false;

    public string $name = '';
    public string $slug = '';
    public string $current_logo_url = '';
    public $logo;
    public int $sort_order = 0;
    public bool $is_active = true;

    protected $queryString = [
        'search' => ['except' => ''],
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
    }

    public function updatedPage(): void
    {
        $this->selectPage = false;
        $this->selected = [];
    }

    public function updatedSelectPage(bool $value): void
    {
        if ($value) {
            $this->selected = $this->brands->pluck('id')->map(fn ($id) => (string) $id)->toArray();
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
    }

    public function openEdit(int $id): void
    {
        $brand = Brand::query()->findOrFail($id);
        $this->editingId = $brand->id;
        $this->name = $brand->name;
        $this->slug = $brand->slug;
        $this->current_logo_url = $brand->display_logo_url ?? '';
        $this->sort_order = $brand->sort_order ?? 0;
        $this->is_active = $brand->is_active;
        $this->slugTouched = true;
        $this->drawerOpen = true;
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen = false;
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'min:2'],
            'slug' => ['required', 'string', 'min:2', 'unique:brands,slug,' . $this->editingId],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['is_active'] = $this->is_active;

        if ($this->editingId) {
            $brand = Brand::query()->findOrFail($this->editingId);
            $data['logo_path'] = $this->storeLogo($brand->logo_path) ?? $brand->logo_path;
            $brand->update($data);
        } else {
            $data['logo_path'] = $this->storeLogo(null);
            Brand::create($data);
        }

        $this->dispatch('toast', message: 'Marka kaydedildi.');
        $this->resetForm();
        $this->drawerOpen = false;
    }

    public function delete(int $id): void
    {
        $brand = Brand::query()->findOrFail($id);
        if ($brand->logo_path) {
            Storage::disk('public')->delete($brand->logo_path);
        }
        $brand->delete();
        $this->dispatch('toast', message: 'Marka silindi.');
    }

    public function deleteSelected(): void
    {
        $brands = Brand::query()->whereIn('id', array_map('intval', $this->selected))->get();
        foreach ($brands as $brand) {
            if ($brand->logo_path) {
                Storage::disk('public')->delete($brand->logo_path);
            }
            $brand->delete();
        }
        $this->selected = [];
        $this->selectPage = false;
        $this->dispatch('toast', message: 'Seçilen markalar silindi.');
    }

    public function toggleSelectedStatus(bool $active): void
    {
        Brand::query()->whereIn('id', array_map('intval', $this->selected))->update(['is_active' => $active]);
        $this->dispatch('toast', message: 'Seçilen markalar güncellendi.');
    }

    #[Computed]
    public function brands()
    {
        $query = Brand::query();

        if ($this->search !== '') {
            $query->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('slug', 'like', '%' . $this->search . '%');
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        return $query->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.admin.brands.index')->layout('admin.layouts.app');
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'slug', 'logo', 'current_logo_url', 'sort_order']);
        $this->is_active = true;
        $this->slugTouched = false;
    }

    private function storeLogo(?string $currentPath): ?string
    {
        if (! $this->logo) {
            return null;
        }

        $path = $this->logo->store('brands', 'public');

        if ($currentPath) {
            Storage::disk('public')->delete($currentPath);
        }

        return $path;
    }
}
