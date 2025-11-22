<?php
/**
 * Установка модуля "custom.announcement"
 */

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Config\Option;

Loc::loadMessages(__FILE__);

class custom_announcement extends CModule
{
    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';

        $this->MODULE_ID = 'custom.announcement';
        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = Loc::getMessage('CUSTOM_ANNOUNCEMENT_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('CUSTOM_ANNOUNCEMENT_MODULE_DESCRIPTION');
        $this->PARTNER_NAME = Loc::getMessage('CUSTOM_ANNOUNCEMENT_PARTNER_NAME');
        $this->PARTNER_URI = Loc::getMessage('CUSTOM_ANNOUNCEMENT_PARTNER_URI');
    }

    public function DoInstall()
    {
        ModuleManager::registerModule($this->MODULE_ID);
        $this->InstallFiles();
        $this->InstallDB();
        $this->InstallEvents();
    }

    public function DoUninstall()
    {
        $this->UnInstallEvents();
        $this->UnInstallDB();
        $this->UnInstallFiles();
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }

    public function InstallDB()
    {
        // Устанавливаем значения по умолчанию
        Option::set($this->MODULE_ID, 'ACTIVE', 'N');
        Option::set($this->MODULE_ID, 'TEXT', '');
        Option::set($this->MODULE_ID, 'GROUPS', '');
        
        return true;
    }

    public function UnInstallDB()
    {
        // Удаляем настройки модуля
        Option::delete($this->MODULE_ID);
        
        return true;
    }

    public function InstallFiles()
    {
        // Копируем компонент
        CopyDirFiles(
            __DIR__ . '/../components',
            $_SERVER['DOCUMENT_ROOT'] . '/local/components',
            true,
            true
        );
        return true;
    }

    public function UnInstallFiles()
    {
        // Удаляем компонент
        DeleteDirFilesEx('/local/components/custom/announcement');
        return true;
    }

    public function InstallEvents()
    {
        // Регистрируем обработчик события OnEndBufferContent
        RegisterModuleDependences(
            'main',
            'OnEndBufferContent',
            $this->MODULE_ID,
            'CustomAnnouncementHandler',
            'onEndBufferContent',
            __DIR__ . '/../include.php'
        );
        
        return true;
    }

    public function UnInstallEvents()
    {
        // Удаляем обработчик события
        UnRegisterModuleDependences(
            'main',
            'OnEndBufferContent',
            $this->MODULE_ID,
            'CustomAnnouncementHandler',
            'onEndBufferContent'
        );
        
        return true;
    }
}
