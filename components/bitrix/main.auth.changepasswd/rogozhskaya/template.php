<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

if ($arResult["AUTHORIZED"]) {
	echo Loc::getMessage("MAIN_AUTH_CHD_SUCCESS");
	return;
}

$fields = $arResult["FIELDS"];
?>
<h2 class="auth-form__title"><?= Loc::getMessage("MAIN_AUTH_CHD_HEADER") ?></h2>

<?php if ($arResult["ERRORS"]): ?>
	<div class="auth-alert auth-alert--error">
		<?php foreach ($arResult["ERRORS"] as $error) {
			echo htmlspecialcharsbx($error);
		} ?>
	</div>
<?php elseif ($arResult["SUCCESS"]): ?>
	<div class="auth-alert auth-alert--success">
		<?= $arResult["SUCCESS"] ?>
	</div>
<?php endif; ?>

<form name="bform" method="post" action="<?= POST_FORM_ACTION_URI ?>">
	<div class="field">
		<label class="field__label"><?= Loc::getMessage("MAIN_AUTH_CHD_FIELD_LOGIN") ?></label>
		<input class="input" type="text" name="<?= $fields["login"] ?>" maxlength="255" value="<?= htmlspecialcharsbx($arResult["LAST_LOGIN"]) ?>" autocomplete="username">
	</div>
	<div class="field">
		<label class="field__label"><?= Loc::getMessage("MAIN_AUTH_CHD_FIELD_CHECKWORD") ?></label>
		<input class="input" type="text" name="<?= $fields["checkword"] ?>" maxlength="255" value="<?= htmlspecialcharsbx($arResult[$fields["checkword"]]) ?>" autocomplete="off">
	</div>
	<div class="field">
		<label class="field__label"><?= Loc::getMessage("MAIN_AUTH_CHD_FIELD_PASS") ?></label>
		<input class="input" type="password" name="<?= $fields["password"] ?>" value="<?= htmlspecialcharsbx($arResult[$fields["password"]]) ?>" maxlength="255" autocomplete="new-password">
	</div>
	<div class="field">
		<label class="field__label"><?= Loc::getMessage("MAIN_AUTH_CHD_FIELD_PASS2") ?></label>
		<input class="input" type="password" name="<?= $fields["confirm_password"] ?>" value="<?= htmlspecialcharsbx($arResult[$fields["confirm_password"]]) ?>" maxlength="255" autocomplete="new-password">
	</div>

	<?php if ($arResult["CAPTCHA_CODE"]): ?>
		<input type="hidden" name="captcha_sid" value="<?= htmlspecialcharsbx($arResult["CAPTCHA_CODE"]) ?>">
		<div class="field">
			<label class="field__label"><?= Loc::getMessage("MAIN_AUTH_CHD_FIELD_CAPTCHA") ?></label>
			<img src="/bitrix/tools/captcha.php?captcha_sid=<?= htmlspecialcharsbx($arResult["CAPTCHA_CODE"]) ?>" width="180" height="40" alt="CAPTCHA">
			<input class="input" type="text" name="captcha_word" maxlength="50" value="" autocomplete="off">
		</div>
	<?php endif; ?>

	<button type="submit" class="btn btn--gold" name="<?= $fields["action"] ?>"><?= Loc::getMessage("MAIN_AUTH_CHD_FIELD_SUBMIT") ?></button>

	<?php if (!empty($arResult["GROUP_POLICY"]["PASSWORD_REQUIREMENTS"])): ?>
		<div class="auth-note"><?= $arResult["GROUP_POLICY"]["PASSWORD_REQUIREMENTS"] ?></div>
	<?php endif; ?>

	<?php if ($arResult["AUTH_AUTH_URL"]): ?>
		<p class="auth-form__link">
			<a href="<?= $arResult["AUTH_AUTH_URL"] ?>"><?= Loc::getMessage("MAIN_AUTH_CHD_URL_AUTH_URL") ?></a>
		</p>
	<?php endif; ?>
</form>
