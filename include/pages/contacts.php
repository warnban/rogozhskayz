<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

global $APPLICATION;
?>
<div class="prose">
	<div class="info-cards">
		<div class="info-card">
			<div class="info-card__icon"><svg class="icon" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg></div>
			<h3>Телефон</h3>
			<p><a href="tel:+74957400603" style="color:var(--bordo)">+7 (495) 740-06-03</a></p>
		</div>
		<div class="info-card">
			<div class="info-card__icon"><svg class="icon" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></div>
			<h3>Электронная почта</h3>
			<p><a href="mailto:shop@rogozhskaya-lavka.ru" style="color:var(--bordo)">shop@rogozhskaya-lavka.ru</a></p>
		</div>
		<div class="info-card">
			<div class="info-card__icon"><svg class="icon" viewBox="0 0 24 24"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
			<h3>Адрес</h3>
			<p>Москва, Рогожский посёлок<br>Самовывоз из лавки — бесплатно</p>
		</div>
	</div>

	<h2>Как добраться</h2>
	<div class="contacts-map">
		<iframe
			title="Карта — Рогожский посёлок, Москва"
			src="https://yandex.ru/map-widget/v1/?ll=37.681000%2C55.739000&amp;z=15&amp;pt=37.681000%2C55.739000%2Cpm2rdm"
			width="100%"
			height="360"
			frameborder="0"
			allowfullscreen="true"
			loading="lazy"></iframe>
	</div>

	<h2>Задать вопрос</h2>
	<p>Напишите нам — ответим в рабочее время в будние дни.</p>

	<?php
	$APPLICATION->IncludeComponent(
		"bitrix:main.feedback",
		"rogozhskaya",
		[
			"EMAIL_TO" => "shop@rogozhskaya-lavka.ru",
			"EVENT_MESSAGE_ID" => [],
			"OK_TEXT" => "Спасибо, ваше сообщение принято. Мы свяжемся с вами в ближайшее время.",
			"REQUIRED_FIELDS" => ["NAME", "EMAIL", "MESSAGE"],
			"USE_CAPTCHA" => "Y",
		],
		false,
		["HIDE_ICONS" => "Y"]
	);
	?>
</div>
