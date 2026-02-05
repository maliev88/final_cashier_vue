<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include.php';

use Bitrix\Main\Application;
use Bitrix\Main\Context;
use Bitrix\Main\Loader;
use Cashier\CashierEvent;

CModule::IncludeModule('main');

$shop = $_GET['shop'] ?? 'default_shop';
$newCashierBgPage = CashierEvent::getCashierBgPage($shop);
$result = [
    // 'video' => [],
    // 'images' => [],
    'media_list' => [],
    'images_timeout' => 5000,
    'show_slider_timeout' => 20000,
];
if (!empty($newCashierBgPage["UF_FILE_BG_PATH"])) {
    foreach ($newCashierBgPage["UF_FILE_BG_PATH"] as $file) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (in_array($ext, ['mp4', 'webm', 'ogg'])) {
            $result['media_list'][] = "https://" . $_SERVER["SERVER_NAME"] . $file;
        } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])) {
            $result['media_list'][] = "https://" . $_SERVER["SERVER_NAME"] . $file;
        }
    }
}

if ($newCashierBgPage["UF_SHOW_PICTURE"]) {
    $result['images_timeout'] = floatval($newCashierBgPage["UF_SHOW_PICTURE"]);
}
if ($newCashierBgPage["UF_TIME_SHOW_SLIDER"]) {
    $result['show_slider_timeout'] = floatval($newCashierBgPage["UF_TIME_SHOW_SLIDER"]);
}

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET");

echo json_encode($result);
die();