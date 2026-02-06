<div class="space-y-6 max-w-4xl">
    <div>
        <div class="text-xs text-slate-400 uppercase tracking-wide">Admin / Ayarlar</div>
        <h1 class="text-2xl font-semibold text-slate-900">Ayarlar</h1>
        <p class="text-slate-600">Genel, kargo ve ödeme ayarlarını yönetin.</p>
    </div>

    <form class="space-y-6" wire:submit.prevent="save">
        <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
            <div class="text-sm font-semibold text-slate-700">Genel</div>
            <div>
                <label class="text-sm text-slate-600">Site Adı</label>
                <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="site_name">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">E-posta</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="contact_email">
                </div>
                <div>
                    <label class="text-sm text-slate-600">Telefon</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="contact_phone">
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">WhatsApp</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="whatsapp">
                </div>
                <div>
                    <label class="text-sm text-slate-600">Adres</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="address">
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
            <div class="text-sm font-semibold text-slate-700">Kargo</div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">Ücretsiz Kargo Eşiği</label>
                    <input type="number" step="0.01" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="shipping_free_threshold">
                </div>
                <div>
                    <label class="text-sm text-slate-600">Sabit Kargo Ücreti</label>
                    <input type="number" step="0.01" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="shipping_flat_fee">
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
            <div class="text-sm font-semibold text-slate-700">Ana Sayfa - Duyuru &amp; Hero</div>
            <div class="flex items-center gap-3">
                <input type="checkbox" class="rounded border-slate-300" wire:model.live="home_announcement_enabled" id="home_announcement_enabled">
                <label class="text-sm text-slate-600" for="home_announcement_enabled">Duyuru bandı aktif</label>
            </div>
            <div>
                <label class="text-sm text-slate-600">Duyuru Metni</label>
                <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_announcement_text">
            </div>
            <div>
                <label class="text-sm text-slate-600">Hero Açıklama</label>
                <textarea rows="3" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_hero_description"></textarea>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">Hero CTA Metni</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_hero_cta_text">
                </div>
                <div>
                    <label class="text-sm text-slate-600">Hero Rozet Başlık</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_hero_badge_title">
                </div>
                <div>
                    <label class="text-sm text-slate-600">Hero Rozet Alt Başlık</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_hero_badge_subtitle">
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
            <div class="text-sm font-semibold text-slate-700">Ana Sayfa - Hikaye</div>
            <div>
                <label class="text-sm text-slate-600">Başlık</label>
                <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_story_title">
            </div>
            <div>
                <label class="text-sm text-slate-600">Metin (paragraflar için boş satır bırakın)</label>
                <textarea rows="5" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_story_body"></textarea>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
            <div class="text-sm font-semibold text-slate-700">Ana Sayfa - İçerik Blokları</div>
            <div>
                <label class="text-sm text-slate-600">Vurgu Satırı</label>
                <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_feature_badge">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">1. Blok CTA</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_feature_one_cta">
                </div>
                <div>
                    <label class="text-sm text-slate-600">2. Blok CTA</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_feature_two_cta">
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
            <div class="text-sm font-semibold text-slate-700">Ana Sayfa - Değerler</div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">1. Başlık</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_values_title_1">
                </div>
                <div>
                    <label class="text-sm text-slate-600">1. Açıklama</label>
                    <textarea rows="3" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_values_body_1"></textarea>
                </div>
                <div>
                    <label class="text-sm text-slate-600">2. Başlık</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_values_title_2">
                </div>
                <div>
                    <label class="text-sm text-slate-600">2. Açıklama</label>
                    <textarea rows="3" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_values_body_2"></textarea>
                </div>
                <div>
                    <label class="text-sm text-slate-600">3. Başlık</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_values_title_3">
                </div>
                <div>
                    <label class="text-sm text-slate-600">3. Açıklama</label>
                    <textarea rows="3" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_values_body_3"></textarea>
                </div>
                <div>
                    <label class="text-sm text-slate-600">4. Başlık</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_values_title_4">
                </div>
                <div>
                    <label class="text-sm text-slate-600">4. Açıklama</label>
                    <textarea rows="3" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_values_body_4"></textarea>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
            <div class="text-sm font-semibold text-slate-700">Ana Sayfa - Büyük Görsel</div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">Başlık</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_highlight_title">
                </div>
                <div>
                    <label class="text-sm text-slate-600">Alt Başlık</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_highlight_subtitle">
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
            <div class="text-sm font-semibold text-slate-700">Ana Sayfa - Bülten</div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">Başlık</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_newsletter_title">
                </div>
                <div>
                    <label class="text-sm text-slate-600">Buton Metni</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_newsletter_button">
                </div>
            </div>
            <div>
                <label class="text-sm text-slate-600">Alt Açıklama</label>
                <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="home_newsletter_subtitle">
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
            <div class="text-sm font-semibold text-slate-700">Ödeme</div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">Sağlayıcı</label>
                    <select class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="payment_provider">
                        <option value="manual">Manuel</option>
                        <option value="iyzico">iyzico</option>
                        <option value="paytr">PayTR</option>
                        <option value="stripe">Stripe</option>
                    </select>
                </div>
            <div>
                <label class="text-sm text-slate-600">Mod</label>
                <select class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="payment_mode">
                    <option value="sandbox">Test</option>
                    <option value="live">Canlı</option>
                </select>
            </div>
        </div>
            @if ($payment_provider !== 'paytr')
                <div>
                    <label class="text-sm text-slate-600">Public Key</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="payment_public_key">
                </div>
                <div>
                    <label class="text-sm text-slate-600">Secret Key</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="payment_secret_key">
                </div>
            @endif
            @if ($payment_provider === 'paytr')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-slate-600">PayTR Merchant ID</label>
                        <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="paytr_merchant_id">
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">PayTR Merchant Key</label>
                        <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="paytr_merchant_key">
                    </div>
                </div>
                <div>
                    <label class="text-sm text-slate-600">PayTR Merchant Salt</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="paytr_merchant_salt">
                </div>
            @endif
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
            <div class="text-sm font-semibold text-slate-700">Havale / EFT Bilgileri</div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm text-slate-600">Banka Adı</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="bank_name">
                </div>
                <div>
                    <label class="text-sm text-slate-600">Şube</label>
                    <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="bank_branch">
                </div>
            </div>
            <div>
                <label class="text-sm text-slate-600">Hesap Adı</label>
                <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="bank_account_name">
            </div>
            <div>
                <label class="text-sm text-slate-600">IBAN</label>
                <input type="text" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="bank_iban">
            </div>
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Kaydet</button>
        </div>
    </form>

    <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
        <div class="text-sm font-semibold text-slate-700">Admin Şifre Güncelle</div>
        <form class="grid gap-4 sm:grid-cols-2" wire:submit.prevent="updatePassword">
            <div class="sm:col-span-2">
                <label class="text-sm text-slate-600">Mevcut Şifre</label>
                <input type="password" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="current_password">
                @error('current_password') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm text-slate-600">Yeni Şifre</label>
                <input type="password" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="new_password">
                @error('new_password') <div class="text-sm text-rose-600 mt-1">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm text-slate-600">Yeni Şifre (Tekrar)</label>
                <input type="password" class="mt-1 w-full rounded-xl border-slate-200 bg-white" wire:model.live="new_password_confirmation">
            </div>
            <div class="sm:col-span-2 flex justify-end">
                <button type="submit" class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Şifreyi Güncelle</button>
            </div>
        </form>
    </div>
</div>
