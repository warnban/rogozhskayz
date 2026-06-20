<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @global CMain $APPLICATION */
/** @global CUser $USER */

if ($arParams["SHOW_ORDER_PAGE"] !== "Y") {
	LocalRedirect($arParams["SEF_FOLDER"]);
} elseif ($arParams["ORDER_DISALLOW_CANCEL"] === "Y") {
	LocalRedirect($arResult["PATH_TO_ORDERS"]);
}

if ($arParams["USE_PRIVATE_PAGE_TO_AUTH"] === "Y" && !$USER->IsAuthorized()) {
	LocalRedirect($arResult["PATH_TO_AUTH_PAGE"]);
}

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";

$orderId = urldecode((string)$arResult["VARIABLES"]["ID"]);
$rogozhskayaAccountTitle = "Отмена заказа №" . $orderId;
$rogozhskayaAccountActive = "orders";
$rogozhskayaAccountPaths = [
	"orders" => $arResult["PATH_TO_ORDERS"],
	"profile" => $arResult["PATH_TO_PRIVATE"],
	"addresses" => $arResult["PATH_TO_PROFILE"],
	"favorites" => SITE_DIR . "favorites/",
];
$rogozhskayaAccountBreadcrumbs = rogozhskayaAccountBreadcrumbs("Отмена заказа", "Мои заказы", $arResult["PATH_TO_ORDERS"]);

include $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_begin.php";

$APPLICATION->IncludeComponent(
	"bitrix:sale.personal.order.cancel",
	"rogozhskaya",
	[
		"PATH_TO_LIST" => $arResult["PATH_TO_ORDERS"],
		"PATH_TO_DETAIL" => $arResult["PATH_TO_ORDER_DETAIL"],
		"AUTH_FORM_IN_TEMPLATE" => "Y",
		"SET_TITLE" => "N",
		"ID" => $arResult["VARIABLES"]["ID"],
		"CONTEXT_SITE_ID" => $arParams["CONTEXT_SITE_ID"],
	],
	$component
);

include $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_end.php";
