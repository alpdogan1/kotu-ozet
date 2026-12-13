<?php
require_once __DIR__ . '/includes/oturum.php';

$platformlar = izinli_platformlar();
$okuma = sorulari_oku();
$sorular = $okuma['basarili'] ? $okuma['veri'] : [];
$okuma_hatasi = $okuma['basarili'] ? '' : $okuma['hata'];
$giris_var = giris_yapildi_mi();

$sorular_json = json_encode(
    $sorular,
    JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kötü Özetle Oyunu Bil</title>
    <link rel="stylesheet" href="assets/style.css?v=8">
    <script src="assets/app.js?v=9" defer></script>
</head>
<body data-sayfa="oyun">
    <div class="atmosfer-katman" aria-hidden="true">
        <svg class="gece-ay" viewBox="0 0 14 14" xmlns="http://www.w3.org/2000/svg">
            <path class="ay-dis" d="M4 0h6v1h-6zM2 1h2v1h-2zM10 1h1v1h-1zM1 2h1v1h-1zM8 2h3v1h-3zM1 3h1v1h-1zM7 3h2v1h-2zM0 4h1v1h-1zM6 4h2v1h-2zM0 5h1v1h-1zM6 5h1v1h-1zM0 6h1v1h-1zM6 6h1v1h-1zM0 7h1v1h-1zM6 7h1v1h-1zM0 8h1v1h-1zM6 8h2v1h-2zM1 9h1v1h-1zM7 9h2v1h-2zM11 9h2v1h-2zM1 10h1v1h-1zM9 10h2v1h-2zM12 10h1v1h-1zM2 11h2v1h-2zM11 11h1v1h-1zM4 12h7v1h-7z"/>
            <path class="ay-govde" d="M4 1h6v1h-6zM2 2h2v1h-2zM6 2h2v1h-2zM2 3h1v1h-1zM4 3h3v1h-3zM1 4h1v1h-1zM3 4h3v1h-3zM1 5h5v1h-5zM1 6h5v1h-5zM1 7h5v1h-5zM1 8h5v1h-5zM2 9h5v1h-5zM2 10h7v1h-7zM11 10h1v1h-1zM4 11h7v1h-7z"/>
            <path class="ay-parlak" d="M4 2h2v1h-2zM3 3h1v1h-1zM2 4h1v1h-1z"/>
        </svg>

        <span class="pixel-yildiz py-1"></span>
        <span class="pixel-yildiz py-2"></span>
        <span class="pixel-yildiz py-3"></span>
        <span class="pixel-yildiz py-4"></span>
        <span class="pixel-yildiz py-5"></span>

        <span class="atesbocegi ab-1"></span>
        <span class="atesbocegi ab-2"></span>
        <span class="atesbocegi ab-3"></span>
        <span class="atesbocegi ab-4"></span>
        <span class="atesbocegi ab-5"></span>
        <span class="atesbocegi ab-6"></span>

        <svg class="pixel-bulut pb-1" viewBox="0 0 20 10" xmlns="http://www.w3.org/2000/svg">
            <path class="b-dis" d="M7 0h5v1h-5zM5 1h2v1h-2zM12 1h2v1h-2zM4 2h1v1h-1zM14 2h2v1h-2zM2 3h2v1h-2zM16 3h1v1h-1zM1 4h1v1h-1zM17 4h2v1h-2zM0 5h1v1h-1zM19 5h1v1h-1zM0 6h1v1h-1zM19 6h1v1h-1zM0 7h1v1h-1zM19 7h1v1h-1zM1 8h1v1h-1zM18 8h1v1h-1zM2 9h16v1h-16z"/>
            <path class="b-govde" d="M7 1h5v1h-5zM5 2h9v1h-9zM4 3h12v1h-12zM2 4h15v1h-15zM1 5h18v1h-18zM1 6h18v1h-18zM1 7h1v1h-1zM18 7h1v1h-1z"/>
            <path class="b-golge" d="M2 7h16v1h-16zM2 8h16v1h-16z"/>
        </svg>
        <svg class="pixel-bulut pb-2" viewBox="0 0 20 10" xmlns="http://www.w3.org/2000/svg">
            <path class="b-dis" d="M7 0h5v1h-5zM5 1h2v1h-2zM12 1h2v1h-2zM4 2h1v1h-1zM14 2h2v1h-2zM2 3h2v1h-2zM16 3h1v1h-1zM1 4h1v1h-1zM17 4h2v1h-2zM0 5h1v1h-1zM19 5h1v1h-1zM0 6h1v1h-1zM19 6h1v1h-1zM0 7h1v1h-1zM19 7h1v1h-1zM1 8h1v1h-1zM18 8h1v1h-1zM2 9h16v1h-16z"/>
            <path class="b-govde" d="M7 1h5v1h-5zM5 2h9v1h-9zM4 3h12v1h-12zM2 4h15v1h-15zM1 5h18v1h-18zM1 6h18v1h-18zM1 7h1v1h-1zM18 7h1v1h-1z"/>
            <path class="b-golge" d="M2 7h16v1h-16zM2 8h16v1h-16z"/>
        </svg>
        <svg class="pixel-bulut pb-3" viewBox="0 0 20 10" xmlns="http://www.w3.org/2000/svg">
            <path class="b-dis" d="M7 0h5v1h-5zM5 1h2v1h-2zM12 1h2v1h-2zM4 2h1v1h-1zM14 2h2v1h-2zM2 3h2v1h-2zM16 3h1v1h-1zM1 4h1v1h-1zM17 4h2v1h-2zM0 5h1v1h-1zM19 5h1v1h-1zM0 6h1v1h-1zM19 6h1v1h-1zM0 7h1v1h-1zM19 7h1v1h-1zM1 8h1v1h-1zM18 8h1v1h-1zM2 9h16v1h-16z"/>
            <path class="b-govde" d="M7 1h5v1h-5zM5 2h9v1h-9zM4 3h12v1h-12zM2 4h15v1h-15zM1 5h18v1h-18zM1 6h18v1h-18zM1 7h1v1h-1zM18 7h1v1h-1z"/>
            <path class="b-golge" d="M2 7h16v1h-16zM2 8h16v1h-16z"/>
        </svg>
    </div>

    <header class="ust-bar">
        <div class="konteyner ust-bar-ic">
            <a href="index.php" class="logo">
                <span class="logo-ikon gamepad-yuva" aria-hidden="true">
                    <svg class="pixel-gamepad" viewBox="0 0 16 11" xmlns="http://www.w3.org/2000/svg">
                        <path class="g-dis" d="M2 0h12v1h-12zM1 1h2v1h-2zM13 1h2v1h-2zM0 2h2v1h-2zM14 2h2v1h-2zM0 3h1v1h-1zM15 3h1v1h-1zM0 4h1v1h-1zM15 4h1v1h-1zM0 5h1v1h-1zM15 5h1v1h-1zM0 6h1v1h-1zM15 6h1v1h-1zM0 7h1v1h-1zM15 7h1v1h-1zM0 8h2v1h-2zM5 8h6v1h-6zM14 8h2v1h-2zM1 9h2v1h-2zM4 9h2v1h-2zM10 9h2v1h-2zM13 9h2v1h-2zM2 10h3v1h-3zM11 10h3v1h-3z"/>
                        <path class="g-govde" d="M2 2h12v1h-12zM1 3h3v1h-3zM5 3h6v1h-6zM12 3h3v1h-3zM1 4h2v1h-2zM6 4h4v1h-4zM11 4h1v1h-1zM13 4h2v1h-2zM1 5h3v1h-3zM5 5h2v1h-2zM8 5h1v1h-1zM10 5h5v1h-5zM1 6h14v1h-14zM1 7h2v1h-2zM13 7h2v1h-2zM2 8h3v1h-3zM11 8h3v1h-3zM3 9h1v1h-1zM12 9h1v1h-1z"/>
                        <path class="g-parlak" d="M3 1h10v1h-10z"/>
                        <path class="g-golge" d="M3 7h10v1h-10z"/>
                        <path class="g-dpad" d="M4 3h1v1h-1zM3 4h3v1h-3zM4 5h1v1h-1z"/>
                        <path class="g-orta" d="M7 5h1v1h-1zM9 5h1v1h-1z"/>
                        <path class="g-kirmizi" d="M10 4h1v1h-1z"/>
                        <path class="g-altin" d="M11 3h1v1h-1z"/>
                        <path class="g-yesil" d="M12 4h1v1h-1z"/>
                    </svg>
                </span>
                <span>Kötü Özetle Oyunu Bil</span>
            </a>

            <nav class="menu">
                <?php if ($okuma_hatasi === '' && count($sorular) > 0): ?>
                    <button type="button" id="mod-degistir-buton" class="nav-buton mini-oyun-buton"></button>
                <?php endif; ?>

                <button type="button" id="ses-butonu" class="nav-ikon-buton" title="Ses Efektleri" aria-label="Ses Efektleri"></button>
                <button type="button" id="yardim-butonu" class="nav-ikon-buton" title="Nasıl Oynanır?" aria-label="Nasıl Oynanır?">
                    <svg class="ui-pixel-ikon" viewBox="0 0 11 11" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path class="ui-dolgu" d="M3 0h5v1h-5zM2 1h2v1h-2zM7 1h2v1h-2zM2 2h2v1h-2zM7 2h2v1h-2zM7 3h2v1h-2zM6 4h2v1h-2zM5 5h2v1h-2zM5 6h2v1h-2zM5 8h2v1h-2zM5 9h2v1h-2z"/>
                    </svg>
                </button>
                <button type="button" id="tema-butonu" data-ikon="evet" class="nav-ikon-buton" title="Tema Değiştir" aria-label="Tema Değiştir"></button>

                <span class="nav-ayrac"></span>

                <?php if ($giris_var): ?>
                    <a href="yonetim.php" class="nav-buton">Yönetim</a>
                    <a href="cikis.php" class="nav-buton tehlike-hayalet">Çıkış</a>
                <?php else: ?>
                    <a href="giris.php" class="nav-buton">Yönetim</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="konteyner oyun-alani">
        <?php if ($okuma_hatasi !== ''): ?>
            <div class="mesaj hata">
                <?= guvenli_yaz($okuma_hatasi) ?>
            </div>
        <?php elseif (count($sorular) === 0): ?>
            <section class="kart bos-durum-kart">
                <h1>Henüz kayıt eklenmedi</h1>
                <p class="aciklama">Oyunu başlatmak için yönetim panelinden ilk oyunu ekleyin.</p>
                <a href="giris.php" class="buton birincil">Yönetim Girişi</a>
            </section>
        <?php else: ?>
            <div id="bolum-ozet">
                <div class="hud-serit">
                    <select id="oyun-platform-filtre" class="hud-secim" aria-label="Platform Filtresi">
                        <option value="">Tüm Platformlar</option>
                        <?php foreach ($platformlar as $platform): ?>
                            <option value="<?= guvenli_yaz($platform) ?>"><?= guvenli_yaz($platform) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <div class="hud-istatistik">
                        <span class="hud-oge" title="Doğru Sayısı"><span class="nokta yesil"></span><strong id="istatistik-dogru">0</strong></span>
                        <span class="hud-oge kombo-rozet" id="hud-seri-ozet" title="Mevcut Seri">
                            <svg class="pixel-alev" viewBox="0 0 9 11" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path class="a-dis" d="M4 0h1v1h-1zM3 1h1v1h-1zM5 1h1v1h-1zM3 2h1v1h-1zM5 2h1v1h-1zM2 3h1v1h-1zM6 3h1v1h-1zM1 4h1v1h-1zM3 4h1v1h-1zM7 4h1v1h-1zM1 5h1v1h-1zM7 5h1v1h-1zM0 6h1v1h-1zM8 6h1v1h-1zM0 7h1v1h-1zM8 7h1v1h-1zM1 8h1v1h-1zM7 8h1v1h-1zM2 9h1v1h-1zM6 9h1v1h-1zM3 10h3v1h-3z"/>
                                <path class="a-turuncu" d="M4 1h1v1h-1zM4 2h1v1h-1zM3 3h3v1h-3zM2 4h1v1h-1zM4 4h3v1h-3zM2 5h2v1h-2zM5 5h2v1h-2zM1 6h2v1h-2zM6 6h2v1h-2zM1 7h2v1h-2zM6 7h2v1h-2zM2 8h1v1h-1zM6 8h1v1h-1z"/>
                                <path class="a-sari" d="M4 5h1v1h-1zM3 6h3v1h-3zM3 7h3v1h-3zM3 8h3v1h-3zM3 9h3v1h-3z"/>
                            </svg>
                            <strong id="istatistik-seri">0</strong>
                        </span>
                        <span class="hud-oge" title="En İyi Seri">🏆<strong id="istatistik-en-iyi">0</strong></span>
                        <span class="hud-oge soluk"><strong id="istatistik-kalan">0</strong> kaldı</span>
                        <button type="button" id="ilerleme-sifirla" class="hud-sifirla" title="Skoru Sıfırla" aria-label="Skoru Sıfırla">↺</button>
                    </div>
                </div>

                <section id="filtre-bos-mesaj" class="kart bos-durum-kart gizli">
                    <h2>Uygun kayıt bulunamadı</h2>
                    <p class="aciklama">Bu platformda henüz soru yok. Başka bir platform seçebilir veya panelden ekleyebilirsin.</p>
                </section>

                <section id="hepsi-bitti-mesaj" class="kart bos-durum-kart gizli">
                    <h2>Bu havuzdaki tüm oyunları tamamladın</h2>
                    <p class="aciklama">Başka bir platform seçebilir ya da skoru sıfırlayıp yeniden oynayabilirsin.</p>
                    <button type="button" id="tekrar-oyna-butonu" class="buton birincil">Tekrar Oyna</button>
                </section>

                <section id="oyun-karti" class="sahne-kart">
                    <div class="sahne-ust">
                        <div class="can-kapsayici" id="kalan-hak" aria-label="Kalan Hak"></div>
                        <button type="button" id="pes-et-butonu" class="hayalet-aksiyon">Pes Et</button>
                    </div>

                    <blockquote id="kotu-ozet-metni" class="ozet-sahne" title="Hemen tamamlamak için tıkla"></blockquote>

                    <form id="tahmin-formu" autocomplete="off" class="komut-form">
                        <div class="otomatik-tamamlama komut-bar">
                            <input
                                type="text"
                                id="tahmin-girdi"
                                placeholder="Hangi oyun bu? Yazmaya başla..."
                                aria-label="Oyun tahmini"
                            >
                            <button type="submit" id="tahmin-butonu" class="buton birincil komut-buton">Tahmin Et</button>
                            <ul id="oneri-listesi" class="oneri-listesi gizli"></ul>
                        </div>
                    </form>

                    <div id="oyun-mesaj" class="mesaj gizli"></div>
                    <div id="yanlis-tahminler" class="yanlis-liste gizli"></div>

                    <div class="ipucu-serit">
                        <div class="ipucu-cip kilitli" id="ipucu-1">
                            <span class="ipucu-ikon">🔒</span>
                            <span class="ipucu-deger">Platform & Tür</span>
                        </div>
                        <div class="ipucu-cip kilitli" id="ipucu-2">
                            <span class="ipucu-ikon">🔒</span>
                            <span class="ipucu-deger">Yıl & Yapımcı</span>
                        </div>
                        <div class="ipucu-cip kilitli" id="ipucu-3">
                            <span class="ipucu-ikon">🔒</span>
                            <span class="ipucu-deger">Harf İpucu</span>
                        </div>
                    </div>

                    <div class="sonraki-alan">
                        <button type="button" id="sonraki-soru-butonu" class="buton birincil gizli">Sonraki Oyun →</button>
                    </div>
                </section>
            </div>

            <div id="bolum-emoji" class="gizli">
                <div class="hud-serit">
                    <span class="hud-tarih" id="emoji-tarih-etiket"></span>

                    <div class="hud-istatistik">
                        <span class="hud-oge kombo-rozet" id="hud-seri-emoji" title="Günlük Seri">
                            <svg class="pixel-alev" viewBox="0 0 9 11" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path class="a-dis" d="M4 0h1v1h-1zM3 1h1v1h-1zM5 1h1v1h-1zM3 2h1v1h-1zM5 2h1v1h-1zM2 3h1v1h-1zM6 3h1v1h-1zM1 4h1v1h-1zM3 4h1v1h-1zM7 4h1v1h-1zM1 5h1v1h-1zM7 5h1v1h-1zM0 6h1v1h-1zM8 6h1v1h-1zM0 7h1v1h-1zM8 7h1v1h-1zM1 8h1v1h-1zM7 8h1v1h-1zM2 9h1v1h-1zM6 9h1v1h-1zM3 10h3v1h-3z"/>
                                <path class="a-turuncu" d="M4 1h1v1h-1zM4 2h1v1h-1zM3 3h3v1h-3zM2 4h1v1h-1zM4 4h3v1h-3zM2 5h2v1h-2zM5 5h2v1h-2zM1 6h2v1h-2zM6 6h2v1h-2zM1 7h2v1h-2zM6 7h2v1h-2zM2 8h1v1h-1zM6 8h1v1h-1z"/>
                                <path class="a-sari" d="M4 5h1v1h-1zM3 6h3v1h-3zM3 7h3v1h-3zM3 8h3v1h-3zM3 9h3v1h-3z"/>
                            </svg>
                            <strong id="emoji-gunluk-seri">0</strong>
                        </span>
                        <span class="hud-oge" title="Toplam Bilinen"><span class="nokta yesil"></span><strong id="emoji-toplam-bilinen">0</strong></span>
                    </div>
                </div>

                <section id="emoji-bos-mesaj" class="kart bos-durum-kart gizli">
                    <h2>Emoji sorusu bulunamadı</h2>
                    <p class="aciklama">Yönetim panelindeki oyunlarda 4'er emoji tanımlı olmalıdır.</p>
                </section>

                <section id="emoji-oyun-karti" class="sahne-kart">
                    <div class="sahne-ust">
                        <div class="can-kapsayici" id="emoji-kalan-hak" aria-label="Kalan Hak"></div>
                        <div class="sahne-sag-grup">
                            <span class="mod-etiket gizli" id="emoji-mod-rozet">Pratik</span>
                            <button type="button" id="emoji-pes-et-butonu" class="hayalet-aksiyon">Pes Et</button>
                        </div>
                    </div>

                    <div class="emoji-vitrin">
                        <div class="emoji-kutulari">
                            <div class="emoji-kutu acik" id="emoji-slot-0">?</div>
                            <div class="emoji-kutu kilitli" id="emoji-slot-1">?</div>
                            <div class="emoji-kutu kilitli" id="emoji-slot-2">?</div>
                            <div class="emoji-kutu kilitli" id="emoji-slot-3">?</div>
                        </div>
                        <p class="emoji-meta" id="emoji-alt-aciklama"></p>
                    </div>

                    <form id="emoji-tahmin-formu" autocomplete="off" class="komut-form">
                        <div class="otomatik-tamamlama komut-bar">
                            <input
                                type="text"
                                id="emoji-tahmin-girdi"
                                placeholder="Bu emojiler hangi oyun?"
                                aria-label="Emoji oyun tahmini"
                            >
                            <button type="submit" id="emoji-tahmin-butonu" class="buton birincil komut-buton">Tahmin Et</button>
                            <ul id="emoji-oneri-listesi" class="oneri-listesi gizli"></ul>
                        </div>
                    </form>

                    <div id="emoji-mesaj" class="mesaj gizli"></div>
                    <div id="emoji-yanlis-tahminler" class="yanlis-liste gizli"></div>

                    <div id="emoji-sonuc-kutusu" class="emoji-sonuc gizli">
                        <p class="bonus-ozet" id="emoji-bonus-ozet"></p>
                        <div class="emoji-sonuc-alt">
                            <span class="geri-sayim" id="emoji-geri-sayim"></span>
                            <div class="tahmin-butonlari">
                                <button type="button" id="emoji-gunluge-don-butonu" class="buton ikincil gizli">Günün Oyunu</button>
                                <button type="button" id="emoji-pratik-butonu" class="buton birincil">Rastgele Oyna →</button>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <script id="sorular-verisi" type="application/json"><?= $sorular_json ?></script>
        <?php endif; ?>

        <div class="cozy-raf">
            <div class="raf-sahne">
              <button type="button" class="raf-aksesuar" data-aksesuar="kahve" title="Sıcak kahve" aria-label="Sıcak kahve">
    <svg class="pixel-kupa" viewBox="0 0 16 15" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path class="m-duman" d="M4 1h1v1h-1zM8 1h1v1h-1zM5 2h1v1h-1zM9 2h1v1h-1zM4 3h1v1h-1zM8 3h1v1h-1z"/>
        <path class="m-dis" d="M2 5h10v1h-10zM1 6h1v1h-1zM12 6h1v1h-1zM1 7h2v1h-2zM11 7h3v1h-3zM1 8h1v1h-1zM11 8h1v1h-1zM14 8h1v1h-1zM1 9h1v1h-1zM11 9h1v1h-1zM14 9h1v1h-1zM1 10h1v1h-1zM11 10h1v1h-1zM14 10h1v1h-1zM1 11h1v1h-1zM11 11h3v1h-3zM1 12h1v1h-1zM12 12h1v1h-1zM2 13h1v1h-1zM11 13h1v1h-1zM3 14h8v1h-8z"/>
        <path class="m-kupa" d="M3 7h8v1h-8zM3 8h8v1h-8zM3 9h1v1h-1zM10 9h1v1h-1zM3 10h1v1h-1zM10 10h1v1h-1zM3 11h8v1h-8zM2 12h7v1h-7zM11 12h1v1h-1z"/>
        <path class="m-golge" d="M9 12h2v1h-2zM3 13h8v1h-8z"/>
        <path class="m-parlak" d="M2 8h1v1h-1zM2 9h1v1h-1zM2 10h1v1h-1zM2 11h1v1h-1z"/>
        <path class="m-serit" d="M4 9h6v1h-6zM4 10h6v1h-6z"/>
        <path class="m-kahve" d="M2 6h10v1h-10z"/>
    </svg>
</button>

                <div class="dino-parkur" id="dino-parkur">
                    <div class="tahterevalli">
                        <div class="tahterevalli-kalas">
                            <button type="button" id="kedi-maskot" class="kedi-kapsayici" title="Kediye tıkla!" aria-label="Sarman Pixel Kedi">
                                <span id="kedi-balon" class="maskot-balon gizli" aria-live="polite"></span>
                                <svg class="pixel-kedi-tam" viewBox="0 0 16 13" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path class="k-dis" d="M8 0h2v1h-2zM12 0h2v1h-2zM7 1h1v1h-1zM10 1h2v1h-2zM14 1h1v1h-1zM1 2h2v1h-2zM7 2h1v1h-1zM14 2h1v1h-1zM0 3h1v1h-1zM3 3h1v1h-1zM7 3h1v1h-1zM14 3h1v1h-1zM0 4h1v1h-1zM2 4h1v1h-1zM6 4h1v1h-1zM15 4h1v1h-1zM1 5h1v1h-1zM3 5h1v1h-1zM6 5h1v1h-1zM15 5h1v1h-1zM1 6h1v1h-1zM4 6h3v1h-3zM15 6h1v1h-1zM2 7h1v1h-1zM15 7h1v1h-1zM2 8h1v1h-1zM14 8h1v1h-1zM2 9h1v1h-1zM14 9h1v1h-1zM3 10h1v1h-1zM13 10h1v1h-1zM3 11h2v1h-2zM6 11h1v1h-1zM9 11h2v1h-2zM12 11h1v1h-1zM3 12h4v1h-4zM9 12h4v1h-4z"/>
                                    <path class="k-tuy" d="M8 1h2v1h-2zM12 1h2v1h-2zM8 2h1v1h-1zM10 2h2v1h-2zM13 2h1v1h-1zM1 3h2v1h-2zM8 3h2v1h-2zM12 3h2v1h-2zM1 4h1v1h-1zM7 4h8v1h-8zM2 5h1v1h-1zM7 5h2v1h-2zM10 5h2v1h-2zM13 5h2v1h-2zM2 6h2v1h-2zM7 6h2v1h-2zM10 6h2v1h-2zM13 6h2v1h-2zM3 7h2v1h-2zM7 7h8v1h-8zM3 8h8v1h-8zM13 8h1v1h-1zM3 9h8v1h-8zM13 9h1v1h-1zM4 10h2v1h-2zM10 10h3v1h-3z"/>
                                    <path class="k-serit" d="M10 3h2v1h-2zM5 7h2v1h-2z"/>
                                    <path class="k-pembe" d="M9 2h1v1h-1zM12 2h1v1h-1zM9 6h1v1h-1zM12 6h1v1h-1z"/>
                                    <path class="k-krem" d="M11 8h2v1h-2zM11 9h2v1h-2zM6 10h4v1h-4zM5 11h1v1h-1zM11 11h1v1h-1z"/>
                                    <path class="k-goz" d="M9 5h1v1h-1zM12 5h1v1h-1z"/>
                                </svg>
                            </button>

                            <button type="button" id="dino-maskot" class="dino-kapsayici" title="Dinozora tıkla!" aria-label="Yeşil Pixel Dinozor">
                                <span id="dino-balon" class="maskot-balon gizli" aria-live="polite"></span>
                                <svg class="pixel-dino" viewBox="0 0 18 19" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <g class="d-tac">
                                        <path class="d-dis" d="M9 0h1v1h-1zM11 0h1v1h-1zM13 0h1v1h-1zM9 1h1v1h-1zM13 1h1v1h-1zM9 2h5v1h-5z"/>
                                        <path class="d-altin" d="M10 1h1v1h-1zM12 1h1v1h-1z"/>
                                        <path class="d-parlak" d="M11 1h1v1h-1z"/>
                                    </g>
                                    <path class="d-dis" d="M8 3h7v1h-7zM7 4h1v1h-1zM15 4h1v1h-1zM6 5h2v1h-2zM15 5h1v1h-1zM5 6h1v1h-1zM7 6h1v1h-1zM15 6h1v1h-1zM6 7h2v1h-2zM15 7h1v1h-1zM5 8h1v1h-1zM7 8h1v1h-1zM14 8h1v1h-1zM6 9h2v1h-2zM14 9h1v1h-1zM4 10h1v1h-1zM6 10h1v1h-1zM14 10h2v1h-2zM1 11h2v1h-2zM4 11h2v1h-2zM15 11h1v1h-1zM0 12h1v1h-1zM2 12h3v1h-3zM14 12h1v1h-1zM0 13h1v1h-1zM3 13h1v1h-1zM13 13h1v1h-1zM1 14h1v1h-1zM12 14h1v1h-1zM2 15h2v1h-2zM11 15h1v1h-1zM4 16h1v1h-1zM7 16h1v1h-1zM9 16h1v1h-1zM12 16h1v1h-1zM4 17h1v1h-1zM7 17h1v1h-1zM9 17h1v1h-1zM12 17h1v1h-1zM4 18h4v1h-4zM9 18h4v1h-4z"/>
                                    <path class="d-yesil" d="M10 4h5v1h-5zM8 5h3v1h-3zM13 5h2v1h-2zM8 6h3v1h-3zM13 6h2v1h-2zM8 7h3v1h-3zM12 7h3v1h-3zM8 8h6v1h-6zM8 9h4v1h-4zM7 10h5v1h-5zM6 11h6v1h-6zM13 11h2v1h-2zM1 12h1v1h-1zM6 12h5v1h-5zM13 12h1v1h-1zM1 13h2v1h-2zM4 13h7v1h-7zM2 14h10v1h-10zM4 15h5v1h-5zM10 15h1v1h-1zM5 16h2v1h-2zM10 16h2v1h-2zM5 17h2v1h-2zM10 17h2v1h-2z"/>
                                    <path class="d-acik" d="M8 4h2v1h-2z"/>
                                    <path class="d-koyu" d="M6 6h1v1h-1zM6 8h1v1h-1zM5 10h1v1h-1zM5 12h1v1h-1zM9 15h1v1h-1z"/>
                                    <path class="d-karin" d="M12 9h2v1h-2zM12 10h2v1h-2zM12 11h1v1h-1zM11 12h2v1h-2zM11 13h2v1h-2z"/>
                                    <path class="d-goz" d="M12 5h1v1h-1zM11 6h2v1h-2z"/>
                                    <path class="d-parlak" d="M11 5h1v1h-1z"/>
                                    <path class="d-yanak" d="M11 7h1v1h-1z"/>
                                </svg>
                            </button>
                        </div>

                        <svg class="tahterevalli-dayanak" viewBox="0 0 12 8" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path class="t-dis" d="M5 0h2v1h-2zM4 1h1v1h-1zM7 1h1v1h-1zM3 2h1v1h-1zM8 2h1v1h-1zM2 3h1v1h-1zM9 3h1v1h-1zM1 4h1v1h-1zM10 4h1v1h-1zM0 5h1v2h-1zM11 5h1v2h-1zM0 7h12v1h-12z"/>
                            <path class="t-ic" d="M5 1h2v1h-2zM4 2h4v1h-4zM3 3h6v1h-6zM2 4h8v1h-8zM1 5h10v2h-10z"/>
                            <path class="t-civi" d="M5 2h2v2h-2z"/>
                        </svg>
                    </div>
                </div>

                <button type="button" class="raf-aksesuar" data-aksesuar="mum" title="Muma tıkla (söndür / yak)" aria-label="Pixel Mum">
    <svg class="pixel-mum" viewBox="0 0 14 16" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <g class="mum-alev">
            <path class="mu-alev-dis" d="M6 0h2v1h-2zM5 1h1v1h-1zM8 1h1v1h-1zM4 2h1v1h-1zM9 2h1v1h-1zM4 3h1v1h-1zM9 3h1v1h-1zM5 4h1v1h-1zM8 4h1v1h-1z"/>
            <path class="mu-alev-dis2" d="M6 1h2v1h-2zM5 2h1v1h-1zM8 2h1v1h-1zM5 3h1v1h-1zM8 3h1v1h-1z"/>
            <path class="mu-alev-ic" d="M6 2h2v1h-2zM6 3h2v1h-2zM6 4h2v1h-2z"/>
        </g>
        <path class="mu-dis" d="M3 6h8v1h-8zM3 7h1v1h-1zM10 7h1v1h-1zM3 8h1v1h-1zM10 8h1v1h-1zM3 9h1v1h-1zM10 9h1v1h-1zM3 10h1v1h-1zM10 10h1v1h-1zM3 11h1v1h-1zM10 11h1v1h-1zM1 12h12v1h-12zM0 13h1v1h-1zM13 13h1v1h-1zM1 14h2v1h-2zM11 14h2v1h-2zM3 15h8v1h-8z"/>
        <path class="mu-fitil" d="M6 5h2v1h-2z"/>
        <path class="mu-govde" d="M5 7h4v1h-4zM5 8h3v1h-3zM9 8h1v1h-1zM5 9h4v1h-4zM5 10h4v1h-4zM5 11h3v1h-3z"/>
        <path class="mu-parlak" d="M4 7h1v1h-1zM4 8h1v1h-1zM4 9h1v1h-1zM4 10h1v1h-1zM4 11h1v1h-1z"/>
        <path class="mu-golge" d="M9 7h1v1h-1zM8 8h1v1h-1zM9 9h1v1h-1zM9 10h1v1h-1zM8 11h2v1h-2z"/>
        <path class="mu-tabak" d="M2 13h10v1h-10z"/>
        <path class="mu-tabak-acik" d="M1 13h1v1h-1z"/>
        <path class="mu-tabak-koyu" d="M12 13h1v1h-1zM3 14h8v1h-8z"/>
    </svg>
</button>
            </div>
            <div class="raf-tahta"></div>
        </div>
    </main>

    <div id="yardim-modal" class="modal-arka gizli" role="dialog" aria-modal="true" aria-labelledby="yardim-baslik">
        <div class="modal-kutu">
            <div class="modal-ust">
                <h2 id="yardim-baslik">Nasıl Oynanır?</h2>
                <button type="button" id="yardim-kapat" class="nav-ikon-buton" aria-label="Kapat">✕</button>
            </div>
            <ul class="yardim-liste">
                <li><strong>Kötü Özet:</strong> Ekrandaki alaycı özeti okuyup 4 hak içinde oyunu bul. Her yanlışta yeni bir ipucu açılır.</li>
                <li><strong>Günlük Emoji:</strong> Her gün herkes için aynı oyun seçilir. İlk emoji açık gelir, her yanlışta yenisi açılır.</li>
                <li><strong>Kısayol:</strong> Tahmin listesinde <strong>↑ / ↓</strong> ve <strong>Enter</strong> tuşlarını kullanabilirsin.</li>
            </ul>
        </div>
    </div>
</body>
</html>