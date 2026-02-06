@component('admin.layouts.app')
    <div class="space-y-6 max-w-2xl">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">
                {{ $category->exists ? 'Kategori Düzenle' : 'Yeni Kategori' }}
            </h1>
        </div>

        <form class="space-y-4" method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if ($category->exists)
                @method('put')
            @endif

            <div>
                <label class="text-sm text-slate-600">Ad</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="mt-1 w-full rounded-xl border-slate-200">
                @error('name') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm text-slate-600">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="mt-1 w-full rounded-xl border-slate-200">
                @error('slug') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">Sıra</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="mt-1 w-full rounded-xl border-slate-200">
                </div>
                <div class="flex items-center gap-2 mt-6">
                    <input type="checkbox" name="is_active" value="1" class="rounded" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                    <span class="text-sm text-slate-600">Aktif</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Kaydet</button>
                <a href="{{ route('admin.categories.index') }}" class="text-sm text-slate-500">Vazgeç</a>
            </div>
        </form>
    </div>
@endcomponent
