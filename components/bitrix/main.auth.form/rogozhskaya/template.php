<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

if ($arResult["AUTHORIZED"]) {
	echo Loc::getMessage("MAIN_AUTH_FORM_SUCCESS");
	return;
}
?>
<h2 class="auth-form__title">С возвращением</h2>
<p class="auth-form__hint">Войдите, чтобы видеть историю заказов и избранное.</p>

<?php if ($arResult["ERRORS"]): ?>
	<div class="auth-alert auth-alert--error">
		<?php foreach ($arResult["ERRORS"] as $error) {
			echo htmlspecialcharsbx($error);
		} ?>
	</div>
<?php endif; ?>

<form name="<?= $arResult["FORM_ID"] ?>" method="post" action="<?= POST_FORM_ACTION_URI ?>">
	<div class="field">
		<label class="field__label"><?= Loc::getMessage("MAIN_AUTH_FORM_FIELD_LOGIN") ?></label>
		<input class="input" type="text" name="<?= $arResult["FIELDS"]["login"] ?>" maxlength="255" value="<?= htmlspecialcharsbx($arResult["LAST_LOGIN"]) ?>" autocomplete="username">
	</div>
	<div class="field">
		<label class="field__label"><?= Loc::getMessage("MAIN_AUTH_FORM_FIELD_PASS") ?></label>
		<input class="input" type="password" name="<?= $arResult["FIELDS"]["password"] ?>" maxlength="255" autocomplete="current-password">
	</div>

	<?php if ($arResult["CAPTCHA_CODE"]): ?>
		<input type="hidden" name="captcha_sid" value="<?= htmlspecialcharsbx($arResult["CAPTCHA_CODE"]) ?>">
		<div class="field">
			<label class="field__label"><?= Loc::getMessage("MAIN_AUTH_FORM_FIELD_CAPTCHA") ?></label>
			<img src="/bitrix/tools/captcha.php?captcha_sid=<?= htmlspecialcharsbx($arResult["CAPTCHA_CODE"]) ?>" width="180" height="40" alt="CAPTCHA">
			<input class="input" type="text" name="captcha_word" maxlength="50" value="" autocomplete="off">
		</div>
	<?php endif; ?>

	<?php if ($arResult["STORE_PASSWORD"] === "Y"): ?>
		<label class="auth-check">
			<input type="checkbox" name="<?= $arResult["FIELDS"]["remember"] ?>" value="Y">
			<span><?= Loc::getMessage("MAIN_AUTH_FORM_FIELD_REMEMBER") ?></span>
		</label>
	<?php endif; ?>

	<button type="submit" class="btn btn--gold" name="<?= $arResult["FIELDS"]["action"] ?>"><?= Loc::getMessage("MAIN_AUTH_FORM_FIELD_SUBMIT") ?></button>

	<?php if ($arResult["AUTH_FORGOT_PASSWORD_URL"]): ?>
		<p class="auth-form__link">
			<a href="<?= $arResult["AUTH_FORGOT_PASSWORD_URL"] ?>"><?= Loc::getMessage("MAIN_AUTH_FORM_URL_FORGOT_PASSWORD") ?></a>
		</p>
	<?php endif; ?>
</form>

<div class="auth-divider">или</div>
<a href="<?= SITE_DIR ?>catalog/" class="btn btn--outline">Продолжить как гость</a>
<div class="auth-note">При оформлении заказа гостем личный кабинет создаётся автоматически — пароль придёт на указанную почту.</div>
