<div class="space-y-6">
    <div>
        <div class="text-xs text-slate-400 uppercase tracking-wide">Admin / Müşteriler</div>
        <h1 class="text-2xl font-semibold text-slate-900">Müşteriler</h1>
        <p class="text-slate-600">Üye müşterileri görüntüleyin.</p>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <input type="text" class="w-full md:w-80 rounded-xl border-slate-200 bg-white" placeholder="Müşteri ara..." wire:model.live.debounce.300ms="search">
            <select class="rounded-xl border-slate-200 bg-white w-full md:w-40" wire:model.live="perPage">
                <option value="10">10 / sayfa</option>
                <option value="25">25 / sayfa</option>
                <option value="50">50 / sayfa</option>
            </select>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden relative">
        <div wire:loading.flex class="absolute inset-0 bg-white/70 items-center justify-center text-sm text-slate-500">
            Yükleniyor...
        </div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Müşteri</th>
                    <th class="px-4 py-3 text-left">Telefon</th>
                    <th class="px-4 py-3 text-left">Şehir</th>
                    <th class="px-4 py-3 text-left">Sipariş</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($this->customers as $customer)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $customer->name }}</div>
                            <div class="text-xs text-slate-500">{{ $customer->email }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $customer->phone ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $customer->city ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $customer->orders_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-slate-500">Kayıt yok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $this->customers->links() }}
    </div>
</div>
