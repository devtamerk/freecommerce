@component('admin.layouts.app')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Sipariş #{{ $order->id }}</h1>
                <p class="text-slate-600">{{ $order->created_at->format('d.m.Y H:i') }}</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-slate-500">Listeye dön</a>
        </div>

        @if (session('message'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-emerald-700">
                {{ session('message') }}
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-4">
                <div class="rounded-2xl bg-white border border-slate-200 p-4">
                    <h2 class="text-lg font-semibold text-slate-900 mb-3">Ürünler</h2>
                    <div class="divide-y divide-slate-100">
                        @foreach ($order->items as $item)
                            <div class="py-3 flex items-center justify-between">
                                <div>
                                    <div class="font-medium">{{ $item->product_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->quantity }} adet</div>
                                </div>
                                <div class="text-sm text-slate-600">{{ number_format($item->line_total, 2) }} ₺</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-2">
                    <h2 class="text-lg font-semibold text-slate-900">Müşteri</h2>
                    <div class="text-sm text-slate-600">{{ $order->customer_name }}</div>
                    <div class="text-sm text-slate-600">{{ $order->email }}</div>
                    <div class="text-sm text-slate-600">{{ $order->phone }}</div>
                    <div class="text-sm text-slate-600">{{ $order->address }}</div>
                    <div class="text-sm text-slate-600">{{ $order->city }}</div>
                    <div class="text-xs text-slate-500">Not: {{ $order->note }}</div>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-2">
                    <div class="flex items-center justify-between text-sm text-slate-600">
                        <span>Ara toplam</span>
                        <span>{{ number_format($order->subtotal_amount, 2) }} ₺</span>
                    </div>
                    <div class="flex items-center justify-between text-sm text-slate-600">
                        <span>Kargo</span>
                        <span>{{ number_format($order->shipping_amount, 2) }} ₺</span>
                    </div>
                    <div class="flex items-center justify-between font-semibold">
                        <span>Toplam</span>
                        <span>{{ number_format($order->total_amount, 2) }} ₺</span>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200 p-4">
                    <h2 class="text-lg font-semibold text-slate-900 mb-3">Durum</h2>
                    <form method="post" action="{{ route('admin.orders.update', $order) }}" class="space-y-3">
                        @csrf
                        @method('put')
                        <div>
                            <label class="text-sm text-slate-600">Sipariş</label>
                            <input type="text" name="status" value="{{ old('status', $order->status) }}" class="mt-1 w-full rounded-xl border-slate-200">
                        </div>
                        <div>
                            <label class="text-sm text-slate-600">Ödeme</label>
                            <input type="text" name="payment_status" value="{{ old('payment_status', $order->payment_status) }}" class="mt-1 w-full rounded-xl border-slate-200">
                        </div>
                        <button class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Güncelle</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endcomponent
