<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Setting;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class Index extends Component
{
    public string $site_name = '';
    public string $contact_email = '';
    public string $contact_phone = '';
    public string $whatsapp = '';
    public string $address = '';
    public $shipping_free_threshold = 1000;
    public $shipping_flat_fee = 79;
    public string $payment_provider = 'manual';
    public string $payment_public_key = '';
    public string $payment_secret_key = '';
    public string $payment_mode = 'sandbox';
    public string $paytr_merchant_id = '';
    public string $paytr_merchant_key = '';
    public string $paytr_merchant_salt = '';
    public string $bank_name = '';
    public string $bank_iban = '';
    public string $bank_account_name = '';
    public string $bank_branch = '';
    public bool $home_announcement_enabled = true;
    public string $home_announcement_text = '';
    public string $home_hero_description = '';
    public string $home_hero_cta_text = '';
    public string $home_hero_badge_title = '';
    public string $home_hero_badge_subtitle = '';
    public string $home_feature_badge = '';
    public string $home_feature_one_cta = '';
    public string $home_feature_two_cta = '';
    public string $home_story_title = '';
    public string $home_story_body = '';
    public string $home_values_title_1 = '';
    public string $home_values_body_1 = '';
    public string $home_values_title_2 = '';
    public string $home_values_body_2 = '';
    public string $home_values_title_3 = '';
    public string $home_values_body_3 = '';
    public string $home_values_title_4 = '';
    public string $home_values_body_4 = '';
    public string $home_highlight_title = '';
    public string $home_highlight_subtitle = '';
    public string $home_newsletter_title = '';
    public string $home_newsletter_subtitle = '';
    public string $home_newsletter_button = '';
    public string $current_password = '';
    public string $new_password = '';
    public string $new_password_confirmation = '';

    public function mount(): void
    {
        $this->site_name = Setting::getValue('site_name', 'BasicCommerce') ?? '';
        $this->contact_email = Setting::getValue('contact_email', '') ?? '';
        $this->contact_phone = Setting::getValue('contact_phone', '') ?? '';
        $this->whatsapp = Setting::getValue('whatsapp', '') ?? '';
        $this->address = Setting::getValue('address', '') ?? '';
        $this->shipping_free_threshold = Setting::getValue('shipping_free_threshold', '1000') ?? 1000;
        $this->shipping_flat_fee = Setting::getValue('shipping_flat_fee', '79') ?? 79;
        $this->payment_provider = Setting::getValue('payment_provider', 'manual') ?? 'manual';
        $this->payment_public_key = Setting::getValue('payment_public_key', '') ?? '';
        $this->payment_secret_key = Setting::getValue('payment_secret_key', '') ?? '';
        $this->payment_mode = Setting::getValue('payment_mode', 'sandbox') ?? 'sandbox';
        $this->paytr_merchant_id = Setting::getValue('paytr_merchant_id', '') ?? '';
        $this->paytr_merchant_key = Setting::getValue('paytr_merchant_key', '') ?? '';
        $this->paytr_merchant_salt = Setting::getValue('paytr_merchant_salt', '') ?? '';
        $this->bank_name = Setting::getValue('bank_name', '') ?? '';
        $this->bank_iban = Setting::getValue('bank_iban', '') ?? '';
        $this->bank_account_name = Setting::getValue('bank_account_name', '') ?? '';
        $this->bank_branch = Setting::getValue('bank_branch', '') ?? '';
        $this->home_announcement_enabled = Setting::getValue('home_announcement_enabled', '1') === '1';
        $this->home_announcement_text = Setting::getValue(
            'home_announcement_text',
            '%100 Doğal Soğuk Sıkım Zeytinyağı — 1000₺ ve Üzeri Ücretsiz Kargo - Tüm Ürünlerimiz Coğrafi İşaretlidir →'
        ) ?? '';
        $this->home_hero_description = Setting::getValue(
            'home_hero_description',
            'Hiçbir katkı maddesi, hiçbir rafine işlem yok. Sadece doğadan gelen saf lezzet ve sağlık. Ege Harmanı ile sofralarınız sağlıkla buluşsun.'
        ) ?? '';
        $this->home_hero_cta_text = Setting::getValue('home_hero_cta_text', 'Ürünleri İncele') ?? '';
        $this->home_hero_badge_title = Setting::getValue('home_hero_badge_title', 'Hasat 2024') ?? '';
        $this->home_hero_badge_subtitle = Setting::getValue('home_hero_badge_subtitle', 'Erken Hasat Soğuk Sıkım') ?? '';
        $this->home_feature_badge = Setting::getValue('home_feature_badge', '%100 doğal • Katkısız • Antioksidan deposu') ?? '';
        $this->home_feature_one_cta = Setting::getValue('home_feature_one_cta', 'Hemen Keşfet') ?? '';
        $this->home_feature_two_cta = Setting::getValue('home_feature_two_cta', 'Hemen İnceleyin') ?? '';
        $this->home_story_title = Setting::getValue('home_story_title', 'Ege Harmanı') ?? '';
        $this->home_story_body = Setting::getValue(
            'home_story_body',
            "Zeytin yetiştiriciliği ailemize bir mirastır. 1850'den bugünlere bir yaşam kültünün nesilden nesile aktarılmasıyla bir gelenek haline gelmiştir.\n\nBu geleneği bizden sonraki nesillere aktarmayı misyonumuz olarak görmek yaptığımız işi sevmemizin en önemli sebeplerindendir. Zeytin ağaçlarımız yüzyıllardır tüm yaşanmışlığın yansımalarıdır. Bizden ve dedelerimizden önce burada olduklarını biliyoruz ve bizden yüzyıllar sonra da burada olmaları için elimizden gelen çalışmaları yapmaktayız."
        ) ?? '';
        $this->home_values_title_1 = Setting::getValue('home_values_title_1', 'Katkısız') ?? '';
        $this->home_values_body_1 = Setting::getValue(
            'home_values_body_1',
            'Zeytinyağımız, katkısız doğal bir ürün olup, %100 saf zeytin meyvesinin sıkılmasıyla elde edilir. Sağlık açısından zengin besleyici değerlere sahip olan bu yağ, doğallığını koruyarak sofralarımıza ulaşır.'
        ) ?? '';
        $this->home_values_title_2 = Setting::getValue('home_values_title_2', 'Soğuk Sıkım') ?? '';
        $this->home_values_body_2 = Setting::getValue(
            'home_values_body_2',
            'Soğuk sıkım zeytinyağı, zeytinlerin düşük sıcaklıkta ve mekanik yöntemlerle ekstrakte edilmesiyle elde edilen özel bir tür zeytinyağıdır. Bu yöntem, aromayı, besin değeri ve antioksidanları korur.'
        ) ?? '';
        $this->home_values_title_3 = Setting::getValue('home_values_title_3', 'Vegan') ?? '';
        $this->home_values_body_3 = Setting::getValue(
            'home_values_body_3',
            'Zeytinyağı, bitkisel kaynaklı bir yağ olan zeytin meyvesinden elde edilir ve hayvansal ürün içermez. Bu yağ, vegan beslenmeyi tercih eden bireyler için mükemmel bir seçenektir.'
        ) ?? '';
        $this->home_values_title_4 = Setting::getValue('home_values_title_4', 'Erken Hasat') ?? '';
        $this->home_values_body_4 = Setting::getValue(
            'home_values_body_4',
            'Zeytinlerin tam olgunlaşmadan, genellikle yeşil renkte ve daha küçük boyutta toplanma işlemidir. Bu yöntem, zeytinlerin yüksek seviyelerde fenolik bileşikler içermesini sağlar.'
        ) ?? '';
        $this->home_highlight_title = Setting::getValue('home_highlight_title', 'Erken Hasat') ?? '';
        $this->home_highlight_subtitle = Setting::getValue('home_highlight_subtitle', "Kaz Dağları'nın asırlık zeytin ağaçlarından") ?? '';
        $this->home_newsletter_title = Setting::getValue('home_newsletter_title', 'e-posta kayıt olun') ?? '';
        $this->home_newsletter_subtitle = Setting::getValue('home_newsletter_subtitle', 'e-posta sitemize abone olun, fırsatları kaçırmayın.') ?? '';
        $this->home_newsletter_button = Setting::getValue('home_newsletter_button', 'Gönder') ?? '';
    }

    public function save(): void
    {
        $data = $this->validate([
            'site_name' => ['nullable', 'string'],
            'contact_email' => ['nullable', 'email'],
            'contact_phone' => ['nullable', 'string'],
            'whatsapp' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'shipping_free_threshold' => ['nullable', 'numeric', 'min:0'],
            'shipping_flat_fee' => ['nullable', 'numeric', 'min:0'],
            'payment_provider' => ['nullable', 'string'],
            'payment_public_key' => ['nullable', 'string'],
            'payment_secret_key' => ['nullable', 'string'],
            'payment_mode' => ['nullable', 'string'],
            'paytr_merchant_id' => ['nullable', 'string'],
            'paytr_merchant_key' => ['nullable', 'string'],
            'paytr_merchant_salt' => ['nullable', 'string'],
            'bank_name' => ['nullable', 'string'],
            'bank_iban' => ['nullable', 'string'],
            'bank_account_name' => ['nullable', 'string'],
            'bank_branch' => ['nullable', 'string'],
            'home_announcement_enabled' => ['nullable', 'boolean'],
            'home_announcement_text' => ['nullable', 'string'],
            'home_hero_description' => ['nullable', 'string'],
            'home_hero_cta_text' => ['nullable', 'string'],
            'home_hero_badge_title' => ['nullable', 'string'],
            'home_hero_badge_subtitle' => ['nullable', 'string'],
            'home_feature_badge' => ['nullable', 'string'],
            'home_feature_one_cta' => ['nullable', 'string'],
            'home_feature_two_cta' => ['nullable', 'string'],
            'home_story_title' => ['nullable', 'string'],
            'home_story_body' => ['nullable', 'string'],
            'home_values_title_1' => ['nullable', 'string'],
            'home_values_body_1' => ['nullable', 'string'],
            'home_values_title_2' => ['nullable', 'string'],
            'home_values_body_2' => ['nullable', 'string'],
            'home_values_title_3' => ['nullable', 'string'],
            'home_values_body_3' => ['nullable', 'string'],
            'home_values_title_4' => ['nullable', 'string'],
            'home_values_body_4' => ['nullable', 'string'],
            'home_highlight_title' => ['nullable', 'string'],
            'home_highlight_subtitle' => ['nullable', 'string'],
            'home_newsletter_title' => ['nullable', 'string'],
            'home_newsletter_subtitle' => ['nullable', 'string'],
            'home_newsletter_button' => ['nullable', 'string'],
        ]);

        foreach ($data as $key => $value) {
            if (is_bool($value)) {
                Setting::setValue($key, $value ? '1' : '0');
                continue;
            }

            Setting::setValue($key, $value !== '' ? (string) $value : null);
        }

        $this->dispatch('toast', message: 'Ayarlar güncellendi.');
    }

    public function render()
    {
        return view('livewire.admin.settings.index')->layout('admin.layouts.app');
    }

    public function updatePassword(): void
    {
        $this->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = auth()->user();
        if (! $user) {
            $this->addError('current_password', 'Kullanıcı bulunamadı.');
            return;
        }

        $user->update([
            'password' => Hash::make($this->new_password),
        ]);

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        $this->dispatch('toast', message: 'Admin şifresi güncellendi.');
    }
}
