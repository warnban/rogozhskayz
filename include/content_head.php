<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/**
 * @global CMain $APPLICATION
 * @var string $rogozhskayaPageTitle
 * @var array<int, array{title: string, link?: string}> $rogozhskayaBreadcrumbs
 */

if (empty($rogozhskayaPageTitle) || empty($rogozhskayaBreadcrumbs)) {
	return;
}

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";

rogozhskayaRenderPageHead($rogozhskayaPageTitle, $rogozhskayaBreadcrumbs);
