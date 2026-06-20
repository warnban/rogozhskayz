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

$grouped = rogozhskayaGroupCatalogSections($arResult["SECTIONS"]);
$parents = $grouped["parents"];
$children = $grouped["children"];
$countElements = (string)($arParams["COUNT_ELEMENTS"] ?? "N");
$homeCardLimit = max(1, (int)($arParams["HOME_SUBSECTION_LIMIT"] ?? 4));

if (empty($parents)) {
	return;
}
?>
<div class="home-catalog-nav" id="homeCatalogNav" hidden></div>
<div class="home-cat-panel is-overview" id="homeCatalogPanel">
	<div class="home-cat-rows">
		<?php foreach ($parents as $parent):
			$parentId = (int)$parent["ID"];
			$parentCode = (string)($parent["CODE"] ?? "");
			$parentUrl = (string)($parent["SECTION_PAGE_URL"] ?? "");
			$subsections = $children[$parentId] ?? [];
			$cards = !empty($subsections) ? $subsections : [$parent];
			?>
			<section
				class="home-cat-row"
				data-cat="<?=htmlspecialcharsbx($parentCode)?>"
				data-section-name="<?=htmlspecialcharsbx($parent["NAME"])?>"
				id="home-cat-<?=htmlspecialcharsbx($parentCode)?>"
			>
				<h3 class="home-cat-row__title">
					<a href="<?=htmlspecialcharsbx($parentUrl)?>"><?=htmlspecialcharsbx($parent["NAME"])?></a>
				</h3>
				<div class="cat-cards cat-cards--home">
					<?php foreach ($cards as $index => $arSection):
						$this->AddEditAction($arSection["ID"], $arSection["EDIT_LINK"], $strSectionEdit);
						$this->AddDeleteAction($arSection["ID"], $arSection["DELETE_LINK"], $strSectionDelete, $arSectionDeleteParams);

						$pictureSrc = rogozhskayaSectionPictureSrc($arSection);
						$countText = rogozhskayaSectionCountText($arSection, $countElements);
						$cardExtraClass = ($index >= $homeCardLimit) ? " cat-card--extra" : "";
						?>
						<a class="cat-card cat-card--compact<?=$cardExtraClass?>" href="<?=htmlspecialcharsbx($arSection["SECTION_PAGE_URL"])?>" id="<?=$this->GetEditAreaId($arSection["ID"])?>">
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
			</section>
		<?php endforeach; ?>
	</div>
</div>
