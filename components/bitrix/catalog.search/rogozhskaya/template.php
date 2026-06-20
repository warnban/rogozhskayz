<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @var CBitrixComponentTemplate $this */

use Bitrix\Main\Loader;

$this->setFrameMode(true);

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";

global $searchFilter;

$searchQuery = trim((string)($_REQUEST["q"] ?? ""));
$foundCount = null;
$hasSearchQuery = ($searchQuery !== "");

rogozhskayaRenderPageHead("Поиск", [
	["title" => "Главная", "link" => SITE_DIR],
	["title" => "Поиск"],
]);
?>
<form class="promo search-form" action="<?=htmlspecialcharsbx($APPLICATION->GetCurPage(false))?>" method="get" style="max-width:620px;margin-bottom:10px">
	<input
		class="input"
		type="search"
		name="q"
		id="searchPageInput"
		value="<?=htmlspecialcharsbx($searchQuery)?>"
		placeholder="Поиск по каталогу…"
		autocomplete="off"
		aria-label="Поиск по каталогу"
	>
	<button class="btn btn--gold" type="submit">Найти</button>
</form>
<?php

if (!$hasSearchQuery) {
	?>
	<p class="search-hint">Введите название товара, например «икона» или «псалтирь».</p>
	<?php
	return;
}

$elementOrder = [];
if ($arParams["USE_SEARCH_RESULT_ORDER"] === "N") {
	$elementOrder = [
		"ELEMENT_SORT_FIELD" => $arParams["ELEMENT_SORT_FIELD"],
		"ELEMENT_SORT_ORDER" => $arParams["ELEMENT_SORT_ORDER"],
		"ELEMENT_SORT_FIELD2" => $arParams["ELEMENT_SORT_FIELD2"],
		"ELEMENT_SORT_ORDER2" => $arParams["ELEMENT_SORT_ORDER2"],
	];
}

$arElements = null;

if (Loader::includeModule("search")) {
	$arElements = $APPLICATION->IncludeComponent(
		"bitrix:search.page",
		"rogozhskaya",
		[
			"RESTART" => $arParams["RESTART"],
			"NO_WORD_LOGIC" => $arParams["NO_WORD_LOGIC"],
			"USE_LANGUAGE_GUESS" => $arParams["USE_LANGUAGE_GUESS"],
			"CHECK_DATES" => $arParams["CHECK_DATES"],
			"arrFILTER" => [
				"iblock_" . $arParams["IBLOCK_TYPE"],
			],
			"arrFILTER_iblock_" . $arParams["IBLOCK_TYPE"] => [
				$arParams["IBLOCK_ID"],
			],
			"USE_TITLE_RANK" => $arParams["USE_TITLE_RANK"],
			"DEFAULT_SORT" => "rank",
			"FILTER_NAME" => "",
			"SHOW_WHERE" => "N",
			"arrWHERE" => [],
			"SHOW_WHEN" => "N",
			"PAGE_RESULT_COUNT" => ($arParams["PAGE_RESULT_COUNT"] ?? 500),
			"DISPLAY_TOP_PAGER" => "N",
			"DISPLAY_BOTTOM_PAGER" => "N",
			"PAGER_TITLE" => "",
			"PAGER_SHOW_ALWAYS" => "N",
			"PAGER_TEMPLATE" => "N",
		],
		$component,
		[
			"HIDE_ICONS" => "Y",
		]
	);

	if (is_array($arElements)) {
		if (!empty($arElements)) {
			$foundCount = count($arElements);
			$searchFilter = [
				"ID" => $arElements,
			];
			if ($arParams["USE_SEARCH_RESULT_ORDER"] === "Y") {
				$elementOrder = [
					"ELEMENT_SORT_FIELD" => "ID",
					"ELEMENT_SORT_ORDER" => $arElements,
				];
			}
		}
	}
} else {
	$searchFilter = [
		"*SEARCHABLE_CONTENT" => $searchQuery,
	];
}
?>
<p class="search-results-title">
	Результаты поиска: «<?=htmlspecialcharsbx($searchQuery)?>»
	<?php if ($foundCount !== null): ?>
		<small>· найдено <?=(int)$foundCount?></small>
	<?php endif; ?>
</p>
<?php

if (is_array($arElements) && empty($arElements)) {
	?>
	<div class="search-empty">
		<p><?=GetMessage("CT_BCSE_NOT_FOUND")?></p>
		<a href="<?=htmlspecialcharsbx(SITE_DIR)?>catalog/" class="btn btn--gold">Перейти в каталог</a>
	</div>
	<?php
	return;
}

