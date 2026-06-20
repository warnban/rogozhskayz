<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arResult */
?>
<div class="order-cancel">
	<a href="<?=htmlspecialcharsbx($arResult["URL_TO_LIST"])?>" class="account-filters__link">← <?=GetMessage("SALE_RECORDS_LIST")?></a>

	<?php if (($arResult["ERROR_MESSAGE"] ?? "") === ""): ?>
		<form class="order-cancel__form profile-form" method="post" action="<?=POST_FORM_ACTION_URI?>">
			<input type="hidden" name="CANCEL" value="Y">
			<?=bitrix_sessid_post()?>
			<input type="hidden" name="ID" value="<?=htmlspecialcharsbx((string)$arResult["ID"])?>">

			<p class="order-cancel__lead">
				<?=GetMessage("SALE_CANCEL_ORDER1")?>
				<a href="<?=htmlspecialcharsbx($arResult["URL_TO_DETAIL"])?>"><?=GetMessage("SALE_CANCEL_ORDER2")?> №<?=htmlspecialcharsbx((string)$arResult["ACCOUNT_NUMBER"])?></a>?
			</p>
			<p class="order-cancel__warn"><?=GetMessage("SALE_CANCEL_ORDER3")?></p>

			<div class="field">
				<label class="field__label" for="orderCancel"><?=GetMessage("SALE_CANCEL_ORDER4")?></label>
				<textarea class="input" name="REASON_CANCELED" id="orderCancel" rows="4"></textarea>
			</div>

			<div class="order-cancel__actions">
				<button type="submit" name="action" class="btn btn--outline" value="Y"><?=GetMessage("SALE_CANCEL_ORDER_BTN")?></button>
				<a href="<?=htmlspecialcharsbx($arResult["URL_TO_LIST"])?>" class="btn btn--gold"><?=GetMessage("SALE_RECORDS_LIST")?></a>
			</div>
		</form>
	<?php else: ?>
		<div class="account-empty">
			<p><?=htmlspecialcharsbx((string)$arResult["ERROR_MESSAGE"])?></p>
			<a href="<?=htmlspecialcharsbx($arResult["URL_TO_LIST"])?>" class="btn btn--gold"><?=GetMessage("SALE_RECORDS_LIST")?></a>
		</div>
	<?php endif; ?>
</div>
