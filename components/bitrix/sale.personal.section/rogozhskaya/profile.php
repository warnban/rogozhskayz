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

if ($arParams["SET_TITLE"] === "Y") {
	$APPLICATION->SetTitle("Адреса доставки");
}

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";

$rogozhskayaAccountTitle = "Адреса доставки";
$rogozhskayaAccountActive = "addresses";
$rogozhskayaAccountPaths = [
	"orders" => $arResult["PATH_TO_ORDERS"],
	"profile" => $arResult["PATH_TO_PRIVATE"],
	"addresses" => $arResult["PATH_TO_PROFILE"],
	"favorites" => SITE_DIR . "favorites/",
];
$rogozhskayaAccountBreadcrumbs = rogozhskayaAccountBreadcrumbs("Адреса доставки", "Личный кабинет", $arResult["PATH_TO_ORDERS"]);

include $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_begin.php";

$APPLICATION->IncludeComponent(
	"bitrix:sale.personal.profile.list",
	"rogozhskaya",
	[
		"PATH_TO_DETAIL" => $arResult["PATH_TO_PROFILE_DETAIL"],
		"PATH_TO_DELETE" => $arResult["PATH_TO_PROFILE_DELETE"],
		"PER_PAGE" => $arParams["PROFILES_PER_PAGE"],
		"SET_TITLE" => "N",
		"AUTH_FORM_IN_TEMPLATE" => "Y",
	],
	$component
);

include $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_end.php";
