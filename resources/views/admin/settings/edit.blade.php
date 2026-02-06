@component('admin.layouts.app')
    <div class="space-y-6 max-w-3xl">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Ayarlar</h1>
            <p class="text-slate-600">Genel, kargo ve ödeme ayarları</p>
        </div>

        @if (session('message'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-emerald-700">
                {{ session('message') }}
            </div>
        @endif

        <form class="space-y-6" method="post" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('put')

            <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
                <h2 class="text-lg font-semibold text-slate-900">Genel</h2>
                <div>
                    <label class="text-sm text-slate-600">Site Adı</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-200">
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-slate-600">E-posta</label>
                        <input type="text" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-200">
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Telefon</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-200">
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-slate-600">WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-200">
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Adres</label>
                        <input type="text" name="address" value="{{ old('address', $settings['address'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-200">
                    </div>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
                <h2 class="text-lg font-semibold text-slate-900">Kargo</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-slate-600">Ücretsiz Kargo Eşiği</label>
                        <input type="number" step="0.01" name="shipping_free_threshold" value="{{ old('shipping_free_threshold', $settings['shipping_free_threshold'] ?? 1000) }}" class="mt-1 w-full rounded-xl border-slate-200">
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Sabit Kargo Ücreti</label>
                        <input type="number" step="0.01" name="shipping_flat_fee" value="{{ old('shipping_flat_fee', $settings['shipping_flat_fee'] ?? 79) }}" class="mt-1 w-full rounded-xl border-slate-200">
                    </div>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
                <h2 class="text-lg font-semibold text-slate-900">Ödeme</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-slate-600">Sağlayıcı</label>
                        <select name="payment_provider" class="mt-1 w-full rounded-xl border-slate-200">
                            @php
                                $provider = old('payment_provider', $settings['payment_provider'] ?? 'manual');
                            @endphp
                            <option value="manual" @selected($provider === 'manual')>Manuel</option>
                            <option value="iyzico" @selected($provider === 'iyzico')>iyzico</option>
                            <option value="paytr" @selected($provider === 'paytr')>PayTR</option>
                            <option value="stripe" @selected($provider === 'stripe')>Stripe</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Mod</label>
                        <select name="payment_mode" class="mt-1 w-full rounded-xl border-slate-200">
                            @php
                                $mode = old('payment_mode', $settings['payment_mode'] ?? 'sandbox');
                            @endphp
                            <option value="sandbox" @selected($mode === 'sandbox')>Test</option>
                            <option value="live" @selected($mode === 'live')>Canlı</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-sm text-slate-600">Public Key / API Key</label>
                    <input type="text" name="payment_public_key" value="{{ old('payment_public_key', $settings['payment_public_key'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-200">
                </div>
                <div>
                    <label class="text-sm text-slate-600">Secret Key</label>
                    <input type="text" name="payment_secret_key" value="{{ old('payment_secret_key', $settings['payment_secret_key'] ?? '') }}" class="mt-1 w-full rounded-xl border-slate-200">
                </div>
            </div>

            <button class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Kaydet</button>
        </form>
    </div>
@endcomponent
