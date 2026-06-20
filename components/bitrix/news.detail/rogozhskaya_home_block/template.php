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

$buttonText = trim((string)($arResult["PROPERTIES"]["BUTTON_TEXT"]["VALUE"] ?? "Подробнее"));
$buttonLink = trim((string)($arResult["PROPERTIES"]["BUTTON_LINK"]["VALUE"] ?? SITE_DIR . "about/"));
if ($buttonLink !== "" && $buttonLink[0] === "/") {
	$buttonLink = SITE_DIR . ltrim($buttonLink, "/");
}

$this->AddEditAction($arResult["ID"], $arResult["EDIT_LINK"], CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_EDIT"));
?>
<section class="section" id="<?=$this->GetEditAreaId($arResult["ID"])?>">
	<div class="home-about">
		<div class="home-about__text">
			<h2><?=htmlspecialcharsbx($arResult["NAME"])?></h2>
			<?php if (!empty($arResult["DETAIL_TEXT"])): ?>
				<?=$arResult["DETAIL_TEXT"]?>
			<?php endif; ?>
			<?php if ($buttonText !== "" && $buttonLink !== ""): ?>
				<a href="<?=htmlspecialcharsbx($buttonLink)?>" class="btn btn--outline home-about__btn"><?=htmlspecialcharsbx($buttonText)?></a>
			<?php endif; ?>
		</div>
		<div class="home-about__art">☦</div>
	</div>
</section>
