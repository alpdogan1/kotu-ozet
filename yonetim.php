<?php
require_once __DIR__ . '/includes/oturum.php';
giris_zorunlu(); 

$platformlar = izinli_platformlar();
$form_hatalari = [];

$form_verisi = [
    'oyun_adi' => '',
    'kotu_ozet' => '',
    'platform' => '',
    'cikis_yili' => '',
    'tur' => '',
    'yapimci' => '',
    'emojiler' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_verisi = [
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
        $form_hatalari = $dogrulama['hatalar'];
    } else {
        $okuma = sorulari_oku();

        if (!$okuma['basarili']) {
            // Dosya bozuksa mevcut veriyi ezmeden kullanıcıyı uyar
            $form_hatalari[] = $okuma['hata'];
        } else {
            $sorular = $okuma['veri'];

            $yeni_soru = array_merge(
                ['id' => yeni_id_uret()],
                $dogrulama['temiz_veri']
            );

            $sorular[] = $yeni_soru;
            $kayit = sorulari_kaydet($sorular);

            if ($kayit['basarili']) {
                mesaj_ekle('basari', '"' . $yeni_soru['oyun_adi'] . '" başarıyla soru havuzuna eklendi.');
                // PRG (Post-Redirect-Get): Sayfa yenilenirse aynı kaydın tekrar eklenmesini engeller
                header('Location: yonetim.php');
                exit;
            } else {
                $form_hatalari[] = $kayit['hata'];
            }
        }
    }
}

$okuma_sonucu = sorulari_oku();
$tum_sorular = $okuma_sonucu['basarili'] ? $okuma_sonucu['veri'] : [];
$okuma_hatasi = $okuma_sonucu['basarili'] ? '' : $okuma_sonucu['hata'];

$secili_platform = trim((string)($_GET['platform'] ?? ''));
$arama = trim((string)($_GET['arama'] ?? ''));

$filtrelenmis_sorular = array_filter($tum_sorular, function (array $soru) use ($secili_platform, $arama): bool {
    if ($secili_platform !== '' && ($soru['platform'] ?? '') !== $secili_platform) {
        return false;
    }

    if ($arama !== '') {
        $oyun_uyuyor = mb_stripos((string)($soru['oyun_adi'] ?? ''), $arama, 0, 'UTF-8') !== false;
        $ozet_uyuyor = mb_stripos((string)($soru['kotu_ozet'] ?? ''), $arama, 0, 'UTF-8') !== false;
        if (!$oyun_uyuyor && !$ozet_uyuyor) {
            return false;
        }
    }

    return true;
});

