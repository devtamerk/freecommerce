@component('admin.layouts.app')
    <div class="space-y-6 max-w-3xl">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">
                {{ $product->exists ? 'Ürün Düzenle' : 'Yeni Ürün' }}
            </h1>
        </div>

        <form class="space-y-6" method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
            @csrf
            @if ($product->exists)
                @method('put')
            @endif

            <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
                <div class="text-sm font-semibold text-slate-700">Temel Bilgiler</div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-slate-600">Kategori</label>
                        <select name="category_id" class="mt-1 w-full rounded-xl border-slate-200 bg-white">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Marka</label>
                        <select name="brand_id" class="mt-1 w-full rounded-xl border-slate-200 bg-white">
                            <option value="">Seçiniz</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('brand_id') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-slate-600">Ad</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="mt-1 w-full rounded-xl border-slate-200 bg-white" data-slug-source>
                        @error('name') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" class="mt-1 w-full rounded-xl border-slate-200 bg-white" data-slug-target>
                        @error('slug') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
                <div class="text-sm font-semibold text-slate-700">Fiyat & Stok</div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-slate-600">Fiyat</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="mt-1 w-full rounded-xl border-slate-200 bg-white" data-price-input>
                        @error('price') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">İndirimli Fiyat</label>
                        <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="mt-1 w-full rounded-xl border-slate-200 bg-white" data-sale-input>
                        @error('sale_price') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Stok</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" class="mt-1 w-full rounded-xl border-slate-200 bg-white">
                        @error('stock') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="text-xs text-slate-500" data-discount-preview></div>
            </div>

            <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
                <div class="text-sm font-semibold text-slate-700">Açıklamalar</div>
                <div>
                    <div class="flex items-center justify-between">
                        <label class="text-sm text-slate-600">Kısa Açıklama</label>
                        <span class="text-xs text-slate-400" data-count-for="short_description" data-count-max="255">0/255</span>
                    </div>
                    <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="mt-1 w-full rounded-xl border-slate-200 bg-white" data-count-input="short_description">
                    @error('short_description') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm text-slate-600">Detaylı Açıklama</label>
                    <div class="mt-2 rounded-xl border border-slate-200 bg-white">
                        <div class="flex flex-wrap gap-2 border-b border-slate-200 p-2 text-sm">
                            <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="bold">Kalın</button>
                            <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="italic">İtalik</button>
                            <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="insertUnorderedList">Liste</button>
                            <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="insertOrderedList">Numara</button>
                            <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="createLink">Link</button>
                            <button type="button" class="px-2 py-1 rounded hover:bg-slate-100" data-editor-action="removeFormat">Temizle</button>
                        </div>
                        <div
                            class="min-h-[180px] p-3 text-sm text-slate-700"
                            contenteditable="true"
                            data-editor-target="long_description"
                        >{!! old('long_description', $product->long_description) !!}</div>
                    </div>
                    <textarea name="long_description" class="hidden" data-editor-input="long_description">{{ old('long_description', $product->long_description) }}</textarea>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
                <div class="text-sm font-semibold text-slate-700">Görseller</div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-slate-600">Görsel Yükle</label>
                        <input type="file" name="image" class="mt-1 w-full rounded-xl border-slate-200 bg-white">
                        @error('image') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                        @if ($product->display_image_url)
                            <img src="{{ $product->display_image_url }}" alt="{{ $product->name }}" class="mt-3 h-24 w-24 rounded-xl object-cover">
                        @endif
                    </div>
                <div class="text-xs text-slate-500 mt-8">
                    Görseller sadece yükleme ile eklenir.
                </div>
                </div>

                <div>
                    <label class="text-sm text-slate-600">Çoklu Görsel (Galeri)</label>
                    <input type="file" name="images[]" multiple class="mt-1 w-full rounded-xl border-slate-200 bg-white">
                    @error('images') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                    @error('images.*') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                </div>

                @if ($product->exists && $product->images->isNotEmpty())
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <div class="text-sm font-medium text-slate-700 mb-3">Mevcut Galeri</div>
                        <div class="grid gap-3 sm:grid-cols-3">
                            @foreach ($product->images as $image)
                                <div class="border border-slate-100 rounded-xl p-2 text-center">
                                    <img src="{{ $image->url }}" alt="Galeri" class="h-24 w-full object-cover rounded-lg">
                                    <form class="mt-2" method="post" action="{{ route('admin.products.images.destroy', [$product, $image]) }}">
                                        @csrf
                                        @method('delete')
                                        <button class="text-xs text-rose-600 hover:text-rose-800" onclick="return confirm('Görsel silinsin mi?')">Sil</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
                <div class="text-sm font-semibold text-slate-700">SEO</div>
                <div>
                    <div class="flex items-center justify-between">
                        <label class="text-sm text-slate-600">SEO Başlık</label>
                        <span class="text-xs text-slate-400" data-count-for="seo_title" data-count-max="70">0/70</span>
                    </div>
                    <input type="text" name="seo_title" value="{{ old('seo_title', $product->seo_title) }}" class="mt-1 w-full rounded-xl border-slate-200 bg-white" data-count-input="seo_title">
                </div>
                <div>
                    <div class="flex items-center justify-between">
                        <label class="text-sm text-slate-600">SEO Açıklama</label>
                        <span class="text-xs text-slate-400" data-count-for="seo_description" data-count-max="160">0/160</span>
                    </div>
                    <textarea name="seo_description" rows="3" class="mt-1 w-full rounded-xl border-slate-200 bg-white" data-count-input="seo_description">{{ old('seo_description', $product->seo_description) }}</textarea>
                </div>
                <div>
                    <label class="text-sm text-slate-600">Anahtar Kelimeler</label>
                    <input type="text" name="seo_keywords" value="{{ old('seo_keywords', $product->seo_keywords) }}" class="mt-1 w-full rounded-xl border-slate-200 bg-white" placeholder="ör. kulaklık, bluetooth, müzik">
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
                <div class="text-sm font-semibold text-slate-700">Durum</div>
                <div>
                    <label class="text-sm text-slate-600">Eski Açıklama (isteğe bağlı)</label>
                    <textarea name="description" rows="3" class="mt-1 w-full rounded-xl border-slate-200 bg-white">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" class="rounded" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                    <span class="text-sm text-slate-600">Aktif</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Kaydet</button>
                <a href="{{ route('admin.products.index') }}" class="text-sm text-slate-500">Vazgeç</a>
            </div>
        </form>
    </div>
