<?php
require_once __DIR__ . '/includes/oturum.php';
giris_zorunlu();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    mesaj_ekle('hata', 'Geçersiz istek. Silme işlemi yalnızca yönetim panelindeki silme butonuyla yapılabilir.');
    header('Location: yonetim.php');
    exit;
}

$id = trim((string)($_POST['id'] ?? ''));
if ($id === '') {
    mesaj_ekle('hata', 'Silinecek kaydın kimliği (ID) belirtilmedi.');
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
$silinen_oyun_adi = '';

foreach ($sorular as $indeks => $soru) {
    if (($soru['id'] ?? '') === $id) {
        $bulunan_indeks = $indeks;
        $silinen_oyun_adi = (string)($soru['oyun_adi'] ?? '');
        break;
    }
}

if ($bulunan_indeks === null) {
    mesaj_ekle('hata', 'Silinmek istenen kayıt bulunamadı. Veri dosyası değiştirilmedi.');
    header('Location: yonetim.php');
    exit;
}

unset($sorular[$bulunan_indeks]);

$kayit = sorulari_kaydet($sorular);
if ($kayit['basarili']) {
    mesaj_ekle('basari', '"' . $silinen_oyun_adi . '" kaydı kalıcı olarak silindi.');
} else {
    mesaj_ekle('hata', $kayit['hata']);
}

header('Location: yonetim.php');
exit;