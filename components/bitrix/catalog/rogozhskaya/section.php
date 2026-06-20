<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @var CBitrixComponent $component */

$this->setFrameMode(false);

if (isset($arParams["USE_COMMON_SETTINGS_BASKET_POPUP"]) && $arParams["USE_COMMON_SETTINGS_BASKET_POPUP"] === "Y") {
	$basketAction = $arParams["COMMON_ADD_TO_BASKET_ACTION"] ?? "";
} else {
	$basketAction = $arParams["SECTION_ADD_TO_BASKET_ACTION"] ?? "";
}

$arCurSection = null;
$sectionFilter = ["IBLOCK_ID" => $arParams["IBLOCK_ID"]];
if (!empty($arResult["VARIABLES"]["SECTION_ID"])) {
	$sectionFilter["ID"] = $arResult["VARIABLES"]["SECTION_ID"];
} elseif (!empty($arResult["VARIABLES"]["SECTION_CODE"])) {
	$sectionFilter["=CODE"] = $arResult["VARIABLES"]["SECTION_CODE"];
}

if (count($sectionFilter) > 1) {
	$rsSection = CIBlockSection::GetList(
		["SORT" => "ASC"],
		$sectionFilter,
		false,
		["ID", "NAME", "CODE", "SECTION_PAGE_URL", "IBLOCK_SECTION_ID"]
	);
	if ($section = $rsSection->GetNext()) {
		$arCurSection = $section;
	}
}

$currentSectionId = (int)($arCurSection["ID"] ?? 0);
$hasSubsections = false;

if ($currentSectionId > 0) {
	$rsChildren = CIBlockSection::GetList(
		["SORT" => "ASC"],
		[
			"IBLOCK_ID" => $arParams["IBLOCK_ID"],
			"SECTION_ID" => $currentSectionId,
			"ACTIVE" => "Y",
			"GLOBAL_ACTIVE" => "Y",
		],
		false,
		["ID"],
		["nTopCount" => 1]
	);
	$hasSubsections = (bool)$rsChildren->GetNext();
}

$toolbarSectionId = $currentSectionId ?: (int)($arResult["VARIABLES"]["SECTION_ID"] ?? 0);
$toolbarParentUrl = (string)($arCurSection["SECTION_PAGE_URL"] ?? "");
$activeSectionCode = (string)($arCurSection["CODE"] ?? "");

if (!empty($arCurSection["IBLOCK_SECTION_ID"])) {
	$toolbarSectionId = (int)$arCurSection["IBLOCK_SECTION_ID"];
	$rsParent = CIBlockSection::GetList(
		[],
		["IBLOCK_ID" => $arParams["IBLOCK_ID"], "ID" => $toolbarSectionId],
		false,
		["ID", "SECTION_PAGE_URL"]
	);
	if ($parentSection = $rsParent->GetNext()) {
		$toolbarParentUrl = (string)$parentSection["SECTION_PAGE_URL"];
	}
}

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/catalog_helpers.php";
?>
<section class="cat-banner">
	<h1 class="cat-banner__title"><?=htmlspecialcharsbx($arCurSection["NAME"] ?? $APPLICATION->GetTitle())?></h1>
</section>
<?php
rogozhskayaRenderCatalogBreadcrumbs(
	(int)$arParams["IBLOCK_ID"],
	$currentSectionId > 0 ? $currentSectionId : null
);
?>

<?php
if ($hasSubsections) {
	$subsectionCardsParams = [
		"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
		"IBLOCK_ID" => $arParams["IBLOCK_ID"],
		"SECTION_ID" => $currentSectionId,
		"CACHE_TYPE" => $arParams["CACHE_TYPE"],
		"CACHE_TIME" => $arParams["CACHE_TIME"],
		"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
		"COUNT_ELEMENTS" => $arParams["SECTION_COUNT_ELEMENTS"] ?? "Y",
		"TOP_DEPTH" => "1",
		"SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
		"VIEW_MODE" => $arParams["SECTIONS_VIEW_MODE"] ?? "TEXT",
		"SHOW_PARENT_NAME" => "N",
		"HIDE_SECTION_NAME" => "N",
		"ADD_SECTIONS_CHAIN" => "N",
	];

	if ($subsectionCardsParams["COUNT_ELEMENTS"] === "Y") {
		$subsectionCardsParams["COUNT_ELEMENTS_FILTER"] = "CNT_ACTIVE";
		if (($arParams["HIDE_NOT_AVAILABLE"] ?? "N") === "Y") {
			$subsectionCardsParams["COUNT_ELEMENTS_FILTER"] = "CNT_AVAILABLE";
		}
	}

	$APPLICATION->IncludeComponent(
		"bitrix:catalog.section.list",
		"rogozhskaya",
		$subsectionCardsParams,
		$component,
		["HIDE_ICONS" => "Y"]
	);
	unset($subsectionCardsParams);

	return;
}

