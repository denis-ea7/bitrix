<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * Шаблон компонента объявления
 */
?>
<div id="custom-announcement-block">
    <div class="custom-announcement-content">
        <?= $arResult['TEXT'] ?>
    </div>
    <button type="button" class="custom-announcement-close" onclick="this.parentElement.style.display='none'" aria-label="Закрыть">×</button>
</div>

