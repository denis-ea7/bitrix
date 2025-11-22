<?php
/**
 * Модуль "Объявление для групп пользователей"
 */

use Bitrix\Main\Config\Option;

return [
    'values' => [
        'custom.announcement' => [
            'ACTIVE' => 'N',  // Активность модуля
            'TEXT' => '',     // Текст объявления
            'GROUPS' => '',   // ID групп пользователей через запятую
        ],
    ],
];

