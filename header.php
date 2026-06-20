<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Page\Asset;

$asset = Asset::getInstance();
$rogoAssetRoot = $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/assets";
$asset->addCss(SITE_TEMPLATE_PATH . "/assets/css/reset.css?" . filemtime($rogoAssetRoot . "/css/reset.css"));
$asset->addCss(SITE_TEMPLATE_PATH . "/assets/css/style.css?" . filemtime($rogoAssetRoot . "/css/style.css"));
$asset->addJs(SITE_TEMPLATE_PATH . "/assets/js/main.js?" . filemtime($rogoAssetRoot . "/js/main.js"));

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/favorites_helpers.php";
require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/seo_helpers.php";
global $USER;
$asset->addString(
	'<script>window.RogoFavoritesConfig=' . \CUtil::PhpToJSObject([
		"ajaxUrl" => "/local/ajax/rogozhskaya_favorites.php",
		"pageUrl" => SITE_DIR . "favorites/",
		"ids" => rogozhskayaGetFavoriteIds(),
		"authorized" => is_object($USER) && $USER->IsAuthorized(),
	], false, true, true) . ";</script>",
	true
);
$asset->addJs(SITE_TEMPLATE_PATH . "/assets/js/favorites.js?" . filemtime($rogoAssetRoot . "/js/favorites.js"));

$dir = SITE_DIR;
$curPage = $APPLICATION->GetCurPage(false);
$bodyClass = $APPLICATION->GetProperty("body_class", "page-default");
if (defined("ERROR_404") && ERROR_404 === "Y") {
	$bodyClass = "page-404";
} elseif ($bodyClass === "page-default" && ($curPage === "/" || $curPage === "/index.php")) {
	$bodyClass = "page-home";
} elseif ($bodyClass === "page-default" && preg_match('#^/catalog/[^/]+/[^/?]+/?$#', $curPage)) {
	$bodyClass = "page-product";
} elseif ($bodyClass === "page-default" && strpos($curPage, "/personal/cart") === 0) {
	$bodyClass = "page-cart";
} elseif ($bodyClass === "page-default" && strpos($curPage, "/personal/order/make") === 0) {
	$bodyClass = !empty($_REQUEST["ORDER_ID"]) ? "page-thankyou" : "page-cart";
} elseif ($bodyClass === "page-default" && strpos($curPage, "/about/delivery") === 0) {
	$bodyClass = "page-delivery";
} elseif ($bodyClass === "page-default" && strpos($curPage, "/about/contacts") === 0) {
	$bodyClass = "page-contacts";
} elseif ($bodyClass === "page-default" && ($curPage === "/about/" || $curPage === "/about/index.php")) {
	$bodyClass = "page-about";
} elseif ($bodyClass === "page-default" && strpos($curPage, "/catalog/") === 0) {
	$bodyClass = "page-catalog";
} elseif ($bodyClass === "page-default" && strpos($curPage, "/personal/") === 0) {
	global $USER;
	if (strpos($curPage, "/personal/private") === 0 && is_object($USER) && !$USER->IsAuthorized()) {
		$bodyClass = "page-login";
	} else {
		$bodyClass = "page-account";
	}
} elseif ($bodyClass === "page-default" && strpos($curPage, "/search") === 0) {
	$bodyClass = "page-search";
} elseif ($bodyClass === "page-default" && strpos($curPage, "/sale") === 0) {
	$bodyClass = "page-sale";
} elseif ($bodyClass === "page-default" && strpos($curPage, "/favorites") === 0) {
	$bodyClass = "page-favorites";
}
$APPLICATION->SetPageProperty("body_class", $bodyClass);

if ($bodyClass === "page-home" || $bodyClass === "page-catalog" || $bodyClass === "page-product" || $bodyClass === "page-search" || $bodyClass === "page-sale" || $bodyClass === "page-favorites") {
	require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/basket_state.php";
	$asset->addString(
		'<script>window.RogoCatalogConfig=' . \CUtil::PhpToJSObject([
			"ajaxUrl" => "/local/ajax/rogozhskaya_basket.php",
			"cartUrl" => SITE_DIR . "personal/cart/",
			"items" => rogozhskayaGetBasketQuantities(),
		], false, true, true) . ";</script>",
		true
	);
	$asset->addJs(SITE_TEMPLATE_PATH . "/assets/js/catalog.js?" . filemtime($rogoAssetRoot . "/js/catalog.js"));
}

