<div class="space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <div class="text-xs text-slate-400 uppercase tracking-wide">Admin / Kategoriler</div>
            <h1 class="text-2xl font-semibold text-slate-900">Kategoriler</h1>
            <p class="text-slate-600">Kategori ağacını yönetin.</p>
        </div>
        <button wire:click="openCreate" class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Yeni Kategori</button>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <input type="text" class="w-full md:w-80 rounded-xl border-slate-200 bg-white" placeholder="Kategori ara..." wire:model.live.debounce.300ms="search">
            <select class="rounded-xl border-slate-200 bg-white w-full md:w-40" wire:model.live="perPage">
                <option value="10">10 / sayfa</option>
                <option value="25">25 / sayfa</option>
                <option value="50">50 / sayfa</option>
            </select>
        </div>

        @if (count($selected) > 0)
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-slate-600">{{ count($selected) }} kategori seçildi.</div>
                <div class="flex flex-wrap gap-2">
                    <button wire:click="toggleSelectedStatus(true)" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">Aktif Yap</button>
                    <button wire:click="toggleSelectedStatus(false)" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">Pasif Yap</button>
                    <button wire:click="deleteSelected" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">Sil</button>
                </div>
            </div>
        @endif
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden relative">
        <div wire:loading.flex class="absolute inset-0 bg-white/70 items-center justify-center text-sm text-slate-500">
            Yükleniyor...
        </div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left"><input type="checkbox" class="rounded" wire:model="selectPage"></th>
                    <th class="px-4 py-3 text-left">
                        <button type="button" wire:click="sortBy('name')">Ad</button>
                    </th>
                    <th class="px-4 py-3 text-left">Slug</th>
                    <th class="px-4 py-3 text-left">Durum</th>
                    <th class="px-4 py-3 text-right">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($this->categories as $category)
                    <tr>
                        <td class="px-4 py-3"><input type="checkbox" class="rounded" value="{{ $category->id }}" wire:model="selected"></td>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $category->slug }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center rounded-full px-2 py-1 text-xs {{ $category->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $category->is_active ? 'Aktif' : 'Pasif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <button wire:click="openEdit({{ $category->id }})" class="text-slate-600 hover:text-slate-900">Düzenle</button>
                            <button wire:click="delete({{ $category->id }})" class="text-rose-600 hover:text-rose-800" onclick="return confirm('Silmek istiyor musunuz?')">Sil</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">Kayıt yok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $this->categories->links() }}
    </div>

    @if ($drawerOpen)
        <div class="fixed inset-0 bg-slate-900/40 z-40" wire:click="closeDrawer"></div>
        <div class="fixed top-0 right-0 h-full w-full max-w-xl bg-white z-50 shadow-2xl overflow-y-auto">
            <div class="p-6 space-y-6" wire:click.stop>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-400 uppercase tracking-wide">Kategori</div>
                        <h2 class="text-xl font-semibold text-slate-900">{{ $editingId ? 'Kategori Düzenle' : 'Yeni Kategori' }}</h2>
                    </div>
                    <button class="text-slate-500 hover:text-slate-700" wire:click="closeDrawer">Kapat</button>
                </div>

                <form class="space-y-4" wire:submit.prevent="save">
                    <div>
                        <label class="text-sm text-slate-600">Ad</label>
                        <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="name">
                        @error('name') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Slug</label>
                        <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="slug">
                        @error('slug') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Sıra</label>
                        <input type="number" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="sort_order">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" class="rounded" wire:model.live="is_active"> Aktif
                    </label>
                    <div class="flex items-center justify-between">
                        <button type="button" class="text-sm text-slate-500" wire:click="closeDrawer">Vazgeç</button>
                        <button type="submit" class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
