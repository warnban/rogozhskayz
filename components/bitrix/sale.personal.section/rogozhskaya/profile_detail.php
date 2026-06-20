<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @global CMain $APPLICATION */
/** @global CUser $USER */

if ($arParams["SHOW_PROFILE_PAGE"] !== "Y") {
	LocalRedirect($arParams["SEF_FOLDER"]);
}

if ($arParams["USE_PRIVATE_PAGE_TO_AUTH"] === "Y" && !$USER->IsAuthorized()) {
	LocalRedirect($arResult["PATH_TO_AUTH_PAGE"]);
}

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";

$rogozhskayaAccountTitle = "Редактирование адреса";
$rogozhskayaAccountActive = "addresses";
$rogozhskayaAccountPaths = [
	"orders" => $arResult["PATH_TO_ORDERS"],
	"profile" => $arResult["PATH_TO_PRIVATE"],
	"addresses" => $arResult["PATH_TO_PROFILE"],
	"favorites" => SITE_DIR . "favorites/",
];
$rogozhskayaAccountBreadcrumbs = rogozhskayaAccountBreadcrumbs("Редактирование адреса", "Адреса доставки", $arResult["PATH_TO_PROFILE"]);

include $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_begin.php";

$APPLICATION->IncludeComponent(
	"bitrix:sale.personal.profile.detail",
	"rogozhskaya",
	[
		"PATH_TO_LIST" => $arResult["PATH_TO_PROFILE"],
		"PATH_TO_DETAIL" => $arResult["PATH_TO_PROFILE_DETAIL"],
		"SET_TITLE" => "N",
		"USE_AJAX_LOCATIONS" => $arParams["USE_AJAX_LOCATIONS_PROFILE"],
		"COMPATIBLE_LOCATION_MODE" => $arParams["COMPATIBLE_LOCATION_MODE_PROFILE"],
		"ID" => $arResult["VARIABLES"]["ID"],
		"AUTH_FORM_IN_TEMPLATE" => "Y",
	],
	$component
);

include $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_end.php";
