@component('shop.account.layout')
    <div class="space-y-8">
        <div>
            <div class="text-xs uppercase tracking-widest text-gray-400">Hesabım</div>
            <h1 class="text-3xl font-display">Siparişlerim</h1>
            <p class="text-gray-500">Geçmiş siparişlerinizi görüntüleyin.</p>
        </div>

        @if ($orders->isEmpty())
            <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 text-gray-500">
                Henüz siparişiniz yok.
            </div>
        @else
            <div class="space-y-4">
                @foreach ($orders as $order)
                    <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6">
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                            <div>
                                <div class="text-xs uppercase tracking-widest text-gray-400">Sipariş #{{ $order->id }}</div>
                                <div class="text-lg font-display">{{ $order->created_at->format('d.m.Y H:i') }}</div>
                                <div class="text-sm text-gray-500 mt-1">Durum: {{ $order->status }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-400">Toplam</div>
                                <div class="text-xl font-display text-primary">{{ number_format($order->total_amount, 2) }} ₺</div>
                                <a wire:navigate href="{{ route('account.orders.show', $order) }}" class="mt-2 inline-flex items-center text-xs uppercase tracking-widest text-gray-500 hover:text-primary">Detay</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endcomponent
