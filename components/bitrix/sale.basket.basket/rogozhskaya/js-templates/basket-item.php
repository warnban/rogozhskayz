<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

use Bitrix\Main\Localization\Loc;
?>
<script id="basket-item-template" type="text/html">
	<div class="cart-item basket-items-list-item-container{{#SHOW_RESTORE}} basket-items-list-item-container-expend{{/SHOW_RESTORE}}"
		id="basket-item-{{ID}}" data-entity="basket-item" data-id="{{ID}}">
		{{#SHOW_RESTORE}}
			<div class="cart-item__info basket-items-list-item-notification-removed" id="basket-item-height-aligner-{{ID}}">
				<div class="cart-item__removed-text">
					<?=Loc::getMessage("SBB_BASKET_ITEM_DELETED_MSGVER_1", ["#NAME#" => "<strong>{{NAME}}</strong>"])?>
				</div>
				<div class="cart-item__removed-actions">
					<a href="javascript:void(0)" data-entity="basket-item-restore-button"><?=Loc::getMessage("SBB_BASKET_ITEM_RESTORE")?></a>
					<button type="button" class="cart-item__remove" data-entity="basket-item-close-restore-button" aria-label="Закрыть">
						<svg class="icon" viewBox="0 0 24 24" style="width:20px;height:20px"><path d="M18 6 6 18M6 6l12 12"/></svg>
					</button>
				</div>
			</div>
		{{/SHOW_RESTORE}}
		{{^SHOW_RESTORE}}
			<div class="cart-item__media">
				{{#DETAIL_PAGE_URL}}<a href="{{DETAIL_PAGE_URL}}">{{/DETAIL_PAGE_URL}}
				{{#IMAGE_URL}}<img src="{{{IMAGE_URL}}}" alt="{{NAME}}">{{/IMAGE_URL}}
				{{^IMAGE_URL}}<span style="font-size:36px;color:var(--gold-dark)">☦</span>{{/IMAGE_URL}}
				{{#DETAIL_PAGE_URL}}</a>{{/DETAIL_PAGE_URL}}
			</div>
			<div class="cart-item__info">
				<div class="cart-item__title">
					{{#DETAIL_PAGE_URL}}<a href="{{DETAIL_PAGE_URL}}">{{/DETAIL_PAGE_URL}}
					<span data-entity="basket-item-name">{{NAME}}</span>
					{{#DETAIL_PAGE_URL}}</a>{{/DETAIL_PAGE_URL}}
				</div>
				{{#PROPS}}
					<div class="cart-item__opt">{{{NAME}}}: {{{VALUE}}}</div>
				{{/PROPS}}
				{{#NOT_AVAILABLE}}
					<div class="cart-item__opt" style="color:var(--bordo)"><?=Loc::getMessage("SBB_BASKET_ITEM_NOT_AVAILABLE")?></div>
				{{/NOT_AVAILABLE}}
			</div>
			<div class="cart-item__controls">
				<div class="qty{{#NOT_AVAILABLE}} disabled{{/NOT_AVAILABLE}}" data-entity="basket-item-quantity-block">
					<button type="button" class="qty__btn" data-entity="basket-item-quantity-minus" aria-label="Меньше">−</button>
					<input type="text" class="qty__input" value="{{QUANTITY}}" data-value="{{QUANTITY}}"
						data-entity="basket-item-quantity-field" id="basket-item-quantity-{{ID}}"
						{{#NOT_AVAILABLE}} disabled="disabled"{{/NOT_AVAILABLE}}>
					<button type="button" class="qty__btn" data-entity="basket-item-quantity-plus" aria-label="Больше">+</button>
				</div>
				<div class="cart-item__price" id="basket-item-sum-price-{{ID}}">{{{SUM_PRICE_FORMATED}}}</div>
				<button type="button" class="cart-item__remove" data-entity="basket-item-delete" aria-label="Удалить">
					<svg class="icon" viewBox="0 0 24 24" style="width:20px;height:20px"><path d="M18 6 6 18M6 6l12 12"/></svg>
				</button>
			</div>
			{{#SHOW_LOADING}}<div class="basket-items-list-item-overlay"></div>{{/SHOW_LOADING}}
		{{/SHOW_RESTORE}}
	</div>
</script>
