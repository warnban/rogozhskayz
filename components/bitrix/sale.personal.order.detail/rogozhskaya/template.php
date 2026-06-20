<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @global CMain $APPLICATION */
/** @var array $arResult */

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";

if (!empty($arResult["ERRORS"]["FATAL"])) {
	$component = $this->__component;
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

$statusId = (string)($arResult["STATUS"]["ID"] ?? "");
$statusName = (string)($arResult["STATUS"]["NAME"] ?? "");
$statusClass = rogozhskayaOrderStatusBadgeClass($statusId);
?>
<div class="order-detail">
	<div class="order">
		<div class="order__head">
			<span class="order__num">Заказ №<?=htmlspecialcharsbx($arResult["ACCOUNT_NUMBER"])?></span>
			<span class="order__date">от <?=htmlspecialcharsbx($arResult["DATE_INSERT_FORMATED"])?></span>
			<?php if ($statusName !== ""): ?>
				<span class="status-badge <?=$statusClass?>"><?=htmlspecialcharsbx($statusName)?></span>
			<?php endif; ?>
			<span class="order__total"><?=htmlspecialcharsbx($arResult["PRICE_FORMATED"] ?? "")?></span>
		</div>
	</div>

	<?php if (!empty($arResult["BASKET"])): ?>
		<div class="order-detail__items">
			<h2 class="order-detail__title">Состав заказа</h2>
			<ul class="order-detail__list">
				<?php foreach ($arResult["BASKET"] as $item): ?>
					<li class="order-detail__row">
						<span class="order-detail__name"><?=htmlspecialcharsbx($item["NAME"])?></span>
						<span class="order-detail__qty"><?=(int)$item["QUANTITY"]?> шт.</span>
						<span class="order-detail__price"><?=htmlspecialcharsbx($item["FORMATED_SUM"] ?? $item["PRICE_FORMATED"] ?? "")?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php if (!empty($arResult["DELIVERY"]["NAME"])): ?>
		<div class="order-detail__block">
			<h2 class="order-detail__title">Доставка</h2>
			<p><?=htmlspecialcharsbx($arResult["DELIVERY"]["NAME"])?></p>
			<?php if (!empty($arResult["PRICE_DELIVERY_FORMATED"])): ?>
				<p class="order-detail__muted"><?=htmlspecialcharsbx($arResult["PRICE_DELIVERY_FORMATED"])?></p>
			<?php endif; ?>
		</div>
	<?php elseif (!empty($arResult["SHIPMENT"])): ?>
		<div class="order-detail__block">
			<h2 class="order-detail__title">Доставка</h2>
			<?php foreach ($arResult["SHIPMENT"] as $shipment): ?>
				<?php if (empty($shipment)) {
					continue;
				} ?>
				<p><?=htmlspecialcharsbx($shipment["DELIVERY_NAME"] ?? $shipment["DELIVERY_ID"] ?? "")?></p>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if (!empty($arResult["PAYMENT"])): ?>
		<div class="order-detail__block">
			<h2 class="order-detail__title">Оплата</h2>
			<?php foreach ($arResult["PAYMENT"] as $payment): ?>
				<p>
					<?=htmlspecialcharsbx($payment["PAY_SYSTEM_NAME"] ?? "")?>
					<?php if (($payment["PAID"] ?? "") === "Y"): ?>
						— оплачено
					<?php endif; ?>
				</p>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="order__foot">
		<a href="<?=htmlspecialcharsbx($arResult["URL_TO_LIST"])?>" class="btn btn--outline">← К списку заказов</a>
		<?php if (!empty($arResult["URL_TO_COPY"])): ?>
			<a href="<?=htmlspecialcharsbx($arResult["URL_TO_COPY"])?>" class="btn btn--gold">Повторить заказ</a>
		<?php endif; ?>
		<?php if (($arResult["CAN_CANCEL"] ?? "") !== "N" && !empty($arResult["URL_TO_CANCEL"])): ?>
			<a href="<?=htmlspecialcharsbx($arResult["URL_TO_CANCEL"])?>" class="btn btn--outline">Отменить заказ</a>
		<?php endif; ?>
	</div>
</div>
