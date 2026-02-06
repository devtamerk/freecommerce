@component('layouts.shop')
    <header class="bg-earthy-gray dark:bg-neutral-900 py-10 px-4">
        <div class="max-w-4xl mx-auto">
            <nav aria-label="Breadcrumb" class="flex text-xs text-gray-400 uppercase tracking-widest mb-4">
                <ol class="flex items-center space-x-2">
                    <li><a class="hover:text-primary" wire:navigate href="{{ route('shop.home') }}">Ana Sayfa</a></li>
                    <li><span class="material-icons text-xs">chevron_right</span></li>
                    <li class="text-gray-800 dark:text-gray-200 font-medium">PayTR Ödeme</li>
                </ol>
            </nav>
            <h1 class="text-4xl md:text-5xl font-display">Güvenli Ödeme</h1>
            <p class="text-gray-500 mt-3">Sipariş #{{ $order->id }} için ödeme adımındasınız.</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-10">
        <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 space-y-4">
            <div class="text-sm text-gray-500">PayTR güvenli ödeme ekranı aşağıda yüklenecektir.</div>
            <iframe id="paytriframe" src="https://www.paytr.com/odeme/guvenli/{{ $token }}" frameborder="0" scrolling="no" class="w-full min-h-[650px]"></iframe>
        </div>
    </main>

    @push('scripts')
        <script src="https://www.paytr.com/js/iframeResizer.min.js"></script>
        <script>
            iFrameResize({}, '#paytriframe');
        </script>
    @endpush
@endcomponent
