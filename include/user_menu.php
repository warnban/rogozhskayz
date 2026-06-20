<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @global CUser $USER */

global $USER;

$loginUrl = SITE_DIR . "personal/private/";
$registerUrl = SITE_DIR . "personal/private/#register";
$profileUrl = SITE_DIR . "personal/private/";

if (is_object($USER) && $USER->IsAuthorized()) {
	$userName = trim((string)$USER->GetFullName());
	if ($userName === "") {
		$userName = trim((string)$USER->GetFirstName());
	}
	if ($userName === "") {
		$userName = (string)$USER->GetLogin();
	}
	?>
	<a href="<?=htmlspecialcharsbx($profileUrl)?>" class="topbar__profile"><?=htmlspecialcharsbx($userName)?></a>
	<?php
} else {
	?>
	<div class="topbar__auth">
		<a href="<?=htmlspecialcharsbx($loginUrl)?>" class="topbar__auth-link">Войти</a>
		<span class="topbar__auth-sep" aria-hidden="true">|</span>
		<a href="<?=htmlspecialcharsbx($registerUrl)?>" class="topbar__auth-link">Зарегистрироваться</a>
	</div>
	<?php
}
