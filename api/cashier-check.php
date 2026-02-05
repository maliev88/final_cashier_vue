<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include.php';

use Bitrix\Main\Application;
use Bitrix\Main\Context;
use Bitrix\Main\Loader;
use Cashier\CashierEvent;

CModule::IncludeModule('main');

//$ddd = '[
//{
//"UUID": "903b4ce5-3e86-11ea-bbc0-00155d06fe01",
//"Name": "Роза (Кения) 40 см Красная поштучно",
//"Count": 1,
//"Price": 95,
//"Amount": 95,
//"Discount": 0
//},
//{
//"TotalAmount": 95,
//"TotalDiscount": 0,
//"TotalSum": 95
//},
//{
//"QRPay": "iVBORw0KGgoAAAANSUhEUgAAARgAAAEYCAYAAACHjumMAAAgMklEQVR4AezU0W60\r\"
//}
//]';

$shop = $_GET['shop'] ?? 'default_shop';

$newMassCheck = CashierEvent::getJsonIsArray($shop);

$newCashierBgPage = CashierEvent::getCashierBgPage($shop);
if ($newCashierBgPage["UF_TIME_SHOW_SLIDER"]) {
    $newMassCheck['SHOW_SLIDER_TIMEOUT'] = floatval($newCashierBgPage["UF_TIME_SHOW_SLIDER"]);
}

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET");

echo json_encode($newMassCheck);
die();