@component('admin.layouts.app')
    <div class="space-y-6 max-w-2xl">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">
                {{ $slider->exists ? 'Slider Düzenle' : 'Yeni Slider' }}
            </h1>
        </div>

        <form class="space-y-4" method="post" enctype="multipart/form-data" action="{{ $slider->exists ? route('admin.sliders.update', $slider) : route('admin.sliders.store') }}">
            @csrf
            @if ($slider->exists)
                @method('put')
            @endif

            <div>
                <label class="text-sm text-slate-600">Başlık</label>
                <input type="text" name="title" value="{{ old('title', $slider->title) }}" class="mt-1 w-full rounded-xl border-slate-200">
                @error('title') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm text-slate-600">Alt Başlık</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $slider->subtitle) }}" class="mt-1 w-full rounded-xl border-slate-200">
            </div>
            <div>
                <label class="text-sm text-slate-600">Görsel Yükle</label>
                <input type="file" name="image" class="mt-1 w-full rounded-xl border-slate-200 bg-white">
                @error('image') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                @if ($slider->display_image_url)
                    <img src="{{ $slider->display_image_url }}" alt="{{ $slider->title }}" class="mt-3 h-24 w-40 rounded-xl object-cover">
                @endif
            </div>
            <div>
                <label class="text-sm text-slate-600">Link URL</label>
                <input type="text" name="link_url" value="{{ old('link_url', $slider->link_url) }}" class="mt-1 w-full rounded-xl border-slate-200">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">Sıra</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $slider->sort_order ?? 0) }}" class="mt-1 w-full rounded-xl border-slate-200">
                </div>
                <div class="flex items-center gap-2 mt-6">
                    <input type="checkbox" name="is_active" value="1" class="rounded" {{ old('is_active', $slider->is_active) ? 'checked' : '' }}>
                    <span class="text-sm text-slate-600">Aktif</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Kaydet</button>
                <a href="{{ route('admin.sliders.index') }}" class="text-sm text-slate-500">Vazgeç</a>
            </div>
        </form>
    </div>
@endcomponent
