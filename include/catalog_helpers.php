<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/**
 * Группировка разделов каталога: родители (depth 1) и их подразделы.
 *
 * @return array{parents: array<int, array>, children: array<int, array<int, array>>}
 */
function rogozhskayaGroupCatalogSections(array $sections): array
{
	$parents = [];
	$children = [];

	foreach ($sections as $section) {
		$depth = (int)($section["RELATIVE_DEPTH_LEVEL"] ?? $section["DEPTH_LEVEL"] ?? 1);
		if ($depth <= 1) {
			$parents[(int)$section["ID"]] = $section;
		} elseif (!empty($section["IBLOCK_SECTION_ID"])) {
			$children[(int)$section["IBLOCK_SECTION_ID"]][] = $section;
		}
	}

	if (empty($parents)) {
		foreach ($sections as $section) {
			if ((int)($section["DEPTH_LEVEL"] ?? 1) === 1) {
				$parents[(int)$section["ID"]] = $section;
			} elseif (!empty($section["IBLOCK_SECTION_ID"])) {
				$children[(int)$section["IBLOCK_SECTION_ID"]][] = $section;
			}
		}
	}

	return ["parents" => $parents, "children" => $children];
}

function rogozhskayaSectionPictureSrc(array $section): string
{
	if (!empty($section["PICTURE"]["SRC"])) {
		return (string)$section["PICTURE"]["SRC"];
	}
	if (!empty($section["PICTURE"]["ID"])) {
		return (string)CFile::GetPath($section["PICTURE"]["ID"]);
	}

	return "";
}

function rogozhskayaSectionCountText(array $section, string $countElementsFlag): string
{
	if ($countElementsFlag !== "Y" || $section["ELEMENT_CNT"] === null) {
		return "";
	}

	return rogozhskayaPluralProducts((int)$section["ELEMENT_CNT"]);
}

/**
 * Цепочка крошек каталога: Главная → Каталог → …разделы… → (опционально) товар.
 *
 * @return array<int, array{title: string, link: string}>
 */
function rogozhskayaBuildCatalogBreadcrumbs(int $iblockId, ?int $sectionId = null, ?string $currentTitle = null): array
{
	$items = [
		["title" => "Главная", "link" => SITE_DIR],
		["title" => "Каталог", "link" => SITE_DIR . "catalog/"],
	];

	if ($sectionId > 0 && CModule::IncludeModule("iblock")) {
		$rs = CIBlockSection::GetNavChain(
			$iblockId,
			$sectionId,
			["ID", "NAME", "SECTION_PAGE_URL"]
		);
		while ($section = $rs->GetNext()) {
			$items[] = [
				"title" => (string)$section["NAME"],
				"link" => (string)($section["~SECTION_PAGE_URL"] ?? $section["SECTION_PAGE_URL"] ?? ""),
			];
		}
	}

	if ($currentTitle !== null && $currentTitle !== "") {
		$last = end($items);
		if (!$last || $last["title"] !== $currentTitle) {
			$items[] = ["title" => $currentTitle, "link" => ""];
		} else {
			$items[count($items) - 1]["link"] = "";
		}
	} elseif (count($items) > 0) {
		$items[count($items) - 1]["link"] = "";
	}

	return $items;
}

function rogozhskayaRenderCatalogBreadcrumbs(int $iblockId, ?int $sectionId = null, ?string $currentTitle = null): void
{
	require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";
	rogozhskayaRenderBreadcrumbs(rogozhskayaBuildCatalogBreadcrumbs($iblockId, $sectionId, $currentTitle));
}

function rogozhskayaPluralProducts(int $count): string
{
	$mod10 = $count % 10;
	$mod100 = $count % 100;

	if ($mod10 === 1 && $mod100 !== 11) {
		return $count . " товар";
	}
	if ($mod10 >= 2 && $mod10 <= 4 && ($mod100 < 12 || $mod100 > 14)) {
		return $count . " товара";
	}

	return $count . " товаров";
}

