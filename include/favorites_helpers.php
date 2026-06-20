<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

function rogozhskayaFavoritesStorageKey(): string
{
	return "rogo_fav";
}

function rogozhskayaFavoritesUserOptionCategory(): string
{
	return "rogozhskaya";
}

function rogozhskayaFavoritesUserOptionName(): string
{
	return "favorites";
}

function rogozhskayaNormalizeFavoriteProductId(int $productId, int $catalogIblockId = 2): int
{
	if ($productId <= 0) {
		return 0;
	}

	if (!CModule::IncludeModule("catalog")) {
		return $productId;
	}

	$skuInfo = CCatalogSku::GetProductInfo($productId);
	if (is_array($skuInfo) && !empty($skuInfo["ID"])) {
		return (int)$skuInfo["ID"];
	}

	if (!CModule::IncludeModule("iblock")) {
		return $productId;
	}

	$res = CIBlockElement::GetList(
		[],
		["ID" => $productId, "IBLOCK_ID" => $catalogIblockId, "ACTIVE" => "Y"],
		false,
		false,
		["ID"]
	);

	return $res->Fetch() ? $productId : 0;
}

function rogozhskayaSanitizeFavoriteIds(array $ids): array
{
	$clean = [];

	foreach ($ids as $id) {
		$id = (int)$id;
		if ($id > 0) {
			$clean[$id] = $id;
		}
	}

	return array_values($clean);
}

function rogozhskayaGetFavoriteIds(): array
{
	global $USER;

	if (is_object($USER) && $USER->IsAuthorized()) {
		$raw = (string)CUserOptions::GetOption(
			rogozhskayaFavoritesUserOptionCategory(),
			rogozhskayaFavoritesUserOptionName(),
			"[]",
			(int)$USER->GetID()
		);
		$decoded = json_decode($raw, true);

		return rogozhskayaSanitizeFavoriteIds(is_array($decoded) ? $decoded : []);
	}

	$raw = (string)($_COOKIE[rogozhskayaFavoritesStorageKey()] ?? "[]");
	$decoded = json_decode($raw, true);

	return rogozhskayaSanitizeFavoriteIds(is_array($decoded) ? $decoded : []);
}

function rogozhskayaSetFavoriteIds(array $ids): void
{
	global $USER;

	$ids = rogozhskayaSanitizeFavoriteIds($ids);
	$payload = json_encode($ids, JSON_UNESCAPED_UNICODE);

	if (is_object($USER) && $USER->IsAuthorized()) {
		CUserOptions::SetOption(
			rogozhskayaFavoritesUserOptionCategory(),
			rogozhskayaFavoritesUserOptionName(),
			$payload,
			false,
			(int)$USER->GetID()
		);
	}

	setcookie(
		rogozhskayaFavoritesStorageKey(),
		$payload,
		[
			"expires" => time() + 365 * 86400,
			"path" => "/",
			"secure" => false,
			"httponly" => false,
			"samesite" => "Lax",
		]
	);
	$_COOKIE[rogozhskayaFavoritesStorageKey()] = $payload;
}

function rogozhskayaToggleFavoriteId(int $productId): array
{
	$productId = rogozhskayaNormalizeFavoriteProductId($productId);
	if ($productId <= 0) {
		throw new RuntimeException("Product not found");
	}

	$ids = rogozhskayaGetFavoriteIds();
	$active = in_array($productId, $ids, true);

	if ($active) {
		$ids = array_values(array_filter($ids, static function ($id) use ($productId) {
			return (int)$id !== $productId;
		}));
	} else {
		$ids[] = $productId;
	}

	rogozhskayaSetFavoriteIds($ids);

	return [
		"ids" => $ids,
		"active" => !$active,
		"productId" => $productId,
	];
}

function rogozhskayaMergeFavoriteIds(array $incoming): array
{
	$merged = rogozhskayaSanitizeFavoriteIds(array_merge(rogozhskayaGetFavoriteIds(), $incoming));
	rogozhskayaSetFavoriteIds($merged);

	return $merged;
}

function rogozhskayaFavoritesResponse(): array
{
	$ids = rogozhskayaGetFavoriteIds();

	return [
		"STATUS" => "OK",
		"ITEMS" => $ids,
		"TOTAL" => count($ids),
	];
}