@endcomponent

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const editors = document.querySelectorAll('[data-editor-target]');
            editors.forEach((editor) => {
                const key = editor.dataset.editorTarget;
                const input = document.querySelector(`[data-editor-input="${key}"]`);
                if (!input) return;

                const sync = () => {
                    input.value = editor.innerHTML;
                };

                editor.addEventListener('input', sync);
                const form = editor.closest('form');
                if (form) {
                    form.addEventListener('submit', sync);
                }

                editor.parentElement.querySelectorAll('[data-editor-action]').forEach((button) => {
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
                    });
                });
            });

            const slugSource = document.querySelector('[data-slug-source]');
            const slugTarget = document.querySelector('[data-slug-target]');
            let slugTouched = false;
            if (slugTarget) {
                slugTarget.addEventListener('input', () => {
                    slugTouched = true;
                });
            }
            if (slugSource && slugTarget) {
                slugSource.addEventListener('input', () => {
                    if (slugTouched) return;
                    const value = slugSource.value
                        .toLowerCase()
                        .trim()
                        .replace(/ğ/g, 'g')
                        .replace(/ü/g, 'u')
                        .replace(/ş/g, 's')
                        .replace(/ı/g, 'i')
                        .replace(/ö/g, 'o')
                        .replace(/ç/g, 'c')
                        .replace(/[^a-z0-9]+/g, '-')
                        .replace(/^-+|-+$/g, '');
                    slugTarget.value = value;
                });
            }

            const priceInput = document.querySelector('[data-price-input]');
            const saleInput = document.querySelector('[data-sale-input]');
            const discountPreview = document.querySelector('[data-discount-preview]');
            const updateDiscount = () => {
                if (!priceInput || !saleInput || !discountPreview) return;
                const price = parseFloat(priceInput.value);
                const sale = parseFloat(saleInput.value);
                if (Number.isFinite(price) && Number.isFinite(sale) && sale > 0 && sale < price) {
                    const percent = Math.round(((price - sale) / price) * 100);
                    discountPreview.textContent = `İndirim: %${percent}`;
                } else {
                    discountPreview.textContent = '';
                }
            };
            if (priceInput && saleInput) {
                priceInput.addEventListener('input', updateDiscount);
                saleInput.addEventListener('input', updateDiscount);
                updateDiscount();
            }

            const countInputs = document.querySelectorAll('[data-count-input]');
            const updateCount = (input) => {
                const key = input.dataset.countInput;
                const counter = document.querySelector(`[data-count-for="${key}"]`);
                if (!counter) return;
                const max = counter.dataset.countMax || '';
                counter.textContent = `${input.value.length}/${max}`;
            };
            countInputs.forEach((input) => {
                updateCount(input);
                input.addEventListener('input', () => updateCount(input));
            });
        });
    </script>
@endpush
