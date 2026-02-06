<?php

namespace App\Livewire\Admin\Sliders;

use App\Models\Slider;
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

    public string $title = '';
    public string $subtitle = '';
    public string $current_image_url = '';
    public $image;
    public string $link_url = '';
    public int $sort_order = 0;
    public bool $is_active = true;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function updatedPage(): void
    {
        $this->selectPage = false;
        $this->selected = [];
    }

    public function updatedSelectPage(bool $value): void
    {
        if ($value) {
            $this->selected = $this->sliders->pluck('id')->map(fn ($id) => (string) $id)->toArray();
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
        $slider = Slider::query()->findOrFail($id);
        $this->editingId = $slider->id;
        $this->title = $slider->title;
        $this->subtitle = $slider->subtitle ?? '';
        $this->current_image_url = $slider->display_image_url ?? '';
        $this->link_url = $slider->link_url ?? '';
        $this->sort_order = $slider->sort_order ?? 0;
        $this->is_active = $slider->is_active;
        $this->drawerOpen = true;
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen = false;
    }

    public function save(): void
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'min:2'],
            'subtitle' => ['nullable', 'string'],
            'link_url' => ['nullable', 'url'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['is_active'] = $this->is_active;
        $data['subtitle'] = $data['subtitle'] !== '' ? $data['subtitle'] : null;
        $data['link_url'] = $data['link_url'] !== '' ? $data['link_url'] : null;

        if ($this->editingId) {
            $slider = Slider::query()->findOrFail($this->editingId);
            $data['image_path'] = $this->storeImage($slider->image_path) ?? $slider->image_path;
            $slider->update($data);
        } else {
            $data['image_path'] = $this->storeImage(null);
            Slider::create($data);
        }

        $this->dispatch('toast', message: 'Slider kaydedildi.');
        $this->resetForm();
        $this->drawerOpen = false;
    }

    public function delete(int $id): void
    {
        $slider = Slider::query()->findOrFail($id);
        if ($slider->image_path) {
            Storage::disk('public')->delete($slider->image_path);
        }
        $slider->delete();
        $this->dispatch('toast', message: 'Slider silindi.');
    }

    public function deleteSelected(): void
    {
        $sliders = Slider::query()->whereIn('id', array_map('intval', $this->selected))->get();
        foreach ($sliders as $slider) {
            if ($slider->image_path) {
                Storage::disk('public')->delete($slider->image_path);
            }
            $slider->delete();
        }
        $this->selected = [];
        $this->selectPage = false;
        $this->dispatch('toast', message: 'Seçilen sliderlar silindi.');
    }

    public function toggleSelectedStatus(bool $active): void
    {
        Slider::query()->whereIn('id', array_map('intval', $this->selected))->update(['is_active' => $active]);
        $this->dispatch('toast', message: 'Seçilen sliderlar güncellendi.');
    }

    #[Computed]
    public function sliders()
    {
        $query = Slider::query();

        if ($this->search !== '') {
            $query->where('title', 'like', '%' . $this->search . '%');
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        return $query->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.admin.sliders.index')->layout('admin.layouts.app');
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'title', 'subtitle', 'image', 'current_image_url', 'link_url', 'sort_order']);
        $this->is_active = true;
    }

    private function storeImage(?string $currentPath): ?string
    {
        if (! $this->image) {
            return null;
        }

        $path = $this->image->store('sliders', 'public');

        if ($currentPath) {
            Storage::disk('public')->delete($currentPath);
        }

        return $path;
    }
}
