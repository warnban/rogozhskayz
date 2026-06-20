<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/catalog_helpers.php";

$haveOffers = !empty($arResult["OFFERS"]);
if ($haveOffers) {
	$actualItem = $arResult["OFFERS"][$arResult["OFFERS_SELECTED"]] ?? reset($arResult["OFFERS"]);
} else {
	$actualItem = $arResult;
}

$name = !empty($arResult["IPROPERTY_VALUES"]["ELEMENT_PAGE_TITLE"])
	? $arResult["IPROPERTY_VALUES"]["ELEMENT_PAGE_TITLE"]
	: $arResult["NAME"];

$photos = [];
if (!empty($actualItem["MORE_PHOTO"])) {
	foreach ($actualItem["MORE_PHOTO"] as $photo) {
		if (!empty($photo["SRC"])) {
			$photos[] = $photo;
		}
	}
}
if (empty($photos) && !empty($actualItem["DETAIL_PICTURE"]["SRC"])) {
	$photos[] = $actualItem["DETAIL_PICTURE"];
} elseif (empty($photos) && !empty($actualItem["DETAIL_PICTURE"]["ID"])) {
	$photos[] = ["SRC" => CFile::GetPath($actualItem["DETAIL_PICTURE"]["ID"])];
}
if (empty($photos) && !empty($actualItem["PREVIEW_PICTURE"]["SRC"])) {
	$photos[] = $actualItem["PREVIEW_PICTURE"];
}
if (empty($photos) && !empty($arResult["DETAIL_PICTURE"]["SRC"])) {
	$photos[] = $arResult["DETAIL_PICTURE"];
} elseif (empty($photos) && !empty($arResult["DETAIL_PICTURE"]["ID"])) {
	$photos[] = ["SRC" => CFile::GetPath($arResult["DETAIL_PICTURE"]["ID"])];
} elseif (empty($photos) && !empty($arResult["PREVIEW_PICTURE"]["SRC"])) {
	$photos[] = $arResult["PREVIEW_PICTURE"];
}

global $APPLICATION;
if (!empty($photos[0]["SRC"])) {
	$APPLICATION->SetPageProperty("og_image", (string)$photos[0]["SRC"]);
}

$priceData = $actualItem["ITEM_PRICES"][$actualItem["ITEM_PRICE_SELECTED"]] ?? ($actualItem["ITEM_PRICES"][0] ?? null);
$priceLabel = $priceData
	? rogozhskayaFormatPricePrint((string)($priceData["PRINT_RATIO_PRICE"] ?? $priceData["PRINT_PRICE"] ?? ""))
	: rogozhskayaItemPrice($actualItem);
$oldPrice = ($priceData && ($priceData["PERCENT"] ?? 0) > 0)
	? rogozhskayaFormatPricePrint((string)($priceData["PRINT_BASE_PRICE"] ?? ""))
	: "";

$canBuy = rogozhskayaItemCanBuy($actualItem);
$addUrl = rogozhskayaItemAddUrl($actualItem);
$btnText = $arParams["MESS_BTN_ADD_TO_BASKET"] ?: "В корзину";
$cartIcon = '<svg class="icon" viewBox="0 0 24 24" style="width:20px;height:20px"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>';

$GLOBALS["ROGOZHSKAYA_BUYBAR"] = [
	"PRICE" => $priceLabel !== "" ? $priceLabel . " ₽" : "",
	"ADD_URL" => $addUrl,
	"BTN_TEXT" => $btnText,
	"CAN_BUY" => $canBuy,
	"PRODUCT_ID" => (int)$actualItem["ID"],
];

$selectedTree = [];
if ($haveOffers && !empty($arResult["JS_OFFERS"][$arResult["OFFERS_SELECTED"]]["TREE"])) {
	$selectedTree = $arResult["JS_OFFERS"][$arResult["OFFERS_SELECTED"]]["TREE"];
}

$catalogJsOffers = [];
if ($haveOffers) {
	foreach ($arResult["OFFERS"] as $i => $offer) {
		$jsTree = $arResult["JS_OFFERS"][$i]["TREE"] ?? [];
		$offerPriceData = $offer["ITEM_PRICES"][$offer["ITEM_PRICE_SELECTED"]] ?? ($offer["ITEM_PRICES"][0] ?? null);
		$offerPricePrint = $offerPriceData
			? rogozhskayaFormatPricePrint((string)($offerPriceData["PRINT_RATIO_PRICE"] ?? $offerPriceData["PRINT_PRICE"] ?? ""))
			: rogozhskayaItemPrice($offer);
		$offerOldPrint = ($offerPriceData && ($offerPriceData["PERCENT"] ?? 0) > 0)
			? rogozhskayaFormatPricePrint((string)($offerPriceData["PRINT_BASE_PRICE"] ?? ""))
			: "";

		$offerPhotos = [];
		if (!empty($offer["MORE_PHOTO"])) {
			foreach ($offer["MORE_PHOTO"] as $photo) {
				if (!empty($photo["SRC"])) {
					$offerPhotos[] = $photo["SRC"];
				}
			}
		} elseif (!empty($offer["PREVIEW_PICTURE"]["SRC"])) {
			$offerPhotos[] = $offer["PREVIEW_PICTURE"]["SRC"];
		}

		$catalogJsOffers[] = [
			"ID" => (int)$offer["ID"],
			"TREE" => $jsTree,
			"CAN_BUY" => rogozhskayaItemCanBuy($offer),
			"ADD_URL" => rogozhskayaItemAddUrl($offer),
			"PRICE_PRINT" => $offerPricePrint,
			"OLD_PRICE_PRINT" => $offerOldPrint,
			"PHOTOS" => $offerPhotos,
		];
	}
}

