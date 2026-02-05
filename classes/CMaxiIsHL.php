<?php

CModule::IncludeModule("main");
CModule::IncludeModule("iblock");
CModule::IncludeModule('highloadblock');

use Bitrix\Highloadblock as HL;
use Bitrix\Main\Entity;

class CMaxiIsHL
{

    private $tableName = '';
    private $initHighloadBlock = array();

    public function __construct($table_name = '')
    {
        $this->tableName = $table_name;
        $this->initHighloadBlock();
    }

    public function __destruct()
    {
        // TODO: Implement __destruct() method.
        unset($this->initHighloadBlock);
        unset($this->tableName);
    }

    public function initHighloadBlock()
    {
        $unregister_user = HL\HighloadBlockTable::getList(array('filter' => array("NAME" => $this->tableName)))->fetch();
        $hl_data = HL\HighloadBlockTable::getById($unregister_user["ID"])->fetch();
        $hl_entity = HL\HighloadBlockTable::compileEntity($hl_data);
        $hl_data_class = $hl_data['NAME'] . 'Table';
        $this->initHighloadBlock = $hl_data_class;
    }

    // добавляет запись в highload  -
    public function add($massiv)
    {
        $id_section = false;
        $hl_data_class = $this->initHighloadBlock;

        $result = $hl_data_class::add($massiv);

        if (!$result->isSuccess()) {
            $id_section = $result->getErrorMessages(); //выведем ошибку
        } else {
            $id_section = $result->getId();//Id нового элемента
            //$res =  self::update($id_section,array("UF_XML_ID"=>$id_section));
        }

        return $id_section;
    }

    // обновление записи в highload
    public function update($id, $paramas)
    {
        $update = false;
        $hl_data_class = $this->initHighloadBlock;

        $result = $hl_data_class::update($id, $paramas);

        if (!$result->isSuccess()) { //произошла ошибка
            $update[] = $result->getErrorMessages(); //выведем ошибку
        } else {
            $update = true;
        }

        return $update;
    }

    // обновление записи в highload
    public function delete($id){
        $update = false;
        $hl_data_class = $this->initHighloadBlock;

        $result = $hl_data_class::delete($id);

        if(!$result->isSuccess()){ //произошла ошибка
            $update[] = $result->getErrorMessages(); //выведем ошибку
        }else{
            $update = true;
        }

        return $update;
    }


    // метод возвращает записи из таблицы услуги
    public function getList($filter = false, $select = false, $order = false, $limit = false, $runtime = false)
    {
        $hl_data_class = $this->initHighloadBlock;
        $arMass = false;
        $filter_service = array();
        if (!empty($filter) && is_array($filter)) {
            $filter_service["filter"] = $filter;
        }

        if (!empty($select) && is_array($select)) {
            $filter_service["select"] = $select;
        }

        if ($order && is_array($order)) {
            $filter_service["order"] = $order;
        } else {
            $filter_service["order"] = array('ID' => 'DESC');
        }

        if (!empty($limit)) {
            $filter_service["limit"] = $limit;
        }

        $res_service = $hl_data_class::getList($filter_service);

        if ($runtime) {
            $arMass = $res_service->getSelectedRowsCount();

        } else {
            while ($row_service = $res_service->fetch())
                $arMass[] = $row_service;
        }

        return $arMass;
    }

    public function getListV2($filter=false,$select=false,$order=false,$limit=false,$runtime = false,$getObject = false,$group = false,$offset = false,$count_total = false){
        $hl_data_class = $this->initHighloadBlock;

        $arMass = false;
        $filter_service = array();
        if(!empty($filter) && is_array($filter)){
            $filter_service["filter"] = $filter;
        }

        if(!empty($select) && is_array($select)){
            $filter_service["select"]  = $select;
        }

        if($order && is_array($order)){
            $filter_service["order"]  = $order;
        }else{
            $filter_service["order"]  = array('ID' =>'DESC');
        }

        if(!empty($group)){
            $filter_service["group"]  = $group;
        }

        if(!empty($count_total)){
            $filter_service["count_total"] = $count_total;
        }

        if(!empty($offset)){
            $filter_service["offset"] = $offset;
        }

        if(!empty($limit)){
            $filter_service["limit"] = $limit;
        }

        if($getObject){
            $arMass = $hl_data_class::getList($filter_service);

        }else{
            $res_service = $hl_data_class::getList($filter_service);

            if($runtime){
                $arMass =  $res_service->getSelectedRowsCount();
            }else{
                while ($row_service = $res_service->fetch())
                    $arMass[] = $row_service;
            }
        }

        return $arMass;
    }

}