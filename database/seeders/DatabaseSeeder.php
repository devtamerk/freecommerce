<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $makePlaceholder = function (string $title, string $subtitle = ''): string {
            $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
            $safeSubtitle = htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8');

            return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1400" height="1800" viewBox="0 0 1400 1800">
  <defs>
    <linearGradient id="bg" x1="0" x2="1" y1="0" y2="1">
      <stop offset="0%" stop-color="#f9f8f6"/>
      <stop offset="100%" stop-color="#efe9dd"/>
    </linearGradient>
  </defs>
  <rect width="1400" height="1800" fill="url(#bg)"/>
  <circle cx="1100" cy="300" r="220" fill="#c2b01c" opacity="0.15"/>
  <circle cx="250" cy="1450" r="260" fill="#556b2f" opacity="0.12"/>
  <text x="120" y="280" font-family="Playfair Display, serif" font-size="84" fill="#2b2b2b" font-weight="600">$safeTitle</text>
  <text x="120" y="370" font-family="Inter, sans-serif" font-size="34" fill="#6b6b6b">$safeSubtitle</text>
  <rect x="120" y="460" width="240" height="6" fill="#c2b01c"/>
  <text x="120" y="1620" font-family="Inter, sans-serif" font-size="26" fill="#8a8a8a">Ege Harmanı • Doğal Ürünler</text>
</svg>
SVG;
        };

        $ensurePlaceholder = function (string $path, string $title, string $subtitle = '') use ($makePlaceholder): string {
            if (! Storage::disk('public')->exists($path)) {
                Storage::disk('public')->put($path, $makePlaceholder($title, $subtitle));
            }

            return $path;
        };

        User::query()->updateOrCreate(
            ['email' => 'admin@demo.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        Setting::setValue('site_name', 'Ege Harmanı');
        Setting::setValue('shipping_free_threshold', '1000');
        Setting::setValue('shipping_flat_fee', '79');
        Setting::setValue('payment_provider', 'manual');
        Setting::setValue('payment_mode', 'sandbox');
        Setting::setValue('bank_name', 'Örnek Banka');
        Setting::setValue('bank_branch', 'Merkez');
        Setting::setValue('bank_account_name', 'Ege Harmanı Gıda Ltd.');
        Setting::setValue('bank_iban', 'TR00 0000 0000 0000 0000 0000 00');
        Setting::setValue('home_announcement_enabled', '1');
        Setting::setValue('home_announcement_text', '%100 Doğal Soğuk Sıkım Zeytinyağı — 1000₺ ve Üzeri Ücretsiz Kargo');
        Setting::setValue('home_hero_description', 'Kaz Dağları\'nın eteklerinden gelen saf, katkısız lezzetler. Erken hasat, soğuk sıkım, coğrafi işaretli ürünler.');
        Setting::setValue('home_hero_cta_text', 'Ürünleri İncele');
        Setting::setValue('home_hero_badge_title', 'Hasat 2024');
        Setting::setValue('home_hero_badge_subtitle', 'Erken Hasat Soğuk Sıkım');
        Setting::setValue('home_feature_badge', '%100 doğal • Katkısız • Antioksidan deposu');
        Setting::setValue('home_feature_one_cta', 'Hemen Keşfet');
        Setting::setValue('home_feature_two_cta', 'Hemen İncele');
        Setting::setValue('home_story_title', 'Ege Harmanı');
        Setting::setValue('home_story_body', "1850'den beri Kaz Dağları'nın eteklerinde zeytin ağaçlarımızla yaşıyoruz. Geleneksel yöntemlerle, modern hijyen standartlarında üretim yapıyoruz.");
        Setting::setValue('home_values_title_1', 'Katkısız');
        Setting::setValue('home_values_body_1', 'Sadece zeytin meyvesinden elde edilen saf zeytinyağı.');
        Setting::setValue('home_values_title_2', 'Soğuk Sıkım');
        Setting::setValue('home_values_body_2', 'Besin değerlerini koruyan düşük ısıda üretim.');
        Setting::setValue('home_values_title_3', 'Erken Hasat');
        Setting::setValue('home_values_body_3', 'Yoğun aroma ve yüksek polifenol oranı.');
        Setting::setValue('home_values_title_4', 'Coğrafi İşaretli');
        Setting::setValue('home_values_body_4', 'Bölgesel kalite ve izlenebilir üretim.');
        Setting::setValue('home_highlight_title', 'Erken Hasat');
        Setting::setValue('home_highlight_subtitle', 'Kaz Dağları\'nın asırlık zeytin ağaçlarından');
        Setting::setValue('home_newsletter_title', 'E-posta listesine katılın');
        Setting::setValue('home_newsletter_subtitle', 'Yeni hasat ve kampanyalardan ilk siz haberdar olun.');
        Setting::setValue('home_newsletter_button', 'Gönder');

        $brands = [
            ['name' => 'Ege Harmanı', 'slug' => 'ege-harmani', 'sort_order' => 1],
            ['name' => 'Kaz Dağları', 'slug' => 'kaz-daglari', 'sort_order' => 2],
            ['name' => 'Zeytinlik', 'slug' => 'zeytinlik', 'sort_order' => 3],
        ];

        $brandModels = collect();
        foreach ($brands as $brandData) {
            $brandModels->push(
                Brand::query()->updateOrCreate(
                    ['slug' => $brandData['slug']],
                    $brandData
                )
            );
        }

        $heroPath = $ensurePlaceholder('placeholders/banners/hero.svg', 'Ege Harmanı', 'Erken Hasat 2024');
        $featureOnePath = $ensurePlaceholder('placeholders/banners/feature-1.svg', 'Doğal Lezzetler', 'Kaz Dağları esintisi');
        $featureTwoPath = $ensurePlaceholder('placeholders/banners/feature-2.svg', 'Zeytinyağlı Sabunlar', 'Doğal bakım ritüeli');
        $highlightPath = $ensurePlaceholder('placeholders/banners/highlight.svg', 'Hasat 2024', 'Erken Hasat Seçkisi');

        Slider::query()->updateOrCreate(
            ['title' => 'Erken Hasat'],
            [
                'subtitle' => 'Soğuk sıkım, yoğun aroma ve yüksek polifenol.',
                'image_url' => null,
                'image_path' => $heroPath,
                'link_url' => null,
                'sort_order' => 1,
                'is_active' => true,
            ]
        );
        Slider::query()->updateOrCreate(
            ['title' => 'Doğal Lezzetler'],
            [
                'subtitle' => 'Zeytinyağları, zeytinler ve gurme ürünler.',
                'image_url' => null,
                'image_path' => $featureOnePath,
                'link_url' => null,
                'sort_order' => 2,
                'is_active' => true,
            ]
        );
        Slider::query()->updateOrCreate(
            ['title' => 'Zeytinyağlı Sabunlar'],
            [
                'subtitle' => 'Doğal bakım ve ipeksi his.',
                'image_url' => null,
                'image_path' => $featureTwoPath,
                'link_url' => null,
                'sort_order' => 3,
                'is_active' => true,
            ]
        );
        Slider::query()->updateOrCreate(
            ['title' => 'Hasat 2024'],
            [
                'subtitle' => 'Sınırlı üretim, taze hasat.',
                'image_url' => null,
                'image_path' => $highlightPath,
                'link_url' => null,
                'sort_order' => 4,
                'is_active' => true,
            ]
        );

        Page::query()->updateOrCreate(
            ['slug' => 'hakkimizda'],
            [
                'title' => 'Hakkımızda',
                'content' => '1850\'den beri zeytincilikte bir aile geleneğini yaşatıyoruz. Kaz Dağları\'nın eteklerinde, katkısız ve doğal üretimle sofralara lezzet taşıyoruz.',
                'is_active' => true,
            ]
        );
        Page::query()->updateOrCreate(
            ['slug' => 'kargo-bilgileri'],
            [
                'title' => 'Kargo Bilgileri',
                'content' => '1000₺ ve üzeri siparişlerde kargo ücretsizdir. Siparişleriniz 1-3 iş günü içinde kargoya verilir.',
                'is_active' => true,
            ]
        );
        Page::query()->updateOrCreate(
            ['slug' => 'iade-politikasi'],
            [
                'title' => 'İade Politikası',
                'content' => 'İade talepleriniz için 14 gün içinde bizimle iletişime geçebilirsiniz.',
                'is_active' => true,
            ]
        );

        $categories = [
            [
                'name' => 'Zeytinyağları',
                'slug' => 'zeytinyaglari',
                'sort_order' => 1,
            ],
            [
                'name' => 'Zeytin & Gurme',
                'slug' => 'zeytin-gurme',
                'sort_order' => 2,
            ],
            [
                'name' => 'Sabunlar & Bakım',
                'slug' => 'sabunlar-bakim',
                'sort_order' => 3,
            ],
            [
                'name' => 'Hediyelik Setler',
                'slug' => 'hediyelik-setler',
                'sort_order' => 4,
            ],
        ];

        foreach ($categories as $categoryData) {
            $category = Category::query()->updateOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
            $brand = $brandModels->random();

            $products = match ($category->slug) {
                'zeytinyaglari' => [
                    ['name' => 'Erken Hasat Soğuk Sıkım Zeytinyağı 500 ml', 'slug' => 'erken-hasat-soguk-sikim-500ml', 'price' => 420.00, 'sale_price' => 380.00, 'stock' => 45, 'description' => 'Yoğun meyvemsi aroma, düşük asit oranı.'],
                    ['name' => 'Organik Naturel Sızma Zeytinyağı 1 L', 'slug' => 'organik-naturel-sizma-1l', 'price' => 780.00, 'sale_price' => null, 'stock' => 32, 'description' => 'Sertifikalı organik üretim, dengeli tat.'],
                    ['name' => 'Taş Baskı Zeytinyağı 2 L', 'slug' => 'tas-baski-2l', 'price' => 1450.00, 'sale_price' => 1290.00, 'stock' => 18, 'description' => 'Geleneksel taş baskı yöntemiyle üretim.'],
                ],
                'zeytin-gurme' => [
                    ['name' => 'Edremit Yeşil Çizik Zeytin 1 kg', 'slug' => 'edremit-yesil-cizik-1kg', 'price' => 260.00, 'sale_price' => null, 'stock' => 70, 'description' => 'Doğal fermantasyon, iri taneli.'],
                    ['name' => 'Kalamata Siyah Zeytin 800 g', 'slug' => 'kalamata-siyah-800g', 'price' => 310.00, 'sale_price' => null, 'stock' => 60, 'description' => 'Etli ve aromatik, geleneksel salamura.'],
                    ['name' => 'Zeytinyağlı Gurme Set', 'slug' => 'zeytinyagli-gurme-set', 'price' => 690.00, 'sale_price' => 620.00, 'stock' => 25, 'description' => 'Özel seçkilerden oluşan gurme paket.'],
                ],
                'sabunlar-bakim' => [
                    ['name' => 'Zeytinyağlı El Yapımı Sabun 3\'lü Set', 'slug' => 'zeytinyagli-sabun-3lu', 'price' => 190.00, 'sale_price' => null, 'stock' => 80, 'description' => 'Doğal içerik, nazik temizlik.'],
                    ['name' => 'Lavanta & Zeytinyağı Sabunu', 'slug' => 'lavanta-zeytinyagi-sabunu', 'price' => 95.00, 'sale_price' => null, 'stock' => 120, 'description' => 'Rahatlatıcı lavanta notaları.'],
                    ['name' => 'Zeytinyağlı Banyo Sabunu 1 kg', 'slug' => 'banyo-sabunu-1kg', 'price' => 240.00, 'sale_price' => 210.00, 'stock' => 35, 'description' => 'Uzun ömürlü, yoğun köpük.'],
                ],
                default => [
                    ['name' => 'Hediyelik Zeytinyağı Seti (2x500 ml)', 'slug' => 'hediyelik-set-2x500', 'price' => 950.00, 'sale_price' => 890.00, 'stock' => 20, 'description' => 'Şık kutu, özel etiket.'],
                    ['name' => 'Gurme Tadım Kutusu', 'slug' => 'gurme-tadim-kutusu', 'price' => 560.00, 'sale_price' => null, 'stock' => 30, 'description' => 'Farklı lezzetleri bir arada deneyin.'],
                    ['name' => 'Yeni Hasat Hediye Kutusu', 'slug' => 'yeni-hasat-hediye-kutusu', 'price' => 1250.00, 'sale_price' => 1150.00, 'stock' => 15, 'description' => 'Premium erken hasat seçkisi.'],
                ],
            };

            foreach ($products as $product) {
                $productImagePath = $ensurePlaceholder(
                    'placeholders/products/' . Str::slug($product['slug']) . '.svg',
                    $product['name'],
                    'Ege Harmanı Seçkisi'
                );

                Product::query()->updateOrCreate(
                    ['slug' => $product['slug']],
                    [
                        'category_id' => $category->id,
                        'brand_id' => $brand->id,
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'sale_price' => $product['sale_price'] ?? null,
                        'stock' => $product['stock'],
                        'description' => $product['description'],
                        'short_description' => $product['description'],
                        'long_description' => '<p>' . $product['description'] . '</p><p>Ürünlerimiz erken hasat zeytinlerinden, soğuk sıkım yöntemiyle üretilir. Aroma, tazelik ve besin değerini korur.</p>',
                        'nutrition_description' => '<p>Enerji, yağ ve antioksidan değerleri mevsime göre değişebilir. Ürün etiketindeki besin değerlerini esas alınız.</p>',
                        'usage_description' => '<p>Salatalar, soğuk mezeler ve sıcak yemeklerde kullanıma uygundur. Serin ve karanlık yerde saklayınız.</p>',
                        'image_path' => $productImagePath,
                        'is_active' => true,
                    ]
                );

                $created = Product::query()->where('slug', $product['slug'])->first();
                if ($created) {
                    $galleryPath = $ensurePlaceholder(
                        'placeholders/products/' . Str::slug($product['slug']) . '-detail.svg',
                        $product['name'],
                        'Detay Görsel'
                    );
                    $created->images()->firstOrCreate(
                        ['image_path' => $galleryPath],
                        ['sort_order' => 1]
                    );
                }
            }
        }
    }
}
