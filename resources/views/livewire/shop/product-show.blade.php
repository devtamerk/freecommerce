<div>
    <nav class="max-w-7xl mx-auto px-4 py-6 text-xs text-gray-400 uppercase tracking-widest">
        <a class="hover:text-primary" href="{{ route('shop.home') }}">Ana Sayfa</a>
        <span class="mx-2">/</span>
        @if ($product->category)
            <a class="hover:text-primary" href="{{ route('shop.home') }}?category={{ $product->category->slug }}">{{ $product->category->name }}</a>
            <span class="mx-2">/</span>
        @endif
        <span class="text-gray-800 dark:text-gray-100">{{ $product->name }}</span>
    </nav>

    <section class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 mb-20">
        <div class="flex flex-col-reverse md:flex-row gap-4">
            @php
                $gallery = $product->gallery_images;
            @endphp
            <div class="flex flex-row md:flex-col gap-4">
                @foreach ($gallery as $image)
                    <button
                        type="button"
                        class="w-20 h-24 border overflow-hidden cursor-pointer transition-colors {{ $selectedImage === $image ? 'border-primary' : 'border-transparent hover:border-primary' }}"
                        wire:click="selectImage(@js($image))"
                    >
                        <img alt="{{ $product->name }}" class="w-full h-full object-cover" src="{{ $image }}"/>
                    </button>
                @endforeach
            </div>
            <div class="flex-1 bg-earthy-gray dark:bg-dark-accent rounded-lg overflow-hidden">
                @if ($selectedImage)
                    <img alt="{{ $product->name }}" class="w-full aspect-[4/5] object-cover" src="{{ $selectedImage }}"/>
                @else
                    <div class="w-full aspect-[4/5] flex items-center justify-center text-gray-400">Görsel Yok</div>
                @endif
            </div>
        </div>

        <div class="flex flex-col">
            <div class="mb-2">
                <span class="text-xs font-bold text-primary tracking-widest uppercase">
                    {{ $product->brand?->name ?? 'Özel Seri' }}
                </span>
            </div>
            <h1 class="text-4xl md:text-5xl font-display mb-4 leading-tight">{{ $product->name }}</h1>
            <div class="flex items-center gap-4 mb-6">
                <div class="flex text-primary">
                    @php
                        $roundedRating = round($averageRating * 2) / 2;
                    @endphp
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($roundedRating >= $i)
                            <span class="material-icons text-sm">star</span>
                        @elseif ($roundedRating >= $i - 0.5)
                            <span class="material-icons text-sm">star_half</span>
                        @else
                            <span class="material-icons text-sm">star_border</span>
                        @endif
                    @endfor
                </div>
                <span class="text-sm text-gray-500 underline">
                    {{ $reviewCount > 0 ? "($reviewCount Müşteri Yorumu)" : '(Henüz yorum yok)' }}
                </span>
            </div>
            <div class="text-3xl font-display text-primary mb-8">
                @if ($product->has_discount)
                    <span class="text-base text-gray-400 line-through mr-2">{{ number_format($product->price, 2) }} ₺</span>
                    {{ number_format($product->sale_price, 2) }} ₺
                @else
                    {{ number_format($product->price, 2) }} ₺
                @endif
            </div>

            @if ($product->short_description)
                <p class="text-gray-600 dark:text-gray-400 mb-8 leading-relaxed">{{ $product->short_description }}</p>
            @endif

            <div class="mb-8">
                <span class="block text-sm font-semibold mb-3 uppercase tracking-wider">Seçenek</span>
                <div class="flex gap-4">
                    <button class="px-6 py-2 border-2 border-primary bg-primary text-white text-sm font-medium">Standart</button>
                </div>
            </div>

            <div class="flex gap-4 mb-10">
                <div class="flex items-center border border-gray-300 dark:border-gray-700">
                    <button type="button" class="px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-800" wire:click="decrementQuantity">-</button>
                    <input class="w-12 text-center border-none focus:ring-0 bg-transparent" type="number" min="1" wire:model.live="quantity"/>
                    <button type="button" class="px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-800" wire:click="incrementQuantity">+</button>
                </div>
                <button class="flex-1 bg-primary text-white py-4 font-bold hover:opacity-90 transition-all uppercase tracking-widest text-sm shadow-lg shadow-primary/20" wire:click="addToCart">
                    Sepete Ekle
                </button>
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

            <div class="border-t border-gray-100 dark:border-gray-800 pt-6 space-y-3">
                <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                    <span class="material-icons text-primary text-lg">verified_user</span>
                    <span>Orijinallik Garantisi</span>
                </div>
                <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                    <span class="material-icons text-primary text-lg">local_shipping</span>
                    <span>{{ number_format($shippingFreeThreshold, 0) }} ₺ üzeri ücretsiz kargo</span>
                </div>
                <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                    <span class="material-icons text-primary text-lg">workspace_premium</span>
                    <span>Standart kargo {{ number_format($shippingFlatFee, 2) }} ₺</span>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-earthy-gray dark:bg-dark-accent py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex border-b border-gray-200 dark:border-gray-700 mb-8 overflow-x-auto">
                <button class="px-8 py-4 font-display text-lg whitespace-nowrap {{ $tab === 'description' ? 'tab-active' : 'text-gray-400 hover:text-primary' }}" wire:click="setTab('description')">Ürün Açıklaması</button>
                <button class="px-8 py-4 font-display text-lg whitespace-nowrap {{ $tab === 'nutrition' ? 'tab-active' : 'text-gray-400 hover:text-primary' }}" wire:click="setTab('nutrition')">Besin Değerleri</button>
                <button class="px-8 py-4 font-display text-lg whitespace-nowrap {{ $tab === 'usage' ? 'tab-active' : 'text-gray-400 hover:text-primary' }}" wire:click="setTab('usage')">Kullanım Önerileri</button>
            </div>
            <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-400">
                @if ($tab === 'description')
                    @if ($product->long_description)
                        {!! $product->long_description !!}
                    @elseif ($product->description)
                        <p>{{ $product->description }}</p>
                    @else
                        <p>Ürün açıklaması henüz eklenmedi.</p>
                    @endif
                @elseif ($tab === 'nutrition')
                    @if ($product->nutrition_description)
                        {!! $product->nutrition_description !!}
                    @else
                        <p>Besin değerleri henüz eklenmedi.</p>
                    @endif
                @else
                    @if ($product->usage_description)
                        {!! $product->usage_description !!}
                    @else
                        <p>Kullanım önerileri henüz eklenmedi.</p>
                    @endif
                @endif
            </div>
        </div>
    </section>

    <section class="py-20 border-b border-gray-100 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-display text-center mb-16 italic">Neden {{ \App\Models\Setting::getValue('site_name', 'Ege Harmanı') }}?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
                <div>
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
                        <span class="material-icons text-3xl">thermostat</span>
                    </div>
                    <h3 class="font-display text-xl mb-3">Soğuk Sıkım</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Isıl işlem görmeden, zeytinin özünü ve sağlığını koruyarak 24 derecenin altında üretiyoruz.</p>
                </div>
                <div>
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
                        <span class="material-icons text-3xl">eco</span>
                    </div>
                    <h3 class="font-display text-xl mb-3">Organik Üretim</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Kimyasal gübre ve ilaç kullanmadan, tamamen doğal döngüsünde yetişen ağaçlardan hasat yapıyoruz.</p>
                </div>
                <div>
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
                        <span class="material-icons text-3xl">pan_tool</span>
                    </div>
                    <h3 class="font-display text-xl mb-3">El ile Hasat</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Zeytin tanelerini ve dallarını zedelemeden, özenle tek tek el ile veya sarsıcı makinelerle dalından topluyoruz.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 max-w-4xl mx-auto px-4">
        <h2 class="text-3xl font-display mb-12">Müşteri Yorumları</h2>
        @if (session('review_message'))
            <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-emerald-700">
                {{ session('review_message') }}
            </div>
        @endif

        @error('review')
            <div class="mb-6 rounded-xl bg-rose-50 border border-rose-100 px-4 py-3 text-rose-700">
                {{ $message }}
            </div>
        @enderror

        @if ($reviews->isEmpty())
            <div class="rounded-2xl border border-gray-100 dark:border-gray-800 p-6 text-gray-500">
                Henüz yorum bulunmuyor. İlk yorumu siz paylaşın.
            </div>
        @else
            <div class="space-y-12">
                @foreach ($reviews as $review)
                    <div class="border-b border-gray-100 dark:border-gray-800 pb-8">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="flex text-primary">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span class="material-icons text-sm">
                                        {{ $review->rating >= $i ? 'star' : 'star_border' }}
                                    </span>
                                @endfor
                            </div>
                            <span class="font-bold text-sm">{{ $review->user?->name ?? 'Misafir' }}</span>
                            <span class="text-xs text-gray-400 italic">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        @if ($review->title)
                            <div class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">{{ $review->title }}</div>
                        @endif
                        <p class="text-gray-600 dark:text-gray-400">{{ $review->body }}</p>
                        @if ($review->images->isNotEmpty())
                            <div class="mt-4 flex flex-wrap gap-3">
                                @foreach ($review->images as $image)
                                    <img src="{{ $image->url }}" alt="Yorum görseli" class="h-20 w-24 rounded-lg object-cover border border-gray-200 dark:border-gray-700">
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-12 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 space-y-4">
            <h3 class="text-xl font-display">Yorum Yaz</h3>
            @auth
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-gray-500">Puan</label>
                        <select class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm dark:bg-gray-900/70 dark:border-gray-700 focus:border-primary focus:ring-primary" wire:model.live="reviewRating">
                            <option value="5">5 - Mükemmel</option>
                            <option value="4">4 - Çok İyi</option>
                            <option value="3">3 - İyi</option>
                            <option value="2">2 - Orta</option>
                            <option value="1">1 - Kötü</option>
                        </select>
                        @error('reviewRating')
                            <div class="text-xs text-rose-600 mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Başlık (opsiyonel)</label>
                        <input type="text" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm dark:bg-gray-900/70 dark:border-gray-700 focus:border-primary focus:ring-primary" wire:model.live="reviewTitle" maxlength="120">
                        @error('reviewTitle')
                            <div class="text-xs text-rose-600 mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Yorum</label>
                    <textarea rows="4" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm dark:bg-gray-900/70 dark:border-gray-700 focus:border-primary focus:ring-primary" wire:model.live="reviewBody"></textarea>
                    @error('reviewBody')
                        <div class="text-xs text-rose-600 mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="text-sm text-gray-500">Fotoğraflar (en fazla 5)</label>
                    <input type="file" multiple accept="image/*" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm dark:bg-gray-900/70 dark:border-gray-700 focus:border-primary focus:ring-primary" wire:model="reviewImages">
                    @error('reviewImages')
                        <div class="text-xs text-rose-600 mt-1">{{ $message }}</div>
                    @enderror
                    @error('reviewImages.*')
                        <div class="text-xs text-rose-600 mt-1">{{ $message }}</div>
                    @enderror
                    @if (!empty($reviewImages))
                        <div class="mt-3 flex flex-wrap gap-3">
                            @foreach ($reviewImages as $tempImage)
                                <img src="{{ $tempImage->temporaryUrl() }}" alt="Önizleme" class="h-20 w-24 rounded-lg object-cover border border-gray-200">
                            @endforeach
                        </div>
                    @endif
                </div>
                <button class="w-full sm:w-auto bg-primary text-white py-3 px-8 font-medium hover:opacity-90 transition-all" wire:click="submitReview">
                    Yorumu Gönder
                </button>
            @else
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    Yorum yazabilmek için giriş yapmalısınız.
                    <a class="text-primary underline ml-1" href="{{ route('login') }}">Giriş yap</a>
                </div>
            @endauth
        </div>
    </section>

    @if ($relatedProducts->isNotEmpty())
        <section class="py-20 bg-earthy-gray dark:bg-dark-accent px-4">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-end mb-10">
                    <h2 class="text-3xl font-display">Benzer Ürünler</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach ($relatedProducts as $related)
                        <div class="group">
                            <div class="relative overflow-hidden mb-4 aspect-[4/5] bg-white dark:bg-gray-900">
                                @if ($related->display_image_url)
                                    <img alt="{{ $related->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $related->display_image_url }}"/>
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-sm text-gray-400">Görsel Yok</div>
                                @endif
                            </div>
                            <h3 class="font-medium text-lg mb-2">{{ $related->name }}</h3>
                            <p class="text-primary font-bold mb-4">
                                @if ($related->has_discount)
                                    {{ number_format($related->sale_price, 2) }} ₺
                                @else
                                    {{ number_format($related->price, 2) }} ₺
                                @endif
                            </p>
                            <a class="w-full inline-flex items-center justify-center bg-primary text-white py-3 font-medium hover:opacity-90 transition-all" href="{{ route('product.show', $related) }}">İncele</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>
