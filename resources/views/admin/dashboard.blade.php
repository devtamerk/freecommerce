@component('admin.layouts.app')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Dashboard</h1>
            <p class="text-slate-600">Genel durum ve son siparişler.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl bg-white p-4 border border-slate-200">
                <div class="text-sm text-slate-500">Ürün</div>
                <div class="text-2xl font-semibold">{{ $productCount }}</div>
            </div>
            <div class="rounded-2xl bg-white p-4 border border-slate-200">
                <div class="text-sm text-slate-500">Kategori</div>
                <div class="text-2xl font-semibold">{{ $categoryCount }}</div>
            </div>
            <div class="rounded-2xl bg-white p-4 border border-slate-200">
                <div class="text-sm text-slate-500">Sipariş</div>
                <div class="text-2xl font-semibold">{{ $orderCount }}</div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-4 border border-slate-200">
            <h2 class="text-lg font-semibold text-slate-900 mb-3">Son Siparişler</h2>
            <div class="divide-y divide-slate-100">
                @forelse ($latestOrders as $order)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium">#{{ $order->id }} • {{ $order->customer_name }}</div>
                            <div class="text-xs text-slate-500">{{ $order->created_at->format('d.m.Y H:i') }}</div>
                        </div>
                        <div class="text-sm text-slate-600">{{ number_format($order->total_amount, 2) }} ₺</div>
                    </div>
                @empty
                    <div class="py-6 text-sm text-slate-500">Henüz sipariş yok.</div>
                @endforelse
            </div>
        </div>
    </div>
@endcomponent
