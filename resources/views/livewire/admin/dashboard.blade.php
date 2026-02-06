<div class="space-y-6">
    <div>
        <div class="text-xs text-slate-400 uppercase tracking-wide">Admin / Dashboard</div>
        <h1 class="text-2xl font-semibold text-slate-900">Dashboard</h1>
        <p class="text-slate-600">Günlük özet ve performans göstergeleri.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-xs text-slate-500">Toplam Ürün</div>
            <div class="text-2xl font-semibold text-slate-900">{{ $productCount }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-xs text-slate-500">Toplam Kategori</div>
            <div class="text-2xl font-semibold text-slate-900">{{ $categoryCount }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-xs text-slate-500">Toplam Müşteri</div>
            <div class="text-2xl font-semibold text-slate-900">{{ $customerCount }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-xs text-slate-500">Toplam Sipariş</div>
            <div class="text-2xl font-semibold text-slate-900">{{ $orderCount }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-xs text-slate-500">Toplam Ciro</div>
            <div class="text-2xl font-semibold text-slate-900">{{ number_format($totalRevenue, 2) }} ₺</div>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-xs text-slate-500">Bugünkü Sipariş</div>
            <div class="text-2xl font-semibold text-slate-900">{{ $todayOrders }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-xs text-slate-500">Bekleyen Sipariş</div>
            <div class="text-2xl font-semibold text-slate-900">{{ $pendingOrders }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="text-xs text-slate-500">Ortalama Sepet</div>
            @php
                $avg = $orderCount > 0 ? ($totalRevenue / $orderCount) : 0;
            @endphp
            <div class="text-2xl font-semibold text-slate-900">{{ number_format($avg, 2) }} ₺</div>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-semibold text-slate-900">Son Siparişler</h2>
            <a wire:navigate href="{{ route('admin.orders.index') }}" class="text-sm text-slate-500 hover:text-slate-700">Tümünü gör</a>
        </div>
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
