<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/catalog_helpers.php";

$elementEdit = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_EDIT");
$elementDelete = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_DELETE");
$elementDeleteParams = ["CONFIRM" => GetMessage("CT_BCS_TPL_ELEMENT_DELETE_CONFIRM")];

$showBottomPager = false;
if (!empty($arResult["NAV_RESULT"]) && $arParams["PAGE_ELEMENT_COUNT"] > 0) {
	$showBottomPager = $arParams["DISPLAY_BOTTOM_PAGER"] === "Y" && $arResult["NAV_RESULT"]->NavPageCount > 1;
}

$btnText = $arParams["~MESS_BTN_ADD_TO_BASKET"] ?: "В корзину";
$cartIcon = '<svg class="icon" viewBox="0 0 24 24" style="width:18px;height:18px"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>';
$gridClass = trim((string)($arParams["GRID_CLASS"] ?? ""));
$emptyMessage = trim((string)($arParams["EMPTY_MESSAGE"] ?? ""));
?>
<div class="catalog-section-rogozhskaya">
	<!-- items-container -->
	<?php if (!empty($arResult["ITEMS"])): ?>
		<div class="product-grid<?=$gridClass !== "" ? " " . htmlspecialcharsbx($gridClass) : ""?>">
			<?php foreach ($arResult["ITEMS"] as $item):
				$uniqueId = $item["ID"] . "_" . md5($this->randString());
				$this->AddEditAction($uniqueId, $item["EDIT_LINK"], $elementEdit);
				$this->AddDeleteAction($uniqueId, $item["DELETE_LINK"], $elementDelete, $elementDeleteParams);

				$imgSrc = rogozhskayaItemImage($item);
				$discountInfo = rogozhskayaItemDiscountInfo($item);
				$isPromo = rogozhskayaItemIsPromo($item);
				$priceLabel = $discountInfo !== null
					? ($discountInfo["current"] !== "" ? $discountInfo["current"] : rogozhskayaItemPriceLabel($item))
					: rogozhskayaItemPriceLabel($item);
				$hasOffers = !empty($item["OFFERS"]);
				$canBuy = rogozhskayaItemCanBuy($item);
				$btnHref = $item["DETAIL_PAGE_URL"];
				$btnLabel = $btnText;

				if ($canBuy && !$hasOffers && !empty($item["~ADD_URL"])) {
					$btnHref = $item["~ADD_URL"];
				} elseif ($hasOffers) {
					$btnLabel = "Выбрать";
				}
				?>
				<article class="card" id="<?=$this->GetEditAreaId($uniqueId)?>">
					<div class="card__media">
						<?php if ($discountInfo !== null): ?>
							<span class="card__badge">−<?=(int)$discountInfo["percent"]?>%</span>
						<?php elseif ($isPromo): ?>
							<span class="card__badge">Акция</span>
						<?php endif; ?>
						<?php if ($imgSrc): ?>
							<a href="<?=htmlspecialcharsbx($item["DETAIL_PAGE_URL"])?>">
								<img src="<?=htmlspecialcharsbx($imgSrc)?>" alt="<?=htmlspecialcharsbx($item["NAME"])?>" loading="lazy">
							</a>
						<?php else: ?>
							<a href="<?=htmlspecialcharsbx($item["DETAIL_PAGE_URL"])?>">
								<span style="font-size:64px;color:var(--gold-dark)">☦</span>
							</a>
						<?php endif; ?>
						<button class="card__fav" type="button" aria-label="В избранное" data-product-id="<?=(int)$item["ID"]?>">
							<svg class="icon" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>
						</button>
					</div>
					<div class="card__body">
						<h3 class="card__title">
							<a href="<?=htmlspecialcharsbx($item["DETAIL_PAGE_URL"])?>"><?=htmlspecialcharsbx($item["NAME"])?></a>
						</h3>
						<div class="card__foot">
							<?php if ($priceLabel !== ""): ?>
								<div class="card__price">
									<?php if ($discountInfo !== null && $discountInfo["old"] !== ""): ?>
										<span class="card__price-old"><?=htmlspecialcharsbx($discountInfo["old"])?> ₽</span>
									<?php endif; ?>
									<?=htmlspecialcharsbx($priceLabel)?> <small>₽</small>
								</div>
							<?php endif; ?>
							<div class="card__actions">
				<?php if ($canBuy && !$hasOffers): ?>
					<div class="js-cart-host card__cart-host" data-product-id="<?=(int)$item["ID"]?>" data-add-class="card__btn" data-in-cart-class="card__btn"></div>
				<?php else: ?>
					<a class="btn btn--gold card__btn" href="<?=htmlspecialcharsbx($btnHref)?>"><?=htmlspecialcharsbx($btnLabel)?></a>
				<?php endif; ?>
							</div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	<?php else: ?>
		<p class="catalog-intro"><?=htmlspecialcharsbx($emptyMessage !== "" ? $emptyMessage : "В этом разделе пока нет товаров.")?></p>
	<?php endif; ?>
	<!-- items-container -->

	<?php if ($showBottomPager): ?>
		<!-- pagination-container -->
		<?=$arResult["NAV_STRING"]?>
		<!-- pagination-container -->
	<?php endif; ?>
</div>
<!-- component-end -->
