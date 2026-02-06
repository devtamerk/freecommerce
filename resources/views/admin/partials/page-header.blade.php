<div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
    <div>
        @if (!empty($breadcrumbs))
            <div class="text-xs text-slate-400 uppercase tracking-wide">
                {{ implode(' / ', $breadcrumbs) }}
            </div>
        @endif
        <h1 class="text-2xl font-semibold text-slate-900">{{ $title }}</h1>
        @if (!empty($subtitle))
            <p class="text-slate-600">{{ $subtitle }}</p>
        @endif
    </div>
    @if (!empty($actions))
        <div class="flex flex-wrap items-center gap-2">
            {!! $actions !!}
        </div>
    @endif
</div>
