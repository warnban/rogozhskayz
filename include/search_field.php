<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @global CMain $APPLICATION */

$searchQuery = "";
if (strpos($APPLICATION->GetCurPage(false), "/search") === 0) {
	$searchQuery = trim((string)($_REQUEST["q"] ?? ""));
}
?>
<form class="topbar__search" action="<?=SITE_DIR?>search/" method="get" role="search">
	<div class="topbar__search-field">
		<svg class="icon topbar__search-icon" viewBox="0 0 24 24" aria-hidden="true">
			<circle cx="11" cy="11" r="8"/>
			<path d="m21 21-4.3-4.3"/>
		</svg>
		<input
			class="topbar__search-input"
			type="search"
			name="q"
			id="topbarSearchInput"
			value="<?=htmlspecialcharsbx($searchQuery)?>"
			placeholder="Поиск…"
			autocomplete="off"
			aria-label="Поиск по каталогу"
			maxlength="120"
		>
	</div>
</form>
