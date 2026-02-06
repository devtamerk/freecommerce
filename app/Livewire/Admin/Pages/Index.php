<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Page;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;
    public bool $selectPage = false;
    public array $selected = [];

    public bool $drawerOpen = false;
    public ?int $editingId = null;
    public bool $slugTouched = false;

    public string $title = '';
    public string $slug = '';
    public string $content = '';
    public bool $is_active = true;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function updated($property): void
    {
        if ($property === 'title' && ! $this->slugTouched) {
            $this->slug = Str::slug($this->title);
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
            $this->selected = $this->pages->pluck('id')->map(fn ($id) => (string) $id)->toArray();
            return;
        }

        $this->selected = [];
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->drawerOpen = true;
    }

    public function openEdit(int $id): void
    {
        $page = Page::query()->findOrFail($id);
        $this->editingId = $page->id;
        $this->title = $page->title;
        $this->slug = $page->slug;
        $this->content = $page->content ?? '';
        $this->is_active = $page->is_active;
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
            'title' => ['required', 'string', 'min:2'],
            'slug' => ['required', 'string', 'min:2', 'unique:pages,slug,' . $this->editingId],
            'content' => ['nullable', 'string'],
        ]);

        $data['is_active'] = $this->is_active;
        $data['content'] = $data['content'] !== '' ? $data['content'] : null;

        if ($this->editingId) {
            Page::query()->whereKey($this->editingId)->update($data);
        } else {
            Page::create($data);
        }

        $this->dispatch('toast', message: 'Sayfa kaydedildi.');
        $this->resetForm();
        $this->drawerOpen = false;
    }

    public function delete(int $id): void
    {
        Page::query()->whereKey($id)->delete();
        $this->dispatch('toast', message: 'Sayfa silindi.');
    }

    public function deleteSelected(): void
    {
        Page::query()->whereIn('id', array_map('intval', $this->selected))->delete();
        $this->selected = [];
        $this->selectPage = false;
        $this->dispatch('toast', message: 'Seçilen sayfalar silindi.');
    }

    public function toggleSelectedStatus(bool $active): void
    {
        Page::query()->whereIn('id', array_map('intval', $this->selected))->update(['is_active' => $active]);
        $this->dispatch('toast', message: 'Seçilen sayfalar güncellendi.');
    }

    #[Computed]
    public function pages()
    {
        $query = Page::query();

        if ($this->search !== '') {
            $query->where('title', 'like', '%' . $this->search . '%')
                ->orWhere('slug', 'like', '%' . $this->search . '%');
        }

        return $query->orderBy('title')->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.admin.pages.index')->layout('admin.layouts.app');
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'title', 'slug', 'content']);
        $this->is_active = true;
        $this->slugTouched = false;
    }
}