function rogozhskayaSectionIcon(string $code): string
{
	$icons = [
		"ikony" => "M12 3v18M7 8h10M9 13h6",
		"knigi" => "M4 5a2 2 0 0 1 2-2h13v18H6a2 2 0 0 1-2-2zM9 3v18",
		"odezhda" => "M16 4 12 7 8 4 3 7l3 3v10h12V10l3-3z",
		"domashnyaya" => "M8 3h8l-1 5a4 4 0 0 1 0 8l1 5H8l1-5a4 4 0 0 1 0-8z",
		"svechi" => "M12 2c1.5 2 3 3.5 3 6a3 3 0 0 1-6 0c0-2.5 1.5-4 3-6zM9 13h6v8H9z",
		"lestovki" => "M12 12m-8 0a8 8 0 1 0 16 0a8 8 0 1 0 -16 0M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0",
		"kresty" => "M12 2v20M7 7h10M9 12h6",
		"utvar" => "M8 3h8v4a4 4 0 0 1-8 0zM12 11v7M8 21h8",
		"obuv" => "M4 12h16M6 16h12M8 20h8",
		"platya" => "M16 4 12 7 8 4 3 7l3 3v10h12V10l3-3z",
		"aksessuary" => "M12 2l3 7h7l-5.5 4 2 7L12 17l-6.5 3 2-7L2 9h7z",
	];

	$key = mb_strtolower($code);
	$path = $icons[$key] ?? "M12 2l3 7h7l-5.5 4 2 7L12 17l-6.5 3 2-7L2 9h7z";

	return '<svg class="icon" viewBox="0 0 24 24"><path d="' . $path . '"/></svg>';
}

/**
 * Активные разделы каталога по текущему URL (ЧПУ Bitrix: /catalog/knigi/, /catalog/psaltiri/ и т.д.).
 *
 * @return array{parent: string, sub: string}
 */
function rogozhskayaGetActiveCatalogSectionCodes(array $sections, string $curPage): array
{
	$result = [
		"parent" => "",
		"sub" => "",
	];

	$curPage = rtrim(strtok($curPage, "?"), "/");
	if (!preg_match('#^/catalog/([^/]+)(?:/(.+))?$#', $curPage, $matches)) {
		return $result;
	}

	$sectionCode = $matches[1];
	$byCode = [];
	$parentsById = [];

	foreach ($sections as $section) {
		$code = (string)($section["CODE"] ?? "");
		if ($code === "") {
			continue;
		}
		$byCode[$code] = $section;
		$depth = (int)($section["RELATIVE_DEPTH_LEVEL"] ?? $section["DEPTH_LEVEL"] ?? 1);
		if ($depth <= 1) {
			$parentsById[(int)$section["ID"]] = $section;
		}
	}

	if (!isset($byCode[$sectionCode])) {
		return $result;
	}

	$current = $byCode[$sectionCode];
	$depth = (int)($current["RELATIVE_DEPTH_LEVEL"] ?? $current["DEPTH_LEVEL"] ?? 1);

	if ($depth > 1) {
		$result["sub"] = $sectionCode;
		$parentId = (int)($current["IBLOCK_SECTION_ID"] ?? 0);
		if ($parentId > 0 && isset($parentsById[$parentId])) {
			$result["parent"] = (string)($parentsById[$parentId]["CODE"] ?? "");
		}
	} else {
		$result["parent"] = $sectionCode;
	}

	return $result;
}

function rogozhskayaItemImage(array $item): ?string
{
	if (!empty($item["PREVIEW_PICTURE"]["SRC"])) {
		return $item["PREVIEW_PICTURE"]["SRC"];
	}
	if (!empty($item["PREVIEW_PICTURE"]["ID"])) {
		return CFile::GetPath($item["PREVIEW_PICTURE"]["ID"]);
	}
	if (!empty($item["DETAIL_PICTURE"]["SRC"])) {
		return $item["DETAIL_PICTURE"]["SRC"];
	}
	if (!empty($item["DETAIL_PICTURE"]["ID"])) {
		return CFile::GetPath($item["DETAIL_PICTURE"]["ID"]);
	}

	return null;
}

function rogozhskayaIsYes($value): bool
{
	return $value === true || $value === "Y" || $value === 1 || $value === "1";
}

function rogozhskayaFormatPricePrint(?string $html): string
{
	if ($html === null || $html === "") {
		return "";
	}

	$text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, "UTF-8");
	$text = str_replace("\xc2\xa0", " ", $text);
	$text = preg_replace('/\s*(₽|руб\.?)\s*/ui', ' ', $text);

	return trim(preg_replace("/\s+/u", " ", $text));
}

function rogozhskayaItemPriceFromOffer(array $offer): array
{
	if (!empty($offer["ITEM_PRICES"])) {
		$selected = (int)($offer["ITEM_PRICE_SELECTED"] ?? 0);
		$priceData = $offer["ITEM_PRICES"][$selected] ?? $offer["ITEM_PRICES"][0];
		if (!empty($priceData["RATIO_PRICE"])) {
			return [
				"VALUE" => (float)$priceData["RATIO_PRICE"],
				"PRINT" => rogozhskayaFormatPricePrint($priceData["PRINT_RATIO_PRICE"] ?? $priceData["PRINT_PRICE"] ?? ""),
			];
		}
	}

	if (!empty($offer["MIN_PRICE"]["DISCOUNT_VALUE"])) {
		return [
			"VALUE" => (float)$offer["MIN_PRICE"]["DISCOUNT_VALUE"],
			"PRINT" => rogozhskayaFormatPricePrint($offer["MIN_PRICE"]["PRINT_DISCOUNT_VALUE"] ?? $offer["MIN_PRICE"]["PRINT_VALUE"] ?? ""),
		];
	}

	return ["VALUE" => null, "PRINT" => ""];
}