$isHome = ($curPage === "/" || $curPage === "/index.php");
$useSidebar = !defined("HIDE_SIDEBAR") || !HIDE_SIDEBAR;
if ($bodyClass === "page-cart" || strpos($curPage, "/personal/order/make") === 0) {
	$useSidebar = false;
} elseif (strpos($curPage, "/personal/") === 0) {
	$useSidebar = false;
} elseif (strpos($curPage, "/search") === 0) {
	$useSidebar = false;
} elseif (strpos($curPage, "/favorites") === 0) {
	$useSidebar = false;
} elseif (defined("ERROR_404") && ERROR_404 === "Y") {
	$useSidebar = false;
}

$navClass = static function ($path, $exact = false) use ($curPage) {
	if ($path === "/about/") {
		return ($curPage === "/about/" || $curPage === "/about/index.php") ? " is-active" : "";
	}
	if ($exact) {
		return ($curPage === $path || ($path === "/" && $curPage === "/index.php")) ? " is-active" : "";
	}
	return (strpos($curPage, $path) === 0) ? " is-active" : "";
};
$APPLICATION->AddBufferContent("rogozhskayaSeoEnsureDefaults");
?><!DOCTYPE html>
<html lang="<?=LANGUAGE_ID?>">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?$APPLICATION->ShowTitle(false)?></title>
	<?$APPLICATION->AddBufferContent("rogozhskayaSeoRenderOpenGraph");?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=PT+Serif:wght@400;700&family=PT+Sans:wght@400;700&display=swap" rel="stylesheet">
	<?$APPLICATION->ShowHead();?>
</head>
<body class="<?=$bodyClass?>" data-personal-url="<?=$dir?>personal/" data-search-url="<?=$dir?>search/" data-search-suggest-url="/local/ajax/rogozhskaya_search_suggest.php">
<div id="panel"><?$APPLICATION->ShowPanel();?></div>

<header class="header">
	<div class="topbar">
		<div class="container topbar__inner">
			<div class="topbar__left">
				<?php require $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/search_field.php"; ?>
			</div>
			<div class="topbar__center">
				<?php require $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/topbar_contacts.php"; ?>
			</div>
			<div class="topbar__right">
				<?php require $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/user_menu.php"; ?>
				<?php
				$rogozhskayaCartPlacement = "topbar";
				require $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/cart_line.php";
				?>
			</div>
		</div>
	</div>

	<div class="logobar">
		<div class="container logobar__inner">
			<button class="logo__burger" id="burger" aria-label="Меню" type="button">
				<svg class="icon" viewBox="0 0 24 24" style="width:26px;height:26px"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
			</button>
			<a href="<?=$dir?>" class="logo logo--mobile">
				<span class="logo__cross">☦</span>
				<span class="logo__text">Рогожская Лавка</span>
			</a>
		</div>
	</div>

	<nav class="nav">
		<div class="container nav__inner">
			<a href="<?=$dir?>" class="logo logo--nav">
				<span class="logo__cross">☦</span>
				<span class="logo__text">Рогожская Лавка</span>
			</a>
			<ul class="nav__list">
				<li><a href="<?=$dir?>" class="nav__link<?=$navClass("/", true)?>">Главная</a></li>
				<li><a href="<?=$dir?>catalog/" class="nav__link<?=$navClass("/catalog/")?>">Каталог</a></li>
				<li><a href="<?=$dir?>about/" class="nav__link<?=$navClass("/about/")?>">О нас</a></li>
				<li><a href="<?=$dir?>sale/" class="nav__link<?=$navClass("/sale/")?>">Скидки</a></li>
				<li><a href="<?=$dir?>about/delivery/" class="nav__link<?=$navClass("/about/delivery/")?>">Доставка</a></li>
			</ul>
		</div>
	</nav>
</header>

<div class="layout">
	<div class="container<?=$useSidebar ? " layout__grid" : ""?>">
		<?php if ($useSidebar) {
			include __DIR__ . "/include/sidebar.php";
		} ?>
		<main>
