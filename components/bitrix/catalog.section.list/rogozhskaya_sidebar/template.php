<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/catalog_helpers.php";

$dir = SITE_DIR;
$grouped = rogozhskayaGroupCatalogSections($arResult["SECTIONS"]);
$parents = $grouped["parents"];
$children = $grouped["children"];

global $APPLICATION;
$isHomeCatalogSidebar = $APPLICATION->GetPageProperty("body_class") === "page-home";
$activeSections = rogozhskayaGetActiveCatalogSectionCodes(
	$arResult["SECTIONS"],
	$APPLICATION->GetCurPage(false)
);
$activeParentCode = $activeSections["parent"];
$activeSubCode = $activeSections["sub"];
$sidebarSubLimit = max(1, (int)($arParams["SIDEBAR_SUB_LIMIT"] ?? 4));
?>
<aside class="sidebar<?=$isHomeCatalogSidebar ? " sidebar--home-catalog" : ""?>">
	<div class="sidebar__title"><a href="<?=$dir?>catalog/" style="color:inherit">Каталог</a></div>
	<nav class="catmenu<?=$isHomeCatalogSidebar ? " catmenu--accordion" : ""?>">
		<?php foreach ($parents as $parent):
			$parentCode = (string)($parent["CODE"] ?? "");
			$parentIsActive = ($activeParentCode !== "" && $activeParentCode === $parentCode);
			$subs = $children[$parent["ID"]] ?? [];
			$hasSubs = !empty($subs);
			$hasMoreSubs = count($subs) > $sidebarSubLimit;
			?>
			<div class="catmenu__item<?=$isHomeCatalogSidebar && $hasSubs ? " is-expanded" : ""?>" data-cat="<?=htmlspecialcharsbx($parentCode)?>">
				<?php if ($isHomeCatalogSidebar && $hasSubs): ?>
					<button
						type="button"
						class="catmenu__head catmenu__head--toggle<?=$parentIsActive ? " is-active" : ""?>"
						data-cat="<?=htmlspecialcharsbx($parentCode)?>"
						aria-expanded="true"
					>
						<?=str_replace('class="icon"', 'class="icon catmenu__icon"', rogozhskayaSectionIcon((string)($parent["CODE"] ?? "")))?>
						<span class="catmenu__label"><?=htmlspecialcharsbx($parent["NAME"])?></span>
						<svg class="icon catmenu__chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
					</button>
				<?php else: ?>
					<a href="<?=htmlspecialcharsbx($parent["SECTION_PAGE_URL"])?>" class="catmenu__head<?=$parentIsActive ? " is-active" : ""?>" data-cat="<?=htmlspecialcharsbx($parentCode)?>">
						<?=str_replace('class="icon"', 'class="icon catmenu__icon"', rogozhskayaSectionIcon((string)($parent["CODE"] ?? "")))?>
						<span class="catmenu__label"><?=htmlspecialcharsbx($parent["NAME"])?></span>
					</a>
				<?php endif; ?>
				<?php if ($hasSubs): ?>
					<div class="catmenu__sub" id="catmenu-sub-<?=htmlspecialcharsbx($parentCode)?>">
						<?php foreach ($subs as $index => $child):
							$childCode = (string)($child["CODE"] ?? "");
							$childIsActive = ($activeSubCode !== "" && $activeSubCode === $childCode);
							$extraClass = ($isHomeCatalogSidebar && $index >= $sidebarSubLimit) ? " catmenu__sub-link--extra" : "";
							?>
							<a href="<?=htmlspecialcharsbx($child["SECTION_PAGE_URL"])?>" class="catmenu__sub-link<?=$extraClass?><?=$childIsActive ? " is-active" : ""?>" data-sub="<?=htmlspecialcharsbx($childCode)?>">
								<?=htmlspecialcharsbx($child["NAME"])?>
							</a>
						<?php endforeach; ?>
						<?php if ($isHomeCatalogSidebar && $hasMoreSubs): ?>
							<button type="button" class="catmenu__all catmenu__all--toggle" aria-expanded="false">Показать всё</button>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</nav>
	<div class="sidebar__promo">
		<div class="sidebar__promo-title">Нужна помощь?</div>
		<p>Поможем выбрать икону или книгу и оформить заказ — звоните в лавку.</p>
		<a class="sidebar__promo-phone" href="tel:+74957400603">+7 (495) 740-06-03</a>
	</div>
</aside>
