<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

use Bitrix\Main\Localization\Loc;

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";

global $APPLICATION;

if (!empty($arResult["ERRORS"])) {
	if (($arParams["AUTH_FORM_IN_TEMPLATE"] ?? "") === "Y" && isset($arResult["ERRORS"][$this->__component::E_NOT_AUTHORIZED])) {
		ShowError($arResult["ERRORS"][$this->__component::E_NOT_AUTHORIZED]);
		$APPLICATION->AuthForm("", false, false, "N", false);
	}
	return;
}

if (($arResult["ID"] ?? "") === "") {
	ShowError($arResult["ERROR_MESSAGE"] ?? "Профиль не найден.");
	return;
}

if (!empty($arResult["ERROR_MESSAGE"])) {
	ShowError($arResult["ERROR_MESSAGE"]);
}
?>
<div class="profile-detail">
	<a href="<?=htmlspecialcharsbx($arParams["PATH_TO_LIST"])?>" class="account-filters__link">← <?=GetMessage("SPPD_RECORDS_LIST")?></a>

	<form class="profile-form profile-detail__form" method="post" action="<?=POST_FORM_ACTION_URI?>" enctype="multipart/form-data">
		<?=bitrix_sessid_post()?>
		<input type="hidden" name="ID" value="<?=htmlspecialcharsbx((string)$arResult["ID"])?>">

		<h2 class="profile-detail__title"><?=Loc::getMessage("SPPD_PROFILE_NO", ["#ID#" => $arResult["ID"]])?></h2>

		<div class="field field--static">
			<div class="field__label"><?=GetMessage("SALE_PERS_TYPE")?></div>
			<div class="field__value"><?=htmlspecialcharsbx((string)($arResult["PERSON_TYPE"]["NAME"] ?? ""))?></div>
		</div>

		<div class="field">
			<label class="field__label" for="sale-personal-profile-detail-name">
				<?=GetMessage("SALE_PNAME")?><span class="req">*</span>
			</label>
			<input class="input" type="text" name="NAME" maxlength="50" id="sale-personal-profile-detail-name" value="<?=htmlspecialcharsbx((string)$arResult["NAME"])?>">
		</div>

		<?php foreach (($arResult["ORDER_PROPS"] ?? []) as $block): ?>
			<?php if (empty($block["PROPS"])) {
				continue;
			} ?>
			<h3 class="profile-detail__block-title"><?=htmlspecialcharsbx((string)$block["NAME"])?></h3>
			<?php foreach ($block["PROPS"] as $property): ?>
				<?php rogozhskayaRenderProfileOrderProperty($property, $arResult, $arParams); ?>
			<?php endforeach; ?>
		<?php endforeach; ?>

		<div class="profile-detail__actions">
			<button type="submit" class="btn btn--gold" name="save" value="Y"><?=GetMessage("SALE_SAVE")?></button>
			<button type="submit" class="btn btn--outline" name="apply" value="Y"><?=GetMessage("SALE_APPLY")?></button>
			<button type="submit" class="btn btn--outline" name="reset" value="Y"><?=GetMessage("SALE_RESET")?></button>
		</div>
	</form>
</div>
