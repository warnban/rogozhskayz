<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

function rogozhskayaOrderStatusBadgeClass(string $statusId): string
{
	switch ($statusId) {
		case "F":
			return "status-badge--done";
		case "C":
		case "CA":
			return "status-badge--cancel";
		case "N":
			return "status-badge--new";
		default:
			return "status-badge--progress";
	}
}

function rogozhskayaAccountBreadcrumbs(string $pageTitle, ?string $parentTitle = null, ?string $parentLink = null): array
{
	$crumbs = [
		["title" => "Главная", "link" => SITE_DIR],
	];

	if ($parentTitle !== null && $parentLink !== null) {
		$crumbs[] = ["title" => "Личный кабинет", "link" => SITE_DIR . "personal/orders/"];
		$crumbs[] = ["title" => $pageTitle];
	} else {
		$crumbs[] = ["title" => $pageTitle];
	}

	return $crumbs;
}

function rogozhskayaProfileRequiredMark(array $property): string
{
	return ($property["REQUIED"] ?? "") === "Y" ? ' <span class="req">*</span>' : "";
}

function rogozhskayaRenderProfileOrderProperty(array $property, array $arResult, array $arParams): void
{
	$key = (int)$property["ID"];
	$name = "ORDER_PROP_" . $key;
	$currentValue = $arResult["ORDER_PROPS_VALUES"][$name] ?? "";
	$fieldId = "sppd-property-" . $key;
	$label = htmlspecialcharsbx($property["NAME"]) . rogozhskayaProfileRequiredMark($property);
	$type = (string)($property["TYPE"] ?? "TEXT");

	if ($type === "CHECKBOX") {
		?>
		<div class="field field--checkbox">
			<label class="field__check" for="<?=htmlspecialcharsbx($fieldId)?>">
				<input
					type="checkbox"
					id="<?=htmlspecialcharsbx($fieldId)?>"
					name="<?=htmlspecialcharsbx($name)?>"
					value="Y"
					<?=($currentValue === "Y" || ($currentValue === "" && ($property["DEFAULT_VALUE"] ?? "") === "Y")) ? " checked" : ""?>
				>
				<span><?=$label?></span>
			</label>
		</div>
		<?php
		return;
	}

	?>
	<div class="field">
		<label class="field__label" for="<?=htmlspecialcharsbx($fieldId)?>"><?=$label?></label>
		<div class="field__control">
		<?php

		if ($type === "TEXT") {
			if (($property["MULTIPLE"] ?? "") === "Y") {
				$values = is_array($currentValue) ? $currentValue : ($currentValue !== "" ? [$currentValue] : [""]);
				foreach ($values as $index => $elementValue) {
					?>
					<input class="input" type="text" name="<?=htmlspecialcharsbx($name)?>[]" maxlength="250" id="<?=htmlspecialcharsbx($fieldId)?>-<?=(int)$index?>" value="<?=htmlspecialcharsbx((string)$elementValue)?>">
					<?php
				}
			} else {
				?>
				<input class="input" type="text" name="<?=htmlspecialcharsbx($name)?>" maxlength="250" id="<?=htmlspecialcharsbx($fieldId)?>" value="<?=htmlspecialcharsbx((string)$currentValue)?>">
				<?php
			}
		} elseif ($type === "TEXTAREA") {
			?>
			<textarea
				class="input"
				id="<?=htmlspecialcharsbx($fieldId)?>"
				name="<?=htmlspecialcharsbx($name)?>"
				rows="<?=max(3, (int)($property["SIZE2"] ?? 4))?>"
			><?=htmlspecialcharsbx((string)($currentValue !== "" ? $currentValue : ($property["DEFAULT_VALUE"] ?? "")))?></textarea>
			<?php
		} elseif ($type === "SELECT") {
			?>
			<select class="input" name="<?=htmlspecialcharsbx($name)?>" id="<?=htmlspecialcharsbx($fieldId)?>">
				<?php foreach (($property["VALUES"] ?? []) as $value): ?>
					<option value="<?=htmlspecialcharsbx((string)$value["VALUE"])?>" <?=(string)$value["VALUE"] === (string)$currentValue || ($currentValue === "" && (string)$value["VALUE"] === (string)($property["DEFAULT_VALUE"] ?? "")) ? " selected" : ""?>>
						<?=htmlspecialcharsbx((string)$value["NAME"])?>
					</option>
				<?php endforeach; ?>
			</select>
			<?php
		} elseif ($type === "MULTISELECT") {
			$selectedValues = is_array($currentValue) ? $currentValue : array_filter(array_map("trim", explode(",", (string)$currentValue)));
			?>
			<select class="input" id="<?=htmlspecialcharsbx($fieldId)?>" multiple name="<?=htmlspecialcharsbx($name)?>[]" size="<?=max(3, (int)($property["SIZE1"] ?? 5))?>">
				<?php foreach (($property["VALUES"] ?? []) as $value): ?>
					<option value="<?=htmlspecialcharsbx((string)$value["VALUE"])?>" <?=in_array((string)$value["VALUE"], $selectedValues, true) ? " selected" : ""?>>
						<?=htmlspecialcharsbx((string)$value["NAME"])?>
					</option>
				<?php endforeach; ?>
			</select>
			<?php
		} elseif ($type === "RADIO") {
			foreach (($property["VALUES"] ?? []) as $index => $value) {
				$radioId = $fieldId . "-" . (int)$index;
				?>
				<label class="field__radio" for="<?=htmlspecialcharsbx($radioId)?>">
					<input
						type="radio"
						id="<?=htmlspecialcharsbx($radioId)?>"
						name="<?=htmlspecialcharsbx($name)?>"
						value="<?=htmlspecialcharsbx((string)$value["VALUE"])?>"
						<?=(string)$value["VALUE"] === (string)$currentValue || ($currentValue === "" && (string)$value["VALUE"] === (string)($property["DEFAULT_VALUE"] ?? "")) ? " checked" : ""?>
					>
					<span><?=htmlspecialcharsbx((string)$value["NAME"])?></span>
				</label>
				<?php
			}
		} elseif ($type === "LOCATION") {
			$locationTemplate = ($arParams["USE_AJAX_LOCATIONS"] ?? "") === "Y" ? "" : "popup";
			$locationValue = (int)$currentValue ?: (int)($property["DEFAULT_VALUE"] ?? 0);

			CSaleLocation::proxySaleAjaxLocationsComponent(
				[
					"AJAX_CALL" => "N",
					"CITY_OUT_LOCATION" => "Y",
					"COUNTRY_INPUT_NAME" => $name . "_COUNTRY",
					"CITY_INPUT_NAME" => $name,
					"LOCATION_VALUE" => $locationValue,
				],
				[],
				$locationTemplate,
				true,
				"location-block-wrapper"
			);
		} elseif ($type === "DATE") {
			$values = is_array($currentValue) ? $currentValue : [$currentValue];
			foreach ($values as $index => $dateValue) {
				?>
				<input class="input" type="text" name="<?=htmlspecialcharsbx($name)?><?=(($property["MULTIPLE"] ?? "") === "Y") ? "[]" : ""?>" maxlength="50" id="<?=htmlspecialcharsbx($fieldId)?>-<?=(int)$index?>" value="<?=htmlspecialcharsbx((string)$dateValue)?>">
				<?php
			}
		} elseif ($type === "FILE") {
			$profileFiles = is_array($currentValue) ? $currentValue : [$currentValue];
			foreach ($profileFiles as $file) {
				if (!is_array($file) || empty($file["ID"])) {
					continue;
				}
				?>
				<div class="profile-detail-file">
					<a download="<?=htmlspecialcharsbx((string)$file["ORIGINAL_NAME"])?>" href="<?=htmlspecialcharsbx(CFile::GetFileSRC($file))?>">
						<?=htmlspecialcharsbx((string)$file["ORIGINAL_NAME"])?>
					</a>
				</div>
				<?php
			}
			echo CFile::InputFile($name . "[]", 20, null, false, 0, "IMAGE", "class='input profile-detail-file-input'");
		} else {
			?>
			<input class="input" type="text" name="<?=htmlspecialcharsbx($name)?>" maxlength="250" id="<?=htmlspecialcharsbx($fieldId)?>" value="<?=htmlspecialcharsbx((string)$currentValue)?>">
			<?php
		}

		if (!empty($property["DESCRIPTION"])) {
			?><p class="field__hint"><?=htmlspecialcharsbx((string)$property["DESCRIPTION"])?></p><?php
		}
		?>
		</div>
	</div>
	<?php
}

