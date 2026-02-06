@component('layouts.shop')
    <div class="max-w-md mx-auto px-4 py-10">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 space-y-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Giriş Yap</h1>
                <p class="text-slate-600">Hesabınıza erişin.</p>
            </div>

            <form class="space-y-4" method="post" action="{{ route('login.submit') }}">
                @csrf
                <div>
                    <label class="text-sm text-slate-600">E-posta</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full rounded-xl border-slate-200 bg-white">
                    @error('email') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="text-sm text-slate-600">Şifre</label>
                    <input type="password" name="password" class="mt-1 w-full rounded-xl border-slate-200 bg-white">
                    @error('password') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded">
                    Beni hatırla
                </label>
                <button class="w-full rounded-xl bg-slate-900 text-white py-2">Giriş Yap</button>
            </form>

            <div class="text-sm text-slate-500">
                Hesabınız yok mu?
                <a href="{{ route('register') }}" class="text-slate-900 underline">Kayıt olun</a>
            </div>
        </div>
    </div>
@endcomponent
