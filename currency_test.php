<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Тест модуля курсов валют");
?>

<h2>Фильтр курсов валют</h2>
<?php
$APPLICATION->IncludeComponent("miel:currency.filter", "", []);
?>

<h2>Список курсов валют</h2>
<?php
$APPLICATION->IncludeComponent("miel:currency.list", "", []);
?>

<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>