function rogozhskayaItemPrice(array $item): string
{
	if (!empty($item["MIN_PRICE"]["PRINT_DISCOUNT_VALUE"])) {
		return rogozhskayaFormatPricePrint((string)$item["MIN_PRICE"]["PRINT_DISCOUNT_VALUE"]);
	}
	if (!empty($item["MIN_PRICE"]["PRINT_VALUE"])) {
		return rogozhskayaFormatPricePrint((string)$item["MIN_PRICE"]["PRINT_VALUE"]);
	}

	if (!empty($item["ITEM_PRICES"])) {
		$selected = (int)($item["ITEM_PRICE_SELECTED"] ?? 0);
		$priceData = $item["ITEM_PRICES"][$selected] ?? $item["ITEM_PRICES"][0];
		if (!empty($priceData["PRINT_RATIO_PRICE"])) {
			return rogozhskayaFormatPricePrint((string)$priceData["PRINT_RATIO_PRICE"]);
		}
	}

	if (!empty($item["OFFERS"])) {
		$minPrint = "";
		$minValue = null;

		foreach ($item["OFFERS"] as $offer) {
			$offerPrice = rogozhskayaItemPriceFromOffer($offer);
			if ($offerPrice["VALUE"] === null || $offerPrice["PRINT"] === "") {
				continue;
			}
			if ($minValue === null || $offerPrice["VALUE"] < $minValue) {
				$minValue = $offerPrice["VALUE"];
				$minPrint = $offerPrice["PRINT"];
			}
		}

		if ($minPrint !== "") {
			return $minPrint;
		}
	}

	return "";
}

function rogozhskayaItemPriceLabel(array $item): string
{
	$price = rogozhskayaItemPrice($item);
	if ($price === "") {
		return "";
	}

	if (!empty($item["OFFERS"]) && count($item["OFFERS"]) > 1) {
		return "от " . $price;
	}

	return $price;
}

function rogozhskayaItemCanBuy(array $item): bool
{
	if (rogozhskayaIsYes($item["CAN_BUY"] ?? null)) {
		return true;
	}

	$productId = (int)($item["ID"] ?? 0);
	if ($productId > 0 && CModule::IncludeModule("catalog")) {
		$catalogProduct = CCatalogProduct::GetByID($productId);
		if (is_array($catalogProduct)) {
			if (($catalogProduct["AVAILABLE"] ?? "") === "Y") {
				$quantity = (float)($catalogProduct["QUANTITY"] ?? 0);
				$canBuyZero = ($catalogProduct["CAN_BUY_ZERO"] ?? "") === "Y";
				if ($quantity > 0 || $canBuyZero) {
					return true;
				}
			}
		}
	}

	if (!empty($item["OFFERS"])) {
		foreach ($item["OFFERS"] as $offer) {
			if (rogozhskayaItemCanBuy($offer)) {
				return true;
			}
		}
	}

	return false;
}

function rogozhskayaItemAddUrl(array $item): string
{
	if (!empty($item["~ADD_URL"])) {
		return (string)$item["~ADD_URL"];
	}
	if (!empty($item["ADD_URL"])) {
		return (string)$item["ADD_URL"];
	}

	return "";
}

function rogozhskayaItemDiscountInfo(array $item): ?array
{
	$priceData = null;

	if (!empty($item["MIN_PRICE"]) && is_array($item["MIN_PRICE"])) {
		$priceData = $item["MIN_PRICE"];
		$value = (float)($priceData["VALUE"] ?? 0);
		$discount = (float)($priceData["DISCOUNT_VALUE"] ?? $value);

		if ($value > 0 && $discount > 0 && $discount < $value) {
			$percent = (int)round(100 - ($discount / $value * 100));
			if ($percent > 0) {
				return [
					"percent" => $percent,
					"old" => rogozhskayaFormatPricePrint($priceData["PRINT_VALUE"] ?? ""),
					"current" => rogozhskayaFormatPricePrint($priceData["PRINT_DISCOUNT_VALUE"] ?? ""),
				];
			}
		}
	}

	if (!empty($item["ITEM_PRICES"])) {
		$selected = (int)($item["ITEM_PRICE_SELECTED"] ?? 0);
		$priceData = $item["ITEM_PRICES"][$selected] ?? $item["ITEM_PRICES"][0];
		$value = (float)($priceData["RATIO_BASE_PRICE"] ?? $priceData["BASE_PRICE"] ?? 0);
		$discount = (float)($priceData["RATIO_PRICE"] ?? $priceData["PRICE"] ?? $value);

		if ($value > 0 && $discount > 0 && $discount < $value) {
			$percent = (int)round(100 - ($discount / $value * 100));
			if ($percent > 0) {
				return [
					"percent" => $percent,
					"old" => rogozhskayaFormatPricePrint($priceData["PRINT_RATIO_BASE_PRICE"] ?? $priceData["PRINT_BASE_PRICE"] ?? ""),
					"current" => rogozhskayaFormatPricePrint($priceData["PRINT_RATIO_PRICE"] ?? $priceData["PRINT_PRICE"] ?? ""),
				];
			}
		}
	}

	if (!empty($item["OFFERS"])) {
		$best = null;

		foreach ($item["OFFERS"] as $offer) {
			$offerDiscount = rogozhskayaItemDiscountInfo($offer);
			if ($offerDiscount === null) {
				continue;
			}
			if ($best === null || $offerDiscount["percent"] > $best["percent"]) {
				$best = $offerDiscount;
			}
		}

		return $best;
	}

	return null;
}

