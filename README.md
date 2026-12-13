# Kötü Özetle Oyunu Bil

Video oyunlarını alaycı ve absürt "kötü özetlerden" veya adım adım açılan emojilerden tahmin etmeye dayalı, sıcak pixel-art temalı bir web oyunu ve yönetim paneli.

## Projenin Amacı ve Çalışan Özellikler

### Oyun Modları
- **Kötü Özet Modu:** 4 hak içinde oyunu tahmin etme, her yanlış tahminde açılan 3 kademeli ipucu (Platform & Tür, Yıl & Yapımcı, Harf İpucu), daktilo metin efekti ve platform filtresi.
- **Günlük Emoji Modu:** Her gün tarihe göre seçilen günlük bulmaca, yeni bulmaca geri sayımı ve sınırsız pratik modu.
- **Otomatik Tamamlama:** Klavye (`↑`, `↓`, `Enter`, `Esc`) destekli oyun adı öneri listesi.

### Tasarım ve Etkileşim
- **Açık / Koyu Tema:** Parşömen (gündüz) ve sıcak kakao (gece) temaları, temaya göre değişen pixel atmosfer öğeleri.
- **8-Bit Ses Efektleri:** Web Audio API ile tarayıcıda üretilen, üst bardan açılıp kapatılabilen sesler.
- **Etkileşimli Masa Rafı:** Tahterevallide sallanan ve tahminlere tepki veren kedi–dinozor maskotları, tüten kahve ve üflenip yakılabilen mum.

### Yönetim Paneli
- **Oturum ve Güvenlik:** `$_SESSION`, `password_hash` ve `password_verify` ile korunan giriş/çıkış (`giris.php`, `cikis.php`).
- **CRUD İşlemleri:** Oyun ekleme, düzenleme, silme, arama ve platforma göre filtreleme (`yonetim.php`, `duzenle.php`, `sil.php`).

## Kurulum ve Çalıştırma (XAMPP / MAMP)

- **Klasör Konumu:**
  - **XAMPP (Windows):** `C:\xampp\htdocs\kotu-ozet`
  - **MAMP (macOS):** `/Applications/MAMP/htdocs/kotu-ozet`
- **Çalıştırma:** XAMPP veya MAMP üzerinden **Apache** servisini başlatın.
- **Açılış Adresi ve Port:**
  - XAMPP (varsayılan port `80`): `http://localhost/kotu-ozet`
  - MAMP (varsayılan port `8888`): `http://localhost:8888/kotu-ozet`
- *Not: GitHub Pages üzerinde PHP sunucu kodu çalışmaz; uygulama localhost üzerinden çalıştırılmalıdır.*

## Veri Dosyalarının Konumu (JSON)

Proje veritabanı yerine dosya tabanlı JSON depolama kullanır (ek kurulum gerektirmez):
- `data/sorular.json` — 30 adet sentetik oyun verisi (özetler, platformlar, çıkış yılları, yapımcılar ve emojiler).
- `data/kullanicilar.json` — Yönetim paneli deneme hesabının `password_hash` ile şifrelenmiş kaydı.
- `data/.htaccess` — JSON dosyalarına tarayıcıdan doğrudan erişimi engelleyen Apache kuralı.

## Yönetim Paneli Deneme Hesabı

Yalnızca bu ödev/proje için oluşturulmuş yerel deneme hesabı:
- **Giriş Sayfası:** `http://localhost/kotu-ozet/giris.php`
- **Kullanıcı Adı:** `admin`
- **Şifre:** `BURAYA_DENEME_SIFRENI_YAZ`

## `localStorage` ile Saklanan Tercihler

Tarayıcıda kayıtlı tutulan anahtarlar:
- `kotu_ozet_tema` — Seçili tema (`acik` / `koyu`)
- `kotu_ozet_ses` — Ses efekti durumu (`acik` / `kapali`)
- `kotu_ozet_platform_filtre` — Seçili platform filtresi
- `kotu_ozet_ilerleme` — Kötü Özet modu doğru/yanlış sayısı, seri, en iyi seri ve çözülen oyun ID'leri
- `kotu_ozet_gunluk_emoji` — Günlük Emoji modunun o güne ait durumu, günlük seri ve toplam kazanım sayısı

## Bilinen Eksikler ve Sınırlılıklar

- Oyuncu skorları ve tercihleri yalnızca kullanılan tarayıcının `localStorage` alanında tutulur; farklı cihazlar arasında senkronize edilmez.
- Yönetim paneli tek yönetici oturumu ve yerel JSON dosya yazımı için tasarlanmıştır; yüksek eşzamanlı trafik yerine yerel geliştirme ve küçük ölçekli kullanım hedeflenmiştir.
- Üyelik/kayıt olma ekranı bulunmamaktadır; yalnızca mevcut deneme yönetici hesabı ile giriş yapılır.

## Kullanılan Teknolojiler

- **Backend:** PHP 8+, JSON
- **Frontend:** HTML5, CSS3 (pixel-art SVG & animasyonlar), Vanilla JavaScript, Web Audio API