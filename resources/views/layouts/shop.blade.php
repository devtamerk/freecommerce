@php
    $siteSettings = \App\Models\Setting::query()
        ->whereIn('key', ['site_name', 'home_announcement_text', 'home_announcement_enabled'])
        ->pluck('value', 'key');
    $siteName = $siteSettings->get('site_name', 'BasicCommerce');
    $announcementEnabled = ($siteSettings->get('home_announcement_enabled', '1') ?? '1') === '1';
    $announcementText = $siteSettings->get(
        'home_announcement_text',
        '%100 Doğal Soğuk Sıkım Zeytinyağı — 1000₺ ve Üzeri Ücretsiz Kargo - Tüm Ürünlerimiz Coğrafi İşaretlidir →'
    );
    $pages = \App\Models\Page::query()->where('is_active', true)->orderBy('title')->get();
    $categories = \App\Models\Category::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
    $siteParts = preg_split('/\s+/', trim($siteName)) ?: [];
    $siteLast = array_pop($siteParts);
    $siteFirst = trim(implode(' ', $siteParts));
@endphp

<!DOCTYPE html>
<html lang="tr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $siteName }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;600;700&family=Material+Icons&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="shop-theme bg-background-light dark:bg-background-dark text-gray-800 dark:text-gray-200 transition-colors duration-300">
    @if ($announcementEnabled && trim((string) $announcementText) !== '')
        <div class="bg-primary text-white text-center py-2 text-xs font-medium tracking-wide">
            {{ $announcementText }}
        </div>
    @endif

    <nav class="border-b border-gray-100 dark:border-gray-800 sticky top-0 bg-white/80 dark:bg-[#121212]/80 backdrop-blur-md z-50">
        <div class="max-w-7xl mx-auto px-4 h-20 flex items-center justify-between">
            <div class="flex-1 hidden md:flex gap-8 text-sm font-medium">
                <details class="group relative">
                    <summary class="list-none cursor-pointer select-none hover:text-primary transition-colors flex items-center gap-1">
                        Ürünlerimiz
                        <span class="material-icons text-base text-primary">expand_more</span>
                    </summary>
                    <div class="absolute left-0 mt-3 w-60 rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-xl z-20 overflow-hidden">
                        <a class="block px-4 py-3 text-sm text-gray-700 dark:text-gray-200 hover:text-primary hover:bg-gray-50 dark:hover:bg-gray-800" wire:navigate href="{{ route('shop.catalog') }}">Tüm Ürünler</a>
                        @foreach ($categories as $cat)
                            <a class="block px-4 py-3 text-sm text-gray-700 dark:text-gray-200 hover:text-primary hover:bg-gray-50 dark:hover:bg-gray-800" wire:navigate href="{{ route('shop.catalog', ['category' => $cat->slug]) }}">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </details>
                <a class="hover:text-primary transition-colors" wire:navigate href="{{ route('shop.home') }}#hikayemiz">Hikayemiz</a>
                <a class="hover:text-primary transition-colors" wire:navigate href="{{ route('shop.home') }}#blog">Blog</a>
            </div>
            <a wire:navigate href="{{ route('shop.home') }}" class="flex-none text-2xl font-display font-bold tracking-tighter">
                @if ($siteFirst !== '')
                    {{ $siteFirst }} <span class="text-primary italic">{{ $siteLast }}</span>
                @else
                    <span class="text-primary italic">{{ $siteLast }}</span>
                @endif
            </a>
            <div class="flex-1 flex justify-end gap-6 items-center">
                <a wire:navigate href="{{ route('shop.catalog') }}" class="hover:text-primary transition-colors" aria-label="Ürünler">
                    <span class="material-icons">search</span>
                </a>
                @auth
                    <a wire:navigate href="{{ route('account.profile') }}" class="hover:text-primary transition-colors" aria-label="Hesabım">
                        <span class="material-icons">person_outline</span>
                    </a>
                @else
                    <a wire:navigate href="{{ route('login') }}" class="hover:text-primary transition-colors" aria-label="Giriş yap">
                        <span class="material-icons">person_outline</span>
                    </a>
                @endauth
                <a wire:navigate href="{{ route('cart') }}" class="hover:text-primary transition-colors relative" aria-label="Sepet">
                    <span class="material-icons">shopping_bag</span>
                    @livewire('shop.cart-count')
                </a>
                <button class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800" id="theme-toggle" aria-label="Tema değiştir">
                    <span class="material-icons text-sm">dark_mode</span>
                </button>
                @auth
                    <form method="post" action="{{ route('logout') }}" class="hidden md:block">
                        @csrf
                        <button class="text-xs uppercase tracking-widest text-gray-500 hover:text-primary">Çıkış</button>
                    </form>
                @else
                    <a wire:navigate href="{{ route('register') }}" class="hidden md:block text-xs uppercase tracking-widest text-gray-500 hover:text-primary">Kayıt</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>

    <footer class="bg-gray-50 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 pt-16 pb-8 px-4">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div>
                <h4 class="font-bold text-sm uppercase tracking-widest mb-6">Yasal Belgeler</h4>
                <ul class="space-y-3 text-sm text-gray-500 dark:text-gray-400">
                    @if ($pages->isNotEmpty())
                        @foreach ($pages as $page)
                            <li><a class="hover:text-primary transition-colors" wire:navigate href="{{ route('page.show', $page) }}">{{ $page->title }}</a></li>
                        @endforeach
                    @else
                        <li><a class="hover:text-primary transition-colors" href="#">İptal &amp; İade Politikası</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Gizlilik &amp; Güvenlik</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">İletişim</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Kargo</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Mesafeli Satış Sözleşmesi</a></li>
                    @endif
                </ul>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed italic max-w-lg">
                    İlyada Destanı'ndan modern zamanlara kadar yüzyıllardır değerini kaybetmemiş, Homeros'un "altın sıvı"
                    olarak adlandırdığı, mutfakların vazgeçilmezi olan zeytinyağının; zeytin ağacından başlayıp mutfağımıza
                    uzanan serüvenine 1850'den beri eşlik ediyoruz.
                </p>
            </div>
            <div class="flex justify-end items-start">
                <div class="w-32 h-32 rounded-full bg-white/70 dark:bg-gray-800/70 border border-gray-200 dark:border-gray-700 flex items-center justify-center text-xs text-gray-400">
                    Zeytin Dalı
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto border-t border-gray-200 dark:border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-4">
                <span class="text-xs text-gray-400">ÖDEME YÖNTEMLERİ</span>
                <div class="flex gap-2 opacity-60 grayscale hover:grayscale-0 transition-all">
                    <div class="w-10 h-6 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center font-bold text-[8px]">iyzico</div>
                    <div class="w-10 h-6 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center font-bold text-[8px]">VISA</div>
                    <div class="w-10 h-6 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center font-bold text-[8px]">MC</div>
                    <div class="w-10 h-6 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center font-bold text-[8px]">troy</div>
                </div>
            </div>
            <div class="text-xs text-gray-400">
                © {{ now()->year }}, {{ $siteName }}. Tüm hakları saklıdır.
            </div>
        </div>
    </footer>

    @livewireScripts
    @stack('scripts')
    <script>
        const root = document.documentElement;
        const themeToggleBtn = document.getElementById('theme-toggle');
        const icon = themeToggleBtn ? themeToggleBtn.querySelector('.material-icons') : null;
        const storedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;

        if (storedTheme === 'dark' || (!storedTheme && prefersDark)) {
            root.classList.add('dark');
            if (icon) icon.textContent = 'light_mode';
        } else if (icon) {
            icon.textContent = 'dark_mode';
        }

        themeToggleBtn?.addEventListener('click', () => {
            root.classList.toggle('dark');
            const isDark = root.classList.contains('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            if (icon) icon.textContent = isDark ? 'light_mode' : 'dark_mode';
        });
    </script>
</body>
</html>
