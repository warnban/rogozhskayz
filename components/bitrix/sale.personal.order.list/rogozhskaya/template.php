<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var CBitrixPersonalOrderListComponent $component */
/** @var array $arParams */
/** @var array $arResult */

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";

if (!empty($arResult["ERRORS"]["FATAL"])) {
	foreach ($arResult["ERRORS"]["FATAL"] as $code => $error) {
		if ($code !== $component::E_NOT_AUTHORIZED) {
			ShowError($error);
		}
	}
	return;
}

if (!empty($arResult["ERRORS"]["NONFATAL"])) {
	foreach ($arResult["ERRORS"]["NONFATAL"] as $error) {
		ShowError($error);
	}
}

$filterHistory = ($_REQUEST["filter_history"] ?? "");
$clearFromLink = ["filter_history", "filter_status", "show_all", "show_canceled"];
?>
<div class="account-filters">
	<?php if ($filterHistory !== "Y"): ?>
		<a class="account-filters__link" href="<?=$APPLICATION->GetCurPageParam("filter_history=Y", $clearFromLink, false)?>">История заказов</a>
	<?php else: ?>
		<a class="account-filters__link" href="<?=$APPLICATION->GetCurPageParam("", $clearFromLink, false)?>">Текущие заказы</a>
	<?php endif; ?>
</div>
<?php

if (empty($arResult["ORDERS"])) {
	?>
	<div class="account-empty">
		<p>У вас пока нет заказов.</p>
		<a href="<?=htmlspecialcharsbx($arParams["PATH_TO_CATALOG"])?>" class="btn btn--gold">Перейти в каталог</a>
	</div>
	<?php
	return;
}

foreach ($arResult["ORDERS"] as $order) {
	$statusId = (string)$order["ORDER"]["STATUS_ID"];
	$statusName = $arResult["INFO"]["STATUS"][$statusId]["NAME"] ?? $statusId;
	$statusClass = rogozhskayaOrderStatusBadgeClass($statusId);
	?>
	<div class="order">
		<div class="order__head">
			<span class="order__num">Заказ №<?=htmlspecialcharsbx($order["ORDER"]["ACCOUNT_NUMBER"])?></span>
			<span class="order__date">от <?=htmlspecialcharsbx($order["ORDER"]["DATE_INSERT_FORMATED"])?></span>
			<span class="status-badge <?=$statusClass?>"><?=htmlspecialcharsbx($statusName)?></span>
			<span class="order__total"><?=htmlspecialcharsbx($order["ORDER"]["FORMATED_PRICE"])?></span>
		</div>
		<div class="order__items">
			<?php foreach ($order["BASKET_ITEMS"] as $item): ?>
				<span class="order__thumb">
					<span>☦</span>
					<?=htmlspecialcharsbx($item["NAME"])?><?php if ((float)$item["QUANTITY"] > 1): ?> ×<?=(int)$item["QUANTITY"]?><?php endif; ?>
				</span>
			<?php endforeach; ?>
		</div>
		<div class="order__foot">
			<a href="<?=htmlspecialcharsbx($order["ORDER"]["URL_TO_DETAIL"])?>" class="btn btn--outline">Подробнее</a>
			<a href="<?=htmlspecialcharsbx($order["ORDER"]["URL_TO_COPY"])?>" class="btn btn--gold">Повторить заказ</a>
			<?php if ($order["ORDER"]["CAN_CANCEL"] !== "N"): ?>
				<a href="<?=htmlspecialcharsbx($order["ORDER"]["URL_TO_CANCEL"])?>" class="btn btn--outline">Отменить</a>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

if (!empty($arResult["NAV_STRING"])) {
	echo '<div class="account-pagination">' . $arResult["NAV_STRING"] . "</div>";
}
