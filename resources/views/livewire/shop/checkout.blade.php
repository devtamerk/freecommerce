<div>
    <header class="bg-earthy-gray dark:bg-neutral-900 py-10 px-4">
        <div class="max-w-7xl mx-auto">
            <nav aria-label="Breadcrumb" class="flex text-xs text-gray-400 uppercase tracking-widest mb-4">
                <ol class="flex items-center space-x-2">
                    <li><a class="hover:text-primary" wire:navigate href="{{ route('shop.home') }}">Ana Sayfa</a></li>
                    <li><span class="material-icons text-xs">chevron_right</span></li>
                    <li class="text-gray-800 dark:text-gray-200 font-medium">Ödeme</li>
                </ol>
            </nav>
            <h1 class="text-4xl md:text-5xl font-display">Ödeme</h1>
            <p class="text-gray-500 mt-3">Teslimat ve fatura bilgilerini girerek siparişinizi tamamlayın.</p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-12">
        @error('cart')
            <div class="mb-6 rounded-xl bg-rose-50 border border-rose-100 px-4 py-3 text-rose-700">
                {{ $message }}
            </div>
        @enderror

        @if ($orderId)
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6 text-emerald-800 space-y-2">
                <div class="text-lg font-semibold">Siparişiniz alındı!</div>
                <div>Sipariş numaranız: <span class="font-semibold">#{{ $orderId }}</span></div>
                <a wire:navigate href="{{ route('shop.home') }}" class="inline-flex items-center text-sm underline">Alışverişe devam et</a>
            </div>
        @else
            <div class="grid gap-10 lg:grid-cols-[1.15fr_0.85fr]">
                <form class="space-y-8" wire:submit.prevent="submit">
                    <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 space-y-6">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xl font-display">Teslimat Bilgileri</h2>
                            <span class="text-xs uppercase tracking-widest text-gray-400">Kargo</span>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm text-gray-500">Ad Soyad</label>
                                <input type="text" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="customer_name">
                                @error('customer_name') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="text-sm text-gray-500">E-posta</label>
                                <input type="email" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="email">
                                @error('email') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="text-sm text-gray-500">Telefon</label>
                                <input type="text" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="phone">
                                @error('phone') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="text-sm text-gray-500">İl</label>
                                <input type="text" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="city">
                                @error('city') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="text-sm text-gray-500">İlçe</label>
                                <input type="text" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="district">
                                @error('district') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="text-sm text-gray-500">Adres</label>
                            <textarea rows="3" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="address"></textarea>
                            @error('address') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="text-sm text-gray-500">Not</label>
                            <input type="text" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="note">
                            @error('note') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 space-y-6">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xl font-display">Fatura Bilgileri</h2>
                            <label class="flex items-center gap-2 text-xs text-gray-500">
                                <input type="checkbox" class="rounded border-gray-300 text-primary focus:ring-primary" wire:model.live="billing_same_as_shipping">
                                Teslimat ile aynı
                            </label>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm text-gray-500">Fatura Tipi</label>
                                <select class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="billing_type">
                                    <option value="personal">Bireysel</option>
                                    <option value="company">Kurumsal</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-sm text-gray-500">{{ $billing_type === 'company' ? 'Firma Ünvanı' : 'Ad Soyad' }}</label>
                                <input type="text" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="billing_name">
                                @error('billing_name') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm text-gray-500">Vergi/TC No</label>
                                <input type="text" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="billing_tax_id">
                                @error('billing_tax_id') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="text-sm text-gray-500">Vergi Dairesi</label>
                                <input type="text" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="billing_tax_office">
                                @error('billing_tax_office') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        @if (! $billing_same_as_shipping)
                            <div class="grid gap-4 sm:grid-cols-3">
                                <div>
                                    <label class="text-sm text-gray-500">İl</label>
                                    <input type="text" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="billing_city">
                                    @error('billing_city') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div>
                                    <label class="text-sm text-gray-500">İlçe</label>
                                    <input type="text" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="billing_district">
                                    @error('billing_district') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div>
                                    <label class="text-sm text-gray-500">Adres</label>
                                    <input type="text" class="mt-1 w-full rounded-xl border-gray-300 bg-earthy-gray shadow-sm px-4 py-3 text-gray-800 placeholder:text-gray-400 dark:bg-neutral-900/70 dark:border-gray-700 dark:text-gray-100 focus:border-primary focus:ring-primary" wire:model.live="billing_address">
                                    @error('billing_address') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6 space-y-4">
                        <div class="text-sm font-semibold text-gray-700 dark:text-gray-200 uppercase tracking-widest">Ödeme Yöntemi</div>
                        @if ($paymentProvider === 'paytr')
                            <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                                <input type="radio" value="paytr" wire:model.live="payment_method">
                                PayTR (Kredi / Banka Kartı)
                            </label>
                            @if (! $paytrConfigured)
                                <div class="text-xs text-rose-600">PayTR ayarları eksik. Yönetim panelinden PayTR bilgilerini girin.</div>
                            @endif
                        @endif
                        <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                            <input type="radio" value="bank_transfer" wire:model.live="payment_method">
                            Havale / EFT
                        </label>
                        <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                            <input type="radio" value="cash_on_delivery" wire:model.live="payment_method">
                            Kapıda Ödeme
                        </label>
                        @error('payment_method') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror

                        @if ($payment_method === 'bank_transfer')
                            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-neutral-800 p-4 text-sm text-gray-600 dark:text-gray-300 space-y-1">
                                <div class="font-medium text-gray-700 dark:text-gray-100">Havale Bilgileri</div>
                                @if ($bank['name']) <div>Banka: {{ $bank['name'] }}</div> @endif
                                @if ($bank['branch']) <div>Şube: {{ $bank['branch'] }}</div> @endif
                                @if ($bank['account_name']) <div>Hesap Adı: {{ $bank['account_name'] }}</div> @endif
                                @if ($bank['iban']) <div>IBAN: {{ $bank['iban'] }}</div> @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-between">
                        <a wire:navigate href="{{ route('cart') }}" class="text-sm text-gray-500 hover:text-primary">← Sepete dön</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-full bg-primary text-white px-8 py-4 text-xs uppercase tracking-widest font-bold hover:opacity-90">
                            Siparişi Tamamla
                        </button>
                    </div>
                </form>

                <aside class="space-y-6">
                    <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-neutral-900 p-6">
                        <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-300">
                            <span>Ara toplam</span>
                            <span>{{ number_format($subtotal, 2) }} ₺</span>
                        </div>
                        <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-300 mt-2">
                            <span>Kargo</span>
                            <span>
                                @if ($shipping > 0)
                                    {{ number_format($shipping, 2) }} ₺
                                @else
                                    Ücretsiz
                                @endif
                            </span>
                        </div>
                        <div class="text-xs text-gray-400 mt-2">
                            {{ number_format($freeThreshold, 0) }} ₺ üzeri ücretsiz kargo.
                        </div>
                        <div class="mt-4 text-base font-semibold text-gray-900 dark:text-white flex items-center justify-between">
                            <span>Toplam</span>
                            <span>{{ number_format($total, 2) }} ₺</span>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-[#556b2f] text-white p-6">
                        <p class="text-[10px] uppercase tracking-[0.2em] mb-2 font-semibold">Güvenli Alışveriş</p>
                        <h4 class="text-xl mb-4 font-display italic">100% Güvenli Ödeme</h4>
                        <p class="text-sm text-white/80">Ödeme bilgileriniz şifrelenir, üçüncü kişilerle paylaşılmaz.</p>
                    </div>
                </aside>
            </div>
        @endif
    </main>
</div>
