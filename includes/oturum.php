<?php
require_once __DIR__ . '/veri.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function mesaj_ekle(string $tip, string $metin): void
{
    $_SESSION['flash_mesajlar'][] = [
        'tip' => $tip, // 'basari' veya 'hata'
        'metin' => $metin
    ];
}


function mesajlari_al(): array
{
    $mesajlar = $_SESSION['flash_mesajlar'] ?? [];
    unset($_SESSION['flash_mesajlar']);
    return $mesajlar;
}


function giris_yapildi_mi(): bool
{
    return !empty($_SESSION['kullanici_adi']);
}


function giris_zorunlu(): void
{
    if (!giris_yapildi_mi()) {
        mesaj_ekle('hata', 'Bu sayfaya erişmek için önce giriş yapmalısınız.');
        header('Location: giris.php');
        exit;
    }
}


function kullanicilari_oku(): array
{
    if (!file_exists(KULLANICILAR_DOSYASI)) {
        return ['basarili' => false, 'veri' => [], 'hata' => 'Kullanıcı veri dosyası bulunamadı.'];
    }

    $icerik = @file_get_contents(KULLANICILAR_DOSYASI);
    if ($icerik === false) {
        return ['basarili' => false, 'veri' => [], 'hata' => 'Kullanıcı veri dosyası okunamadı.'];
    }

    $veriler = json_decode($icerik, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($veriler)) {
        return ['basarili' => false, 'veri' => [], 'hata' => 'Kullanıcı JSON dosyası bozuk.'];
    }

    return ['basarili' => true, 'veri' => $veriler, 'hata' => ''];
}


function giris_dogrula(string $kullanici_adi, string $parola): array
{
    $okuma = kullanicilari_oku();
    if (!$okuma['basarili']) {
        return ['basarili' => false, 'hata' => $okuma['hata']];
    }

    foreach ($okuma['veri'] as $kullanici) {
        if (
            isset($kullanici['kullanici_adi'], $kullanici['parola_hash']) &&
            $kullanici['kullanici_adi'] === $kullanici_adi &&
            password_verify($parola, $kullanici['parola_hash'])
        ) {
            return ['basarili' => true, 'hata' => ''];
        }
    }

    return ['basarili' => false, 'hata' => 'Kullanıcı adı veya parola hatalı.'];
}