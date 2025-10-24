# Portföy Sitesi - PHP Admin Panelli

Modern ve responsive bir portföy sitesi ile tam özellikli admin paneli.

## 🚀 Özellikler

### Frontend
- **Single Page Application**: Tek sayfa üzerinde tüm içerik
- **Responsive Tasarım**: Mobil ve desktop uyumlu
- **Modern UI/UX**: Neon efektler ve dark theme
- **Dinamik İçerik**: Veritabanından çekilen projeler ve blog yazıları
- **SEO Dostu**: Meta taglar ve URL yapısı

### Admin Panel
- **Güvenli Giriş**: Şifreli admin girişi
- **Dashboard**: İstatistikler ve hızlı erişim
- **Proje Yönetimi**: CRUD işlemleri
- **Blog Yönetimi**: Yazı ekleme, düzenleme, silme
- **Mesaj Yönetimi**: İletişim formu mesajları
- **Site Ayarları**: Dinamik site içeriği yönetimi
- **Görsel Optimizasyon**: Otomatik resim sıkıştırma

## 📁 Proje Yapısı

```
portfoy-site/
├── admin/                  # Admin paneli
│   ├── login.php           # Giriş sayfası
│   ├── dashboard.php       # Ana panel
│   ├── projects.php        # Proje yönetimi
│   ├── blog.php           # Blog yönetimi
│   ├── settings.php       # Site ayarları
│   ├── messages.php       # Mesaj yönetimi
│   └── logout.php         # Çıkış
├── config/                 # Konfigürasyon
│   ├── config.php         # Site ayarları
│   └── database.php       # Veritabanı bağlantısı
├── includes/              # Yardımcı dosyalar
│   ├── functions.php      # Genel fonksiyonlar
│   └── image-optimizer.php # Resim optimizasyonu
├── pages/                 # Sayfa içerikleri
│   ├── home.php          # Ana sayfa
│   ├── about.php         # Hakkımda
│   ├── projects.php      # Projeler
│   ├── blog.php          # Blog listesi
│   ├── blog-post.php     # Blog yazısı detayı
│   └── contact.php       # İletişim
├── uploads/              # Yüklenen dosyalar
│   ├── projects/         # Proje resimleri
│   ├── blog/             # Blog resimleri
│   └── settings/         # Site ayarları resimleri
├── database/             # Veritabanı
│   └── schema.sql        # Veritabanı şeması
└── index.php             # Ana sayfa
```

## 🛠️ Kurulum

### Gereksinimler
- PHP 7.4+
- MySQL 5.7+
- Apache/Nginx
- GD Extension (resim işleme için)

### Adımlar

1. **Projeyi klonlayın**
```bash
git clone [repository-url]
cd portfoy-site
```

2. **Veritabanını oluşturun**
```sql
-- MySQL'de çalıştırın
source database/schema.sql
```

3. **Konfigürasyonu düzenleyin**
```php
// config/config.php dosyasını düzenleyin
define('DB_HOST', 'localhost');
define('DB_NAME', 'portfoy_site');
define('DB_USER', 'root');
define('DB_PASS', '');
```

4. **Dosya izinlerini ayarlayın**
```bash
chmod 755 uploads/
chmod 755 uploads/projects/
chmod 755 uploads/blog/
chmod 755 uploads/settings/
```

5. **Admin girişi**
- URL: `yoursite.com/admin/login.php`
- Kullanıcı: `admin`
- Şifre: `admin123`

## 🎨 Özelleştirme

### Site Ayarları
Admin panelinden aşağıdaki ayarları değiştirebilirsiniz:
- Site adı ve açıklaması
- Hero bölümü içeriği
- Hakkımda metinleri
- İletişim bilgileri
- Sosyal medya hesapları

### Tema Renkleri
`src/css/style.css` dosyasından CSS değişkenlerini düzenleyerek tema renklerini değiştirebilirsiniz:

```css
:root {
    --primary: #00e5ff;      /* Ana renk */
    --secondary: #7928ca;    /* İkincil renk */
    --background: #0a0c10;   /* Arka plan */
    --text: #e0e0e0;         /* Metin rengi */
    --accent: #ff0080;       /* Vurgu rengi */
}
```

## 📱 Responsive Tasarım

Site tüm cihazlarda optimize edilmiştir:
- **Desktop**: 1200px+ genişlik
- **Tablet**: 768px - 1199px
- **Mobile**: 320px - 767px

## 🔒 Güvenlik

- **SQL Injection**: PDO prepared statements
- **XSS**: HTML sanitization
- **File Upload**: Güvenli dosya yükleme
- **Session**: Güvenli oturum yönetimi
- **Admin**: Şifreli giriş sistemi

## 🚀 Performans

- **Resim Optimizasyonu**: Otomatik sıkıştırma
- **CSS/JS**: Minified ve optimized
- **Database**: Indexed queries
- **Caching**: Browser caching headers

## 📊 Admin Panel Özellikleri

### Dashboard
- Toplam proje sayısı
- Blog yazısı sayısı
- Yeni mesaj sayısı
- Son aktiviteler

### Proje Yönetimi
- Proje ekleme/düzenleme/silme
- Resim yükleme
- Teknoloji etiketleri
- Canlı demo ve kaynak kod linkleri
- Öne çıkan proje seçimi

### Blog Yönetimi
- Yazı ekleme/düzenleme/silme
- Kategori ve etiket yönetimi
- Taslak/yayınlandı durumu
- SEO dostu URL'ler

### Mesaj Yönetimi
- İletişim formu mesajları
- Okundu/okunmadı durumu
- E-posta yanıtlama
- Mesaj silme

## 🔧 Geliştirme

### Yeni Özellik Ekleme
1. Veritabanı tablosu oluşturun
2. Model fonksiyonları ekleyin (`includes/functions.php`)
3. Admin paneli sayfası oluşturun
4. Frontend entegrasyonu yapın

### API Endpoints
Admin paneli RESTful API endpoint'leri kullanır:
- `GET /admin/projects.php` - Proje listesi
- `POST /admin/projects.php` - Proje ekleme
- `PUT /admin/projects.php?id=X` - Proje güncelleme
- `DELETE /admin/projects.php?id=X` - Proje silme

## 📝 Lisans

Bu proje MIT lisansı altında lisanslanmıştır.

## 🤝 Katkıda Bulunma

1. Fork yapın
2. Feature branch oluşturun (`git checkout -b feature/amazing-feature`)
3. Commit yapın (`git commit -m 'Add amazing feature'`)
4. Push yapın (`git push origin feature/amazing-feature`)
5. Pull Request oluşturun

## 📞 Destek

Herhangi bir sorun yaşarsanız:
- GitHub Issues kullanın
- E-posta: info@lutfi-seyrek.com
- LinkedIn: [Lütfi Seyrek](https://linkedin.com/in/lutfi-seyrek)

---

**Geliştirici**: Lütfi Seyrek  
**Versiyon**: 1.0.0  
**Son Güncelleme**: 2024