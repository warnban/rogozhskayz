<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @var array $arParams */
/** @var array $arResult */
?>
<div class="feedback-form">
	<?php if (!empty($arResult["ERROR_MESSAGE"])): ?>
		<div class="feedback-form__alert feedback-form__alert--error">
			<?php foreach ($arResult["ERROR_MESSAGE"] as $message): ?>
				<p><?=htmlspecialcharsbx($message)?></p>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ($arResult["OK_MESSAGE"] !== ""): ?>
		<div class="feedback-form__alert feedback-form__alert--ok"><?=htmlspecialcharsbx($arResult["OK_MESSAGE"])?></div>
	<?php endif; ?>

	<form class="feedback-form__body" action="<?=POST_FORM_ACTION_URI?>" method="POST">
		<?=bitrix_sessid_post()?>

		<div class="field">
			<label class="field__label" for="mainFeedback_name">
				<?=GetMessage("MFT_NAME")?>
				<?php if (empty($arParams["REQUIRED_FIELDS"]) || in_array("NAME", $arParams["REQUIRED_FIELDS"], true)): ?><span class="feedback-form__req">*</span><?php endif; ?>
			</label>
			<input
				type="text"
				id="mainFeedback_name"
				name="user_name"
				class="input"
				value="<?=htmlspecialcharsbx($arResult["AUTHOR_NAME"])?>"
				<?php if (empty($arParams["REQUIRED_FIELDS"]) || in_array("NAME", $arParams["REQUIRED_FIELDS"], true)): ?>required<?php endif; ?>
			>
		</div>

		<div class="field">
			<label class="field__label" for="mainFeedback_email">
				<?=GetMessage("MFT_EMAIL")?>
				<?php if (empty($arParams["REQUIRED_FIELDS"]) || in_array("EMAIL", $arParams["REQUIRED_FIELDS"], true)): ?><span class="feedback-form__req">*</span><?php endif; ?>
			</label>
			<input
				type="email"
				id="mainFeedback_email"
				name="user_email"
				class="input"
				value="<?=htmlspecialcharsbx($arResult["AUTHOR_EMAIL"])?>"
				<?php if (empty($arParams["REQUIRED_FIELDS"]) || in_array("EMAIL", $arParams["REQUIRED_FIELDS"], true)): ?>required<?php endif; ?>
			>
		</div>

		<div class="field">
			<label class="field__label" for="mainFeedback_message">
				<?=GetMessage("MFT_MESSAGE")?>
				<?php if (empty($arParams["REQUIRED_FIELDS"]) || in_array("MESSAGE", $arParams["REQUIRED_FIELDS"], true)): ?><span class="feedback-form__req">*</span><?php endif; ?>
			</label>
			<textarea
				class="input feedback-form__textarea"
				id="mainFeedback_message"
				name="MESSAGE"
				rows="5"
				<?php if (empty($arParams["REQUIRED_FIELDS"]) || in_array("MESSAGE", $arParams["REQUIRED_FIELDS"], true)): ?>required<?php endif; ?>
			><?=htmlspecialcharsbx($arResult["MESSAGE"])?></textarea>
		</div>

		<?php if ($arParams["USE_CAPTCHA"] === "Y"): ?>
			<div class="field-row">
				<div class="field">
					<label class="field__label" for="mainFeedback_captcha"><?=GetMessage("MFT_CAPTCHA_CODE")?><span class="feedback-form__req">*</span></label>
					<input type="text" id="mainFeedback_captcha" class="input" name="captcha_word" maxlength="50" value="" required>
				</div>
				<div class="field">
					<label class="field__label"><?=GetMessage("MFT_CAPTCHA")?></label>
					<input type="hidden" name="captcha_sid" value="<?=htmlspecialcharsbx($arResult["capCode"])?>">
					<img class="feedback-form__captcha" src="/bitrix/tools/captcha.php?captcha_sid=<?=urlencode($arResult["capCode"])?>" width="180" height="38" alt="CAPTCHA">
				</div>
			</div>
		<?php endif; ?>

		<input type="hidden" name="PARAMS_HASH" value="<?=htmlspecialcharsbx($arResult["PARAMS_HASH"])?>">
		<button type="submit" name="submit" class="btn btn--gold"><?=GetMessage("MFT_SUBMIT")?></button>
	</form>
</div>
