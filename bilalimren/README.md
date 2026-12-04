# bilalimren.co — Portfolyo sitesi + yönetim paneli

Bilal Imren için minimal fotoğraf portfolyosu. Düz PHP (8.1+) ile yazıldı, **veritabanı
gerekmez**: tüm yazılar `data/content.json`, fotoğraflar `uploads/` klasöründe durur.
Hostinger paylaşımlı hostingde doğrudan `public_html` içinde çalışır.

## Sayfalar

| Adres | İçerik |
|---|---|
| `/` | Büyük açılış görseli + projeler (asimetrik ızgara) |
| `/index` | Projelerin liste görünümü; fareyle üzerine gelince görsel önizlemesi |
| `/work/<proje>` | Proje sayfası: başlık, metin, galeri (tıklayınca tam ekran), varsa YouTube videosu |
| `/info` | Biyografi, sergiler, yayınlar, iletişim |
| `/admin/` | Yönetim paneli (Türkçe) |

## Yönetim paneli (`/admin/`)

- **Projeler:** ekle, düzenle, sil, gizle/yayınla, sürükle-bırak ile sırala.
- **Proje düzenleme:** başlık, yıl, yer, alt başlık, metin; çoklu fotoğraf yükleme
  (2400 px'e otomatik küçültülür, konum/EXIF bilgisi silinir), altyazı, boyut
  (tam / yarım / üçte bir / çeyrek), kapak seçimi, YouTube videosu.
- **Info sayfası:** biyografi, portre, “2024 | Sergi adı” biçiminde listeler.
- **Site ayarları:** isim, unvan, açılış görseli, e-posta, Instagram, menü yazıları, SEO açıklaması, site dili.
- **Şifre** değiştirme ve **içerik yedeği** indirme.

Güvenlik: bcrypt şifre, 15 dakikada 5 hatalı deneme sınırı, CSRF koruması,
oturum çerezi `HttpOnly + SameSite=Strict`, `data/` ve `inc/` dışarıya kapalı,
`uploads/` içinde betik çalıştırılamaz. İlk girişte şifre değiştirmek zorunludur.

## Güncelleme yaparken DİKKAT

Site yayına girdikten sonra **asıl içerik sunucudadır** (panelden yapılan
değişiklikler). Kod güncellemesi yüklerken sunucudaki şunların **üzerine yazmayın**:

- `data/content.json`, `data/auth.json`
- `uploads/` klasörü

Önce panelden “İçerik yedeğini indir” ile yedek alın.

## Yerelde çalıştırma

```bash
php -S 127.0.0.1:8000
```

(Yerelde güzel adresler `.htaccess` olmadan çalışmaz; Hostinger'da çalışır.)
