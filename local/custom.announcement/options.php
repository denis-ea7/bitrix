<?php
/**
 * Страница настроек модуля
 */

require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_before.php');

$MODULE_ID = 'custom.announcement';

$aTabs = [
    ['DIV' => 'edit1', 'TAB' => 'Настройки', 'TITLE' => 'Настройки модуля'],
];

$tabControl = new CAdminTabControl('tabControl', $aTabs);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && check_bitrix_sessid()) {
    if (isset($_POST['save'])) {
        // Сохраняем настройки через COption (работает без подключения модуля)
        $active = isset($_POST['ACTIVE']) && $_POST['ACTIVE'] === 'Y' ? 'Y' : 'N';
        $text = isset($_POST['TEXT']) ? $_POST['TEXT'] : '';
        
        // Обработка групп пользователей
        $groups = [];
        if (isset($_POST['GROUPS']) && is_array($_POST['GROUPS'])) {
            $groups = array_filter($_POST['GROUPS'], function($val) {
                return !empty($val) && is_numeric($val);
            });
        }
        $groupsStr = implode(',', $groups);
        
        // Сохраняем настройки в базе
        COption::SetOptionString($MODULE_ID, 'ACTIVE', $active);
        COption::SetOptionString($MODULE_ID, 'TEXT', $text);
        COption::SetOptionString($MODULE_ID, 'GROUPS', $groupsStr);
        
        LocalRedirect($APPLICATION->GetCurPage() . '?mid=' . urlencode($MODULE_ID) . '&lang=' . LANGUAGE_ID . '&' . $tabControl->ActiveTabParam());
    }
}

require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php');

// Получаем текущие настройки
$ACTIVE = COption::GetOptionString($MODULE_ID, 'ACTIVE', 'N');
$TEXT = COption::GetOptionString($MODULE_ID, 'TEXT', '');
$GROUPS_STR = COption::GetOptionString($MODULE_ID, 'GROUPS', '');
$SELECTED_GROUPS = !empty($GROUPS_STR) ? explode(',', $GROUPS_STR) : [];

// Получаем список всех групп пользователей
$rsGroups = CGroup::GetList('sort', 'asc', ['ACTIVE' => 'Y']);
$arGroups = [];
while ($arGroup = $rsGroups->Fetch()) {
    $arGroups[] = $arGroup;
}

$tabControl->Begin();
?>

<form method="POST" action="<?= $APPLICATION->GetCurPage() ?>?mid=<?= urlencode($MODULE_ID) ?>&lang=<?= LANGUAGE_ID ?>">
    <?= bitrix_sessid_post() ?>
    <?php $tabControl->BeginNextTab(); ?>
    
    <tr>
        <td width="40%">Активность:</td>
        <td>
            <input type="checkbox" name="ACTIVE" value="Y" <?= $ACTIVE === 'Y' ? 'checked' : '' ?>>
            <label for="ACTIVE">Модуль активен</label>
        </td>
    </tr>
    
    <tr>
        <td width="40%">Текст объявления:</td>
        <td>
            <textarea name="TEXT" rows="5" cols="60" style="width: 500px;"><?= htmlspecialcharsbx($TEXT) ?></textarea>
        </td>
    </tr>
    
    <tr>
        <td width="40%">Для каких групп пользователей показывать:</td>
        <td>
            <select name="GROUPS[]" multiple size="10" style="width: 300px;">
                <?php foreach ($arGroups as $group): ?>
                    <option value="<?= $group['ID'] ?>" <?= in_array($group['ID'], $SELECTED_GROUPS) ? 'selected' : '' ?>>
                        [<?= $group['ID'] ?>] <?= htmlspecialcharsbx($group['NAME']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br><small>Выберите группы, для которых будет показываться объявление. Для множественного выбора удерживайте Ctrl (Cmd на Mac)</small>
        </td>
    </tr>
    
    <?php $tabControl->Buttons(); ?>
    <input type="submit" name="save" value="Сохранить" class="adm-btn-save">
    <?php $tabControl->End(); ?>
</form>

<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php');
?>

