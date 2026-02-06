@component('shop.account.layout')
    <div class="space-y-8">
        <div>
            <div class="text-xs uppercase tracking-widest text-gray-400">Hesabım</div>
            <h1 class="text-3xl font-display">Yorumlarım</h1>
            <p class="text-gray-500">Paylaştığınız yorumları görüntüleyin.</p>
        </div>

        @if ($reviews->isEmpty())
            <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 text-gray-500">
                Henüz yorumunuz yok.
            </div>
        @else
            <div class="space-y-6">
                @foreach ($reviews as $review)
                    <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="text-xs uppercase tracking-widest text-gray-400">Ürün</div>
                                @if ($review->product)
                                    <a class="text-lg font-display hover:text-primary" wire:navigate href="{{ route('product.show', $review->product) }}">
                                        {{ $review->product->name }}
                                    </a>
                                @else
                                    <div class="text-lg font-display">Ürün</div>
                                @endif
                            </div>
                            <div class="text-sm text-gray-400">{{ $review->created_at->format('d.m.Y') }}</div>
                        </div>
                        <div class="mt-4 flex items-center gap-2 text-primary">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="material-icons text-sm">{{ $review->rating >= $i ? 'star' : 'star_border' }}</span>
                            @endfor
                        </div>
                        @if ($review->title)
                            <div class="mt-3 text-sm font-semibold text-gray-700 dark:text-gray-200">{{ $review->title }}</div>
                        @endif
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ $review->body }}</p>
                        <div class="mt-3 text-xs text-gray-400">
                            Durum: {{ $review->is_approved ? 'Onaylandı' : 'Beklemede' }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endcomponent
