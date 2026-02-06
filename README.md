# Ege Harmanı – Doğal Ürünler E‑Ticaret (Laravel + Livewire)

Modern bir doğal ürün e‑ticaret altyapısı. Admin panel, katalog, ürün detay, sepet, ödeme, müşteri hesabı ve yorum sistemi hazır.

**Öne Çıkanlar**
- Livewire 4 ile SPA benzeri gezinme (wire:navigate)
- Gelişmiş admin panel: ürünler, kategoriler, markalar, sliderlar, sayfalar, ayarlar
- Sipariş yönetimi ve kargo bilgisi (firma, takip linki, takip kodu)
- Yorum sistemi + admin onay/ret
- Ürün detayında açıklama, besin değerleri, kullanım önerileri
- Çoklu görsel upload ve rich text editör
- Ödeme sayfası ve müşteri profili (adres, fatura, siparişler)
- PayTR ödeme altyapısı (iframe token akışı)

**Teknoloji**
- Laravel 12
- Livewire 4
- Tailwind CSS
- MySQL / SQLite (tercihinize göre)

**Gereksinimler**
- PHP 8.2+
- Composer
- Node.js 18+
- NPM
- MySQL veya SQLite

**Kurulum**
1. Bağımlılıkları yükleyin.
```bash
composer install
npm install
```
2. Ortam dosyasını oluşturun ve düzenleyin.
```bash
cp .env.example .env
```
3. Uygulama anahtarı üretin.
```bash
php artisan key:generate
```
4. Storage linkini oluşturun.
```bash
php artisan storage:link
```
5. Veritabanını oluşturun ve seed ile doldurun.
```bash
php artisan migrate:fresh --seed
```
6. Vite çıktısını derleyin veya dev modda çalıştırın.
```bash
npm run dev
# veya
npm run build
```
7. Uygulamayı çalıştırın.
```bash
php artisan serve
```

**Varsayılan Admin Hesabı**
- E‑posta: `admin@demo.test`
- Şifre: `password`

**PayTR Kullanımı**
- Admin → Ayarlar → Ödeme bölümünden sağlayıcıyı `PayTR` seçin.
- `PayTR Merchant ID`, `Merchant Key`, `Merchant Salt` alanlarını doldurun.
- Modu `Test` veya `Canlı` seçin.
- Ödeme sayfasında PayTR seçeneği görünür ve ödeme PayTR iframe ile tamamlanır.

**Notlar**
- Seed, ürünler ve bannerlar için yerel placeholder görseller oluşturur.
- Gerçek görselleri admin panelden upload edebilirsiniz.
- `migrate:fresh --seed` tüm veritabanını sıfırlar.

**Lisans**
- Bu repo için lisans belirtmek isterseniz `LICENSE` dosyası ekleyebilirsiniz.
