<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

use Bitrix\Main\Localization\Loc;

/** @var array $arParams */
/** @var array $arResult */
/** @var CMain $APPLICATION */

if ($arParams["SET_TITLE"] === "Y") {
	$APPLICATION->SetTitle("Спасибо за заказ");
}
$APPLICATION->SetPageProperty("body_class", "page-thankyou");

$dir = SITE_DIR;

if (!empty($arResult["ORDER"])):
	$orderNumber = htmlspecialcharsbx($arResult["ORDER"]["ACCOUNT_NUMBER"]);
	?>
	<section class="status">
		<div class="status__badge">
			<svg class="icon" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
		</div>
		<h1 class="status__title">Спасибо за заказ!</h1>
		<div class="status__order">
			<?=Loc::getMessage("SOA_ORDER_SUC", [
				"#ORDER_DATE#" => $arResult["ORDER"]["DATE_INSERT"]->toUserTime()->format("d.m.Y H:i"),
				"#ORDER_ID#" => $orderNumber,
			])?>
		</div>
		<p class="status__text">Мы приняли ваш заказ и уже начали его собирать. Подтверждение отправлено на вашу почту.</p>
		<?php if ($arParams["NO_PERSONAL"] !== "Y"): ?>
			<p class="status__text"><?=Loc::getMessage("SOA_ORDER_SUC1", ["#LINK#" => $arParams["PATH_TO_PERSONAL"]])?></p>
		<?php endif; ?>
		<div class="status__actions">
			<?php if ($arParams["NO_PERSONAL"] !== "Y"): ?>
				<a href="<?=htmlspecialcharsbx($arParams["PATH_TO_PERSONAL"])?>" class="btn btn--gold btn--lg">Мои заказы</a>
			<?php endif; ?>
			<a href="<?=$dir?>catalog/" class="btn btn--outline btn--lg">Продолжить покупки</a>
		</div>
	</section>

	<?php
	if ($arResult["ORDER"]["IS_ALLOW_PAY"] === "Y" && !empty($arResult["PAYMENT"])) {
		foreach ($arResult["PAYMENT"] as $payment) {
			if ($payment["PAID"] === "Y") {
				continue;
			}
			if (
				empty($arResult["PAY_SYSTEM_LIST"])
				|| !array_key_exists($payment["PAY_SYSTEM_ID"], $arResult["PAY_SYSTEM_LIST"])
			) {
				continue;
			}

			$arPaySystem = $arResult["PAY_SYSTEM_LIST_BY_PAYMENT_ID"][$payment["ID"]];
			if (!empty($arPaySystem["ERROR"])) {
				?>
				<div class="catalog-intro" style="color:var(--bordo);margin-top:24px"><?=Loc::getMessage("SOA_ORDER_PS_ERROR")?></div>
				<?php
				continue;
			}
			?>
			<div class="checkout" style="margin-top:28px">
				<h2 class="checkout__title"><?=Loc::getMessage("SOA_PAY")?></h2>
				<p><strong><?=htmlspecialcharsbx($arPaySystem["NAME"])?></strong></p>
				<?php
				if ($arPaySystem["ACTION_FILE"] <> "" && $arPaySystem["NEW_WINDOW"] === "Y" && $arPaySystem["IS_CASH"] !== "Y") {
					$orderAccountNumber = urlencode(urlencode($arResult["ORDER"]["ACCOUNT_NUMBER"]));
					$paymentAccountNumber = $payment["ACCOUNT_NUMBER"];
					$payUrl = $arParams["PATH_TO_PAYMENT"] . "?ORDER_ID=" . $orderAccountNumber . "&PAYMENT_ID=" . $paymentAccountNumber;
					?>
					<script>window.open('<?=CUtil::JSEscape($payUrl)?>');</script>
					<p><?=Loc::getMessage("SOA_PAY_LINK", ["#LINK#" => $payUrl])?></p>
					<?php
				} else {
					echo $arPaySystem["BUFFERED_OUTPUT"];
				}
				?>
			</div>
			<?php
		}
	}
	?>

<?php else: ?>

	<section class="status">
		<h1 class="status__title">Ошибка оформления</h1>
		<p class="status__text"><?=Loc::getMessage("SOA_ERROR_ORDER_LOST", ["#ORDER_ID#" => htmlspecialcharsbx($arResult["ACCOUNT_NUMBER"] ?? "")])?></p>
		<p class="status__text"><?=Loc::getMessage("SOA_ERROR_ORDER_LOST1")?></p>
		<div class="status__actions">
			<a href="<?=htmlspecialcharsbx($arParams["PATH_TO_BASKET"])?>" class="btn btn--gold btn--lg">Вернуться в корзину</a>
		</div>
	</section>

<?php endif; ?>
