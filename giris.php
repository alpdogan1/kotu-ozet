<?php
require_once __DIR__ . '/includes/oturum.php';

if (giris_yapildi_mi()) {
    header('Location: yonetim.php');
    exit;
}

$hatalar = [];
$kullanici_adi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullanici_adi = trim((string)($_POST['kullanici_adi'] ?? ''));
    $parola = (string)($_POST['parola'] ?? '');

    if ($kullanici_adi === '') {
        $hatalar[] = 'Kullanıcı adı boş bırakılamaz.';
    }
    if ($parola === '') {
        $hatalar[] = 'Parola boş bırakılamaz.';
    }

    if (empty($hatalar)) {
        $sonuc = giris_dogrula($kullanici_adi, $parola);
        if ($sonuc['basarili']) {
            session_regenerate_id(true);
            $_SESSION['kullanici_adi'] = $kullanici_adi;
            mesaj_ekle('basari', 'Hoş geldiniz, ' . $kullanici_adi . '!');
            header('Location: yonetim.php');
            exit;
        } else {
            $hatalar[] = $sonuc['hata'];
        }
    }
}

$flash_mesajlar = mesajlari_al();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Girişi - Kötü Özetle Oyunu Bil</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/app.js" defer></script>
</head>
<body>
    <header class="ust-bar">
        <div class="konteyner ust-bar-ic">
            <a href="index.php" class="logo">🎮 Kötü Özetle Oyunu Bil</a>
            <nav class="menu">
                <a href="index.php" class="buton ikincil">Oyuna Dön</a>
            </nav>
        </div>
    </header>

    <main class="konteyner dar-alan">
        <section class="kart">
            <h1>Yönetim Paneli Girişi</h1>
            <p class="aciklama">Soru eklemek, düzenlemek veya silmek için yönetici hesabınızla giriş yapın.</p>

            <?php foreach ($flash_mesajlar as $mesaj): ?>
                <div class="mesaj <?= $mesaj['tip'] === 'basari' ? 'basari' : 'hata' ?>">
                    <?= guvenli_yaz($mesaj['metin']) ?>
                </div>
            <?php endforeach; ?>

            <?php if (!empty($hatalar)): ?>
                <div class="mesaj hata">
                    <ul>
                        <?php foreach ($hatalar as $hata): ?>
                            <li><?= guvenli_yaz($hata) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="giris.php" novalidate>
                <div class="form-grup">
                    <label for="kullanici_adi">Kullanıcı Adı</label>
                    <input
                        type="text"
                        id="kullanici_adi"
                        name="kullanici_adi"
                        value="<?= guvenli_yaz($kullanici_adi) ?>"
                        required
                    >
                </div>

                <div class="form-grup">
                    <label for="parola">Parola</label>
                    <input
                        type="password"
                        id="parola"
                        name="parola"
                        required
                    >
                </div>

                <button type="submit" class="buton birincil tam-genislik">Giriş Yap</button>
            </form>
        </section>
    </main>
</body>
</html>