$catalogJsConfig = [
	"offerSelected" => (int)($arResult["OFFERS_SELECTED"] ?? 0),
	"offers" => $catalogJsOffers,
	"product" => null,
];
if (!$haveOffers) {
	$catalogJsConfig["product"] = [
		"ID" => (int)$arResult["ID"],
		"CAN_BUY" => $canBuy,
		"ADD_URL" => $addUrl,
	];
}

$descriptionHtml = $arResult["DETAIL_TEXT"] ?: $arResult["PREVIEW_TEXT"];
$specs = $arResult["DISPLAY_PROPERTIES"] ?? [];
$reviewCount = 0;
if ($arParams["USE_VOTE_RATING"] === "Y" && !empty($arResult["PROPERTIES"]["vote_count"]["VALUE"])) {
	$reviewCount = (int)$arResult["PROPERTIES"]["vote_count"]["VALUE"];
}
?>
<div class="product" id="productCatalogRoot" itemscope itemtype="http://schema.org/Product">
	<div class="gallery">
		<div class="gallery__main" id="galleryMain">
			<?php if (!empty($photos[0]["SRC"])): ?>
				<img src="<?=htmlspecialcharsbx($photos[0]["SRC"])?>" alt="<?=htmlspecialcharsbx($name)?>" itemprop="image">
			<?php else: ?>
				<span style="font-size:120px;color:var(--gold-dark)">☦</span>
			<?php endif; ?>
		</div>
		<?php if (count($photos) > 1): ?>
			<div class="gallery__thumbs">
				<?php foreach ($photos as $index => $photo): ?>
					<button type="button" class="gallery__thumb<?=$index === 0 ? " is-active" : ""?>" data-src="<?=htmlspecialcharsbx($photo["SRC"])?>" aria-label="Фото <?=$index + 1?>">
						<img src="<?=htmlspecialcharsbx($photo["SRC"])?>" alt="">
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="product__info">
		<p class="product__title" itemprop="name"><?=htmlspecialcharsbx($name)?></p>

		<?php if ($arParams["USE_VOTE_RATING"] === "Y" && !empty($arResult["PROPERTIES"]["rating"]["VALUE"])): ?>
			<div class="product__meta">
				<span class="rating"><span class="rating__stars">★★★★★</span></span>
				<strong><?=htmlspecialcharsbx($arResult["PROPERTIES"]["rating"]["VALUE"])?></strong>
				<?php if ($reviewCount > 0): ?>
					<a href="#reviews" style="color:var(--ink-soft)">(<?=$reviewCount?> <?=rogozhskayaPluralProducts($reviewCount)?>)</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="product__price-row">
			<div class="product__price" id="productPrice" itemprop="offers" itemscope itemtype="http://schema.org/Offer">
				<?php if ($priceData): ?>
					<meta itemprop="price" content="<?=$priceData["RATIO_PRICE"]?>">
					<meta itemprop="priceCurrency" content="<?=$priceData["CURRENCY"]?>">
				<?php endif; ?>
				<?=htmlspecialcharsbx($priceLabel)?> <small>₽</small>
				<?php if ($oldPrice !== ""): ?>
					<span class="card__price-old"><?=htmlspecialcharsbx($oldPrice)?></span>
				<?php endif; ?>
			</div>
			<span class="badge badge--stock" id="productStock">
				<span class="badge__dot"></span>
				<?=$canBuy ? "В наличии" : "Нет в наличии"?>
			</span>
		</div>

		<?php if ($haveOffers && !empty($arResult["SKU_PROPS"])): ?>
			<?php foreach ($arResult["SKU_PROPS"] as $skuProperty):
				if (empty($arResult["OFFERS_PROP"][$skuProperty["CODE"]])) {
					continue;
				}
				$propertyId = (int)$skuProperty["ID"];
				?>
				<div class="option">
					<div class="option__label"><?=htmlspecialcharsbx($skuProperty["NAME"])?>:</div>
					<div class="option__values" data-sku-line="<?=$propertyId?>">
						<?php foreach ($skuProperty["VALUES"] as $value):
							$treeKey = "PROP_" . $propertyId;
							$isActive = isset($selectedTree[$treeKey]) && (string)$selectedTree[$treeKey] === (string)$value["ID"];
							?>
							<button type="button"
								class="size<?=$isActive ? " is-active" : ""?>"
								title="<?=htmlspecialcharsbx($value["NAME"])?>"
								data-treevalue="<?=$propertyId?>_<?=$value["ID"]?>"
								data-onevalue="<?=$value["ID"]?>">
								<?=htmlspecialcharsbx($value["NAME"])?>
							</button>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>

		<?php if ($arParams["USE_PRODUCT_QUANTITY"] === "Y"): ?>
			<div class="option">
				<div class="option__label">Количество:</div>
				<div class="qty" id="qty">
					<button type="button" class="qty__btn" data-act="minus" aria-label="Меньше">−</button>
					<input class="qty__input" type="number" value="1" min="1" name="<?=$arParams["PRODUCT_QUANTITY_VARIABLE"]?>">
					<button type="button" class="qty__btn" data-act="plus" aria-label="Больше">+</button>
				</div>
			</div>
		<?php endif; ?>

		<div class="product__actions">
			<div id="productCartHost" class="js-cart-host" data-product-id="<?=(int)$actualItem['ID']?>"></div>
			<button type="button" class="btn btn--outline product__fav" data-product-id="<?=(int)$arResult["ID"]?>" aria-pressed="false">
				<svg class="icon" viewBox="0 0 24 24" style="width:20px;height:20px"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>
				В избранное
			</button>
		</div>

		<div class="delivery-note">
			<svg class="icon" viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><path d="M16 8h4l3 3v5h-7zM5.5 18.5a2.5 2.5 0 1 0 0 .01M18.5 18.5a2.5 2.5 0 1 0 0 .01"/></svg>
			<p>Доставка Почтой России от 350 ₽.<br>Самовывоз из лавки — бесплатно.</p>
		</div>
	</div>
