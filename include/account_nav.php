<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @global CUser $USER */
/** @global CMain $APPLICATION */

global $USER, $APPLICATION;

$activeSection = $rogozhskayaAccountActive ?? "orders";
$paths = $rogozhskayaAccountPaths ?? [];

$userName = trim((string)$USER->GetFullName());
if ($userName === "") {
	$userName = (string)$USER->GetLogin();
}
$userEmail = (string)$USER->GetEmail();

$ordersUrl = $paths["orders"] ?? (SITE_DIR . "personal/orders/");
$profileUrl = $paths["profile"] ?? (SITE_DIR . "personal/private/");
$addressesUrl = $paths["addresses"] ?? (SITE_DIR . "personal/profiles/");
$favoritesUrl = $paths["favorites"] ?? (SITE_DIR . "favorites/");
$logoutUrl = $paths["logout"] ?? ($APPLICATION->GetCurPageParam("logout=yes&" . bitrix_sessid_get(), [], false));
?>
<aside class="acc-nav">
	<div class="acc-user">
		<div class="acc-user__avatar">
			<svg class="icon" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
		</div>
		<div>
			<div class="acc-user__name"><?=htmlspecialcharsbx($userName)?></div>
			<?php if ($userEmail !== ""): ?>
				<div class="acc-user__email"><?=htmlspecialcharsbx($userEmail)?></div>
			<?php endif; ?>
		</div>
	</div>
	<a href="<?=htmlspecialcharsbx($ordersUrl)?>" class="acc-nav__item<?=$activeSection === "orders" ? " is-active" : ""?>">
		<svg class="icon" viewBox="0 0 24 24"><path d="M6 2h9l5 5v15H6z"/><path d="M9 12h6M9 16h6"/></svg>
		Мои заказы
	</a>
	<a href="<?=htmlspecialcharsbx($profileUrl)?>" class="acc-nav__item<?=$activeSection === "profile" ? " is-active" : ""?>">
		<svg class="icon" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
		Профиль
	</a>
	<a href="<?=htmlspecialcharsbx($addressesUrl)?>" class="acc-nav__item<?=$activeSection === "addresses" ? " is-active" : ""?>">
		<svg class="icon" viewBox="0 0 24 24"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
		Адреса доставки
	</a>
	<a href="<?=htmlspecialcharsbx($favoritesUrl)?>" class="acc-nav__item<?=$activeSection === "favorites" ? " is-active" : ""?>">
		<svg class="icon" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>
		Избранное
	</a>
	<a href="<?=htmlspecialcharsbx($logoutUrl)?>" class="acc-nav__item acc-nav__item--danger">
		<svg class="icon" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
		Выйти
	</a>
</aside>
