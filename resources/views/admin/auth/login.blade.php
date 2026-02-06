<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Giriş</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-900 flex items-center justify-center admin-theme">
    <div class="w-full max-w-sm bg-white rounded-2xl shadow-xl p-6">
        <h1 class="text-2xl font-semibold text-slate-900">Admin Giriş</h1>
        <p class="text-sm text-slate-500 mt-1">Yönetim paneline erişmek için giriş yapın.</p>

        <form class="mt-6 space-y-4" method="post" action="{{ route('admin.login.submit') }}">
            @csrf
            <div>
                <label class="text-sm text-slate-600">E-posta</label>
                <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-slate-400">
                @error('email') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm text-slate-600">Şifre</label>
                <input type="password" name="password" class="mt-1 w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-slate-400">
                @error('password') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded">
                <span>Beni hatırla</span>
            </div>
            <button class="w-full rounded-xl bg-slate-900 text-white py-2 hover:bg-slate-700">Giriş Yap</button>
        </form>
    </div>
</body>
</html>
