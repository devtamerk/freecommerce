@component('shop.account.layout')
    <div class="space-y-8">
        <div>
            <div class="text-xs uppercase tracking-widest text-gray-400">Güvenlik</div>
            <h1 class="text-3xl font-display">Şifre Değiştir</h1>
            <p class="text-gray-500">Hesabınızı korumak için şifrenizi güncelleyin.</p>
        </div>

        @if (session('message'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-emerald-700">
                {{ session('message') }}
            </div>
        @endif

        <form class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 space-y-4" method="post" action="{{ route('account.password.update') }}">
            @csrf
            @method('put')
            <div>
                <label class="text-sm text-gray-500">Mevcut Şifre</label>
                <input type="password" name="current_password" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                @error('current_password') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-gray-500">Yeni Şifre</label>
                    <input type="password" name="password" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                    @error('password') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="text-sm text-gray-500">Yeni Şifre (Tekrar)</label>
                    <input type="password" name="password_confirmation" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary">
                </div>
            </div>
            <div class="flex items-center justify-end">
                <button class="rounded-full bg-primary text-white px-8 py-3 text-xs uppercase tracking-widest font-bold hover:opacity-90">
                    Güncelle
                </button>
            </div>
        </form>
    </div>
@endcomponent
