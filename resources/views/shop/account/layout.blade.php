@component('layouts.shop')
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid gap-8 lg:grid-cols-[260px_1fr]">
            <aside class="space-y-6">
                <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6">
                    <div class="text-xs uppercase tracking-widest text-gray-400 mb-2">Hesabım</div>
                    <div class="text-lg font-display">{{ auth()->user()->name }}</div>
                    <div class="text-sm text-gray-500">{{ auth()->user()->email }}</div>
                </div>

                <nav class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-4 space-y-1 text-sm">
                    <a wire:navigate href="{{ route('account.profile') }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:text-primary {{ request()->routeIs('account.profile') ? 'text-primary bg-gray-50 dark:bg-neutral-800' : 'text-gray-600 dark:text-gray-300' }}">
                        Üyelik Bilgileri
                        <span class="material-icons text-base">person</span>
                    </a>
                    <a wire:navigate href="{{ route('account.orders') }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:text-primary {{ request()->routeIs('account.orders*') ? 'text-primary bg-gray-50 dark:bg-neutral-800' : 'text-gray-600 dark:text-gray-300' }}">
                        Siparişlerim
                        <span class="material-icons text-base">receipt_long</span>
                    </a>
                    <a wire:navigate href="{{ route('account.reviews') }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:text-primary {{ request()->routeIs('account.reviews') ? 'text-primary bg-gray-50 dark:bg-neutral-800' : 'text-gray-600 dark:text-gray-300' }}">
                        Yorumlarım
                        <span class="material-icons text-base">reviews</span>
                    </a>
                    <a wire:navigate href="{{ route('account.password') }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:text-primary {{ request()->routeIs('account.password') ? 'text-primary bg-gray-50 dark:bg-neutral-800' : 'text-gray-600 dark:text-gray-300' }}">
                        Şifremi Değiştir
                        <span class="material-icons text-base">lock</span>
                    </a>
                </nav>
            </aside>

            <section>
                {{ $slot }}
            </section>
        </div>
    </div>
@endcomponent
