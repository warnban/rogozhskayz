<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 */

$compositeStub = !empty($arResult["COMPOSITE_STUB"]) && $arResult["COMPOSITE_STUB"] === "Y";
$placement = $arParams["PLACEMENT"] ?? "topbar";
$count = $compositeStub ? 0 : (int)($arResult["NUM_PRODUCTS"] ?? 0);
$cartUrl = $arParams["PATH_TO_BASKET"] ?? SITE_DIR . "personal/cart/";
$showCount = $arParams["SHOW_NUM_PRODUCTS"] === "Y"
	&& ($count > 0 || ($arParams["SHOW_EMPTY_VALUES"] ?? "") === "Y");

if (!empty($arResult["DISABLE_USE_BASKET"])) {
	return;
}

$cartSvg = '<svg class="icon" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>';

switch ($placement) {
	case "bottom":
		$isCart = strpos($APPLICATION->GetCurPage(false), "/personal/cart") === 0;
		?>
		<a href="<?=htmlspecialcharsbx($cartUrl)?>" class="bottom-nav__item<?=$isCart ? " is-active" : ""?>">
			<span class="icon-badge"><?=$cartSvg?><?php if ($showCount): ?><span><?=$count?></span><?php endif; ?></span>
			Корзина
		</a>
		<?php
		break;

	case "logobar":
		?>
		<a href="<?=htmlspecialcharsbx($cartUrl)?>" class="icon-btn logo__burger" style="color:var(--bordo)" aria-label="Корзина">
			<?=$cartSvg?>
			<?php if ($showCount && $count > 0): ?><span class="icon-btn__badge"><?=$count?></span><?php endif; ?>
		</a>
		<?php
		break;

	default:
		?>
		<a href="<?=htmlspecialcharsbx($cartUrl)?>" class="icon-btn" aria-label="Корзина">
			<?=$cartSvg?>
			<?php if ($showCount): ?><span class="icon-btn__badge"><?=$count?></span><?php endif; ?>
		</a>
		<?php
		break;
}
