<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

if (!empty($arResult["ERRORS"])) {
	foreach ($arResult["ERRORS"] as $code => $error) {
		if ($code !== $this->__component::E_NOT_AUTHORIZED) {
			ShowError($error);
		}
	}
	return;
}

if (empty($arResult["PROFILES"])) {
	?>
	<div class="account-empty">
		<p>Сохранённых адресов пока нет. Они появятся после оформления заказа.</p>
	</div>
	<?php
	return;
}
?>
<div class="profile-list">
	<?php foreach ($arResult["PROFILES"] as $profile): ?>
		<div class="profile-list__item">
			<div class="profile-list__name"><?=htmlspecialcharsbx($profile["NAME"])?></div>
			<div class="profile-list__meta">
				<?=htmlspecialcharsbx($profile["PERSON_TYPE"]["NAME"] ?? "")?>
				<?php if (!empty($profile["DATE_UPDATE"])): ?>
					· обновлён <?=htmlspecialcharsbx($profile["DATE_UPDATE"])?>
				<?php endif; ?>
			</div>
			<div class="profile-list__actions">
				<a href="<?=htmlspecialcharsbx($profile["URL_TO_DETAIL"])?>" class="btn btn--outline">Изменить</a>
				<?php if (!empty($profile["URL_TO_DELETE"])): ?>
					<a href="<?=htmlspecialcharsbx($profile["URL_TO_DELETE"])?>" class="btn btn--outline">Удалить</a>
				<?php endif; ?>
			</div>
		</div>
	<?php endforeach; ?>
</div>
<?php if (!empty($arResult["NAV_STRING"])): ?>
	<div class="account-pagination"><?=$arResult["NAV_STRING"]?></div>
<?php endif; ?>
