@component('admin.layouts.app')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Ürünler</h1>
                <p class="text-slate-600">Ürün yönetimi</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Yeni</a>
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
                        <th class="text-left px-4 py-3">Ürün</th>
                        <th class="text-left px-4 py-3">Kategori</th>
                        <th class="text-left px-4 py-3">Marka</th>
                        <th class="text-left px-4 py-3">Fiyat</th>
                        <th class="text-left px-4 py-3">Stok</th>
                        <th class="text-left px-4 py-3">Durum</th>
                        <th class="text-right px-4 py-3">İşlem</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $product->name }}</div>
                                <div class="text-xs text-slate-500">{{ $product->slug }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $product->category?->name }}</td>
                            <td class="px-4 py-3">{{ $product->brand?->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if ($product->has_discount)
                                    <div class="text-xs text-slate-400 line-through">{{ number_format($product->price, 2) }} ₺</div>
                                    <div class="font-medium text-emerald-700">{{ number_format($product->sale_price, 2) }} ₺</div>
                                @else
                                    {{ number_format($product->price, 2) }} ₺
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $product->stock }}</td>
                            <td class="px-4 py-3">{{ $product->is_active ? 'Aktif' : 'Pasif' }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-slate-600 hover:text-slate-900">Düzenle</a>
                                <form class="inline" method="post" action="{{ route('admin.products.destroy', $product) }}">
                                    @csrf
                                    @method('delete')
                                    <button class="text-rose-500 hover:text-rose-700" onclick="return confirm('Silmek istiyor musunuz?')">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-slate-500">Kayıt yok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endcomponent
