<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @global CMain $APPLICATION */

require_once $_SERVER["DOCUMENT_ROOT"] . "/local/php_interface/include/rogozhskaya/cms_helpers.php";

$contentIblockId = rogozhskayaGetContentIblockId();
if ($contentIblockId <= 0) {
	$fallback = $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/pages/" . $rogozhskayaContentCode . ".php";
	if (is_file($fallback)) {
		require $fallback;
	}
	return;
}

$APPLICATION->IncludeComponent(
	"bitrix:news.detail",
	"rogozhskaya_page",
	[
		"IBLOCK_TYPE" => "content",
		"IBLOCK_ID" => $contentIblockId,
		"ELEMENT_CODE" => $rogozhskayaContentCode,
		"CHECK_DATES" => "Y",
		"FIELD_CODE" => ["NAME", "DETAIL_TEXT"],
		"PROPERTY_CODE" => [],
		"SET_TITLE" => "N",
		"SET_BROWSER_TITLE" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_LAST_MODIFIED" => "N",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"ADD_SECTIONS_CHAIN" => "N",
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "3600000",
		"CACHE_GROUPS" => "Y",
	],
	false
);
