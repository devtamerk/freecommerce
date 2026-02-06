@php
    $hero = $sliders->first();
    $featureOne = $sliders->skip(1)->first();
    $featureTwo = $sliders->skip(2)->first();
    $highlight = $sliders->skip(3)->first();
    $homeSettings = \App\Models\Setting::query()->whereIn('key', [
        'home_hero_description',
        'home_hero_cta_text',
        'home_hero_badge_title',
        'home_hero_badge_subtitle',
        'home_feature_badge',
        'home_feature_one_cta',
        'home_feature_two_cta',
        'home_story_title',
        'home_story_body',
        'home_values_title_1',
        'home_values_body_1',
        'home_values_title_2',
        'home_values_body_2',
        'home_values_title_3',
        'home_values_body_3',
        'home_values_title_4',
        'home_values_body_4',
        'home_highlight_title',
        'home_highlight_subtitle',
        'home_newsletter_title',
        'home_newsletter_subtitle',
        'home_newsletter_button',
    ])->pluck('value', 'key');
    $heroDescription = $homeSettings->get(
        'home_hero_description',
        'Hiçbir katkı maddesi, hiçbir rafine işlem yok. Sadece doğadan gelen saf lezzet ve sağlık. Ege Harmanı ile sofralarınız sağlıkla buluşsun.'
    );
    $heroCtaText = $homeSettings->get('home_hero_cta_text', 'Ürünleri İncele');
    $heroBadgeTitle = $homeSettings->get('home_hero_badge_title', 'Hasat 2024');
    $heroBadgeSubtitle = $homeSettings->get('home_hero_badge_subtitle', 'Erken Hasat Soğuk Sıkım');
    $featureBadge = $homeSettings->get('home_feature_badge', '%100 doğal • Katkısız • Antioksidan deposu');
    $featureOneCta = $homeSettings->get('home_feature_one_cta', 'Hemen Keşfet');
    $featureTwoCta = $homeSettings->get('home_feature_two_cta', 'Hemen İnceleyin');
    $storyTitle = $homeSettings->get('home_story_title', 'Ege Harmanı');
    $storyBody = $homeSettings->get(
        'home_story_body',
        "Zeytin yetiştiriciliği ailemize bir mirastır. 1850'den bugünlere bir yaşam kültünün nesilden nesile aktarılmasıyla bir gelenek haline gelmiştir.\n\nBu geleneği bizden sonraki nesillere aktarmayı misyonumuz olarak görmek yaptığımız işi sevmemizin en önemli sebeplerindendir. Zeytin ağaçlarımız yüzyıllardır tüm yaşanmışlığın yansımalarıdır. Bizden ve dedelerimizden önce burada olduklarını biliyoruz ve bizden yüzyıllar sonra da burada olmaları için elimizden gelen çalışmaları yapmaktayız."
    );
    $storyParagraphs = array_values(array_filter(array_map(
        'trim',
        preg_split('/\\r?\\n\\r?\\n/', (string) $storyBody)
    )));
    $values = [
        [
            'title' => $homeSettings->get('home_values_title_1', 'Katkısız'),
            'body' => $homeSettings->get(
                'home_values_body_1',
                'Zeytinyağımız, katkısız doğal bir ürün olup, %100 saf zeytin meyvesinin sıkılmasıyla elde edilir. Sağlık açısından zengin besleyici değerlere sahip olan bu yağ, doğallığını koruyarak sofralarımıza ulaşır.'
            ),
        ],
        [
            'title' => $homeSettings->get('home_values_title_2', 'Soğuk Sıkım'),
            'body' => $homeSettings->get(
                'home_values_body_2',
                'Soğuk sıkım zeytinyağı, zeytinlerin düşük sıcaklıkta ve mekanik yöntemlerle ekstrakte edilmesiyle elde edilen özel bir tür zeytinyağıdır. Bu yöntem, aromayı, besin değeri ve antioksidanları korur.'
            ),
        ],
        [
            'title' => $homeSettings->get('home_values_title_3', 'Vegan'),
            'body' => $homeSettings->get(
                'home_values_body_3',
                'Zeytinyağı, bitkisel kaynaklı bir yağ olan zeytin meyvesinden elde edilir ve hayvansal ürün içermez. Bu yağ, vegan beslenmeyi tercih eden bireyler için mükemmel bir seçenektir.'
            ),
        ],
        [
            'title' => $homeSettings->get('home_values_title_4', 'Erken Hasat'),
            'body' => $homeSettings->get(
                'home_values_body_4',
                'Zeytinlerin tam olgunlaşmadan, genellikle yeşil renkte ve daha küçük boyutta toplanma işlemidir. Bu yöntem, zeytinlerin yüksek seviyelerde fenolik bileşikler içermesini sağlar.'
            ),
        ],
    ];
    $highlightTitle = $homeSettings->get('home_highlight_title', 'Erken Hasat');
    $highlightSubtitle = $homeSettings->get('home_highlight_subtitle', "Kaz Dağları'nın asırlık zeytin ağaçlarından");
    $newsletterTitle = $homeSettings->get('home_newsletter_title', 'e-posta kayıt olun');
    $newsletterSubtitle = $homeSettings->get('home_newsletter_subtitle', 'e-posta sitemize abone olun, fırsatları kaçırmayın.');
    $newsletterButton = $homeSettings->get('home_newsletter_button', 'Gönder');
