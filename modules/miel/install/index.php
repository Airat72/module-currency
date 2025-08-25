<?php
use Bitrix\Main\Localization\Loc;

class miel extends \CModule
{
    public $MODULE_ID = "miel";
    public $MODULE_GROUP_RIGHTS = "Y";

    private $errors = [];

    public function __construct()
    {
        $arModuleVersion = [];
        include(__DIR__.'/version.php');

        $this->MODULE_VERSION = $arModuleVersion["VERSION"];
        $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];

        $this->MODULE_NAME = 'Мой модуль';
        $this->MODULE_DESCRIPTION = 'Описание моего модуля';
    }


    public function InstallDB($install_wizard = true)
{
    global $DB;

    \Bitrix\Main\ModuleManager::registerModule($this->MODULE_ID);

    $tableName = 'b_miel_currency';
    if(!$DB->Query("SHOW TABLES LIKE '".$tableName."'", true)->Fetch())
    {
        $DB->Query("
            CREATE TABLE ".$tableName." (
                ID INT(11) NOT NULL AUTO_INCREMENT,
                CODE VARCHAR(10) NOT NULL,
                DATE DATETIME NOT NULL,
                COURSE FLOAT NOT NULL,
                PRIMARY KEY(ID)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8
        ", true);

        
        $DB->Query("
            INSERT INTO ".$tableName." (CODE, DATE, COURSE) VALUES
            ('USD', '2025-08-05 00:00:00', 95),
            ('USD', '2025-08-10 00:00:00', 97),
            ('EUR', '2025-08-12 00:00:00', 110)
        ");
    }

    return true;
}

    public function UnInstallDB($arParams = array())
    {
        global $DB;

        
        $tableName = 'b_miel_currency';
        $DB->Query("DROP TABLE IF EXISTS ".$tableName, true);

        \Bitrix\Main\ModuleManager::unRegisterModule($this->MODULE_ID);

        return true;
    }

    public function InstallFiles()
    {
        CopyDirFiles(
            __DIR__."/components",
            $_SERVER["DOCUMENT_ROOT"]."/bitrix/components",
            true, true
        );
        return true;
    }

    public function UnInstallFiles()
    {
        DeleteDirFilesEx("/bitrix/components/miel/currency.list");
        DeleteDirFilesEx("/bitrix/components/miel/currency.filter");
        return true;
    }

    public function DoInstall()
    {
        $this->InstallFiles();
        $this->InstallDB(false);
    }

    public function DoUninstall()
    {
        $this->UnInstallDB();
        $this->UnInstallFiles();
    }
}