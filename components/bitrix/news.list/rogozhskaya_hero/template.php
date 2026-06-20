<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

if (empty($arResult["ITEMS"])) {
	return;
}

$elementEdit = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_EDIT");
$elementDelete = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_DELETE");
$elementDeleteParams = ["CONFIRM" => GetMessage("CT_BNL_ELEMENT_DELETE_CONFIRM")];
$slideCount = count($arResult["ITEMS"]);
?>
<section class="hero-slider" id="heroSlider" style="--hero-slides: <?=$slideCount?>">
	<div class="hero-slider__viewport">
		<div class="hero-slider__track">
		<?php foreach ($arResult["ITEMS"] as $index => $arItem):
			$this->AddEditAction($arItem["ID"], $arItem["EDIT_LINK"], $elementEdit);
			$this->AddDeleteAction($arItem["ID"], $arItem["DELETE_LINK"], $elementDelete, $elementDeleteParams);

			$tag = trim((string)($arItem["PROPERTIES"]["TAG"]["VALUE"] ?? ""));
			$link = trim((string)($arItem["PROPERTIES"]["LINK"]["VALUE"] ?? ""));
			$cta = trim((string)($arItem["PROPERTIES"]["CTA_TEXT"]["VALUE"] ?? "Подробнее"));
			$styleXml = (string)($arItem["PROPERTIES"]["STYLE"]["VALUE_XML_ID"] ?? "default");

			if ($link === "") {
				$link = SITE_DIR . "catalog/";
			} elseif ($link[0] === "/") {
				$link = SITE_DIR . ltrim($link, "/");
			}

			$classes = ["hero-slider__slide"];
			if ($styleXml === "news") {
				$classes[] = "hero-slider__slide--news";
			} elseif ($styleXml === "sale") {
				$classes[] = "hero-slider__slide--sale";
			}

			$bgSrc = "";
			$backgroundId = (int)($arItem["PROPERTIES"]["BACKGROUND"]["VALUE"] ?? 0);
			if ($backgroundId > 0) {
				$bgSrc = (string)CFile::GetPath($backgroundId);
			} elseif (!empty($arItem["PREVIEW_PICTURE"]["SRC"])) {
				$bgSrc = (string)$arItem["PREVIEW_PICTURE"]["SRC"];
			} elseif (!empty($arItem["PREVIEW_PICTURE"]["ID"])) {
				$bgSrc = (string)CFile::GetPath($arItem["PREVIEW_PICTURE"]["ID"]);
			}

			$bgStyle = "";
			if ($bgSrc !== "") {
				$classes[] = "hero-slider__slide--photo";
				$bgStyle = "background-image:url('" . htmlspecialcharsbx($bgSrc) . "');";
			}
			?>
			<a href="<?=htmlspecialcharsbx($link)?>" class="<?=htmlspecialcharsbx(implode(" ", $classes))?>"<?=$bgStyle !== "" ? ' style="' . $bgStyle . '"' : ""?> id="<?=$this->GetEditAreaId($arItem["ID"])?>">
				<div class="hero-slider__content">
					<?php if ($tag !== ""): ?>
						<span class="hero-slider__tag"><?=htmlspecialcharsbx($tag)?></span>
					<?php endif; ?>
					<h2 class="hero-slider__title"><?=htmlspecialcharsbx($arItem["NAME"])?></h2>
					<?php if (trim((string)$arItem["PREVIEW_TEXT"]) !== ""): ?>
						<p class="hero-slider__text"><?=htmlspecialcharsbx($arItem["PREVIEW_TEXT"])?></p>
					<?php endif; ?>
					<span class="hero-slider__cta"><?=htmlspecialcharsbx($cta)?></span>
				</div>
			</a>
		<?php endforeach; ?>
		</div>
	</div>
	<div class="hero-slider__controls">
		<button class="hero-slider__arrow hero-slider__arrow--prev" type="button" aria-label="Предыдущий слайд" disabled>
			<svg class="icon" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
		</button>
		<div class="hero-slider__dots"></div>
		<button class="hero-slider__arrow hero-slider__arrow--next" type="button" aria-label="Следующий слайд">
			<svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
		</button>
	</div>
</section>
