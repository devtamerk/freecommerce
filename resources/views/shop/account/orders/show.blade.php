@component('shop.account.layout')
    <div class="space-y-8">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <div class="text-xs uppercase tracking-widest text-gray-400">Sipariş #{{ $order->id }}</div>
                <h1 class="text-3xl font-display">{{ $order->created_at->format('d.m.Y H:i') }}</h1>
                @php
                    $statusLabels = [
                        'new' => 'Yeni',
                        'processing' => 'Hazırlanıyor',
                        'shipped' => 'Kargoda',
                        'completed' => 'Tamamlandı',
                        'canceled' => 'İptal',
                    ];
                    $paymentLabels = [
                        'pending' => 'Bekliyor',
                        'paid' => 'Ödendi',
                        'failed' => 'Başarısız',
                    ];
                @endphp
                <p class="text-gray-500">Durum: {{ $statusLabels[$order->status] ?? $order->status }} • Ödeme: {{ $paymentLabels[$order->payment_status] ?? $order->payment_status }}</p>
            </div>
            <a wire:navigate href="{{ route('account.orders') }}" class="text-xs uppercase tracking-widest text-gray-500 hover:text-primary">Siparişlerim</a>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6">
                    <h2 class="text-lg font-display mb-4">Ürünler</h2>
                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($order->items as $item)
                            <div class="py-3 flex items-center justify-between">
                                <div>
                                    <div class="font-medium">{{ $item->product_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->quantity }} adet</div>
                                </div>
                                <div class="text-sm text-gray-600 dark:text-gray-300">{{ number_format($item->line_total, 2) }} ₺</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 space-y-2">
                    <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-300">
                        <span>Ara toplam</span>
                        <span>{{ number_format($order->subtotal_amount, 2) }} ₺</span>
                    </div>
                    <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-300">
                        <span>Kargo</span>
                        <span>{{ number_format($order->shipping_amount, 2) }} ₺</span>
                    </div>
                    <div class="flex items-center justify-between font-semibold text-gray-900 dark:text-white">
                        <span>Toplam</span>
                        <span>{{ number_format($order->total_amount, 2) }} ₺</span>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 space-y-2">
                    <div class="text-sm font-semibold text-gray-700 dark:text-gray-200">Kargo Takibi</div>
                    @if ($order->tracking_url)
                        <a href="{{ $order->tracking_url }}" class="text-sm text-gray-900 dark:text-white underline" target="_blank">Kargo takibini aç</a>
                    @elseif ($order->tracking_code)
                        <div class="text-sm text-gray-600 dark:text-gray-300">Takip Kodu: {{ $order->tracking_code }}</div>
                    @else
                        <div class="text-sm text-gray-500">Takip bilgisi henüz eklenmedi.</div>
                    @endif
                    @if ($order->shipping_carrier)
                        <div class="text-sm text-gray-600 dark:text-gray-300">Kargo Firması: {{ $order->shipping_carrier }}</div>
                    @endif
                </div>

                @if ($order->payment_method === 'bank_transfer')
                    @php
                        $bankName = \App\Models\Setting::getValue('bank_name', '');
                        $bankBranch = \App\Models\Setting::getValue('bank_branch', '');
                        $bankAccount = \App\Models\Setting::getValue('bank_account_name', '');
                        $bankIban = \App\Models\Setting::getValue('bank_iban', '');
                    @endphp
                    <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 space-y-2">
                        <div class="text-sm font-semibold text-gray-700 dark:text-gray-200">Havale Bilgileri</div>
                        @if ($bankName) <div class="text-sm text-gray-600 dark:text-gray-300">Banka: {{ $bankName }}</div> @endif
                        @if ($bankBranch) <div class="text-sm text-gray-600 dark:text-gray-300">Şube: {{ $bankBranch }}</div> @endif
                        @if ($bankAccount) <div class="text-sm text-gray-600 dark:text-gray-300">Hesap Adı: {{ $bankAccount }}</div> @endif
                        @if ($bankIban) <div class="text-sm text-gray-600 dark:text-gray-300">IBAN: {{ $bankIban }}</div> @endif
                    </div>
                @endif

                <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 space-y-2">
                    <div class="text-sm font-semibold text-gray-700 dark:text-gray-200">Teslimat</div>
                    <div class="text-sm text-gray-600 dark:text-gray-300">{{ $order->address }}</div>
                    <div class="text-sm text-gray-600 dark:text-gray-300">{{ $order->district }} / {{ $order->city }}</div>
                </div>

                <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 space-y-2">
                    <div class="text-sm font-semibold text-gray-700 dark:text-gray-200">Fatura Bilgileri</div>
                    <div class="text-sm text-gray-600 dark:text-gray-300">{{ $order->billing_name }}</div>
                    <div class="text-sm text-gray-600 dark:text-gray-300">{{ $order->billing_address }}</div>
                    <div class="text-sm text-gray-600 dark:text-gray-300">{{ $order->billing_district }} / {{ $order->billing_city }}</div>
                    @if ($order->billing_tax_id)
                        <div class="text-sm text-gray-600 dark:text-gray-300">Vergi/TC: {{ $order->billing_tax_id }}</div>
                    @endif
                    @if ($order->billing_tax_office)
                        <div class="text-sm text-gray-600 dark:text-gray-300">Vergi Dairesi: {{ $order->billing_tax_office }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endcomponent
