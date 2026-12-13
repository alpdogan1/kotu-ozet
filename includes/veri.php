<?php
define('SORULAR_DOSYASI', __DIR__ . '/../data/sorular.json');
define('KULLANICILAR_DOSYASI', __DIR__ . '/../data/kullanicilar.json');

function izinli_platformlar(): array
{
    return ['Steam', 'Nintendo', 'PlayStation', 'Xbox', 'Epic', 'Mobil'];
}

function sorulari_oku(): array
{
    if (!file_exists(SORULAR_DOSYASI)) {
        return [
            'basarili' => false,
            'veri' => [],
            'hata' => 'Soru veri dosyası (data/sorular.json) bulunamadı.'
        ];
    }

    $icerik = @file_get_contents(SORULAR_DOSYASI);
    if ($icerik === false) {
        return [
            'basarili' => false,
            'veri' => [],
            'hata' => 'Soru veri dosyası okunamadı. Dosya izinlerini kontrol ediniz.'
        ];
    }

    $veriler = json_decode($icerik, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($veriler)) {
        return [
            'basarili' => false,
            'veri' => [],
            'hata' => 'JSON veri dosyası bozuk olduğu için okunamadı. Mevcut dosya korunmuştur.'
        ];
    }

    return [
        'basarili' => true,
        'veri' => $veriler,
        'hata' => ''
    ];
}

function sorulari_kaydet(array $sorular): array
{
    $json = json_encode(
        array_values($sorular),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    if ($json === false) {
        return [
            'basarili' => false,
            'hata' => 'Veriler JSON biçimine dönüştürülürken hata oluştu.'
        ];
    }

    $sonuc = @file_put_contents(SORULAR_DOSYASI, $json, LOCK_EX);
    if ($sonuc === false) {
        return [
            'basarili' => false,
            'hata' => 'Veri dosyasına yazılamadı. data klasörünün yazma izinlerini kontrol ediniz.'
        ];
    }

    return [
        'basarili' => true,
        'hata' => ''
    ];
}

function yeni_id_uret(): string
{
    return 'oyun_' . bin2hex(random_bytes(4));
}

function soru_dogrula(array $girdi): array
{
    $hatalar = [];

    $oyun_adi = trim((string)($girdi['oyun_adi'] ?? ''));
    $kotu_ozet = trim((string)($girdi['kotu_ozet'] ?? ''));
    $platform = trim((string)($girdi['platform'] ?? ''));
    $cikis_yili_ham = trim((string)($girdi['cikis_yili'] ?? ''));
    $tur = trim((string)($girdi['tur'] ?? ''));
    $yapimci = trim((string)($girdi['yapimci'] ?? ''));
    $emojiler_ham = trim((string)($girdi['emojiler'] ?? ''));

    if ($oyun_adi === '') {
        $hatalar[] = 'Oyun adı boş bırakılamaz.';
    } elseif (mb_strlen($oyun_adi, 'UTF-8') < 2) {
        $hatalar[] = 'Oyun adı en az 2 karakter olmalıdır.';
    }

    if ($kotu_ozet === '') {
        $hatalar[] = 'Kötü özet alanı boş bırakılamaz.';
    } elseif (mb_strlen($kotu_ozet, 'UTF-8') < 10) {
        $hatalar[] = 'Kötü özet en az 10 karakter uzunluğunda olmalıdır.';
    }

    if (!in_array($platform, izinli_platformlar(), true)) {
        $hatalar[] = 'Lütfen listeden geçerli bir platform seçiniz.';
    }

    $yil = filter_var($cikis_yili_ham, FILTER_VALIDATE_INT);
    if ($yil === false || $yil < 1970 || $yil > 2026) {
        $hatalar[] = 'Çıkış yılı 1970 ile 2026 arasında geçerli bir tam sayı olmalıdır.';
    }

    if ($tur === '') {
        $hatalar[] = 'Oyun türü boş bırakılamaz.';
    }

    if ($yapimci === '') {
        $hatalar[] = 'Yapımcı / stüdyo alanı boş bırakılamaz.';
    }

    $emoji_listesi = $emojiler_ham === ''
        ? []
        : preg_split('/\s+/u', $emojiler_ham, -1, PREG_SPLIT_NO_EMPTY);

    if (!is_array($emoji_listesi) || count($emoji_listesi) !== 4) {
        $hatalar[] = 'Emoji ipucu alanına aralarında boşluk bırakarak tam 4 adet emoji giriniz (Örn: 🍄 🐢 🏰 👸).';
    }

    return [
        'gecerli' => empty($hatalar),
        'hatalar' => $hatalar,
        'temiz_veri' => [
            'oyun_adi' => $oyun_adi,
            'kotu_ozet' => $kotu_ozet,
            'platform' => $platform,
            'cikis_yili' => (int)$yil,
            'tur' => $tur,
            'yapimci' => $yapimci,
            'emojiler' => is_array($emoji_listesi) ? array_values($emoji_listesi) : []
        ]
    ];
}

function guvenli_yaz(string $metin): string
{
    return htmlspecialchars($metin, ENT_QUOTES, 'UTF-8');
}