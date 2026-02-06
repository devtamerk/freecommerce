<div class="space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <div class="text-xs text-slate-400 uppercase tracking-wide">Admin / Ürünler</div>
            <h1 class="text-2xl font-semibold text-slate-900">Ürünler</h1>
            <p class="text-slate-600">Ürün kataloğunu yönetin, hızlıca güncelleyin.</p>
        </div>
        <div class="flex items-center gap-2">
            <button wire:click="openCreate" class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Yeni Ürün</button>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
        <div class="grid gap-3 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <input
                    type="text"
                    placeholder="Ürün ara..."
                    class="w-full rounded-xl border-slate-200 bg-white"
                    wire:model.live.debounce.300ms="search"
                >
            </div>
            <div>
                <select class="w-full rounded-xl border-slate-200 bg-white" wire:model.live="categoryId">
                    <option value="">Kategori</option>
                    @foreach ($this->categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select class="w-full rounded-xl border-slate-200 bg-white" wire:model.live="brandId">
                    <option value="">Marka</option>
                    @foreach ($this->brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select class="w-full rounded-xl border-slate-200 bg-white" wire:model.live="status">
                    <option value="all">Tümü</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Pasif</option>
                </select>
            </div>
            <div>
                <select class="w-full rounded-xl border-slate-200 bg-white" wire:model.live="perPage">
                    <option value="10">10 / sayfa</option>
                    <option value="25">25 / sayfa</option>
                    <option value="50">50 / sayfa</option>
                </select>
            </div>
        </div>

        @if (count($selected) > 0)
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-slate-600">{{ count($selected) }} ürün seçildi.</div>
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
                    <th class="px-4 py-3 text-left">
                        <input type="checkbox" class="rounded" wire:model="selectPage">
                    </th>
                    <th class="px-4 py-3 text-left">
                        <button type="button" class="flex items-center gap-1" wire:click="sortBy('name')">
                            Ürün
                        </button>
                    </th>
                    <th class="px-4 py-3 text-left">Kategori</th>
                    <th class="px-4 py-3 text-left">Marka</th>
                    <th class="px-4 py-3 text-left">
                        <button type="button" class="flex items-center gap-1" wire:click="sortBy('price')">
                            Fiyat
                        </button>
                    </th>
                    <th class="px-4 py-3 text-left">Stok</th>
                    <th class="px-4 py-3 text-left">Durum</th>
                    <th class="px-4 py-3 text-right">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($this->products as $product)
                    <tr>
                        <td class="px-4 py-3">
                            <input type="checkbox" class="rounded" value="{{ $product->id }}" wire:model="selected">
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="h-12 w-12 rounded-xl bg-slate-100 overflow-hidden">
                                    @if ($product->display_image_url)
                                        <img src="{{ $product->display_image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <div class="font-medium text-slate-900">{{ $product->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $product->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $product->category?->name }}</td>
                        <td class="px-4 py-3">{{ $product->brand?->name ?? '-' }}</td>
                        <td class="px-4 py-3">
                            @if ($product->has_discount)
                                <div class="text-xs text-slate-400 line-through">{{ number_format($product->price, 2) }} ₺</div>
                                <div class="font-medium text-emerald-700">{{ number_format($product->sale_price, 2) }} ₺</div>
                            @else
                                {{ number_format($product->price, 2) }} ₺
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $product->stock }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center rounded-full px-2 py-1 text-xs {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $product->is_active ? 'Aktif' : 'Pasif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <button wire:click="openEdit({{ $product->id }})" class="text-slate-600 hover:text-slate-900">Düzenle</button>
                            <button wire:click="delete({{ $product->id }})" class="text-rose-600 hover:text-rose-800" onclick="return confirm('Silmek istiyor musunuz?')">Sil</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-slate-500">Kayıt bulunamadı.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $this->products->links() }}
    </div>

    @if ($drawerOpen)
        <div class="fixed inset-0 bg-slate-900/40 z-40" wire:click="closeDrawer"></div>
        <div class="fixed top-0 right-0 h-full w-full max-w-2xl bg-white z-50 shadow-2xl overflow-y-auto">
            <div class="p-6 space-y-6" wire:click.stop>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-400 uppercase tracking-wide">Ürün Yönetimi</div>
                        <h2 class="text-xl font-semibold text-slate-900">{{ $editingId ? 'Ürün Düzenle' : 'Yeni Ürün' }}</h2>
                    </div>
                    <button class="text-slate-500 hover:text-slate-700" wire:click="closeDrawer">Kapat</button>
                </div>

                <form class="space-y-6" wire:submit.prevent="save">
                    <div class="rounded-2xl border border-slate-200 p-4 space-y-4">
                        <div class="text-sm font-semibold text-slate-700">Temel Bilgiler</div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm text-slate-600">Kategori</label>
                                <select class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="category_id">
                                    <option value="">Seçiniz</option>
                                    @foreach ($this->categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="text-sm text-slate-600">Marka</label>
                                <select class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="brand_id">
                                    <option value="">Seçiniz</option>
                                    @foreach ($this->brands as $brand)
                                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                                @error('brand_id') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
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
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-4 space-y-4">
                        <div class="text-sm font-semibold text-slate-700">Fiyat & Stok</div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm text-slate-600">Fiyat</label>
                                <input type="number" step="0.01" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="price">
                                @error('price') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="text-sm text-slate-600">İndirimli Fiyat</label>
                                <input type="number" step="0.01" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="sale_price">
                                @error('sale_price') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="text-sm text-slate-600">Stok</label>
                                <input type="number" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="stock">
                                @error('stock') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        @if ($this->discountPercent)
                            <div class="text-xs text-emerald-600">İndirim oranı: %{{ $this->discountPercent }}</div>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-4 space-y-4">
                        <div class="text-sm font-semibold text-slate-700">Açıklamalar</div>
                        <div>
                            <label class="text-sm text-slate-600">Kısa Açıklama</label>
                            <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="short_description">
                            @error('short_description') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="text-sm text-slate-600">Detaylı Açıklama</label>
                            <div class="mt-2 rounded-xl border border-slate-200 bg-white" data-editor-wrapper data-editor-key="long_description" wire:ignore>
                                <div class="flex flex-wrap gap-2 border-b border-slate-200 p-2 text-sm">
                                    <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="bold">Kalın</button>
                                    <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="italic">İtalik</button>
                                    <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="insertUnorderedList">Liste</button>
                                    <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="insertOrderedList">Numara</button>
                                    <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="createLink">Link</button>
                                    <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="removeFormat">Temizle</button>
                                </div>
                                <div class="min-h-[180px] p-3 text-sm text-slate-700" contenteditable="true" data-editor-content></div>
                                <textarea class="hidden" wire:model.defer="long_description" data-editor-input></textarea>
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm text-slate-600">Besin Değerleri</label>
                                <div class="mt-2 rounded-xl border border-slate-200 bg-white" data-editor-wrapper data-editor-key="nutrition_description" wire:ignore>
                                    <div class="flex flex-wrap gap-2 border-b border-slate-200 p-2 text-sm">
                                        <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="bold">Kalın</button>
                                        <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="italic">İtalik</button>
                                        <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="insertUnorderedList">Liste</button>
                                        <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="insertOrderedList">Numara</button>
                                        <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="createLink">Link</button>
                                        <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="removeFormat">Temizle</button>
                                    </div>
                                    <div class="min-h-[160px] p-3 text-sm text-slate-700" contenteditable="true" data-editor-content></div>
                                    <textarea class="hidden" wire:model.defer="nutrition_description" data-editor-input></textarea>
                                </div>
                                @error('nutrition_description') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="text-sm text-slate-600">Kullanım Önerileri</label>
                                <div class="mt-2 rounded-xl border border-slate-200 bg-white" data-editor-wrapper data-editor-key="usage_description" wire:ignore>
                                    <div class="flex flex-wrap gap-2 border-b border-slate-200 p-2 text-sm">
                                        <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="bold">Kalın</button>
                                        <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="italic">İtalik</button>
                                        <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="insertUnorderedList">Liste</button>
                                        <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="insertOrderedList">Numara</button>
                                        <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="createLink">Link</button>
                                        <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="removeFormat">Temizle</button>
                                    </div>
                                    <div class="min-h-[160px] p-3 text-sm text-slate-700" contenteditable="true" data-editor-content></div>
                                    <textarea class="hidden" wire:model.defer="usage_description" data-editor-input></textarea>
                                </div>
                                @error('usage_description') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-4 space-y-4">
                        <div class="text-sm font-semibold text-slate-700">Görseller</div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm text-slate-600">Kapak Görsel</label>
                                <input type="file" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model="image">
                                @error('image') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                                @if ($image)
                                    <img src="{{ $image->temporaryUrl() }}" class="mt-3 h-24 w-24 rounded-xl object-cover">
                                @elseif ($current_image_url)
                                    <img src="{{ $current_image_url }}" class="mt-3 h-24 w-24 rounded-xl object-cover">
                                @endif
                            </div>
                            <div>
                                <label class="text-sm text-slate-600">Kapak Görsel Notu</label>
                                <div class="text-xs text-slate-500 mt-2">Sadece yüklenen görseller kullanılır.</div>
                            </div>
                        </div>
                        <div>
                            <label class="text-sm text-slate-600">Galeri Yükle</label>
                            <input type="file" class="mt-1 w-full rounded-xl border-slate-200 bg-white" multiple wire:model="gallery">
                            @error('gallery') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            @error('gallery.*') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                        </div>
                        @if (!empty($existingImages))
                            <div class="grid gap-3 sm:grid-cols-3">
                                @foreach ($existingImages as $image)
                                    <div class="border border-slate-100 rounded-xl p-2 text-center">
                                        <img src="{{ $image['url'] }}" class="h-24 w-full object-cover rounded-lg">
                                        <button type="button" class="text-xs text-rose-600 mt-2" wire:click="removeGalleryImage({{ $image['id'] }})">Sil</button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-4 space-y-4">
                        <div class="text-sm font-semibold text-slate-700">SEO</div>
                        <div>
                            <label class="text-sm text-slate-600">SEO Başlık</label>
                            <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="seo_title">
                            @error('seo_title') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="text-sm text-slate-600">SEO Açıklama</label>
                            <textarea rows="3" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="seo_description"></textarea>
                            @error('seo_description') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="text-sm text-slate-600">Anahtar Kelimeler</label>
                            <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="seo_keywords" placeholder="ör. kulaklık, bluetooth, müzik">
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-4 space-y-4">
                        <div class="text-sm font-semibold text-slate-700">Durum</div>
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" class="rounded" wire:model.live="is_active">
                            Aktif
                        </label>
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-4 space-y-4">
                        <div class="text-sm font-semibold text-slate-700">Önizleme</div>
                        <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
                            <div class="aspect-[4/3] bg-slate-100">
                                @if ($image)
                                    <img src="{{ $image->temporaryUrl() }}" class="h-full w-full object-cover">
                                @elseif ($current_image_url)
                                    <img src="{{ $current_image_url }}" class="h-full w-full object-cover">
                                @else
                                    <div class="h-full w-full flex items-center justify-center text-xs text-slate-400">Görsel</div>
                                @endif
                            </div>
                            <div class="p-4 space-y-2">
                                <div class="text-sm font-semibold text-slate-900">{{ $name ?: 'Ürün adı' }}</div>
                                <div class="text-xs text-slate-500">{{ $short_description ?: 'Kısa açıklama' }}</div>
                                <div class="text-sm font-semibold text-slate-900">
                                    @if ($sale_price && $price && (float) $sale_price < (float) $price)
                                        <span class="text-xs text-slate-400 line-through mr-2">{{ number_format((float) $price, 2) }} ₺</span>
                                        <span class="text-emerald-700">{{ number_format((float) $sale_price, 2) }} ₺</span>
                                    @elseif ($price)
                                        {{ number_format((float) $price, 2) }} ₺
                                    @else
                                        0.00 ₺
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <button type="button" class="text-sm text-slate-500" wire:click="closeDrawer">Vazgeç</button>
                        <button type="submit" class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        const initAdminEditor = () => {
            document.querySelectorAll('[data-editor-wrapper]').forEach((wrapper) => {
                if (wrapper.dataset.ready) return;
                wrapper.dataset.ready = '1';
                const editor = wrapper.querySelector('[data-editor-content]');
                const input = wrapper.querySelector('[data-editor-input]');
                const key = wrapper.dataset.editorKey || '';
                if (!editor || !input) return;

                editor.innerHTML = input.value || '';

                const syncToInput = () => {
                    input.value = editor.innerHTML;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                };

                editor.addEventListener('input', syncToInput);

                wrapper.querySelectorAll('[data-editor-action]').forEach((button) => {
                    button.addEventListener('click', () => {
                        editor.focus();
                        const action = button.dataset.editorAction;
                        if (action === 'createLink') {
                            const url = prompt('Link URL girin');
                            if (url) {
                                document.execCommand(action, false, url);
                            }
                            return;
                        }
                        document.execCommand(action, false, null);
                        syncToInput();
                    });
                });

                window.addEventListener('editor-set', (event) => {
                    if (!event.detail) return;
                    if (event.detail.key && event.detail.key !== key) return;
                    if (!event.detail.key && key) return;
                    editor.innerHTML = event.detail.content || '';
                    syncToInput();
                });
            });
        };

        document.addEventListener('livewire:load', () => {
            initAdminEditor();
            if (window.Livewire) {
                window.Livewire.hook('message.processed', () => {
                    initAdminEditor();
                });
            }
        });
        document.addEventListener('livewire:navigated', initAdminEditor);
    </script>
@endpush
