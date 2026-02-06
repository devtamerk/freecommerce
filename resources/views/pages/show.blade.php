@component('layouts.shop')
    <div class="max-w-4xl mx-auto px-4 py-8 space-y-4">
        <h1 class="text-3xl font-semibold text-slate-900">{{ $page->title }}</h1>
        <div class="prose max-w-none text-slate-700">
            {!! nl2br(e($page->content)) !!}
        </div>
    </div>
@endcomponent
