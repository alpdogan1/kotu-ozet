<?php
require_once __DIR__ . '/includes/oturum.php';
giris_zorunlu(); // Oturum olmadan güncelleme yapılamaz

$platformlar = izinli_platformlar();

$id = trim((string)($_POST['id'] ?? $_GET['id'] ?? ''));

if ($id === '') {
    mesaj_ekle('hata', 'Düzenlenecek kaydın kimliği (ID) belirtilmedi.');
    header('Location: yonetim.php');
    exit;
}

$okuma = sorulari_oku();
if (!$okuma['basarili']) {
    mesaj_ekle('hata', $okuma['hata']);
    header('Location: yonetim.php');
    exit;
}

$sorular = $okuma['veri'];
$bulunan_indeks = null;

foreach ($sorular as $indeks => $soru) {
    if (($soru['id'] ?? '') === $id) {
        $bulunan_indeks = $indeks;
        break;
    }
}

if ($bulunan_indeks === null) {
    mesaj_ekle('hata', 'Düzenlenmek istenen kayıt bulunamadı. Herhangi bir değişiklik yapılmadı.');
    header('Location: yonetim.php');
    exit;
}

$hatalar = [];
$form_verisi = $sorular[$bulunan_indeks];
if (is_array($form_verisi['emojiler'] ?? null)) {
    $form_verisi['emojiler'] = implode(' ', $form_verisi['emojiler']);
} else {
    $form_verisi['emojiler'] = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_verisi = [
        'id' => $id,
        'oyun_adi' => trim((string)($_POST['oyun_adi'] ?? '')),
        'kotu_ozet' => trim((string)($_POST['kotu_ozet'] ?? '')),
        'platform' => trim((string)($_POST['platform'] ?? '')),
        'cikis_yili' => trim((string)($_POST['cikis_yili'] ?? '')),
        'tur' => trim((string)($_POST['tur'] ?? '')),
        'yapimci' => trim((string)($_POST['yapimci'] ?? '')),
        'emojiler' => trim((string)($_POST['emojiler'] ?? ''))
    ];

    $dogrulama = soru_dogrula($form_verisi);

    if (!$dogrulama['gecerli']) {
        $hatalar = $dogrulama['hatalar'];
    } else {
        $sorular[$bulunan_indeks] = array_merge(
            ['id' => $id],
            $dogrulama['temiz_veri']
        );

        $kayit = sorulari_kaydet($sorular);
        if ($kayit['basarili']) {
            mesaj_ekle('basari', '"' . $dogrulama['temiz_veri']['oyun_adi'] . '" kaydı başarıyla güncellendi.');
            header('Location: yonetim.php');
            exit;
        } else {
            $hatalar[] = $kayit['hata'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Düzenle - Kötü Özetle Oyunu Bil</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/app.js" defer></script>
</head>
<body data-sayfa="duzenle">
    <header class="ust-bar">
        <div class="konteyner ust-bar-ic">
            <a href="index.php" class="logo">🎮 Kötü Özetle Oyunu Bil</a>
            <nav class="menu">
                <button type="button" id="tema-butonu" class="buton ikincil">🌙 Tema</button>
                <a href="yonetim.php" class="buton ikincil">Panele Dön</a>
                <a href="cikis.php" class="buton tehlike">Çıkış Yap</a>
            </nav>
        </div>
    </header>

    <main class="konteyner dar-alan">
        <section class="kart">
            <h1>Soruyu Düzenle</h1>
            <p class="aciklama">Kayıt Kimliği (ID): <strong><?= guvenli_yaz($id) ?></strong></p>

            <?php if (!empty($hatalar)): ?>
                <div class="mesaj hata">
                    <strong>Lütfen aşağıdaki hataları düzeltin:</strong>
                    <ul>
                        <?php foreach ($hatalar as $hata): ?>
                            <li><?= guvenli_yaz($hata) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="duzenle.php" novalidate class="form-izgara">
                <input type="hidden" name="id" value="<?= guvenli_yaz($id) ?>">

                <div class="form-grup">
                    <label for="oyun_adi">Oyun Adı</label>
                    <input
                        type="text"
                        id="oyun_adi"
                        name="oyun_adi"
                        value="<?= guvenli_yaz((string)($form_verisi['oyun_adi'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="form-grup">
                    <label for="platform">Platform</label>
                    <select id="platform" name="platform" required>
                        <option value="">Platform seçiniz...</option>
                        <?php foreach ($platformlar as $platform): ?>
                            <option
                                value="<?= guvenli_yaz($platform) ?>"
                                <?= ($form_verisi['platform'] ?? '') === $platform ? 'selected' : '' ?>
                            >
                                <?= guvenli_yaz($platform) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grup">
                    <label for="cikis_yili">Çıkış Yılı (1970 - 2026)</label>
                    <input
                        type="number"
                        id="cikis_yili"
                        name="cikis_yili"
                        min="1970"
                        max="2026"
                        value="<?= guvenli_yaz((string)($form_verisi['cikis_yili'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="form-grup">
                    <label for="tur">Oyun Türü</label>
                    <input
                        type="text"
                        id="tur"
                        name="tur"
                        value="<?= guvenli_yaz((string)($form_verisi['tur'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="form-grup">
                    <label for="yapimci">Yapımcı / Stüdyo</label>
                    <input
                        type="text"
                        id="yapimci"
                        name="yapimci"
                        value="<?= guvenli_yaz((string)($form_verisi['yapimci'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="form-grup">
                    <label for="emojiler">4 Emoji İpucu (Boşlukla ayırın)</label>
                    <input
                        type="text"
                        id="emojiler"
                        name="emojiler"
                        placeholder="Örn: 🔥 🗡️ 🐕 🏛️"
                        value="<?= guvenli_yaz((string)($form_verisi['emojiler'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="form-grup tam-satir">
                    <label for="kotu_ozet">Kötü Özet (En az 10 karakter)</label>
                    <textarea
                        id="kotu_ozet"
                        name="kotu_ozet"
                        rows="3"
                        required
                    ><?= guvenli_yaz((string)($form_verisi['kotu_ozet'] ?? '')) ?></textarea>
                </div>

                <div class="tam-satir islem-satiri">
                    <button type="submit" class="buton birincil">Değişiklikleri Kaydet</button>
                    <a href="yonetim.php" class="buton ikincil">İptal</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>