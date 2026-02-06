<div class="space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <div class="text-xs text-slate-400 uppercase tracking-wide">Admin / Siparişler</div>
            <h1 class="text-2xl font-semibold text-slate-900">Siparişler</h1>
            <p class="text-slate-600">Siparişleri takip edin ve güncelleyin.</p>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
        <div class="grid gap-3 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <input type="text" class="w-full rounded-xl border-slate-200 bg-white" placeholder="Müşteri ara..." wire:model.live.debounce.300ms="search">
            </div>
            <div>
                <select class="w-full rounded-xl border-slate-200 bg-white" wire:model.live="status">
                    <option value="all">Sipariş Durumu</option>
                    <option value="new">Yeni</option>
                    <option value="processing">Hazırlanıyor</option>
                    <option value="shipped">Kargoda</option>
                    <option value="completed">Tamamlandı</option>
                    <option value="canceled">İptal</option>
                </select>
            </div>
            <div>
                <select class="w-full rounded-xl border-slate-200 bg-white" wire:model.live="payment">
                    <option value="all">Ödeme Durumu</option>
                    <option value="pending">Bekliyor</option>
                    <option value="paid">Ödendi</option>
                    <option value="failed">Başarısız</option>
                </select>
            </div>
            <div>
                <select class="w-full rounded-xl border-slate-200 bg-white" wire:model.live="perPage">
                    <option value="10">10 / sayfa</option>
                    <option value="25">25 / sayfa</option>
                    <option value="50">50 / sayfa</option>
                </select>
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden relative">
        <div wire:loading.flex class="absolute inset-0 bg-white/70 items-center justify-center text-sm text-slate-500">
            Yükleniyor...
        </div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Sipariş</th>
                    <th class="px-4 py-3 text-left">Müşteri</th>
                    <th class="px-4 py-3 text-left">Durum</th>
                    <th class="px-4 py-3 text-left">Ödeme</th>
                    <th class="px-4 py-3 text-left">Toplam</th>
                    <th class="px-4 py-3 text-right">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($this->orders as $order)
                    <tr>
                        <td class="px-4 py-3">#{{ $order->id }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $order->customer_name }}</div>
                            <div class="text-xs text-slate-500">{{ $order->email }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $statusOptions[$order->status] ?? $order->status }}</td>
                        <td class="px-4 py-3">{{ $paymentStatusOptions[$order->payment_status] ?? $order->payment_status }}</td>
                        <td class="px-4 py-3">{{ number_format($order->total_amount, 2) }} ₺</td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="openView({{ $order->id }})" class="text-slate-600 hover:text-slate-900">Detay</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Kayıt yok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $this->orders->links() }}
    </div>

    @if ($drawerOpen)
        <div class="fixed inset-0 bg-slate-900/40 z-40" wire:click="closeDrawer"></div>
        <div class="fixed top-0 right-0 h-full w-[92vw] max-w-6xl bg-white z-50 shadow-2xl overflow-y-auto">
            <div class="p-6 space-y-6" wire:click.stop>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-400 uppercase tracking-wide">Sipariş</div>
                        <h2 class="text-xl font-semibold text-slate-900">#{{ $order['id'] ?? '' }}</h2>
                        <div class="text-xs text-slate-500">{{ $order['created_at'] ?? '' }}</div>
                    </div>
                    <button class="text-slate-500 hover:text-slate-700" wire:click="closeDrawer">Kapat</button>
                </div>

                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="lg:col-span-2 space-y-4">
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <h3 class="text-sm font-semibold text-slate-700 mb-3">Ürünler</h3>
                            <div class="divide-y divide-slate-100">
                                @foreach ($items as $item)
                                    <div class="py-3 flex items-center justify-between">
                                        <div>
                                            <div class="font-medium">{{ $item['name'] }}</div>
                                            <div class="text-xs text-slate-500">{{ $item['quantity'] }} adet</div>
                                        </div>
                                        <div class="text-sm text-slate-600">{{ number_format($item['line_total'], 2) }} ₺</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="rounded-2xl border border-slate-200 p-4 space-y-2">
                            <div class="text-sm font-semibold text-slate-700">Müşteri</div>
                            <div class="text-sm text-slate-600">{{ $order['customer_name'] ?? '' }}</div>
                            <div class="text-sm text-slate-600">{{ $order['email'] ?? '' }}</div>
                            <div class="text-sm text-slate-600">{{ $order['phone'] ?? '' }}</div>
                            <div class="text-sm text-slate-600">{{ $order['address'] ?? '' }}</div>
                            <div class="text-sm text-slate-600">{{ $order['district'] ?? '' }} {{ $order['district'] ? '/' : '' }}{{ $order['city'] ?? '' }}</div>
                            <div class="text-xs text-slate-500">Not: {{ $order['note'] ?? '-' }}</div>
                        </div>
                        <div class="rounded-2xl border border-slate-200 p-4 space-y-2">
                            <div class="text-sm font-semibold text-slate-700">Fatura</div>
                            <div class="text-sm text-slate-600">{{ $order['billing_type'] ?? '-' }}</div>
                            <div class="text-sm text-slate-600">{{ $order['billing_name'] ?? '-' }}</div>
                            <div class="text-sm text-slate-600">{{ $order['billing_tax_id'] ?? '' }}</div>
                            <div class="text-sm text-slate-600">{{ $order['billing_tax_office'] ?? '' }}</div>
                            <div class="text-sm text-slate-600">{{ $order['billing_address'] ?? '' }}</div>
                            <div class="text-sm text-slate-600">{{ $order['billing_district'] ?? '' }} {{ $order['billing_district'] ? '/' : '' }}{{ $order['billing_city'] ?? '' }}</div>
                        </div>
                        <div class="rounded-2xl border border-slate-200 p-4 space-y-2">
                            <div class="flex items-center justify-between text-sm text-slate-600">
                                <span>Ara toplam</span>
                                <span>{{ number_format($order['subtotal_amount'] ?? 0, 2) }} ₺</span>
                            </div>
                            <div class="flex items-center justify-between text-sm text-slate-600">
                                <span>Kargo</span>
                                <span>{{ number_format($order['shipping_amount'] ?? 0, 2) }} ₺</span>
                            </div>
                            <div class="flex items-center justify-between font-semibold">
                                <span>Toplam</span>
                                <span>{{ number_format($order['total_amount'] ?? 0, 2) }} ₺</span>
                            </div>
                        </div>
                        <form class="rounded-2xl border border-slate-200 p-4 space-y-3" wire:submit.prevent="updateStatus">
                            <div>
                                <label class="text-sm text-slate-600">Sipariş Durumu</label>
                                <select class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="edit_status">
                                    @foreach ($statusOptions as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-sm text-slate-600">Ödeme Durumu</label>
                                <select class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="edit_payment_status">
                                    @foreach ($paymentStatusOptions as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-sm text-slate-600">Kargo Firması</label>
                                <select class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="edit_shipping_carrier">
                                    <option value="">Seçin</option>
                                    @foreach ($shippingCarrierOptions as $option)
                                        <option value="{{ $option }}">{{ $option }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if ($edit_shipping_carrier === 'Diğer')
                                <div>
                                    <label class="text-sm text-slate-600">Diğer Kargo Firması</label>
                                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="edit_shipping_carrier_custom" placeholder="Firma adını yazın">
                                </div>
                            @endif
                            <div>
                                <label class="text-sm text-slate-600">Takip Linki</label>
                                <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="edit_tracking_url" placeholder="https://...">
                            </div>
                            <div>
                                <label class="text-sm text-slate-600">Takip Kodu</label>
                                <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="edit_tracking_code">
                            </div>
                            <div>
                                <label class="text-sm text-slate-600">Kargoya Verilme Tarihi</label>
                                <input type="date" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="edit_shipped_at">
                            </div>
                            <button class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Güncelle</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
