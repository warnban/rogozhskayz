<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arResult */

$this->setFrameMode(true);

if (!$arResult["NavShowAlways"]) {
	if ($arResult["NavRecordCount"] == 0 || ($arResult["NavPageCount"] == 1 && $arResult["NavShowAll"] == false)) {
		return;
	}
}

$strNavQueryString = ($arResult["NavQueryString"] != "" ? $arResult["NavQueryString"] . "&amp;" : "");
$strNavQueryStringFull = ($arResult["NavQueryString"] != "" ? "?" . $arResult["NavQueryString"] : "");
$navNum = $arResult["NavNum"];
?>
<nav class="pagination">
	<?php if ($arResult["NavPageNomer"] > 1): ?>
		<?php
		$prevPage = $arResult["NavPageNomer"] - 1;
		$prevUrl = $prevPage > 1 || $arResult["bSavePage"]
			? $arResult["sUrlPath"] . "?" . $strNavQueryString . "PAGEN_" . $navNum . "=" . $prevPage
			: $arResult["sUrlPath"] . $strNavQueryStringFull;
		?>
		<a href="<?=htmlspecialcharsbx($prevUrl)?>" aria-label="Назад">
			<svg class="icon" viewBox="0 0 24 24" style="width:18px;height:18px"><path d="M15 18l-6-6 6-6"/></svg>
		</a>
	<?php endif; ?>

	<?php
	$page = $arResult["nStartPage"];
	while ($page <= $arResult["nEndPage"]):
		if ($page == $arResult["NavPageNomer"]):
			?>
			<span class="is-active"><?=$page?></span>
		<?php else:
			$pageUrl = $page > 1 || $arResult["bSavePage"]
				? $arResult["sUrlPath"] . "?" . $strNavQueryString . "PAGEN_" . $navNum . "=" . $page
				: $arResult["sUrlPath"] . $strNavQueryStringFull;
			?>
			<a href="<?=htmlspecialcharsbx($pageUrl)?>"><?=$page?></a>
		<?php
		endif;
		$page++;
	endwhile;
	?>

	<?php if ($arResult["NavPageNomer"] < $arResult["NavPageCount"]): ?>
		<?php
		$nextPage = $arResult["NavPageNomer"] + 1;
		$nextUrl = $arResult["sUrlPath"] . "?" . $strNavQueryString . "PAGEN_" . $navNum . "=" . $nextPage;
		?>
		<a href="<?=htmlspecialcharsbx($nextUrl)?>" aria-label="Дальше">
			<svg class="icon" viewBox="0 0 24 24" style="width:18px;height:18px"><path d="M9 18l6-6-6-6"/></svg>
		</a>
	<?php endif; ?>
</nav>
