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

$this->AddEditAction($arResult["ID"], $arResult["EDIT_LINK"], CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "ELEMENT_EDIT"));
?>
<div class="prose" id="<?=$this->GetEditAreaId($arResult["ID"])?>">
	<?php if (!empty($arResult["DETAIL_TEXT"])): ?>
		<?=$arResult["DETAIL_TEXT"]?>
	<?php endif; ?>
</div>
