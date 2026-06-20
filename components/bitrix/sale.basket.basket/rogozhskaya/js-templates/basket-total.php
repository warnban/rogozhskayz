<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

use Bitrix\Main\Localization\Loc;

/** @var array $arParams */
?>
<script id="basket-total-template" type="text/html">
	<div class="summary" data-entity="basket-checkout-aligner">
		<div class="summary__title">Ваш заказ</div>

		{{#DISCOUNT_PRICE_FORMATED}}
			<div class="summary__row">
				<span>Без скидки</span>
				<span>{{{PRICE_WITHOUT_DISCOUNT_FORMATED}}}</span>
			</div>
			<div class="summary__row">
				<span>Скидка</span>
				<span>−{{{DISCOUNT_PRICE_FORMATED}}}</span>
			</div>
		{{/DISCOUNT_PRICE_FORMATED}}
		{{^DISCOUNT_PRICE_FORMATED}}
			<div class="summary__row">
				<span>Скидка</span>
				<span>−0 ₽</span>
			</div>
		{{/DISCOUNT_PRICE_FORMATED}}

		<div class="summary__row">
			<span>Доставка</span>
			<span>рассчитывается при оформлении</span>
		</div>

		<?php if ($arParams["HIDE_COUPON"] !== "Y"): ?>
			<div class="promo">
				<input class="input" type="text" placeholder="Промокод" data-entity="basket-coupon-input">
				<button type="button" class="btn btn--outline basket-coupon-block-coupon-btn">ОК</button>
			</div>
			<div class="basket-coupon-alert-inner">
				{{#COUPON_LIST}}
					<div class="cart-item__opt text-{{CLASS}}">
						<strong>{{COUPON}}</strong> — <?=Loc::getMessage("SBB_COUPON")?>
						<a href="javascript:void(0)" data-entity="basket-coupon-delete" data-coupon="{{COUPON}}"><?=Loc::getMessage("SBB_DELETE")?></a>
					</div>
				{{/COUPON_LIST}}
			</div>
		<?php endif; ?>

		<div class="summary__row summary__row--total">
			<span>Итого</span>
			<span data-entity="basket-total-price">{{{PRICE_FORMATED}}}</span>
		</div>

		<button type="button" class="btn btn--gold btn--block{{#DISABLE_CHECKOUT}} disabled{{/DISABLE_CHECKOUT}}"
			data-entity="basket-checkout-button" style="margin-top:16px">
			<?=Loc::getMessage("SBB_ORDER")?>
		</button>
		{{^DISABLE_CHECKOUT}}
		<noscript>
			<a class="btn btn--gold btn--block" href="<?=htmlspecialcharsbx($arParams["PATH_TO_ORDER"])?>" style="margin-top:12px;display:block;text-align:center">
				<?=Loc::getMessage("SBB_ORDER")?>
			</a>
		</noscript>
		{{/DISABLE_CHECKOUT}}
	</div>
</script>
