<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

if ($arResult["AUTHORIZED"]) {
	echo Loc::getMessage("MAIN_AUTH_PWD_SUCCESS");
	return;
}
?>
<h2 class="auth-form__title"><?= Loc::getMessage("MAIN_AUTH_PWD_HEADER") ?></h2>
<p class="auth-form__hint"><?= Loc::getMessage("MAIN_AUTH_PWD_NOTE") ?></p>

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
		<label class="field__label"><?= Loc::getMessage("MAIN_AUTH_PWD_FIELD_LOGIN") ?></label>
		<input class="input" type="text" name="<?= $arResult["FIELDS"]["login"] ?>" maxlength="255" value="<?= htmlspecialcharsbx($arResult["LAST_LOGIN"]) ?>" autocomplete="username">
		<p class="auth-form__hint auth-form__hint--inline"><?= Loc::getMessage("MAIN_AUTH_PWD_OR") ?></p>
	</div>
	<div class="field">
		<label class="field__label"><?= Loc::getMessage("MAIN_AUTH_PWD_FIELD_EMAIL") ?></label>
		<input class="input" type="email" name="<?= $arResult["FIELDS"]["email"] ?>" maxlength="255" value="" autocomplete="email">
	</div>

	<?php if ($arResult["CAPTCHA_CODE"]): ?>
		<input type="hidden" name="captcha_sid" value="<?= htmlspecialcharsbx($arResult["CAPTCHA_CODE"]) ?>">
		<div class="field">
			<label class="field__label"><?= Loc::getMessage("MAIN_AUTH_PWD_FIELD_CAPTCHA") ?></label>
			<img src="/bitrix/tools/captcha.php?captcha_sid=<?= htmlspecialcharsbx($arResult["CAPTCHA_CODE"]) ?>" width="180" height="40" alt="CAPTCHA">
			<input class="input" type="text" name="captcha_word" maxlength="50" value="" autocomplete="off">
		</div>
	<?php endif; ?>

	<button type="submit" class="btn btn--gold" name="<?= $arResult["FIELDS"]["action"] ?>"><?= Loc::getMessage("MAIN_AUTH_PWD_FIELD_SUBMIT") ?></button>

	<?php if ($arResult["AUTH_AUTH_URL"]): ?>
		<p class="auth-form__link">
			<a href="<?= $arResult["AUTH_AUTH_URL"] ?>"><?= Loc::getMessage("MAIN_AUTH_PWD_URL_AUTH_URL") ?></a>
		</p>
	<?php endif; ?>
</form>