$flash_mesajlar = mesajlari_al();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli - Kötü Özetle Oyunu Bil</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/app.js" defer></script>
</head>
<body data-sayfa="yonetim">
    <header class="ust-bar">
        <div class="konteyner ust-bar-ic">
            <a href="index.php" class="logo">🎮 Kötü Özetle Oyunu Bil</a>
            <nav class="menu">
                <span class="kullanici-etiket">👤 <?= guvenli_yaz($_SESSION['kullanici_adi']) ?></span>
                <button type="button" id="tema-butonu" class="buton ikincil">🌙 Tema</button>
                <a href="index.php" class="buton ikincil">Oyuna Dön</a>
                <a href="cikis.php" class="buton tehlike">Çıkış Yap</a>
            </nav>
        </div>
    </header>

    <main class="konteyner">
        <?php foreach ($flash_mesajlar as $mesaj): ?>
            <div class="mesaj <?= $mesaj['tip'] === 'basari' ? 'basari' : 'hata' ?>">
                <?= guvenli_yaz($mesaj['metin']) ?>
            </div>
        <?php endforeach; ?>

        <?php if ($okuma_hatasi !== ''): ?>
            <div class="mesaj hata">
                <?= guvenli_yaz($okuma_hatasi) ?>
            </div>
        <?php endif; ?>

        <section class="kart">
            <h2>Yeni Kötü Özet Ekle</h2>
            <p class="aciklama">Oyunu en komik ama doğru şekilde özetleyin ve günlük emoji modu için 4 emoji belirleyin.</p>

            <?php if (!empty($form_hatalari)): ?>
                <div class="mesaj hata">
                    <strong>Lütfen aşağıdaki hataları düzeltin:</strong>
                    <ul>
                        <?php foreach ($form_hatalari as $hata): ?>
                            <li><?= guvenli_yaz($hata) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="yonetim.php" novalidate class="form-izgara">
                <div class="form-grup">
                    <label for="oyun_adi">Oyun Adı</label>
                    <input
                        type="text"
                        id="oyun_adi"
                        name="oyun_adi"
                        placeholder="Örn: Hades"
                        value="<?= guvenli_yaz($form_verisi['oyun_adi']) ?>"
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
                                <?= $form_verisi['platform'] === $platform ? 'selected' : '' ?>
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
                        placeholder="Örn: 2020"
                        value="<?= guvenli_yaz($form_verisi['cikis_yili']) ?>"
                        required
                    >
                </div>

                <div class="form-grup">
                    <label for="tur">Oyun Türü</label>
                    <input
                        type="text"
                        id="tur"
                        name="tur"
                        placeholder="Örn: Roguelike / Aksiyon"
                        value="<?= guvenli_yaz($form_verisi['tur']) ?>"
                        required
                    >
                </div>

                <div class="form-grup">
                    <label for="yapimci">Yapımcı / Stüdyo</label>
                    <input
                        type="text"
                        id="yapimci"
                        name="yapimci"
                        placeholder="Örn: Supergiant Games"
                        value="<?= guvenli_yaz($form_verisi['yapimci']) ?>"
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
                        value="<?= guvenli_yaz($form_verisi['emojiler']) ?>"
                        required
                    >
                </div>

                <div class="form-grup tam-satir">
                    <label for="kotu_ozet">Kötü Özet (En az 10 karakter)</label>
                    <textarea
                        id="kotu_ozet"
                        name="kotu_ozet"
                        rows="3"
                        placeholder="Örn: Babanın evinden kaçmaya çalışırken sürekli ölüp tekrar odanda uyanıyorsun."
                        required
                    ><?= guvenli_yaz($form_verisi['kotu_ozet']) ?></textarea>
                </div>

                <div class="tam-satir">
                    <button type="submit" class="buton birincil">Soruyu Kaydet</button>
                </div>
            </form>
        </section>

        <section class="kart">
            <div class="baslik-satiri">
                <h2>Soru Havuzu (<?= count($filtrelenmis_sorular) ?> / <?= count($tum_sorular) ?> kayıt)</h2>
            </div>

            <form method="GET" action="yonetim.php" class="filtre-bar">
                <input
                    type="text"
                    name="arama"
                    placeholder="Oyun adı veya özette ara..."
                    value="<?= guvenli_yaz($arama) ?>"
                >

                <select name="platform" id="yonetim-platform-filtre">
                    <option value="">Tüm Platformlar</option>
                    <?php foreach ($platformlar as $platform): ?>
                        <option
                            value="<?= guvenli_yaz($platform) ?>"
                            <?= $secili_platform === $platform ? 'selected' : '' ?>
                        >
                            <?= guvenli_yaz($platform) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="buton birincil">Filtrele</button>
                <?php if ($secili_platform !== '' || $arama !== ''): ?>
                    <a href="yonetim.php" class="buton ikincil">Temizle</a>
                <?php endif; ?>
            </form>

            <?php if ($okuma_hatasi === '' && count($tum_sorular) === 0): ?>
                <div class="mesaj bilgi">Henüz kayıt eklenmedi. Yukarıdaki formdan ilk kötü özeti ekleyebilirsiniz.</div>
            <?php elseif ($okuma_hatasi === '' && count($filtrelenmis_sorular) === 0): ?>
                <div class="mesaj bilgi">Uygun kayıt bulunamadı. Arama kelimesini veya platform filtresini değiştirip tekrar deneyin.</div>
            <?php elseif (!empty($filtrelenmis_sorular)): ?>
                <div class="tablo-kapsayici">
                    <table class="tablo">
                        <thead>
                            <tr>
                                <th>Oyun Adı</th>
                                <th>Kötü Özet & Emojiler</th>
                                <th>Platform</th>
                                <th>Yıl</th>
                                <th>Tür / Yapımcı</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($filtrelenmis_sorular as $soru): ?>
                                <?php
                                $emoji_metni = is_array($soru['emojiler'] ?? null)
                                    ? implode(' ', $soru['emojiler'])
                                    : '';
                                ?>
                                <tr>
                                    <td>
                                        <strong><?= guvenli_yaz((string)($soru['oyun_adi'] ?? '')) ?></strong>
                                        <div class="kucuk-id">ID: <?= guvenli_yaz((string)($soru['id'] ?? '')) ?></div>
                                    </td>
                                    <td>
                                        <?= guvenli_yaz((string)($soru['kotu_ozet'] ?? '')) ?>
                                        <?php if ($emoji_metni !== ''): ?>
                                            <div class="kucuk-id">Emojiler: <?= guvenli_yaz($emoji_metni) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="rozet"><?= guvenli_yaz((string)($soru['platform'] ?? '')) ?></span></td>
                                    <td><?= guvenli_yaz((string)($soru['cikis_yili'] ?? '')) ?></td>
                                    <td>
                                        <?= guvenli_yaz((string)($soru['tur'] ?? '')) ?><br>
                                        <small><?= guvenli_yaz((string)($soru['yapimci'] ?? '')) ?></small>
                                    </td>
                                    <td class="islem-hucre">
                                        <a
                                            href="duzenle.php?id=<?= urlencode((string)($soru['id'] ?? '')) ?>"
                                            class="buton ikincil kucuk"
                                        >Düzenle</a>

                                        <form
                                            method="POST"
                                            action="sil.php"
                                            class="satir-ici-form"
                                            onsubmit="return confirm('Bu kaydı kalıcı olarak silmek istediğinize emin misiniz?');"
                                        >
                                            <input type="hidden" name="id" value="<?= guvenli_yaz((string)($soru['id'] ?? '')) ?>">
                                            <button type="submit" class="buton tehlike kucuk">Sil</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>