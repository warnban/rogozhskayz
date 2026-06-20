<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arResult */

if (empty($arResult)) {
	return "";
}

$dir = SITE_DIR;
$backUrl = count($arResult) > 1 ? $arResult[count($arResult) - 2]["LINK"] : $dir . "catalog/";

$strReturn = '<div class="breadcrumbs">';
$strReturn .= '<a href="' . htmlspecialcharsbx($backUrl) . '" class="back-btn" aria-label="Назад">';
$strReturn .= '<svg class="icon" viewBox="0 0 24 24" style="width:20px;height:20px"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>';
$strReturn .= '</a>';

foreach ($arResult as $index => $item) {
	if ($index > 0) {
		$strReturn .= '<span class="breadcrumbs__sep">›</span>';
	}
	if ($index === count($arResult) - 1) {
		$strReturn .= '<span class="is-current">' . htmlspecialcharsbx($item["TITLE"]) . '</span>';
	} else {
		$strReturn .= '<a href="' . htmlspecialcharsbx($item["LINK"]) . '">' . htmlspecialcharsbx($item["TITLE"]) . '</a>';
	}
}

$strReturn .= '</div>';

return $strReturn;
