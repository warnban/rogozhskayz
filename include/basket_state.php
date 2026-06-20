<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/**
 * @return array<int, float>
 */
function rogozhskayaGetBasketQuantities(): array
{
	if (!\Bitrix\Main\Loader::includeModule('sale')) {
		return [];
	}

	$map = [];
	$fuserId = \Bitrix\Sale\Fuser::getId();
	$basket = \Bitrix\Sale\Basket::loadItemsForFUser($fuserId, SITE_ID);

	foreach ($basket as $item) {
		if (!$item->canBuy() || $item->isDelay()) {
			continue;
		}
		$productId = (int)$item->getProductId();
		$map[$productId] = ($map[$productId] ?? 0) + (float)$item->getQuantity();
	}

	return $map;
}

function rogozhskayaGetBasketQuantity(int $productId): float
{
	$all = rogozhskayaGetBasketQuantities();
	return (float)($all[$productId] ?? 0);
}
