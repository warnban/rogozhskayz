<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";

$pageTitle = $rogozhskayaAccountTitle ?? "Личный кабинет";
$breadcrumbs = $rogozhskayaAccountBreadcrumbs ?? rogozhskayaAccountBreadcrumbs($pageTitle);

rogozhskayaRenderPageHead($pageTitle, $breadcrumbs);
?>
<div class="account">
	<?php include $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_nav.php"; ?>
	<main>
