@component('admin.layouts.app')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Siparişler</h1>
            <p class="text-slate-600">Sipariş yönetimi</p>
        </div>

        @if (session('message'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-emerald-700">
                {{ session('message') }}
            </div>
        @endif

        <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="text-left px-4 py-3">Sipariş</th>
                        <th class="text-left px-4 py-3">Müşteri</th>
                        <th class="text-left px-4 py-3">Durum</th>
                        <th class="text-left px-4 py-3">Ödeme</th>
                        <th class="text-left px-4 py-3">Toplam</th>
                        <th class="text-right px-4 py-3">İşlem</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-4 py-3">#{{ $order->id }}</td>
                            <td class="px-4 py-3">{{ $order->customer_name }}</td>
                            <td class="px-4 py-3">{{ $order->status }}</td>
                            <td class="px-4 py-3">{{ $order->payment_status }}</td>
                            <td class="px-4 py-3">{{ number_format($order->total_amount, 2) }} ₺</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-slate-600 hover:text-slate-900">Detay</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-500">Kayıt yok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endcomponent
