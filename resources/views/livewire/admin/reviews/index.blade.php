<div class="space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <div class="text-xs text-slate-400 uppercase tracking-wide">Admin / Yorumlar</div>
            <h1 class="text-2xl font-semibold text-slate-900">Ürün Yorumları</h1>
            <p class="text-slate-600">Müşteri yorumlarını yönetin.</p>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
        <div class="grid gap-3 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <input type="text" class="w-full rounded-xl border-slate-200 bg-white" placeholder="Yorum, ürün veya müşteri ara..." wire:model.live.debounce.300ms="search">
            </div>
            <div>
                <select class="w-full rounded-xl border-slate-200 bg-white" wire:model.live="status">
                    <option value="all">Tümü</option>
                    <option value="approved">Onaylı</option>
                    <option value="pending">Beklemede</option>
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
                    <th class="px-4 py-3 text-left">Ürün</th>
                    <th class="px-4 py-3 text-left">Müşteri</th>
                    <th class="px-4 py-3 text-left">Puan</th>
                    <th class="px-4 py-3 text-left">Durum</th>
                    <th class="px-4 py-3 text-left">Tarih</th>
                    <th class="px-4 py-3 text-right">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($this->reviews as $review)
                    <tr>
                        <td class="px-4 py-3">{{ $review->product?->name ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-slate-900">{{ $review->user?->name ?? 'Misafir' }}</div>
                            <div class="text-xs text-slate-500">{{ $review->user?->email }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $review->rating }}/5</td>
                        <td class="px-4 py-3">
                            @if ($review->is_approved)
                                <span class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 px-2 py-1 text-xs">Onaylı</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-amber-50 text-amber-700 px-2 py-1 text-xs">Beklemede</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $review->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-4 py-3 text-right">
                            <button wire:click="openView({{ $review->id }})" class="text-slate-600 hover:text-slate-900">Detay</button>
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
        {{ $this->reviews->links() }}
    </div>

    @if ($drawerOpen)
        <div class="fixed inset-0 bg-slate-900/40 z-40" wire:click="closeDrawer"></div>
        <div class="fixed top-0 right-0 h-full w-full max-w-2xl bg-white z-50 shadow-2xl overflow-y-auto">
            <div class="p-6 space-y-6" wire:click.stop>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-400 uppercase tracking-wide">Yorum</div>
                        <h2 class="text-xl font-semibold text-slate-900">#{{ $review['id'] ?? '' }}</h2>
                        <div class="text-xs text-slate-500">{{ $review['created_at'] ?? '' }}</div>
                    </div>
                    <button class="text-slate-500 hover:text-slate-700" wire:click="closeDrawer">Kapat</button>
                </div>

                <div class="space-y-4">
                    <div class="rounded-2xl border border-slate-200 p-4 space-y-2">
                        <div class="text-sm font-semibold text-slate-700">Ürün</div>
                        <div class="text-sm text-slate-600">{{ $review['product_name'] ?? '-' }}</div>
                        <div class="text-sm font-semibold text-slate-700 mt-2">Müşteri</div>
                        <div class="text-sm text-slate-600">{{ $review['user_name'] ?? '-' }}</div>
                        <div class="text-sm text-slate-600">{{ $review['user_email'] ?? '' }}</div>
                        <div class="text-sm font-semibold text-slate-700 mt-2">Puan</div>
                        <div class="text-sm text-slate-600">{{ $review['rating'] ?? 0 }}/5</div>
                        <div class="text-sm font-semibold text-slate-700 mt-2">Durum</div>
                        <div class="text-sm text-slate-600">{{ $review['status'] ?? '' }}</div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-4 space-y-2">
                        <div class="text-sm font-semibold text-slate-700">Başlık</div>
                        <div class="text-sm text-slate-600">{{ $review['title'] ?? '-' }}</div>
                        <div class="text-sm font-semibold text-slate-700 mt-2">Yorum</div>
                        <div class="text-sm text-slate-600">{{ $review['body'] ?? '' }}</div>
                    </div>

                    @if (! empty($images))
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <div class="text-sm font-semibold text-slate-700 mb-3">Görseller</div>
                            <div class="grid grid-cols-3 gap-3">
                                @foreach ($images as $image)
                                    <img src="{{ $image }}" alt="Yorum görseli" class="h-24 w-full rounded-xl object-cover border border-slate-200">
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-3">
                        <button class="rounded-xl bg-emerald-600 text-white px-4 py-2 text-sm" wire:click="approve">Onayla</button>
                        <button class="rounded-xl bg-amber-500 text-white px-4 py-2 text-sm" wire:click="reject">Reddet</button>
                        <button class="rounded-xl bg-rose-600 text-white px-4 py-2 text-sm" wire:click="delete">Sil</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
