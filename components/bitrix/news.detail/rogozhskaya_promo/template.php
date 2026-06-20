<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

if (empty($arResult)) {
	return;
}

$link = trim((string)($arResult["PROPERTIES"]["LINK"]["VALUE"] ?? SITE_DIR . "sale/"));
$cta = trim((string)($arResult["PROPERTIES"]["CTA_TEXT"]["VALUE"] ?? "Подробнее"));
if ($link !== "" && $link[0] === "/") {
	$link = SITE_DIR . ltrim($link, "/");
}

$this->AddEditAction($arResult["ID"], $arResult["EDIT_LINK"], CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_EDIT"));
?>
<section class="section" id="<?=$this->GetEditAreaId($arResult["ID"])?>">
	<a class="promo-banner" href="<?=htmlspecialcharsbx($link)?>">
		<div class="promo-banner__text">
			<h3><?=htmlspecialcharsbx($arResult["NAME"])?></h3>
			<?php if (trim((string)$arResult["PREVIEW_TEXT"]) !== ""): ?>
				<p><?=htmlspecialcharsbx($arResult["PREVIEW_TEXT"])?></p>
			<?php endif; ?>
		</div>
		<span class="btn btn--gold btn--lg"><?=htmlspecialcharsbx($cta)?></span>
	</a>
</section>
