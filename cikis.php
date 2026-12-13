<?php
require_once __DIR__ . '/includes/oturum.php';

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

session_start();
mesaj_ekle('basari', 'Başarıyla çıkış yaptınız.');
header('Location: giris.php');
exit;