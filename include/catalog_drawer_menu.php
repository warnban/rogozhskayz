<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/**
 * @global CMain $APPLICATION
 */

$APPLICATION->IncludeComponent(
	"bitrix:catalog.section.list",
	"rogozhskaya_drawer",
	[
		"IBLOCK_TYPE" => "catalog",
		"IBLOCK_ID" => "2",
		"CACHE_TYPE" => "N",
		"CACHE_TIME" => "3600",
		"CACHE_GROUPS" => "Y",
		"COUNT_ELEMENTS" => "N",
		"TOP_DEPTH" => "2",
		"SECTION_URL" => SITE_DIR . "catalog/#SECTION_CODE#/",
		"VIEW_MODE" => "LIST",
		"SHOW_PARENT_NAME" => "N",
		"ADD_SECTIONS_CHAIN" => "N",
	],
	false,
	["HIDE_ICONS" => "Y"]
);
