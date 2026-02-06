<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 admin-theme">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-slate-900 text-slate-100 p-6 hidden md:flex md:flex-col">
            <div class="text-lg font-semibold mb-6">Admin Panel</div>
            <nav class="space-y-2 text-sm flex-1">
                <a wire:navigate href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Dashboard</a>
                <a wire:navigate href="{{ route('admin.products.index') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Ürünler</a>
                <a wire:navigate href="{{ route('admin.categories.index') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Kategoriler</a>
                <a wire:navigate href="{{ route('admin.brands.index') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Markalar</a>
                <a wire:navigate href="{{ route('admin.customers.index') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Müşteriler</a>
                <a wire:navigate href="{{ route('admin.sliders.index') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Slider</a>
                <a wire:navigate href="{{ route('admin.pages.index') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Sayfalar</a>
                <a wire:navigate href="{{ route('admin.orders.index') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Siparişler</a>
                <a wire:navigate href="{{ route('admin.reviews.index') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Yorumlar</a>
                <a wire:navigate href="{{ route('admin.settings.edit') }}" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Ayarlar</a>
            </nav>
            <form method="post" action="{{ route('admin.logout') }}">
                @csrf
                <button class="w-full text-left rounded-lg px-3 py-2 hover:bg-slate-800">Çıkış</button>
            </form>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6">
                <div class="flex items-center gap-3">
                    <div class="hidden md:block text-sm text-slate-500">Yönetim Merkezi</div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="hidden md:flex items-center rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                        <input type="text" placeholder="Ara..." class="bg-transparent border-none text-sm focus:ring-0 p-0">
                    </div>
                    <a wire:navigate href="{{ route('shop.home') }}" class="text-sm text-slate-500 hover:text-slate-700">Mağazayı Gör</a>
                    <div class="h-9 w-9 rounded-full bg-slate-200 flex items-center justify-center text-xs text-slate-600">
                        ADM
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6 md:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewire('admin.toast')
    @livewireScripts
    @stack('scripts')
</body>
</html>
