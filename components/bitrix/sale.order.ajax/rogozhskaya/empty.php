<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

use Bitrix\Main\Localization\Loc;

/** @var array $arParams */

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";

$dir = SITE_DIR;
rogozhskayaRenderPageHead("Оформление заказа", [
	["title" => "Главная", "link" => $dir],
	["title" => "Оформление заказа"],
]);
?>
<p class="catalog-intro"><?=Loc::getMessage("EMPTY_BASKET_TITLE")?></p>
<?php if (!empty($arParams["EMPTY_BASKET_HINT_PATH"])): ?>
	<p class="catalog-intro">
		<?=Loc::getMessage("EMPTY_BASKET_HINT", [
			"#A1#" => '<a href="' . htmlspecialcharsbx($arParams["EMPTY_BASKET_HINT_PATH"]) . '">',
			"#A2#" => "</a>",
		])?>
	</p>
<?php endif; ?>
<a href="<?=$dir?>catalog/" class="btn btn--gold">Перейти в каталог</a>