function rogozhskayaItemIsPromo(array $item): bool
{
	foreach (["SPECIALOFFER", "SALELEADER"] as $code) {
		$value = $item["PROPERTIES"][$code]["VALUE"] ?? $item["DISPLAY_PROPERTIES"][$code]["VALUE"] ?? null;
		if (rogozhskayaIsYes($value) || $value === "да" || $value === "Да") {
			return true;
		}
	}

	return false;
}

function rogozhskayaProductHasCatalogDiscount(int $productId, array $userGroups): bool
{
	if ($productId <= 0 || !CModule::IncludeModule("catalog")) {
		return false;
	}

	$optimal = CCatalogProduct::GetOptimalPrice($productId, 1, $userGroups, "N");
	if (empty($optimal["RESULT_PRICE"])) {
		return false;
	}

	$base = (float)($optimal["RESULT_PRICE"]["BASE_PRICE"] ?? 0);
	$discount = (float)($optimal["RESULT_PRICE"]["DISCOUNT_PRICE"] ?? $base);

	return $base > 0 && $discount > 0 && $discount < $base;
}

function rogozhskayaElementHasCatalogDiscount(int $elementId, int $iblockId, array $userGroups): bool
{
	if ($elementId <= 0) {
		return false;
	}

	if (rogozhskayaProductHasCatalogDiscount($elementId, $userGroups)) {
		return true;
	}

	if (!CModule::IncludeModule("catalog")) {
		return false;
	}

	$skuInfo = CCatalogSKU::GetInfoByProductIBlock($iblockId);
	if (empty($skuInfo["IBLOCK_ID"]) || empty($skuInfo["SKU_PROPERTY_ID"])) {
		return false;
	}

	$res = CIBlockElement::GetList(
		[],
		[
			"IBLOCK_ID" => (int)$skuInfo["IBLOCK_ID"],
			"ACTIVE" => "Y",
			"PROPERTY_" . $skuInfo["SKU_PROPERTY_ID"] => $elementId,
		],
		false,
		false,
		["ID"]
	);

	while ($offer = $res->Fetch()) {
		if (rogozhskayaProductHasCatalogDiscount((int)$offer["ID"], $userGroups)) {
			return true;
		}
	}

	return false;
}

function rogozhskayaCollectSaleProductIds(int $iblockId): array
{
	$ids = [];

	if ($iblockId <= 0 || !CModule::IncludeModule("iblock")) {
		return $ids;
	}

	$res = CIBlockElement::GetList(
		[],
		[
			"IBLOCK_ID" => $iblockId,
			"ACTIVE" => "Y",
			[
				"LOGIC" => "OR",
				["PROPERTY_SPECIALOFFER_VALUE" => "да"],
				["PROPERTY_SALELEADER_VALUE" => "да"],
			],
		],
		false,
		false,
		["ID"]
	);

	while ($row = $res->Fetch()) {
		$ids[(int)$row["ID"]] = (int)$row["ID"];
	}

	global $USER;
	$userGroups = is_object($USER) ? $USER->GetUserGroupArray() : [2];

	$res = CIBlockElement::GetList(
		[],
		[
			"IBLOCK_ID" => $iblockId,
			"ACTIVE" => "Y",
		],
		false,
		false,
		["ID"]
	);

	while ($row = $res->Fetch()) {
		$elementId = (int)$row["ID"];
		if (isset($ids[$elementId])) {
			continue;
		}
		if (rogozhskayaElementHasCatalogDiscount($elementId, $iblockId, $userGroups)) {
			$ids[$elementId] = $elementId;
		}
	}

	return array_values($ids);
}
