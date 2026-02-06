@component('layouts.shop')
    <header class="bg-earthy-gray dark:bg-neutral-900 py-10 px-4">
        <div class="max-w-4xl mx-auto">
            <nav aria-label="Breadcrumb" class="flex text-xs text-gray-400 uppercase tracking-widest mb-4">
                <ol class="flex items-center space-x-2">
                    <li><a class="hover:text-primary" wire:navigate href="{{ route('shop.home') }}">Ana Sayfa</a></li>
                    <li><span class="material-icons text-xs">chevron_right</span></li>
                    <li class="text-gray-800 dark:text-gray-200 font-medium">Ödeme Başarılı</li>
                </ol>
            </nav>
            <h1 class="text-4xl md:text-5xl font-display">Ödeme Başarılı</h1>
            <p class="text-gray-500 mt-3">Siparişiniz başarıyla alındı.</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-10">
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6 text-emerald-800 space-y-2">
            <div class="text-lg font-semibold">Teşekkürler!</div>
            @if (!empty($merchantOid))
                <div>Sipariş numaranız: <span class="font-semibold">#{{ $merchantOid }}</span></div>
            @endif
            <a wire:navigate href="{{ route('account.orders') }}" class="inline-flex items-center text-sm underline">Siparişlerime git</a>
        </div>
    </main>
@endcomponent
