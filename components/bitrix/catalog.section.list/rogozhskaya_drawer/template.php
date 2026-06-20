<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/catalog_helpers.php";

$grouped = rogozhskayaGroupCatalogSections($arResult["SECTIONS"]);
$parents = $grouped["parents"];
$children = $grouped["children"];

if (empty($parents)) {
	return;
}

global $APPLICATION;
$activeSections = rogozhskayaGetActiveCatalogSectionCodes(
	$arResult["SECTIONS"],
	$APPLICATION->GetCurPage(false)
);
$activeParentCode = $activeSections["parent"];
$activeSubCode = $activeSections["sub"];
?>
<?php foreach ($parents as $parent):
	$parentCode = (string)($parent["CODE"] ?? "");
	$parentIsActive = ($activeParentCode !== "" && $activeParentCode === $parentCode);
	?>
	<div class="catmenu__item">
		<a href="<?=htmlspecialcharsbx($parent["SECTION_PAGE_URL"])?>" class="catmenu__head<?=$parentIsActive ? " is-active" : ""?>" data-cat="<?=htmlspecialcharsbx($parentCode)?>">
			<?=str_replace('class="icon"', 'class="icon catmenu__icon"', rogozhskayaSectionIcon((string)($parent["CODE"] ?? "")))?>
			<span class="catmenu__label"><?=htmlspecialcharsbx($parent["NAME"])?></span>
		</a>
		<?php if (!empty($children[$parent["ID"]])): ?>
			<div class="catmenu__sub">
				<?php foreach ($children[$parent["ID"]] as $child):
					$childCode = (string)($child["CODE"] ?? "");
					$childIsActive = ($activeSubCode !== "" && $activeSubCode === $childCode);
					?>
					<a href="<?=htmlspecialcharsbx($child["SECTION_PAGE_URL"])?>" class="<?=$childIsActive ? "is-active" : ""?>" data-sub="<?=htmlspecialcharsbx($childCode)?>">
						<?=htmlspecialcharsbx($child["NAME"])?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
<?php endforeach; ?>
