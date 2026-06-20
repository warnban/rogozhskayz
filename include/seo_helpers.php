<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

function rogozhskayaSeoPageTitle(CMain $app): string
{
	$title = trim((string)$app->GetProperty("title"));
	if ($title !== "") {
		return $title;
	}

	return trim((string)$app->GetTitle());
}

function rogozhskayaSeoDescription(CMain $app): string
{
	$description = trim((string)$app->GetProperty("description"));
	if ($description !== "") {
		return $description;
	}

	return "Старообрядческий интернет-магазин «Рогожская Лавка»: иконы, книги, церковная утварь, свечи и ладан.";
}

function rogozhskayaSeoCanonicalUrl(CMain $app): string
{
	$canonical = trim((string)$app->GetProperty("canonical"));
	if ($canonical !== "") {
		return $canonical;
	}

	$isHttps = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
		|| ((string)($_SERVER["SERVER_PORT"] ?? "") === "443");
	$host = (string)($_SERVER["HTTP_HOST"] ?? "shop.local");
	$path = $app->GetCurPage(false);

	return ($isHttps ? "https" : "http") . "://" . $host . $path;
}

function rogozhskayaSeoRobots(CMain $app): string
{
	$robots = trim((string)$app->GetProperty("robots"));
	if ($robots !== "") {
		return $robots;
	}

	if (defined("ERROR_404") && ERROR_404 === "Y") {
		return "noindex, follow";
	}

	return "index, follow";
}

function rogozhskayaSeoEnsureDefaults(): string
{
	global $APPLICATION;

	if (!($APPLICATION instanceof CMain)) {
		return "";
	}

	if (trim((string)$APPLICATION->GetProperty("description")) === "") {
		$APPLICATION->SetPageProperty("description", rogozhskayaSeoDescription($APPLICATION));
	}

	if (trim((string)$APPLICATION->GetProperty("robots")) === "") {
		$APPLICATION->SetPageProperty("robots", rogozhskayaSeoRobots($APPLICATION));
	}

	if (
		trim((string)$APPLICATION->GetProperty("canonical")) === ""
		&& !(defined("ERROR_404") && ERROR_404 === "Y")
	) {
		$APPLICATION->SetPageProperty("canonical", rogozhskayaSeoCanonicalUrl($APPLICATION));
	}

	return "";
}

function rogozhskayaSeoAbsoluteUrl(string $path): string
{
	if ($path === "" || strpos($path, "://") !== false) {
		return $path;
	}

	$isHttps = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
		|| ((string)($_SERVER["SERVER_PORT"] ?? "") === "443");
	$host = (string)($_SERVER["HTTP_HOST"] ?? "shop.local");

	return ($isHttps ? "https" : "http") . "://" . $host . $path;
}

function rogozhskayaSeoRenderOpenGraph(): string
{
	global $APPLICATION;

	if (!($APPLICATION instanceof CMain)) {
		return "";
	}

	$title = htmlspecialcharsbx(rogozhskayaSeoPageTitle($APPLICATION));
	$description = htmlspecialcharsbx(rogozhskayaSeoDescription($APPLICATION));
	$canonicalRaw = trim((string)$APPLICATION->GetProperty("canonical"));
	if ($canonicalRaw === "") {
		if (defined("ERROR_404") && ERROR_404 === "Y") {
			$canonicalRaw = rogozhskayaSeoAbsoluteUrl(SITE_DIR);
		} else {
			$canonicalRaw = rogozhskayaSeoCanonicalUrl($APPLICATION);
		}
	}
	$canonical = htmlspecialcharsbx($canonicalRaw);
	$ogImage = trim((string)$APPLICATION->GetProperty("og_image"));
	if ($ogImage !== "") {
		$ogImage = htmlspecialcharsbx(rogozhskayaSeoAbsoluteUrl($ogImage));
	}

	$html = '<meta property="og:type" content="website">' . "\n"
		. '<meta property="og:site_name" content="Рогожская Лавка">' . "\n"
		. '<meta property="og:title" content="' . $title . '">' . "\n"
		. '<meta property="og:description" content="' . $description . '">' . "\n"
		. '<meta property="og:url" content="' . $canonical . '">' . "\n"
		. '<meta property="og:locale" content="ru_RU">' . "\n";

	if ($ogImage !== "") {
		$html .= '<meta property="og:image" content="' . $ogImage . '">' . "\n";
	}

	return $html;
}
