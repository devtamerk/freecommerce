<div class="max-w-5xl mx-auto px-4 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Sepet</h1>
            <p class="text-slate-600">Ürünlerini kontrol et ve devam et.</p>
        </div>
        <button class="text-sm text-slate-500 hover:text-slate-700" wire:click="clear">Sepeti Boşalt</button>
    </div>

    @if (count($items) === 0)
        <div class="rounded-xl border border-slate-200 bg-white p-8 text-center text-slate-600">
            Sepetiniz boş. <a class="text-slate-900 underline" href="{{ route('shop.home') }}">Ürünlere göz atın</a>.
        </div>
    @else
        <div class="grid gap-6">
            @foreach ($items as $item)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <div class="h-20 w-24 rounded-xl bg-slate-100 overflow-hidden">
                            @if ($item['image_url'])
                                <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover">
                            @else
                                <div class="h-full w-full flex items-center justify-center text-xs text-slate-400">Görsel</div>
                            @endif
                        </div>
                        <div>
                            <div class="font-semibold text-slate-900">{{ $item['name'] }}</div>
                            <div class="text-sm text-slate-500">{{ number_format($item['price'], 2) }} ₺</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <button class="h-9 w-9 rounded-lg border border-slate-200" wire:click="decrement({{ $item['product_id'] }})">-</button>
                        <div class="w-10 text-center">{{ $item['quantity'] }}</div>
                        <button class="h-9 w-9 rounded-lg border border-slate-200" wire:click="increment({{ $item['product_id'] }})">+</button>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-lg font-semibold text-slate-900">{{ number_format($item['line_total'], 2) }} ₺</div>
                        <button class="text-sm text-rose-500 hover:text-rose-700" wire:click="remove({{ $item['product_id'] }})">Sil</button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="border-t border-slate-200 pt-6 space-y-3">
            <div class="flex items-center justify-between text-sm text-slate-600">
                <span>Ara toplam</span>
                <span>{{ number_format(\App\Support\Cart::subtotal(), 2) }} ₺</span>
            </div>
            <div class="flex items-center justify-between text-sm text-slate-600">
                <span>Kargo</span>
                <span>
                    @if (\App\Support\Cart::shipping() > 0)
                        {{ number_format(\App\Support\Cart::shipping(), 2) }} ₺
                    @else
                        Ücretsiz
                    @endif
                </span>
            </div>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-lg font-semibold text-slate-900">
                    Toplam: {{ number_format($this->total, 2) }} ₺
                </div>
                <a href="{{ route('checkout') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 text-white px-5 py-3 text-sm hover:bg-slate-700">
                    Ödemeye Geç
                </a>
            </div>
        </div>
    @endif
</div>
