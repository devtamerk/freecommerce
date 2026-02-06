<div class="fixed bottom-6 right-6 space-y-2 z-50" wire:poll.3s="prune">
    @foreach ($messages as $message)
        <div
            wire:key="toast-{{ $message['id'] }}"
            class="rounded-xl px-4 py-3 text-sm shadow-lg border {{ $message['type'] === 'error' ? 'bg-rose-50 border-rose-200 text-rose-700' : 'bg-emerald-50 border-emerald-200 text-emerald-700' }}"
        >
            {{ $message['message'] }}
        </div>
    @endforeach
</div>
