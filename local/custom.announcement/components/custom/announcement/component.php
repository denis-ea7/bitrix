<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Config\Option;

/**
 * Компонент "Объявление для групп пользователей"
 */
class CustomAnnouncementComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        global $USER;
        
        // Проверяем активность модуля
        $active = COption::GetOptionString('custom.announcement', 'ACTIVE', 'N');
        if ($active !== 'Y') {
            $this->abortResultCache();
            return;
        }
        
        // Получаем настройки
        $text = COption::GetOptionString('custom.announcement', 'TEXT', '');
        $groupsStr = COption::GetOptionString('custom.announcement', 'GROUPS', '');
        
        if (empty($text) || empty($groupsStr)) {
            $this->abortResultCache();
            return;
        }
        
        // Проверяем принадлежность пользователя к группам
        $groups = array_map('trim', explode(',', $groupsStr));
        $groups = array_filter($groups, function($val) {
            return !empty($val) && is_numeric($val);
        });
        
        if (empty($groups)) {
            $this->abortResultCache();
            return;
        }
        
        // Получаем группы текущего пользователя
        $userGroups = [];
        if (is_object($USER) && $USER->IsAuthorized()) {
            $userGroups = $USER->GetUserGroupArray();
        } else {
            // Для неавторизованных пользователей добавляем группу "Все пользователи" (ID=2)
            $userGroups = [2];
        }
        
        $hasAccess = false;
        foreach ($groups as $group) {
            if (in_array((int)$group, $userGroups, true)) {
                $hasAccess = true;
                break;
            }
        }
        
        if (!$hasAccess) {
            $this->abortResultCache();
            return;
        }
        
        // Передаем данные в шаблон
        $this->arResult['TEXT'] = htmlspecialcharsbx($text);
        
        // Подключаем шаблон
        $this->IncludeComponentTemplate();
    }
}

