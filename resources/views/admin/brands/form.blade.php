@component('admin.layouts.app')
    <div class="space-y-6 max-w-2xl">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">
                {{ $brand->exists ? 'Marka Düzenle' : 'Yeni Marka' }}
            </h1>
        </div>

        <form class="space-y-4" method="post" enctype="multipart/form-data" action="{{ $brand->exists ? route('admin.brands.update', $brand) : route('admin.brands.store') }}">
            @csrf
            @if ($brand->exists)
                @method('put')
            @endif

            <div>
                <label class="text-sm text-slate-600">Ad</label>
                <input type="text" name="name" value="{{ old('name', $brand->name) }}" class="mt-1 w-full rounded-xl border-slate-200">
                @error('name') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm text-slate-600">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $brand->slug) }}" class="mt-1 w-full rounded-xl border-slate-200">
                @error('slug') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm text-slate-600">Logo Yükle</label>
                <input type="file" name="logo" class="mt-1 w-full rounded-xl border-slate-200 bg-white">
                @error('logo') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                @if ($brand->display_logo_url)
                    <img src="{{ $brand->display_logo_url }}" alt="{{ $brand->name }}" class="mt-3 h-20 w-20 rounded-xl object-cover">
                @endif
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">Sıra</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $brand->sort_order ?? 0) }}" class="mt-1 w-full rounded-xl border-slate-200">
                </div>
                <div class="flex items-center gap-2 mt-6">
                    <input type="checkbox" name="is_active" value="1" class="rounded" {{ old('is_active', $brand->is_active) ? 'checked' : '' }}>
                    <span class="text-sm text-slate-600">Aktif</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Kaydet</button>
                <a href="{{ route('admin.brands.index') }}" class="text-sm text-slate-500">Vazgeç</a>
            </div>
        </form>
    </div>
@endcomponent
