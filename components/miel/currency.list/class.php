<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Main\Type\DateTime;
use Miel\CurrencyTable;

require_once($_SERVER["DOCUMENT_ROOT"]."/local/lib/CurrencyTable.php");

class CurrencyListComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        $request = \Bitrix\Main\Context::getCurrent()->getRequest();

        
        $filter = [];

        if ($code = $request->get("CODE")) {
            $filter["CODE"] = $code;
        }


        if ($dateFrom = $request->get("DATE_FROM")) {
    try {
        
        $filter[">=DATE"] = new DateTime($dateFrom . " 00:00:00", "Y-m-d H:i:s");
    } catch (\Exception $e) {}
}

if ($dateTo = $request->get("DATE_TO")) {
    try {
        
        $filter["<=DATE"] = new DateTime($dateTo . " 23:59:59", "Y-m-d H:i:s");
    } catch (\Exception $e) {}
}


        if ($courseTo = $request->get("COURSE_TO")) {
            $filter["<=COURSE"] = floatval($courseTo);
        }

        
        $nav = new PageNavigation("currency_nav");
        $nav->allowAllRecords(false)
            ->setPageSize(10)
            ->initFromUri();

        
        $result = CurrencyTable::getList([
            'select' => ['ID', 'CODE', 'DATE', 'COURSE'],
            'filter' => $filter,
            'order'  => ['DATE' => 'DESC'],
            'limit'  => $nav->getLimit(),
            'offset' => $nav->getOffset(),
        ]);

        $rows = [];
        while ($row = $result->fetch()) {
            $rows[] = $row;
        }

        
        $total = CurrencyTable::getList([
            'select' => ['ID'],
            'filter' => $filter
        ])->getSelectedRowsCount();

        $nav->setRecordCount($total);

        $this->arResult = [
            'ROWS'   => $rows,
            'NAV'    => $nav,
            'FILTER' => $filter,
        ];

        $this->includeComponentTemplate();
    }
}