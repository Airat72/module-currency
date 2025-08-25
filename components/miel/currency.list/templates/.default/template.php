<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Код валюты</th>
        <th>Дата</th>
        <th>Курс</th>
    </tr>
    <?php foreach ($arResult["ROWS"] as $item): ?>
        <tr>
            <td><?= $item["ID"] ?></td>
            <td><?= htmlspecialcharsbx($item["CODE"]) ?></td>
            <td><?= $item["DATE"]->toString() ?></td>
            <td><?= $item["COURSE"] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php
$APPLICATION->IncludeComponent(
    "bitrix:main.pagenavigation",
    "",
    [
        "NAV_OBJECT" => $arResult["NAV"],
        "SEF_MODE" => "N"
    ],
    false
);
?>