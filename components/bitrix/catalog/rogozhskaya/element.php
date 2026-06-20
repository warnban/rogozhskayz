<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @var CBitrixComponent $component */

$this->setFrameMode(false);

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/catalog_helpers.php";

$breadcrumbSectionId = (int)($arResult["VARIABLES"]["SECTION_ID"] ?? 0);
if ($breadcrumbSectionId <= 0 && !empty($arResult["VARIABLES"]["SECTION_CODE"])) {
	$rsBreadcrumbSection = CIBlockSection::GetList(
		[],
		[
			"IBLOCK_ID" => $arParams["IBLOCK_ID"],
			"=CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
		],
		false,
		["ID"]
	);
	if ($breadcrumbSection = $rsBreadcrumbSection->GetNext()) {
		$breadcrumbSectionId = (int)$breadcrumbSection["ID"];
	}
}

$breadcrumbElementTitle = "";
$breadcrumbElementFilter = ["IBLOCK_ID" => $arParams["IBLOCK_ID"], "ACTIVE" => "Y"];
if (!empty($arResult["VARIABLES"]["ELEMENT_ID"])) {
	$breadcrumbElementFilter["ID"] = $arResult["VARIABLES"]["ELEMENT_ID"];
} elseif (!empty($arResult["VARIABLES"]["ELEMENT_CODE"])) {
	$breadcrumbElementFilter["=CODE"] = $arResult["VARIABLES"]["ELEMENT_CODE"];
}
if (count($breadcrumbElementFilter) > 2) {
	$rsBreadcrumbElement = CIBlockElement::GetList(
		[],
		$breadcrumbElementFilter,
		false,
		false,
		["ID", "NAME", "IBLOCK_SECTION_ID"]
	);
	if ($breadcrumbElement = $rsBreadcrumbElement->GetNext()) {
		$breadcrumbElementTitle = (string)$breadcrumbElement["NAME"];
		if ($breadcrumbSectionId <= 0 && !empty($breadcrumbElement["IBLOCK_SECTION_ID"])) {
			$breadcrumbSectionId = (int)$breadcrumbElement["IBLOCK_SECTION_ID"];
		}
	}
}

$productBannerTitle = $breadcrumbElementTitle !== "" ? $breadcrumbElementTitle : $APPLICATION->GetTitle();
?>
<section class="cat-banner">
	<h1 class="cat-banner__title"><?=htmlspecialcharsbx($productBannerTitle)?></h1>
</section>
<?php
rogozhskayaRenderCatalogBreadcrumbs(
	(int)$arParams["IBLOCK_ID"],
	$breadcrumbSectionId > 0 ? $breadcrumbSectionId : null,
	$breadcrumbElementTitle !== "" ? $breadcrumbElementTitle : null
);
?>

<?php
if (isset($arParams["USE_COMMON_SETTINGS_BASKET_POPUP"]) && $arParams["USE_COMMON_SETTINGS_BASKET_POPUP"] === "Y") {
	$basketAction = $arParams["COMMON_ADD_TO_BASKET_ACTION"] ?? "";
} else {
	$basketAction = $arParams["DETAIL_ADD_TO_BASKET_ACTION"] ?? "";
}