@endphp

<div>
    <header class="relative bg-earthy-gray dark:bg-dark-accent overflow-hidden">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 items-center min-h-[600px] gap-12 px-4 py-16">
            <div class="z-10 order-2 md:order-1">
                <h1 class="text-5xl md:text-6xl font-display mb-6 leading-tight">
                    {{ $hero?->title ?? 'Asırlık Tat,' }}<br/>{{ $hero?->subtitle ?? 'Sofranızda' }}
                </h1>
                <p class="text-gray-600 dark:text-gray-400 text-lg mb-8 max-w-md">
                    {{ $heroDescription }}
                </p>
                <a class="inline-block bg-primary text-white px-10 py-4 font-medium hover:opacity-90 transition-all shadow-lg" href="{{ $hero?->link_url ?? '#urunler' }}">
                    {{ $heroCtaText }}
                </a>
            </div>
            <div class="relative order-1 md:order-2">
                @if ($hero?->display_image_url)
                    <img alt="{{ $hero->title }}" class="rounded-lg shadow-2xl w-full aspect-[4/5] object-cover" src="{{ $hero->display_image_url }}"/>
                @else
                    <div class="rounded-lg shadow-2xl w-full aspect-[4/5] bg-gradient-to-br from-gray-200 via-white to-gray-100 dark:from-gray-800 dark:via-gray-900 dark:to-gray-800"></div>
                @endif
                <div class="absolute -bottom-6 -left-6 bg-white dark:bg-gray-900 p-6 shadow-xl hidden md:block">
                    <p class="text-primary font-bold text-sm tracking-widest uppercase mb-1">{{ $heroBadgeTitle }}</p>
                    <p class="font-display text-xl italic">{{ $heroBadgeSubtitle }}</p>
                </div>
            </div>
        </div>
    </header>

    <section id="urunler" class="py-24 px-4 max-w-7xl mx-auto">
    @php
        $currentCategoryName = $category === 'all'
            ? 'Tüm Kategoriler'
            : ($categories->firstWhere('slug', $category)?->name ?? 'Tüm Kategoriler');
    @endphp
    <div class="mb-16 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div>
            <h2 class="text-3xl font-display mb-4">En çok Tercih Edilenler</h2>
            <p class="text-gray-500 max-w-2xl">Ege Harmanı'nın zeytin tarlalarından özenle seçilen ve doğal yöntemlerle üretilen ürünlerimiz arasından en çok tercih edilenleri keşfedin!</p>
        </div>
        <div class="relative">
            <details class="group">
                <summary class="list-none cursor-pointer select-none border border-gray-200 dark:border-gray-700 px-5 py-3 rounded-full text-sm uppercase tracking-widest text-gray-600 dark:text-gray-300 flex items-center gap-2 hover:border-primary transition-colors">
                    <span>{{ $currentCategoryName }}</span>
                    <span class="material-icons text-base text-primary">expand_more</span>
                </summary>
                <div class="absolute right-0 mt-3 w-56 rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-xl z-20">
                    <a href="{{ route('shop.home') }}#urunler" class="block px-4 py-3 text-sm text-gray-700 dark:text-gray-200 hover:text-primary hover:bg-gray-50 dark:hover:bg-gray-800">Tüm Kategoriler</a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('shop.home', ['category' => $cat->slug]) }}#urunler" class="block px-4 py-3 text-sm text-gray-700 dark:text-gray-200 hover:text-primary hover:bg-gray-50 dark:hover:bg-gray-800">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </details>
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

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse ($products as $product)
            <div class="group">
                <a href="{{ route('product.show', $product) }}" class="block relative overflow-hidden mb-4 aspect-[4/5] rounded-lg bg-gray-100">
                    @if ($product->display_image_url)
                        <img alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $product->display_image_url }}"/>
                    @else
                        <div class="w-full h-full flex items-center justify-center text-sm text-gray-400">Görsel Yok</div>
                    @endif
                    @if ($product->has_discount)
                        <span class="absolute top-4 left-4 bg-primary text-white text-[10px] px-2 py-1 font-bold">İndirim</span>
                    @endif
                </a>
                <a href="{{ route('product.show', $product) }}" class="font-medium text-lg mb-2 block hover:text-primary">
                    {{ $product->name }}
                </a>
                <p class="mb-4">
                    @if ($product->has_discount)
                        <span class="text-gray-400 line-through text-sm mr-2">{{ number_format($product->price, 2) }} ₺</span>
                            <span class="text-primary font-bold">{{ number_format($product->sale_price, 2) }} ₺</span>
                        @else
                            <span class="text-primary font-bold">{{ number_format($product->price, 2) }} ₺</span>
                        @endif
                    </p>
                    <button class="w-full bg-primary text-white py-3 font-medium hover:opacity-90 transition-all" wire:click="addToCart({{ $product->id }})">
                        Sepete Ekle
                    </button>
                </div>
            @empty
                <div class="col-span-full rounded-xl border border-gray-200 bg-white p-8 text-center text-gray-600">
                    Ürün bulunamadı. Filtreleri değiştirip tekrar deneyin.
                </div>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="mt-10">
                {{ $products->links() }}
            </div>
        @endif
    </section>

    <section class="py-24 bg-earthy-gray dark:bg-dark-accent">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-16 items-center">
            <div class="relative">
                @if ($featureOne?->display_image_url)
                    <img alt="{{ $featureOne->title }}" class="rounded-lg shadow-xl w-full" src="{{ $featureOne->display_image_url }}"/>
                @else
                    <div class="rounded-lg shadow-xl w-full aspect-[4/3] bg-gradient-to-br from-gray-200 via-white to-gray-100 dark:from-gray-800 dark:via-gray-900 dark:to-gray-800"></div>
                @endif
            </div>
            <div>
                <h2 class="text-4xl font-display mb-6 leading-tight">{{ $featureOne?->title ?? 'Doğadan Gelen Şifa: Zeytin Yaprağıyla Tanışın!' }}</h2>
                <p class="text-gray-600 dark:text-gray-400 mb-8 leading-relaxed">
                    {{ $featureOne?->subtitle ?? "Kazdağları'nın temiz havasında yetişen zeytin ağaçlarından özenle toplanan yapraklar, katkısız ve doğal haliyle çay keyfinizi sağlıkla buluşturuyor." }}
                    <br/><br/>
                    <span class="italic font-medium text-primary">{{ $featureBadge }}</span>
                </p>
                <a class="inline-block bg-primary text-white px-8 py-3 font-medium hover:opacity-90 transition-all" href="{{ $featureOne?->link_url ?? '#urunler' }}">{{ $featureOneCta }}</a>
            </div>
        </div>
    </section>

    <section id="hikayemiz" class="py-24 px-4 text-center max-w-4xl mx-auto">
        <h2 class="text-3xl font-display mb-8">{{ $storyTitle }}</h2>
        <div class="space-y-6 text-gray-600 dark:text-gray-400 leading-relaxed italic">
            @foreach ($storyParagraphs as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </section>

    <section class="py-24 border-t border-gray-100 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-16 items-center">
            <div class="order-2 md:order-1">
                <h2 class="text-4xl font-display mb-6 leading-tight">{{ $featureTwo?->title ?? 'Cildiniz Doğallıkla Buluşsun' }}</h2>
                <p class="text-gray-600 dark:text-gray-400 mb-8 leading-relaxed">
                    {{ $featureTwo?->subtitle ?? 'Zeytinyağının saf gücünden ilham alarak üretilen Ege Harmanı Sabunları, doğadan gelen en temiz içeriklerle cildinizi şımartır. Paraben, sülfat ve katkı maddesi içermez; nazik dokusuyla cildinizi arındırır, nemlendirir ve korur. Gerçek temizlik, doğadan gelenle olur.' }}
                </p>
                <a class="inline-block bg-primary text-white px-8 py-3 font-medium hover:opacity-90 transition-all" href="{{ $featureTwo?->link_url ?? '#urunler' }}">{{ $featureTwoCta }}</a>
            </div>
            <div class="relative order-1 md:order-2">
                @if ($featureTwo?->display_image_url)
                    <img alt="{{ $featureTwo->title }}" class="rounded-lg shadow-xl w-full" src="{{ $featureTwo->display_image_url }}"/>
                @else
                    <div class="rounded-lg shadow-xl w-full aspect-[4/3] bg-gradient-to-br from-gray-200 via-white to-gray-100 dark:from-gray-800 dark:via-gray-900 dark:to-gray-800"></div>
                @endif
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50 dark:bg-gray-900/50 px-4">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            @foreach ($values as $value)
                <div class="text-center">
                    <h3 class="font-display text-xl mb-4">{{ $value['title'] }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $value['body'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="relative h-[500px] flex items-center justify-center text-center px-4 overflow-hidden">
        @if ($highlight?->display_image_url)
            <img alt="{{ $highlight->title }}" class="absolute inset-0 w-full h-full object-cover" src="{{ $highlight->display_image_url }}"/>
        @else
            <div class="absolute inset-0 w-full h-full bg-gradient-to-br from-gray-300 via-gray-100 to-gray-200 dark:from-gray-800 dark:via-gray-900 dark:to-gray-700"></div>
        @endif
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="relative z-10 text-white">
            <h2 class="text-4xl md:text-5xl font-display mb-4">{{ $highlightTitle }}</h2>
            <p class="text-lg opacity-90 italic">{{ $highlightSubtitle }}</p>
        </div>
    </section>

    <section id="blog" class="py-24 bg-white dark:bg-background-dark px-4 text-center">
        <h2 class="text-4xl font-display mb-2">{{ $newsletterTitle }}</h2>
        <p class="text-gray-500 mb-10">{{ $newsletterSubtitle }}</p>
        <form class="max-w-2xl mx-auto flex flex-col sm:flex-row gap-0 border-b-2 border-primary" onsubmit="return false;">
            <input class="flex-grow bg-transparent border-none py-4 px-6 focus:ring-0 text-lg placeholder:text-gray-400" placeholder="E-posta" required type="email"/>
            <button class="bg-primary text-white px-10 py-4 font-bold flex items-center justify-center hover:opacity-90 transition-all uppercase tracking-widest text-sm" type="submit">
                {{ $newsletterButton }} <span class="material-icons ml-2">east</span>
            </button>
        </form>
    </section>
</div>
