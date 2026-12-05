<?php

$url = $_GET['url'] ?? 'home';

if ($url == 'home') {
    require_once '../app/controllers/HomeController.php';
    $controller = new HomeController();
    $controller->index();

} elseif ($url == 'info-baru') {
    require_once '../app/controllers/InfoBaruController.php';
    $controller = new InfoBaruController();
    $controller->index();

} elseif ($url == 'info-baru-detail') {
    require_once '../app/controllers/InfoBaruController.php';
    $controller = new InfoBaruController();
    $controller->detail();

} elseif ($url == 'tentang-kami') {
    require_once '../app/controllers/TentangKamiController.php';
    $controller = new TentangKamiController();
    $controller->index();

} elseif ($url == 'tentang-kami') {
    require_once '../app/controllers/TentangKamiController.php';
    $controller = new TentangKamiController();
    $controller->index();

} elseif ($url == 'statis-dinamis') {
    require_once '../app/controllers/StatisDinamisController.php';
    $controller = new StatisDinamisController();
    $controller->index();

} else {
    echo "404 - Halaman tidak ditemukan!";
}