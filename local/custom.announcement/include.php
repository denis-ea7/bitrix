<?php
/**
 * Файл подключения модуля
 */

class CustomAnnouncementHandler
{
    /**
     * Обработчик события OnEndBufferContent
     * Добавляет блок объявления перед тегом body
     */
    public static function onEndBufferContent(&$content)
    {
        global $USER;
        
        // Проверяем активность модуля
        $active = COption::GetOptionString('custom.announcement', 'ACTIVE', 'N');
        if ($active !== 'Y') {
            return;
        }
        
        // Получаем настройки
        $text = COption::GetOptionString('custom.announcement', 'TEXT', '');
        $groupsStr = COption::GetOptionString('custom.announcement', 'GROUPS', '');
        
        if (empty($text) || empty($groupsStr)) {
            return;
        }
        
        // Проверяем принадлежность пользователя к группам
        $groups = array_map('trim', explode(',', $groupsStr));
        $groups = array_filter($groups, function($val) {
            return !empty($val) && is_numeric($val);
        });
        
        if (empty($groups)) {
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
            return;
        }
        
        // Экранируем текст для безопасности
        $escapedText = htmlspecialcharsbx($text);
        
        // Генерируем HTML блока объявления
        $announcementHtml = '
<div id="custom-announcement-block">
    <div class="custom-announcement-content">
        ' . $escapedText . '
    </div>
    <button type="button" class="custom-announcement-close" onclick="this.parentElement.style.display=\'none\'" aria-label="Закрыть">×</button>
</div>
';
        
        // Добавляем стили
        $style = '<style>
#custom-announcement-block {
    position: relative;
    background: #fff3cd;
    border-bottom: 2px solid #ffc107;
    padding: 15px;
    text-align: center;
    z-index: 10000;
    width: 100%;
    box-sizing: border-box;
}
.custom-announcement-content {
    max-width: 1200px;
    margin: 0 auto;
}
#custom-announcement-block button.custom-announcement-close {
    position: absolute;
    top: 10px;
    right: 10px;
    background: transparent;
    border: none;
    font-size: 24px;
    line-height: 1;
    cursor: pointer;
    color: #333;
    padding: 5px 10px;
    width: auto;
    height: auto;
}
#custom-announcement-block button.custom-announcement-close:hover {
    color: #000;
}
</style>';
        
        // Вставляем стили в head
        if (stripos($content, '</head>') !== false) {
            $content = str_ireplace('</head>', $style . '</head>', $content);
        } else {
            $content = $style . $content;
        }
        
        // Вставляем блок объявления перед тегом body
        if (preg_match('/<body[^>]*>/i', $content, $matches)) {
            $bodyTag = $matches[0];
            $content = str_replace($bodyTag, $announcementHtml . $bodyTag, $content);
        } else {
            // Если не нашли body, добавляем в начало
            $content = $announcementHtml . $content;
        }
    }
}

