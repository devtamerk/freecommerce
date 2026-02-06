<div>
    <header class="bg-earthy-gray dark:bg-neutral-900 py-12 px-4">
        <div class="max-w-7xl mx-auto">
            <nav aria-label="Breadcrumb" class="flex text-xs text-gray-400 uppercase tracking-widest mb-4">
                <ol class="flex items-center space-x-2">
                    <li><a class="hover:text-primary" wire:navigate href="{{ route('shop.home') }}">Ana Sayfa</a></li>
                    <li><span class="material-icons text-xs">chevron_right</span></li>
                    <li class="text-gray-800 dark:text-gray-200 font-medium">
                        {{ $category === 'all' ? 'Tüm Ürünler' : ($categories->firstWhere('slug', $category)?->name ?? 'Tüm Ürünler') }}
                    </li>
                </ol>
            </nav>
            <h1 class="text-4xl md:text-5xl font-display">
                {{ $category === 'all' ? 'Tüm Ürünler' : ($categories->firstWhere('slug', $category)?->name ?? 'Tüm Ürünler') }}
            </h1>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex flex-col lg:flex-row gap-12">
            <aside class="w-full lg:w-64 space-y-10">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest mb-6 border-b border-gray-100 dark:border-gray-800 pb-2">Kategoriler</h3>
                    <ul class="space-y-4 text-sm font-medium text-gray-600 dark:text-gray-400">
                        <li>
                        <a wire:navigate class="hover:text-primary flex justify-between items-center {{ $category === 'all' ? 'text-primary font-semibold' : '' }}" href="{{ route('shop.catalog') }}">
                            Tüm Ürünler <span>({{ $totalCount }})</span>
                        </a>
                        </li>
                        @foreach ($categories as $cat)
                            <li>
                                <a
                                    wire:navigate
                                    class="hover:text-primary flex justify-between items-center {{ $category === $cat->slug ? 'text-primary font-semibold' : '' }}"
                                    href="{{ route('shop.catalog', ['category' => $cat->slug]) }}"
                                >
                                    {{ $cat->name }} <span>({{ $cat->products_count }})</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest mb-6 border-b border-gray-100 dark:border-gray-800 pb-2">Fiyat Aralığı</h3>
                    <div class="px-2">
                        <input
                            class="w-full h-1 bg-gray-200 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer accent-[#c2b01c]"
                            type="range"
                            min="0"
                            max="{{ max($maxAvailablePrice, 1) }}"
                            wire:model.live="priceMax"
                        />
                        <div class="flex justify-between mt-4 text-xs font-medium text-gray-500">
                            <span>0₺</span>
                            <span>{{ number_format($priceMax ?? $maxAvailablePrice, 0) }}₺</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest mb-6 border-b border-gray-100 dark:border-gray-800 pb-2">Ürün Özellikleri</h3>
                    <div class="space-y-3">
                        <label class="flex items-center text-sm cursor-not-allowed text-gray-400">
                            <input class="form-checkbox h-4 w-4 text-primary border-gray-300 rounded focus:ring-primary" type="checkbox" disabled>
                            <span class="ml-3">Erken Hasat</span>
                        </label>
                        <label class="flex items-center text-sm cursor-not-allowed text-gray-400">
                            <input class="form-checkbox h-4 w-4 text-primary border-gray-300 rounded focus:ring-primary" type="checkbox" disabled>
                            <span class="ml-3">Soğuk Sıkım</span>
                        </label>
                        <label class="flex items-center text-sm cursor-not-allowed text-gray-400">
                            <input class="form-checkbox h-4 w-4 text-primary border-gray-300 rounded focus:ring-primary" type="checkbox" disabled>
                            <span class="ml-3">Organik</span>
                        </label>
                        <label class="flex items-center text-sm cursor-not-allowed text-gray-400">
                            <input class="form-checkbox h-4 w-4 text-primary border-gray-300 rounded focus:ring-primary" type="checkbox" disabled>
                            <span class="ml-3">Coğrafi İşaretli</span>
                        </label>
                        <div class="text-xs text-gray-400">Özellik filtreleri yakında.</div>
                    </div>
                </div>

                <div class="relative bg-[#556b2f] text-white p-6 overflow-hidden">
                    <p class="text-[10px] uppercase tracking-[0.2em] mb-2 font-semibold">Yeni Sezon</p>
                    <h4 class="text-xl mb-4 font-display italic">2024 Hasat Ürünleri</h4>
                    <a class="text-xs font-bold border-b border-white pb-1 hover:text-primary hover:border-primary transition-all uppercase" wire:navigate href="{{ route('shop.catalog') }}">İncele</a>
                </div>
            </aside>

            <div class="flex-1">
                <div class="flex flex-col sm:flex-row justify-between items-center pb-8 mb-8 border-b border-gray-100 dark:border-gray-800 gap-4">
                    <p class="text-sm text-gray-500">
                        <span class="font-bold text-gray-800 dark:text-white">{{ $totalCount }}</span> ürün gösteriliyor
                    </p>
                    <div class="flex items-center gap-4">
                        <label class="text-xs uppercase tracking-widest font-bold text-gray-400">Sıralama:</label>
                        <select class="border-none bg-transparent text-sm font-medium focus:ring-0 cursor-pointer text-gray-800 dark:text-gray-200" wire:model.live="sort">
                            <option value="smart">Akıllı Sıralama</option>
                            <option value="newest">En Yeni</option>
                            <option value="price_asc">Fiyata Göre Artan</option>
                            <option value="price_desc">Fiyata Göre Azalan</option>
                        </select>
                    </div>
                </div>

                @if (session('message'))
                    <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-emerald-700">
                        {{ session('message') }}
                    </div>
                @endif

                @error('cart')
                    <div class="mb-6 rounded-xl bg-rose-50 border border-rose-100 px-4 py-3 text-rose-700">
                        {{ $message }}
                    </div>
                @enderror

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-8 gap-y-12">
                    @forelse ($products as $product)
                        <div class="group">
                            <div class="relative overflow-hidden mb-6 aspect-[4/5] bg-gray-50">
                                <a wire:navigate href="{{ route('product.show', $product) }}">
                                    @if ($product->display_image_url)
                                        <img alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="{{ $product->display_image_url }}"/>
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-sm text-gray-400">Görsel Yok</div>
                                    @endif
                                </a>
                                @if ($product->has_discount)
                                    <span class="absolute top-4 left-4 bg-primary text-white text-[10px] px-3 py-1 font-bold uppercase tracking-widest">İndirim</span>
                                @endif
                                <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 opacity-0 group-hover:opacity-100">
                                    <button class="w-full bg-white dark:bg-neutral-900 text-gray-800 dark:text-white py-4 font-bold text-xs uppercase tracking-widest shadow-xl hover:bg-primary hover:text-white transition-all flex items-center justify-center gap-2" wire:click="addToCart({{ $product->id }})">
                                        <span class="material-icons text-[18px]">shopping_bag</span>
                                        Sepete Ekle
                                    </button>
                                </div>
                            </div>
                            <p class="text-[10px] text-primary font-bold uppercase tracking-widest mb-2">{{ $product->category?->name ?? 'Ürün' }}</p>
                            <a wire:navigate href="{{ route('product.show', $product) }}" class="text-lg font-medium mb-3 leading-snug group-hover:text-primary transition-colors block">
                                {{ $product->name }}
                            </a>
                            <div class="flex items-center gap-3">
                                @if ($product->has_discount)
                                    <span class="text-gray-400 line-through text-sm">{{ number_format($product->price, 2) }}₺</span>
                                    <span class="text-gray-800 dark:text-white font-bold text-lg">{{ number_format($product->sale_price, 2) }}₺</span>
                                @else
                                    <span class="text-gray-800 dark:text-white font-bold text-lg">{{ number_format($product->price, 2) }}₺</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full rounded-xl border border-gray-200 bg-white p-8 text-center text-gray-600">
                            Ürün bulunamadı.
                        </div>
                    @endforelse
                </div>

                @if ($hasMore)
                    <div id="catalog-load-more" class="mt-16 flex items-center justify-center text-sm text-gray-400" data-catalog-sentinel>
                        Yükleniyor...
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>

@push('scripts')
    <script>
        const initCatalogObserver = () => {
            const sentinel = document.querySelector('[data-catalog-sentinel]');
            if (!sentinel || !window.Livewire) return;
            const root = sentinel.closest('[wire\\:id]');
            if (!root) return;
            const componentId = root.getAttribute('wire:id');
            if (!componentId) return;

            if (sentinel.dataset.observing) return;
            sentinel.dataset.observing = '1';

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    window.Livewire.find(componentId)?.call('loadMore');
                });
            }, { rootMargin: '200px' });

            observer.observe(sentinel);
        };

        document.addEventListener('livewire:navigated', initCatalogObserver);
        document.addEventListener('DOMContentLoaded', initCatalogObserver);
    </script>
@endpush
