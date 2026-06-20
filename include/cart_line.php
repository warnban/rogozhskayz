<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/**
 * @global CMain $APPLICATION
 * @var string $rogozhskayaCartPlacement
 */

$placement = $rogozhskayaCartPlacement ?? "topbar";

$APPLICATION->IncludeComponent(
	"bitrix:sale.basket.basket.line",
	"rogozhskaya",
	[
		"PATH_TO_BASKET" => SITE_DIR . "personal/cart/",
		"PATH_TO_ORDER" => SITE_DIR . "personal/order/make/",
		"PATH_TO_PERSONAL" => SITE_DIR . "personal/",
		"SHOW_PERSONAL_LINK" => "N",
		"SHOW_NUM_PRODUCTS" => "Y",
		"SHOW_TOTAL_PRICE" => "N",
		"SHOW_PRODUCTS" => "N",
		"SHOW_AUTHOR" => "N",
		"SHOW_REGISTRATION" => "N",
		"SHOW_EMPTY_VALUES" => "Y",
		"POSITION_FIXED" => "N",
		"HIDE_ON_ZERO" => "N",
		"PLACEMENT" => $placement,
	],
	false,
	["HIDE_ICONS" => "Y"]
);