$subSectionParams = [
	"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
	"IBLOCK_ID" => $arParams["IBLOCK_ID"],
	"SECTION_ID" => $toolbarSectionId,
	"CURRENT_SECTION_CODE" => $activeSectionCode,
	"PARENT_SECTION_URL" => $toolbarParentUrl,
	"IS_PARENT_SECTION" => empty($arCurSection["IBLOCK_SECTION_ID"]) ? "Y" : "N",
	"CACHE_TYPE" => $arParams["CACHE_TYPE"],
	"CACHE_TIME" => $arParams["CACHE_TIME"],
	"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
	"COUNT_ELEMENTS" => "N",
	"TOP_DEPTH" => "1",
	"SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
	"VIEW_MODE" => "TEXT",
	"SHOW_PARENT_NAME" => "N",
	"HIDE_SECTION_NAME" => "N",
	"ADD_SECTIONS_CHAIN" => "N",
];

ob_start();
$APPLICATION->IncludeComponent(
	"bitrix:catalog.section.list",
	"rogozhskaya_toolbar",
	$subSectionParams,
	$component,
	["HIDE_ICONS" => "Y"]
);
$toolbarHtml = trim(ob_get_clean());
unset($subSectionParams);

if ($toolbarHtml !== "") {
	echo $toolbarHtml;
}