if (!empty($searchFilter) && is_array($searchFilter)) {
	$componentParams = [
		"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
		"IBLOCK_ID" => $arParams["IBLOCK_ID"],
		"PAGE_ELEMENT_COUNT" => $arParams["PAGE_ELEMENT_COUNT"],
		"LINE_ELEMENT_COUNT" => $arParams["LINE_ELEMENT_COUNT"],
		"PROPERTY_CODE" => $arParams["PROPERTY_CODE"],
		"PROPERTY_CODE_MOBILE" => ($arParams["PROPERTY_CODE_MOBILE"] ?? []),
		"OFFERS_CART_PROPERTIES" => $arParams["OFFERS_CART_PROPERTIES"],
		"OFFERS_FIELD_CODE" => $arParams["OFFERS_FIELD_CODE"],
		"OFFERS_PROPERTY_CODE" => $arParams["OFFERS_PROPERTY_CODE"],
		"OFFERS_SORT_FIELD" => $arParams["OFFERS_SORT_FIELD"],
		"OFFERS_SORT_ORDER" => $arParams["OFFERS_SORT_ORDER"],
		"OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
		"OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],
		"OFFERS_LIMIT" => $arParams["OFFERS_LIMIT"],
		"SECTION_URL" => $arParams["SECTION_URL"],
		"DETAIL_URL" => $arParams["DETAIL_URL"],
		"BASKET_URL" => $arParams["BASKET_URL"],
		"ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
		"PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
		"PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
		"PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
		"SECTION_ID_VARIABLE" => $arParams["SECTION_ID_VARIABLE"],
		"CACHE_TYPE" => $arParams["CACHE_TYPE"],
		"CACHE_TIME" => $arParams["CACHE_TIME"],
		"DISPLAY_COMPARE" => $arParams["DISPLAY_COMPARE"],
		"PRICE_CODE" => $arParams["~PRICE_CODE"],
		"USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
		"SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],
		"PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
		"PRODUCT_PROPERTIES" => $arParams["PRODUCT_PROPERTIES"],
		"USE_PRODUCT_QUANTITY" => $arParams["USE_PRODUCT_QUANTITY"],
		"ADD_PROPERTIES_TO_BASKET" => ($arParams["ADD_PROPERTIES_TO_BASKET"] ?? ""),
		"PARTIAL_PRODUCT_PROPERTIES" => ($arParams["PARTIAL_PRODUCT_PROPERTIES"] ?? ""),
		"CONVERT_CURRENCY" => $arParams["CONVERT_CURRENCY"],
		"CURRENCY_ID" => $arParams["CURRENCY_ID"],
		"HIDE_NOT_AVAILABLE" => $arParams["HIDE_NOT_AVAILABLE"],
		"HIDE_NOT_AVAILABLE_OFFERS" => $arParams["HIDE_NOT_AVAILABLE_OFFERS"],
		"DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
		"DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
		"PAGER_TITLE" => $arParams["PAGER_TITLE"],
		"PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
		"PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
		"PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
		"PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
		"PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
		"FILTER_NAME" => "searchFilter",
		"SECTION_ID" => "",
		"SECTION_CODE" => "",
		"SECTION_USER_FIELDS" => [],
		"INCLUDE_SUBSECTIONS" => "Y",
		"SHOW_ALL_WO_SECTION" => "Y",
		"META_KEYWORDS" => "",
		"META_DESCRIPTION" => "",
		"BROWSER_TITLE" => "",
		"ADD_SECTIONS_CHAIN" => "N",
		"SET_TITLE" => "N",
		"SET_STATUS_404" => "N",
		"CACHE_FILTER" => "Y",
		"CACHE_GROUPS" => "Y",
		"PRODUCT_DISPLAY_MODE" => ($arParams["PRODUCT_DISPLAY_MODE"] ?? "Y"),
		"ADD_PICT_PROP" => ($arParams["ADD_PICT_PROP"] ?? ""),
		"OFFER_ADD_PICT_PROP" => ($arParams["OFFER_ADD_PICT_PROP"] ?? ""),
		"OFFER_TREE_PROPS" => ($arParams["OFFER_TREE_PROPS"] ?? []),
		"ADD_TO_BASKET_ACTION" => ($arParams["ADD_TO_BASKET_ACTION"] ?? "ADD"),
		"~MESS_BTN_ADD_TO_BASKET" => ($arParams["~MESS_BTN_ADD_TO_BASKET"] ?? "В корзину"),
		"GRID_CLASS" => "",
	] + $elementOrder;

	$APPLICATION->IncludeComponent(
		"bitrix:catalog.section",
		"rogozhskaya",
		$componentParams,
		$component,
		[
			"HIDE_ICONS" => "Y",
		]
	);
}
