<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";

/** @var array $arParams */
$dir = SITE_DIR;
?>
<?php rogozhskayaRenderPageHead("Корзина", [
	["title" => "Главная", "link" => $dir],
	["title" => "Корзина"],
]); ?>
<p class="catalog-intro">Корзина пуста. Загляните в <a href="<?=$dir?>catalog/">каталог</a> — там иконы, книги, свечи и многое другое.</p>
<a href="<?=$dir?>catalog/" class="btn btn--gold">Перейти в каталог</a>