$componentElementParams = [
	"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
	"IBLOCK_ID" => $arParams["IBLOCK_ID"],
	"PROPERTY_CODE" => ($arParams["DETAIL_PROPERTY_CODE"] ?? []),
	"META_KEYWORDS" => $arParams["DETAIL_META_KEYWORDS"],
	"META_DESCRIPTION" => $arParams["DETAIL_META_DESCRIPTION"],
	"BROWSER_TITLE" => $arParams["DETAIL_BROWSER_TITLE"],
	"SET_CANONICAL_URL" => $arParams["DETAIL_SET_CANONICAL_URL"],
	"BASKET_URL" => $arParams["BASKET_URL"],
	"ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
	"PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
	"SECTION_ID_VARIABLE" => $arParams["SECTION_ID_VARIABLE"],
	"PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
	"PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
	"CACHE_TYPE" => $arParams["CACHE_TYPE"],
	"CACHE_TIME" => $arParams["CACHE_TIME"],
	"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
	"SET_TITLE" => $arParams["SET_TITLE"],
	"SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
	"MESSAGE_404" => $arParams["~MESSAGE_404"],
	"SET_STATUS_404" => $arParams["SET_STATUS_404"],
	"SHOW_404" => $arParams["SHOW_404"],
	"FILE_404" => $arParams["FILE_404"],
	"PRICE_CODE" => $arParams["~PRICE_CODE"],
	"USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
	"SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],
	"PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
	"USE_PRODUCT_QUANTITY" => $arParams["USE_PRODUCT_QUANTITY"],
	"PRODUCT_PROPERTIES" => ($arParams["PRODUCT_PROPERTIES"] ?? []),
	"ADD_PROPERTIES_TO_BASKET" => ($arParams["ADD_PROPERTIES_TO_BASKET"] ?? ""),
	"PARTIAL_PRODUCT_PROPERTIES" => ($arParams["PARTIAL_PRODUCT_PROPERTIES"] ?? ""),
	"OFFERS_CART_PROPERTIES" => ($arParams["OFFERS_CART_PROPERTIES"] ?? []),
	"OFFERS_FIELD_CODE" => $arParams["DETAIL_OFFERS_FIELD_CODE"],
	"OFFERS_PROPERTY_CODE" => ($arParams["DETAIL_OFFERS_PROPERTY_CODE"] ?? []),
	"OFFERS_SORT_FIELD" => $arParams["OFFERS_SORT_FIELD"],
	"OFFERS_SORT_ORDER" => $arParams["OFFERS_SORT_ORDER"],
	"OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
	"OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],
	"ELEMENT_ID" => $arResult["VARIABLES"]["ELEMENT_ID"],
	"ELEMENT_CODE" => $arResult["VARIABLES"]["ELEMENT_CODE"],
	"SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
	"SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
	"SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
	"DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["element"],
	"CONVERT_CURRENCY" => $arParams["CONVERT_CURRENCY"],
	"CURRENCY_ID" => $arParams["CURRENCY_ID"],
	"HIDE_NOT_AVAILABLE" => $arParams["HIDE_NOT_AVAILABLE"],
	"HIDE_NOT_AVAILABLE_OFFERS" => $arParams["HIDE_NOT_AVAILABLE_OFFERS"],
	"USE_ELEMENT_COUNTER" => $arParams["USE_ELEMENT_COUNTER"],
	"USE_MAIN_ELEMENT_SECTION" => $arParams["USE_MAIN_ELEMENT_SECTION"],
	"ADD_PICT_PROP" => $arParams["ADD_PICT_PROP"],
	"LABEL_PROP" => $arParams["LABEL_PROP"],
	"OFFER_ADD_PICT_PROP" => $arParams["OFFER_ADD_PICT_PROP"],
	"OFFER_TREE_PROPS" => ($arParams["OFFER_TREE_PROPS"] ?? []),
	"PRODUCT_DISPLAY_MODE" => $arParams["PRODUCT_DISPLAY_MODE"],
	"SHOW_DISCOUNT_PERCENT" => $arParams["SHOW_DISCOUNT_PERCENT"],
	"SHOW_OLD_PRICE" => $arParams["SHOW_OLD_PRICE"],
	"MESS_BTN_BUY" => ($arParams["~MESS_BTN_BUY"] ?? ""),
	"MESS_BTN_ADD_TO_BASKET" => ($arParams["~MESS_BTN_ADD_TO_BASKET"] ?? ""),
	"MESS_BTN_SUBSCRIBE" => ($arParams["~MESS_BTN_SUBSCRIBE"] ?? ""),
	"MESS_BTN_DETAIL" => ($arParams["~MESS_BTN_DETAIL"] ?? ""),
	"MESS_NOT_AVAILABLE" => ($arParams["~MESS_NOT_AVAILABLE"] ?? ""),
	"MESS_NOT_AVAILABLE_SERVICE" => ($arParams["~MESS_NOT_AVAILABLE_SERVICE"] ?? ""),
	"ADD_SECTIONS_CHAIN" => "N",
	"ADD_ELEMENT_CHAIN" => ($arParams["ADD_ELEMENT_CHAIN"] ?? "Y"),
	"ADD_TO_BASKET_ACTION" => $basketAction,
	"DISPLAY_COMPARE" => $arParams["USE_COMPARE"],
	"USE_VOTE_RATING" => $arParams["DETAIL_USE_VOTE_RATING"],
	"USE_COMMENTS" => $arParams["DETAIL_USE_COMMENTS"],
	"BLOG_USE" => ($arParams["DETAIL_BLOG_USE"] ?? "N"),
	"BLOG_URL" => ($arParams["DETAIL_BLOG_URL"] ?? "catalog_comments"),
	"COMPATIBLE_MODE" => ($arParams["COMPATIBLE_MODE"] ?? ""),
];

