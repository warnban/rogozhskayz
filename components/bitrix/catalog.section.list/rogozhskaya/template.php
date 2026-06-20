<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/catalog_helpers.php";

$strSectionEdit = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_EDIT");
$strSectionDelete = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_DELETE");
$arSectionDeleteParams = ["CONFIRM" => GetMessage("CT_BCSL_ELEMENT_DELETE_CONFIRM")];

if (empty($arResult["SECTIONS"])) {
	return;
}
?>
<div class="cat-cards cat-cards--catalog">
	<?php foreach ($arResult["SECTIONS"] as $arSection):
		$this->AddEditAction($arSection["ID"], $arSection["EDIT_LINK"], $strSectionEdit);
		$this->AddDeleteAction($arSection["ID"], $arSection["DELETE_LINK"], $strSectionDelete, $arSectionDeleteParams);

		$pictureSrc = "";
		if (!empty($arSection["PICTURE"]["SRC"])) {
			$pictureSrc = $arSection["PICTURE"]["SRC"];
		} elseif (!empty($arSection["PICTURE"]["ID"])) {
			$pictureSrc = CFile::GetPath($arSection["PICTURE"]["ID"]);
		}

		$countText = "";
		if ($arParams["COUNT_ELEMENTS"] === "Y" && $arSection["ELEMENT_CNT"] !== null) {
			$countText = rogozhskayaPluralProducts((int)$arSection["ELEMENT_CNT"]);
		}
		?>
		<a class="cat-card" href="<?=htmlspecialcharsbx($arSection["SECTION_PAGE_URL"])?>" id="<?=$this->GetEditAreaId($arSection["ID"])?>">
			<div class="cat-card__media">
				<?php if ($pictureSrc !== ""): ?>
					<img src="<?=htmlspecialcharsbx($pictureSrc)?>" alt="<?=htmlspecialcharsbx($arSection["NAME"])?>" loading="lazy">
				<?php else: ?>
					<?=rogozhskayaSectionIcon((string)($arSection["CODE"] ?? ""))?>
				<?php endif; ?>
			</div>
			<div class="cat-card__body">
				<div class="cat-card__title"><?=htmlspecialcharsbx($arSection["NAME"])?></div>
				<?php if ($countText !== ""): ?>
					<div class="cat-card__count"><?=htmlspecialcharsbx($countText)?></div>
				<?php endif; ?>
			</div>
		</a>
	<?php endforeach; ?>
</div>