</div>

<div class="tabs" id="tabs">
	<div class="tabs__nav">
		<button type="button" class="tabs__btn is-active" data-tab="desc">Описание</button>
		<?php if (!empty($specs)): ?>
			<button type="button" class="tabs__btn" data-tab="specs">Характеристики</button>
		<?php endif; ?>
		<button type="button" class="tabs__btn" data-tab="delivery">Доставка и оплата</button>
		<?php if ($arParams["USE_COMMENTS"] === "Y"): ?>
			<button type="button" class="tabs__btn" data-tab="reviews">Отзывы<?=$reviewCount > 0 ? " ({$reviewCount})" : ""?></button>
		<?php endif; ?>
	</div>
	<div class="tabs__panel is-active" data-panel="desc" itemprop="description">
		<?php if ($descriptionHtml !== ""): ?>
			<?=$descriptionHtml?>
		<?php else: ?>
			<p>Описание товара уточняйте у менеджеров лавки.</p>
		<?php endif; ?>
	</div>
	<?php if (!empty($specs)): ?>
		<div class="tabs__panel" data-panel="specs">
			<p>
				<?php foreach ($specs as $property): ?>
					<strong><?=htmlspecialcharsbx($property["NAME"])?>:</strong>
					<?=is_array($property["DISPLAY_VALUE"]) ? htmlspecialcharsbx(implode(", ", $property["DISPLAY_VALUE"])) : htmlspecialcharsbx($property["DISPLAY_VALUE"])?><br>
				<?php endforeach; ?>
			</p>
		</div>
	<?php endif; ?>
	<div class="tabs__panel" data-panel="delivery">
		<p>Доставка Почтой России по всей стране — от 350 ₽, сроки 3–10 дней. Курьерская доставка по Москве — 450 ₽. Самовывоз из лавки на Рогожском посёлке — бесплатно. Оплата: банковской картой онлайн, при получении, наличными в лавке.</p>
	</div>
	<?php if ($arParams["USE_COMMENTS"] === "Y"): ?>
		<div class="tabs__panel" data-panel="reviews" id="reviews">
			<?php
			global $APPLICATION;
			$APPLICATION->IncludeComponent(
				"bitrix:catalog.comments",
				"",
				[
					"ELEMENT_ID" => $arResult["ID"],
					"ELEMENT_CODE" => $arResult["CODE"],
					"IBLOCK_ID" => $arParams["IBLOCK_ID"],
					"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
					"URL_TO_COMMENT" => "",
					"WIDTH" => "",
					"BLOG_USE" => $arParams["BLOG_USE"],
					"FB_USE" => "N",
					"VK_USE" => "N",
					"CACHE_TYPE" => $arParams["CACHE_TYPE"],
					"CACHE_TIME" => $arParams["CACHE_TIME"],
					"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
					"BLOG_URL" => $arParams["BLOG_URL"],
				],
				$component,
				["HIDE_ICONS" => "Y"]
			);
			?>
		</div>
	<?php endif; ?>
</div>
<script>
	BX.ready(function () {
		if (window.RogoCatalog && document.getElementById("productCatalogRoot")) {
			window.RogoCatalog.initProduct(
				document.getElementById("productCatalogRoot"),
				<?=CUtil::PhpToJSObject($catalogJsConfig, false, true, true)?>
			);
		}
	});
</script>