$elementId = $APPLICATION->IncludeComponent(
	"bitrix:catalog.element",
	"rogozhskaya",
	$componentElementParams,
	$component
);

if ($elementId > 0) {
	?>
	<section class="section">
		<div class="section__head">
			<h2 class="section__title section__title--ornament">Вам также понравится</h2>
		</div>
		<?php
		$APPLICATION->IncludeComponent(
			"bitrix:catalog.section",
			"rogozhskaya",
			[
				"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
				"IBLOCK_ID" => $arParams["IBLOCK_ID"],
				"SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
				"SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
				"SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
				"DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["element"],
				"ELEMENT_SORT_FIELD" => "shows",
				"ELEMENT_SORT_ORDER" => "desc",
				"ELEMENT_SORT_FIELD2" => "sort",
				"ELEMENT_SORT_ORDER2" => "asc",
				"PROPERTY_CODE" => ($arParams["LIST_PROPERTY_CODE"] ?? []),
				"INCLUDE_SUBSECTIONS" => "Y",
				"BASKET_URL" => $arParams["BASKET_URL"],
				"ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
				"PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
				"SECTION_ID_VARIABLE" => $arParams["SECTION_ID_VARIABLE"],
				"PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
				"PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
				"CACHE_TYPE" => $arParams["CACHE_TYPE"],
				"CACHE_TIME" => $arParams["CACHE_TIME"],
				"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
				"SET_TITLE" => "N",
				"PAGE_ELEMENT_COUNT" => "4",
				"LINE_ELEMENT_COUNT" => "4",
				"GRID_CLASS" => "product-grid--4",
				"PRICE_CODE" => $arParams["~PRICE_CODE"],
				"USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
				"SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],
				"PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
				"USE_PRODUCT_QUANTITY" => $arParams["USE_PRODUCT_QUANTITY"],
				"ADD_PROPERTIES_TO_BASKET" => ($arParams["ADD_PROPERTIES_TO_BASKET"] ?? ""),
				"PARTIAL_PRODUCT_PROPERTIES" => ($arParams["PARTIAL_PRODUCT_PROPERTIES"] ?? ""),
				"PRODUCT_PROPERTIES" => ($arParams["PRODUCT_PROPERTIES"] ?? []),
				"DISPLAY_TOP_PAGER" => "N",
				"DISPLAY_BOTTOM_PAGER" => "N",
				"OFFERS_CART_PROPERTIES" => ($arParams["OFFERS_CART_PROPERTIES"] ?? []),
				"OFFERS_FIELD_CODE" => $arParams["LIST_OFFERS_FIELD_CODE"],
				"OFFERS_PROPERTY_CODE" => ($arParams["LIST_OFFERS_PROPERTY_CODE"] ?? []),
				"OFFERS_SORT_FIELD" => $arParams["OFFERS_SORT_FIELD"],
				"OFFERS_SORT_ORDER" => $arParams["OFFERS_SORT_ORDER"],
				"OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
				"OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],
				"HIDE_NOT_AVAILABLE" => $arParams["HIDE_NOT_AVAILABLE"],
				"HIDE_NOT_AVAILABLE_OFFERS" => $arParams["HIDE_NOT_AVAILABLE_OFFERS"],
				"ADD_PICT_PROP" => ($arParams["ADD_PICT_PROP"] ?? ""),
				"PRODUCT_DISPLAY_MODE" => $arParams["PRODUCT_DISPLAY_MODE"],
				"OFFER_ADD_PICT_PROP" => $arParams["OFFER_ADD_PICT_PROP"],
				"OFFER_TREE_PROPS" => ($arParams["OFFER_TREE_PROPS"] ?? []),
				"SHOW_DISCOUNT_PERCENT" => $arParams["SHOW_DISCOUNT_PERCENT"],
				"SHOW_OLD_PRICE" => $arParams["SHOW_OLD_PRICE"],
				"MESS_BTN_ADD_TO_BASKET" => ($arParams["~MESS_BTN_ADD_TO_BASKET"] ?? ""),
				"ADD_SECTIONS_CHAIN" => "N",
			],
			$component,
			["HIDE_ICONS" => "Y"]
		);
		?>
	</section>
	<?php
}
