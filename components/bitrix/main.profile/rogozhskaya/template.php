<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);
?>
<div class="profile-form">
	<?php
	ShowError($arResult["strProfileError"] ?? "");

	if (($arResult["DATA_SAVED"] ?? "N") === "Y") {
		ShowNote(Loc::getMessage("PROFILE_DATA_SAVED"));
	}
	?>
	<form method="post" name="form1" action="<?= POST_FORM_ACTION_URI ?>" enctype="multipart/form-data">
		<?= $arResult["BX_SESSION_CHECK"] ?>
		<input type="hidden" name="lang" value="<?= LANG ?>">
		<input type="hidden" name="ID" value="<?= (int)$arResult["ID"] ?>">
		<input type="hidden" name="LOGIN" value="<?= htmlspecialcharsbx($arResult["arUser"]["LOGIN"]) ?>">

		<div class="field">
			<label class="field__label" for="main-profile-name"><?= Loc::getMessage("NAME") ?></label>
			<input class="input" type="text" name="NAME" maxlength="50" id="main-profile-name" value="<?= htmlspecialcharsbx($arResult["arUser"]["NAME"]) ?>">
		</div>

		<div class="field">
			<label class="field__label" for="main-profile-last-name"><?= Loc::getMessage("LAST_NAME") ?></label>
			<input class="input" type="text" name="LAST_NAME" maxlength="50" id="main-profile-last-name" value="<?= htmlspecialcharsbx($arResult["arUser"]["LAST_NAME"]) ?>">
		</div>

		<div class="field">
			<label class="field__label" for="main-profile-email"><?= Loc::getMessage("EMAIL") ?></label>
			<input class="input" type="email" name="EMAIL" maxlength="50" id="main-profile-email" value="<?= htmlspecialcharsbx($arResult["arUser"]["EMAIL"]) ?>">
		</div>

		<div class="field">
			<label class="field__label" for="main-profile-phone"><?= Loc::getMessage("PERSONAL_PHONE") ?></label>
			<input class="input" type="tel" name="PERSONAL_PHONE" maxlength="255" id="main-profile-phone" value="<?= htmlspecialcharsbx($arResult["arUser"]["PERSONAL_PHONE"]) ?>">
		</div>

		<div class="field">
			<label class="field__label" for="main-profile-password"><?= Loc::getMessage("NEW_PASSWORD") ?></label>
			<input class="input" type="password" name="NEW_PASSWORD" maxlength="50" id="main-profile-password" autocomplete="new-password">
		</div>

		<div class="field">
			<label class="field__label" for="main-profile-password-confirm"><?= Loc::getMessage("NEW_PASSWORD_CONFIRM") ?></label>
			<input class="input" type="password" name="NEW_PASSWORD_CONFIRM" maxlength="50" id="main-profile-password-confirm" autocomplete="new-password">
		</div>

		<button type="submit" class="btn btn--gold" name="save" value="<?= Loc::getMessage("MAIN_SAVE") ?>"><?= Loc::getMessage("MAIN_SAVE") ?></button>
	</form>
</div>
