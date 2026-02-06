<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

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
            $this->selected = $this->categories->pluck('id')->map(fn ($id) => (string) $id)->toArray();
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
        $category = Category::query()->findOrFail($id);
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->sort_order = $category->sort_order ?? 0;
        $this->is_active = $category->is_active;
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
            'slug' => ['required', 'string', 'min:2', 'unique:categories,slug,' . $this->editingId],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $this->is_active;

        if ($this->editingId) {
            Category::query()->whereKey($this->editingId)->update($data);
        } else {
            Category::create($data);
        }

        $this->dispatch('toast', message: 'Kategori kaydedildi.');
        $this->resetForm();
        $this->drawerOpen = false;
    }

    public function delete(int $id): void
    {
        Category::query()->whereKey($id)->delete();
        $this->dispatch('toast', message: 'Kategori silindi.');
    }

    public function deleteSelected(): void
    {
        Category::query()->whereIn('id', array_map('intval', $this->selected))->delete();
        $this->selected = [];
        $this->selectPage = false;
        $this->dispatch('toast', message: 'Seçilen kategoriler silindi.');
    }

    public function toggleSelectedStatus(bool $active): void
    {
        Category::query()->whereIn('id', array_map('intval', $this->selected))->update(['is_active' => $active]);
        $this->dispatch('toast', message: 'Seçilen kategoriler güncellendi.');
    }

    #[Computed]
    public function categories()
    {
        $query = Category::query();

        if ($this->search !== '') {
            $query->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('slug', 'like', '%' . $this->search . '%');
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        return $query->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.admin.categories.index')->layout('admin.layouts.app');
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'slug', 'sort_order']);
        $this->is_active = true;
        $this->slugTouched = false;
    }
}
