<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<form method="get">
    Код валюты: <input type="text" name="CODE" value="<?= htmlspecialcharsbx($arResult["FILTER"]["CODE"]) ?>"><br><br>

    Дата от: <input type="date" name="DATE_FROM" value="<?= htmlspecialcharsbx($arResult["FILTER"]["DATE_FROM"]) ?>">
    до: <input type="date" name="DATE_TO" value="<?= htmlspecialcharsbx($arResult["FILTER"]["DATE_TO"]) ?>"><br><br>

    Курс от: <input type="text" name="COURSE_FROM" value="<?= htmlspecialcharsbx($arResult["FILTER"]["COURSE_FROM"]) ?>">
    до: <input type="text" name="COURSE_TO" value="<?= htmlspecialcharsbx($arResult["FILTER"]["COURSE_TO"]) ?>"><br><br>

    <input type="submit" value="Фильтровать">
</form>