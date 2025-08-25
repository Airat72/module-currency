<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

class CurrencyFilterComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        $request = \Bitrix\Main\Context::getCurrent()->getRequest();

        $this->arResult["FILTER"] = [
            "CODE" => $request->get("CODE"),
            "DATE_FROM" => $request->get("DATE_FROM"),
            "DATE_TO" => $request->get("DATE_TO"),
            "COURSE_FROM" => $request->get("COURSE_FROM"),
            "COURSE_TO" => $request->get("COURSE_TO"),
        ];

        $this->includeComponentTemplate();
    }
}