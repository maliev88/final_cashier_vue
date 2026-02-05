<?php

namespace Cashier;


// Полезный код
use \Bitrix\Currency\CurrencyManager;
use \Bitrix\Main\Application;
use \Bitrix\Main\Loader;
use \Bitrix\Main\Type\DateTime;
use \Bitrix\Sale\DiscountCouponsManager;
use \Bitrix\Sale\Fuser;
use \Bitrix\Sale;
use Bitrix\Highloadblock\HighloadBlockTable;


Loader::includeModule('sale');
Loader::includeModule('iblock');
Loader::includeModule('highloadblock');

class CashierEvent
{

    public static function setJsonIsFile(string $shop, $body): void
    {

        if ($body !== false && !empty($body)) {
            $newMassCheck = [];
            // $jsonArr = json_decode($newBody, true);
            if(!empty($body)){
                foreach ($body as $itemArr) {
                    if (isset($itemArr["UUID"])) {
                        $newMassCheck["ITEMS"][] = $itemArr;
                    } elseif (isset($itemArr["QRPay"])) {
                        $newMassCheck["QRPay"] = $itemArr["QRPay"];
                    } elseif (isset($itemArr["TotalAmount"])){
                        $newMassCheck["TOTAL"] = $itemArr;
                    } elseif(isset($itemArr["Status"])){
                        $newMassCheck["Status"] = $itemArr["Status"];
                    }
                }
            }

            // Преобразуем данные в JSON строку
            $json_data = json_encode($newMassCheck, JSON_PRETTY_PRINT); // JSON_PRETTY_PRINT для читабельности

            // Укажите путь к файлу, куда нужно записать JSON
            $file_path = $_SERVER['DOCUMENT_ROOT'] . '/kassa/' . $shop . '/data.json';

            // Записываем JSON строку в файл
            if (file_put_contents($file_path, $json_data)) {
                echo "JSON успешно записан в файл: " . $file_path;
            } else {
                echo "Ошибка записи JSON в файл.";
            }

        }

    }

    public static function getJsonIsArray(string $shop): bool|array
    {

        $newMassCheck = false;
        if (empty($shop)) {
            return $newMassCheck;
        }

        $file = $_SERVER['DOCUMENT_ROOT'] . '/kassa/' . $shop . '/data.json'; // Замените на путь к вашему файлу

        if (file_exists($file)) {
            $json_data = file_get_contents($file);

            if ($json_data === false) {
                die('Ошибка при чтении файла.');
            }

            $newMassCheck = json_decode($json_data, true); // Второй аргумент true преобразует в ассоциативный массив
        }

        return $newMassCheck;
    }

    public static function getCashierBgPage(string $shop)
    {

        $returnInfo = [];

        $statusCode = false;
        $crmShop = self::checkCrmShop($shop);
        if(!empty($crmShop)){
            $statusCode = self::checkIsSite($crmShop);
        }

        if(!empty($statusCode)){
            $objCashierMedia = new \CMaxiIsHL('CashierMedia');

            $resListFile = $objCashierMedia->getList(["UF_SHOP"=>[$statusCode],'UF_ACTIVE'=>true,"!UF_FILE"=>false]);
            if(!empty($resListFile)){
                foreach ($resListFile as $itemFile){
                    if($itemFile["UF_FILE"]){
                        $itemFile["UF_FILE_PATH"] = \CFile::GetPath($itemFile["UF_FILE"]);
                    }
                    if($itemFile["UF_FILE_BG"]){

                        foreach ($itemFile["UF_FILE_BG"] as $itemFileBg){
                            $itemFile["UF_FILE_BG_PATH"][] = \CFile::GetPath($itemFileBg);
                        }
                    }

                    $returnInfo = $itemFile;
                }
            }
        }

        return $returnInfo;

    }

    public static function checkCrmShop(string $shop)
    {

        $arr = [
          'stremyannaya'=>'-com',
          'varshavskaya'=>'-yug',
          'engelsa'=>'-sever',
          'utochkina'=>'-sever2',
          'shuvalova'=>'-sever3',
        ];

        return $arr[$shop];

    }


    public static function checkIsSite($crmShop)
    {
        $returnShopId = false;

        $objCrmShops = new \CMaxiIsHL('CrmShops');
        $resShop = $objCrmShops->getList(["UF_CODE"=>$crmShop]);
        if(!empty($resShop)){
            foreach ($resShop as $itemShop){
                if($itemShop["UF_CODE"] == $crmShop){
                    $returnShopId = $itemShop["ID"];
                }
            }
        }

        return $returnShopId;
    }

    public static function checkProp(string $propCode): array|bool
    {

        $unregister_user = HighloadBlockTable::getList(array('filter' => array("NAME" => 'CashierMedia')))->fetch();
        // $unregister_user['ID'], 'UF_STATUS'

        $result = false;
        if (empty($propCode) || empty($unregister_user['ID'])) {
            return false;
        }

        $rsType = \CUserTypeEntity::GetList(array(), array(
            'USER_FIELD_NAME' => $propCode,
            'ENTITY_ID' => 'HLBLOCK_' . $unregister_user['ID'],
            //'USER_FIELD_ID' => 'ID'
        ));

        while ($uf = $rsType->Fetch()) {
            if ($uf['FIELD_NAME'] == $propCode) {
                $uf_id = $uf['ID'];
                break;
            }
        }

        $rsType = \CUserFieldEnum::GetList(array(), array(
            'USER_FIELD_NAME' => $propCode,
            'USER_FIELD_ID' => $uf_id
        ));

        foreach ($rsType->arResult as $arType) {
            $result[$arType['ID']] = $arType;
        }

        return $result;
    }
}