$APPLICATION->IncludeComponent(
	"bitrix:catalog.section",
	"rogozhskaya",
	[
		"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
		"IBLOCK_ID" => $arParams["IBLOCK_ID"],
		"ELEMENT_SORT_FIELD" => $arParams["ELEMENT_SORT_FIELD"],
		"ELEMENT_SORT_ORDER" => $arParams["ELEMENT_SORT_ORDER"],
		"ELEMENT_SORT_FIELD2" => $arParams["ELEMENT_SORT_FIELD2"],
		"ELEMENT_SORT_ORDER2" => $arParams["ELEMENT_SORT_ORDER2"],
		"PROPERTY_CODE" => ($arParams["LIST_PROPERTY_CODE"] ?? []),
		"PROPERTY_CODE_MOBILE" => $arParams["LIST_PROPERTY_CODE_MOBILE"],
		"META_KEYWORDS" => $arParams["LIST_META_KEYWORDS"],
		"META_DESCRIPTION" => $arParams["LIST_META_DESCRIPTION"],
		"BROWSER_TITLE" => $arParams["LIST_BROWSER_TITLE"],
		"SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
		"INCLUDE_SUBSECTIONS" => "N",
		"BASKET_URL" => $arParams["BASKET_URL"],
		"ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
		"PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
		"SECTION_ID_VARIABLE" => $arParams["SECTION_ID_VARIABLE"],
		"PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
		"PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
		"FILTER_NAME" => $arParams["FILTER_NAME"],
		"CACHE_TYPE" => $arParams["CACHE_TYPE"],
		"CACHE_TIME" => $arParams["CACHE_TIME"],
		"CACHE_FILTER" => $arParams["CACHE_FILTER"],
		"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
		"SET_TITLE" => $arParams["SET_TITLE"],
		"MESSAGE_404" => $arParams["~MESSAGE_404"],
		"SET_STATUS_404" => $arParams["SET_STATUS_404"],
		"SHOW_404" => $arParams["SHOW_404"],
		"FILE_404" => $arParams["FILE_404"],
		"DISPLAY_COMPARE" => $arParams["USE_COMPARE"],
		"PAGE_ELEMENT_COUNT" => $arParams["PAGE_ELEMENT_COUNT"],
		"LINE_ELEMENT_COUNT" => $arParams["LINE_ELEMENT_COUNT"],
		"PRICE_CODE" => $arParams["~PRICE_CODE"],
		"USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
		"SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],
		"PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
		"USE_PRODUCT_QUANTITY" => $arParams["USE_PRODUCT_QUANTITY"],
		"ADD_PROPERTIES_TO_BASKET" => ($arParams["ADD_PROPERTIES_TO_BASKET"] ?? ""),
		"PARTIAL_PRODUCT_PROPERTIES" => ($arParams["PARTIAL_PRODUCT_PROPERTIES"] ?? ""),
		"PRODUCT_PROPERTIES" => ($arParams["PRODUCT_PROPERTIES"] ?? []),
		"DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
		"DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
		"PAGER_TITLE" => $arParams["PAGER_TITLE"],
		"PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
		"PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
		"PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
		"PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
		"PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
		"PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
		"PAGER_BASE_LINK" => $arParams["PAGER_BASE_LINK"],
		"PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
		"OFFERS_CART_PROPERTIES" => ($arParams["OFFERS_CART_PROPERTIES"] ?? []),
		"OFFERS_FIELD_CODE" => $arParams["LIST_OFFERS_FIELD_CODE"],
		"OFFERS_PROPERTY_CODE" => ($arParams["LIST_OFFERS_PROPERTY_CODE"] ?? []),
		"OFFERS_SORT_FIELD" => $arParams["OFFERS_SORT_FIELD"],
		"OFFERS_SORT_ORDER" => $arParams["OFFERS_SORT_ORDER"],
		"OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
		"OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],
		"OFFERS_LIMIT" => ($arParams["LIST_OFFERS_LIMIT"] ?? 0),
		"SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
		"SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
		"SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
		"DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["element"],
		"USE_MAIN_ELEMENT_SECTION" => $arParams["USE_MAIN_ELEMENT_SECTION"],
		"CONVERT_CURRENCY" => $arParams["CONVERT_CURRENCY"],
		"CURRENCY_ID" => $arParams["CURRENCY_ID"],
		"HIDE_NOT_AVAILABLE" => $arParams["HIDE_NOT_AVAILABLE"],
		"HIDE_NOT_AVAILABLE_OFFERS" => $arParams["HIDE_NOT_AVAILABLE_OFFERS"],
		"LABEL_PROP" => $arParams["LABEL_PROP"],
		"LABEL_PROP_MOBILE" => $arParams["LABEL_PROP_MOBILE"],
		"LABEL_PROP_POSITION" => $arParams["LABEL_PROP_POSITION"],
		"ADD_PICT_PROP" => ($arParams["ADD_PICT_PROP"] ?? ""),
		"PRODUCT_DISPLAY_MODE" => $arParams["PRODUCT_DISPLAY_MODE"],
		"OFFER_ADD_PICT_PROP" => $arParams["OFFER_ADD_PICT_PROP"],
		"OFFER_TREE_PROPS" => ($arParams["OFFER_TREE_PROPS"] ?? []),
		"PRODUCT_SUBSCRIPTION" => $arParams["PRODUCT_SUBSCRIPTION"],
		"SHOW_DISCOUNT_PERCENT" => $arParams["SHOW_DISCOUNT_PERCENT"],
		"SHOW_OLD_PRICE" => $arParams["SHOW_OLD_PRICE"],
		"MESS_BTN_BUY" => ($arParams["~MESS_BTN_BUY"] ?? ""),
		"MESS_BTN_ADD_TO_BASKET" => ($arParams["~MESS_BTN_ADD_TO_BASKET"] ?? ""),
		"MESS_BTN_SUBSCRIBE" => ($arParams["~MESS_BTN_SUBSCRIBE"] ?? ""),
		"MESS_BTN_DETAIL" => ($arParams["~MESS_BTN_DETAIL"] ?? ""),
		"MESS_NOT_AVAILABLE" => ($arParams["~MESS_NOT_AVAILABLE"] ?? ""),
		"MESS_NOT_AVAILABLE_SERVICE" => ($arParams["~MESS_NOT_AVAILABLE_SERVICE"] ?? ""),
		"ADD_SECTIONS_CHAIN" => "N",
		"ADD_TO_BASKET_ACTION" => $basketAction,
		"COMPATIBLE_MODE" => ($arParams["COMPATIBLE_MODE"] ?? ""),
	],
	$component
);