function rogozhskayaRenderCatBanner(string $title, bool $allowHtml = false): void
{
	$renderedTitle = $allowHtml ? $title : htmlspecialcharsbx($title);
	?>
	<section class="cat-banner">
		<h1 class="cat-banner__title"><?=$renderedTitle?></h1>
	</section>
	<?php
}

function rogozhskayaRenderPageHead(string $title, array $breadcrumbs): void
{
	rogozhskayaRenderCatBanner($title);
	rogozhskayaRenderBreadcrumbs($breadcrumbs);
}

function rogozhskayaRenderBreadcrumbs(array $breadcrumbs): void
{
	$dir = SITE_DIR;
	$backUrl = $dir;
	if (count($breadcrumbs) > 1) {
		$prev = $breadcrumbs[count($breadcrumbs) - 2];
		$backUrl = $prev["link"] ?? $dir;
	}
	?>
	<div class="breadcrumbs">
		<a href="<?=htmlspecialcharsbx($backUrl)?>" class="back-btn" aria-label="Назад">
			<svg class="icon" viewBox="0 0 24 24" style="width:20px;height:20px"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
		</a>
		<?php foreach ($breadcrumbs as $index => $crumb): ?>
			<?php if ($index > 0): ?><span class="breadcrumbs__sep">›</span><?php endif; ?>
			<?php if (!empty($crumb["link"])): ?>
				<a href="<?=htmlspecialcharsbx($crumb["link"])?>"><?=htmlspecialcharsbx($crumb["title"])?></a>
			<?php else: ?>
				<span class="is-current"><?=htmlspecialcharsbx($crumb["title"])?></span>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
	<?php
}
