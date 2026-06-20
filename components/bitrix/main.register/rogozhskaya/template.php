<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @global CUser $USER */

global $USER;

if ($USER->IsAuthorized()) {
	echo "<p>Вы уже авторизованы.</p>";
	return;
}

if (!empty($arResult["ERRORS"])) {
	?>
	<div class="auth-alert auth-alert--error">
		<?php
		foreach ($arResult["ERRORS"] as $key => $error) {
			if (intval($key) === 0 && $key !== 0) {
				$error = str_replace("#FIELD_NAME#", "&quot;" . GetMessage("REGISTER_FIELD_" . $key) . "&quot;", $error);
			}
			echo htmlspecialcharsbx($error) . "<br>";
		}
		?>
	</div>
	<?php
} elseif ($arResult["USE_EMAIL_CONFIRMATION"] === "Y") {
	?>
	<p class="auth-form__hint"><?= GetMessage("REGISTER_EMAIL_WILL_BE_SENT") ?></p>
	<?php
	return;
}

if ($arResult["SHOW_SMS_FIELD"] === true) {
	include __DIR__ . "/../.default/template.php";
	return;
}
?>
<h2 class="auth-form__title">Создать аккаунт</h2>
<p class="auth-form__hint">Регистрация займёт меньше минуты.</p>

<form method="post" action="<?= POST_FORM_ACTION_URI ?>" name="regform" enctype="multipart/form-data">
	<?php if ($arResult["BACKURL"] <> ""): ?>
		<input type="hidden" name="backurl" value="<?= htmlspecialcharsbx($arResult["BACKURL"]) ?>">
	<?php endif; ?>

	<?php foreach ($arResult["SHOW_FIELDS"] as $field): ?>
		<?php
		if ($field === "AUTO_TIME_ZONE" || $field === "TIME_ZONE" || $field === "LOGIN") {
			continue;
		}
		$label = GetMessage("REGISTER_FIELD_" . $field);
		$required = ($arResult["REQUIRED_FIELDS_FLAGS"][$field] ?? "") === "Y";
		?>
		<div class="field">
			<label class="field__label"><?= htmlspecialcharsbx($label) ?><?php if ($required): ?> *<?php endif; ?></label>
			<?php if ($field === "PASSWORD" || $field === "CONFIRM_PASSWORD"): ?>
				<input class="input" type="password" name="REGISTER[<?= $field ?>]" value="<?= htmlspecialcharsbx($arResult["VALUES"][$field] ?? "") ?>" autocomplete="<?= $field === "PASSWORD" ? "new-password" : "new-password" ?>">
			<?php else: ?>
				<input class="input" type="text" name="REGISTER[<?= $field ?>]" value="<?= htmlspecialcharsbx($arResult["VALUES"][$field] ?? "") ?>" autocomplete="<?= $field === "EMAIL" ? "email" : "off" ?>">
			<?php endif; ?>
		</div>
	<?php endforeach; ?>

	<?php if (in_array("LOGIN", $arResult["SHOW_FIELDS"], true) && in_array("EMAIL", $arResult["SHOW_FIELDS"], true)): ?>
		<input type="hidden" name="REGISTER[LOGIN]" id="registerLoginHidden" value="<?= htmlspecialcharsbx($arResult["VALUES"]["LOGIN"] ?? "") ?>">
	<?php endif; ?>

	<?php if ($arResult["USE_CAPTCHA"] === "Y"): ?>
		<input type="hidden" name="captcha_sid" value="<?= htmlspecialcharsbx($arResult["CAPTCHA_CODE"]) ?>">
		<div class="field">
			<label class="field__label"><?= GetMessage("REGISTER_CAPTCHA_PROMT") ?> *</label>
			<img src="/bitrix/tools/captcha.php?captcha_sid=<?= htmlspecialcharsbx($arResult["CAPTCHA_CODE"]) ?>" width="180" height="40" alt="CAPTCHA">
			<input class="input" type="text" name="captcha_word" maxlength="50" value="" autocomplete="off">
		</div>
	<?php endif; ?>

	<button type="submit" class="btn btn--gold" name="register_submit_button" value="Y"><?= GetMessage("AUTH_REGISTER") ?></button>
</form>
<?php if (in_array("LOGIN", $arResult["SHOW_FIELDS"], true) && in_array("EMAIL", $arResult["SHOW_FIELDS"], true)): ?>
<script>
(function () {
	var email = document.querySelector('form[name="regform"] input[name="REGISTER[EMAIL]"]');
	var login = document.getElementById("registerLoginHidden");
	if (!email || !login) return;
	var sync = function () { login.value = email.value.trim(); };
	email.addEventListener("input", sync);
	email.form.addEventListener("submit", sync);
	sync();
})();
</script>
<?php endif; ?>
<div class="auth-note">Регистрируясь, вы соглашаетесь с условиями обработки персональных данных.</div>
