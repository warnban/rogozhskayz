<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

if (empty($arResult["SECTIONS"])) {
	return;
}

$currentCode = mb_strtolower((string)($arParams["CURRENT_SECTION_CODE"] ?? ""));
$parentUrl = (string)($arParams["PARENT_SECTION_URL"] ?? "");
$isParentSection = ($arParams["IS_PARENT_SECTION"] ?? "N") === "Y";
?>
<div class="toolbar">
	<div class="filters">
		<?php if ($isParentSection): ?>
			<span class="filter-tag is-active">Все</span>
		<?php elseif ($parentUrl !== ""): ?>
			<a class="filter-tag" href="<?=htmlspecialcharsbx($parentUrl)?>">Все</a>
		<?php else: ?>
			<span class="filter-tag is-active">Все</span>
		<?php endif; ?>
		<?php foreach ($arResult["SECTIONS"] as $arSection):
			$sectionCode = mb_strtolower((string)$arSection["CODE"]);
			$isActive = $currentCode !== "" && $currentCode === $sectionCode;
			?>
			<?php if ($isActive): ?>
				<span class="filter-tag is-active"><?=htmlspecialcharsbx($arSection["NAME"])?></span>
			<?php else: ?>
				<a class="filter-tag" href="<?=htmlspecialcharsbx($arSection["SECTION_PAGE_URL"])?>"><?=htmlspecialcharsbx($arSection["NAME"])?></a>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
</div>
