<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/** @global CMain $APPLICATION */

require_once $_SERVER["DOCUMENT_ROOT"] . "/local/php_interface/include/rogozhskaya/cms_helpers.php";

$contentIblockId = rogozhskayaGetContentIblockId();
$bannersIblockId = rogozhskayaGetBannersIblockId();
$catalogIblockId = ROGOZHSKAYA_CATALOG_IBLOCK_ID;

if ($bannersIblockId > 0) {
	$APPLICATION->IncludeComponent(
		"bitrix:news.list",
		"rogozhskaya_hero",
		[
			"IBLOCK_TYPE" => "content",
			"IBLOCK_ID" => $bannersIblockId,
			"NEWS_COUNT" => "20",
			"SORT_BY1" => "SORT",
			"SORT_ORDER1" => "ASC",
			"SORT_BY2" => "ID",
			"SORT_ORDER2" => "ASC",
			"FIELD_CODE" => ["NAME", "PREVIEW_TEXT", "PREVIEW_PICTURE"],
			"PROPERTY_CODE" => ["TAG", "LINK", "CTA_TEXT", "STYLE", "BACKGROUND"],
			"CHECK_DATES" => "Y",
			"CACHE_TYPE" => "A",
			"CACHE_TIME" => "3600000",
			"CACHE_GROUPS" => "Y",
			"SET_TITLE" => "N",
			"SET_BROWSER_TITLE" => "N",
			"SET_META_KEYWORDS" => "N",
			"SET_META_DESCRIPTION" => "N",
			"DISPLAY_TOP_PAGER" => "N",
			"DISPLAY_BOTTOM_PAGER" => "N",
		],
		false
	);
}
?>
<section class="section section--home-catalog">
	<?php
	$APPLICATION->IncludeComponent(
		"bitrix:catalog.section.list",
		"rogozhskaya_home",
		[
			"IBLOCK_TYPE" => "catalog",
			"IBLOCK_ID" => $catalogIblockId,
			"SECTION_ID" => "",
			"SECTION_CODE" => "",
			"COUNT_ELEMENTS" => "Y",
			"TOP_DEPTH" => "2",
			"SECTION_URL" => "/catalog/#SECTION_CODE#/",
			"HOME_SUBSECTION_LIMIT" => "4",
			"CACHE_TYPE" => "A",
			"CACHE_TIME" => "3600000",
			"CACHE_GROUPS" => "Y",
		],
		false
	);
	?>
</section>

<?php
if ($contentIblockId > 0) {
	$APPLICATION->IncludeComponent(
		"bitrix:news.detail",
		"rogozhskaya_promo",
		[
			"IBLOCK_TYPE" => "content",
			"IBLOCK_ID" => $contentIblockId,
			"ELEMENT_CODE" => "home_promo",
			"CHECK_DATES" => "Y",
			"FIELD_CODE" => ["NAME", "PREVIEW_TEXT"],
			"PROPERTY_CODE" => ["LINK", "CTA_TEXT"],
			"SET_TITLE" => "N",
			"SET_BROWSER_TITLE" => "N",
			"SET_META_KEYWORDS" => "N",
			"SET_META_DESCRIPTION" => "N",
			"CACHE_TYPE" => "A",
			"CACHE_TIME" => "3600000",
			"CACHE_GROUPS" => "Y",
		],
		false
	);
}

if ($contentIblockId > 0) {
	$APPLICATION->IncludeComponent(
		"bitrix:news.detail",
		"rogozhskaya_home_block",
		[
			"IBLOCK_TYPE" => "content",
			"IBLOCK_ID" => $contentIblockId,
			"ELEMENT_CODE" => "home_about",
			"CHECK_DATES" => "Y",
			"FIELD_CODE" => ["NAME", "DETAIL_TEXT"],
			"PROPERTY_CODE" => ["BUTTON_TEXT", "BUTTON_LINK"],
			"SET_TITLE" => "N",
			"SET_BROWSER_TITLE" => "N",
			"SET_META_KEYWORDS" => "N",
			"SET_META_DESCRIPTION" => "N",
			"CACHE_TYPE" => "A",
			"CACHE_TIME" => "3600000",
			"CACHE_GROUPS" => "Y",
		],
		false
	);
}
?>
