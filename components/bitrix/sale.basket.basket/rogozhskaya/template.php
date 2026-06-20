<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

use Bitrix\Main;
use Bitrix\Main\Localization\Loc;

/** @var array $arParams */
/** @var array $arResult */
/** @var string $templateFolder */
/** @var CMain $APPLICATION */
/** @var CBitrixBasketComponent $component */

Main\UI\Extension::load(["ui.fonts.ruble", "ui.fonts.opensans"]);

$arParams["USE_DYNAMIC_SCROLL"] = "N";
$arParams["SHOW_FILTER"] = "N";
$arParams["PRICE_DISPLAY_MODE"] = "N";

if (!isset($arParams["TOTAL_BLOCK_DISPLAY"]) || !is_array($arParams["TOTAL_BLOCK_DISPLAY"])) {
	$arParams["TOTAL_BLOCK_DISPLAY"] = ["bottom"];
}

if (empty($arParams["PRODUCT_BLOCKS_ORDER"])) {
	$arParams["PRODUCT_BLOCKS_ORDER"] = ["props", "sku"];
} elseif (is_string($arParams["PRODUCT_BLOCKS_ORDER"])) {
	$arParams["PRODUCT_BLOCKS_ORDER"] = explode(",", $arParams["PRODUCT_BLOCKS_ORDER"]);
}

$arParams["USE_PRICE_ANIMATION"] = "N";
$arParams["EMPTY_BASKET_HINT_PATH"] = $arParams["EMPTY_BASKET_HINT_PATH"] ?? SITE_DIR . "catalog/";
$arParams["USE_GIFTS"] = "N";

\CJSCore::Init(["fx", "popup", "ajax"]);

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/catalog_helpers.php";

$dir = SITE_DIR;
$itemCount = 0;
if (!empty($arResult["BASKET_ITEM_RENDER_DATA"])) {
	foreach ($arResult["BASKET_ITEM_RENDER_DATA"] as $row) {
		$itemCount += (float)$row["QUANTITY"];
	}
}
$countLabel = $itemCount > 0 ? " · " . rogozhskayaPluralProducts((int)$itemCount) : "";

if (empty($arResult["ERROR_MESSAGE"])) {
	Main\UI\Extension::load(["ui.mustache"]);

	$this->addExternalJs($templateFolder . "/js/action-pool.js");
	$this->addExternalJs($templateFolder . "/js/filter.js");
	$this->addExternalJs($templateFolder . "/js/component.js");

	$jsTemplates = new Main\IO\Directory(Main\Application::getDocumentRoot() . $templateFolder . "/js-templates");
	foreach ($jsTemplates->getChildren() as $jsTemplate) {
		include $jsTemplate->getPath();
	}
	if ($arResult["BASKET_ITEM_MAX_COUNT_EXCEEDED"]) {
		?>
		<div id="basket-item-message">
			<?=Loc::getMessage("SBB_BASKET_ITEM_MAX_COUNT_EXCEEDED", ["#PATH#" => $arParams["PATH_TO_BASKET"]])?>
		</div>
		<?php
	}
	?>
	<?php
	require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";
	$cartBannerTitle = "Корзина";
	if ($countLabel !== "") {
		$cartBannerTitle = 'Корзина<small id="basket-page-count">' . htmlspecialcharsbx($countLabel) . "</small>";
	}
	rogozhskayaRenderCatBanner($cartBannerTitle, true);
	rogozhskayaRenderBreadcrumbs([
		["title" => "Главная", "link" => $dir],
		["title" => "Корзина"],
	]);
	?>

	<div id="basket-root" class="bx-basket bx-step-opacity" style="opacity:0;">
		<div class="cart">
			<div class="cart__main">
				<div class="alert alert-warning alert-dismissable" id="basket-warning" style="display:none;">
					<span class="close" data-entity="basket-items-warning-notification-close">&times;</span>
					<div data-entity="basket-general-warnings"></div>
					<div data-entity="basket-item-warnings"><?=Loc::getMessage("SBB_BASKET_ITEM_WARNING")?></div>
				</div>

				<div class="cart__items basket-items-list-wrapper" id="basket-items-list-wrapper">
					<div class="basket-items-list-overlay" id="basket-items-list-overlay" style="display:none;"></div>
					<div class="basket-items-list" id="basket-item-list">
						<div class="basket-search-not-found" id="basket-item-list-empty-result" style="display:none;">
							<div class="basket-search-not-found-text"><?=Loc::getMessage("SBB_FILTER_EMPTY_RESULT")?></div>
						</div>
						<div id="basket-item-table"></div>
					</div>
				</div>

				<a href="<?=$dir?>catalog/" class="btn btn--outline" style="margin-top:6px">← Продолжить покупки</a>
			</div>

			<aside class="cart__aside">
				<div data-entity="basket-total-block"></div>
			</aside>
		</div>
	</div>

	<?php
	if (!empty($arResult["CURRENCIES"]) && Main\Loader::includeModule("currency")) {
		CJSCore::Init("currency");
		?>
		<script>BX.Currency.setCurrencies(<?=CUtil::PhpToJSObject($arResult["CURRENCIES"], false, true, true)?>);</script>
		<?php
	}

	$signer = new Main\Security\Sign\Signer();
	$signedTemplate = $signer->sign($templateName, "sale.basket.basket");
	$signedParams = $signer->sign(base64_encode(serialize($arParams)), "sale.basket.basket");
	$messages = Loc::loadLanguageFile(__FILE__);
	?>
	<script>
		BX.message(<?=CUtil::PhpToJSObject($messages)?>);
		BX.Sale.BasketComponent.init({
			result: <?=CUtil::PhpToJSObject($arResult, false, false, true)?>,
			params: <?=CUtil::PhpToJSObject($arParams)?>,
			template: '<?=CUtil::JSEscape($signedTemplate)?>',
			signedParamsString: '<?=CUtil::JSEscape($signedParams)?>',
			siteId: '<?=CUtil::JSEscape($component->getSiteId())?>',
			siteTemplateId: '<?=CUtil::JSEscape($component->getSiteTemplateId())?>',
			templateFolder: '<?=CUtil::JSEscape($templateFolder)?>'
		});
	</script>
	<?php
} elseif (!empty($arResult["EMPTY_BASKET"])) {
	include Main\Application::getDocumentRoot() . $templateFolder . "/empty.php";
} else {
	ShowError($arResult["ERROR_MESSAGE"]);
}
