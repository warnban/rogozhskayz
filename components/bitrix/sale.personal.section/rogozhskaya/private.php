<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
	die();
}

/** @global CMain $APPLICATION */
/** @global CUser $USER */

if ($arParams["SHOW_PRIVATE_PAGE"] !== "Y" && $arParams["USE_PRIVATE_PAGE_TO_AUTH"] !== "Y") {
	LocalRedirect($arParams["SEF_FOLDER"]);
}

require_once $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_helpers.php";

if (!$USER->IsAuthorized() || $arResult["SHOW_LOGIN_FORM"] === "Y") {
	if ($arParams["SET_TITLE"] === "Y") {
		$APPLICATION->SetTitle("Вход");
	}

	rogozhskayaRenderPageHead("Вход", rogozhskayaAccountBreadcrumbs("Вход"));
	?>
	<div class="auth-wrap">
		<div class="auth-card">
			<div class="auth-tabs" id="authTabs">
				<button type="button" class="auth-tab is-active" data-auth="login">Вход</button>
				<button type="button" class="auth-tab" data-auth="register">Регистрация</button>
			</div>
			<div class="auth-form is-active" data-auth-form="login">
				<?php
				if ($arResult["SHOW_FORGOT_PASSWORD_FORM"] === "Y") {
					$APPLICATION->IncludeComponent(
						"bitrix:main.auth.forgotpasswd",
						"rogozhskaya",
						[
							"AUTH_AUTH_URL" => $arResult["PATH_TO_PRIVATE"],
						],
						false
					);
				} elseif ($arResult["SHOW_CHANGE_PASSWORD_FORM"] === "Y") {
					$APPLICATION->IncludeComponent(
						"bitrix:main.auth.changepasswd",
						"rogozhskaya",
						[
							"AUTH_AUTH_URL" => $arResult["PATH_TO_PRIVATE"],
						],
						false
					);
				} else {
					$APPLICATION->IncludeComponent(
						"bitrix:main.auth.form",
						"rogozhskaya",
						[
							"AUTH_FORGOT_PASSWORD_URL" => $arResult["PATH_TO_PASSWORD_RESTORE"],
							"AUTH_REGISTER_URL" => "",
							"AUTH_SUCCESS_URL" => $arResult["AUTH_SUCCESS_URL"],
							"DISABLE_SOCSERV_AUTH" => $arParams["DISABLE_SOCSERV_AUTH"],
						],
						false
					);
				}
				?>
			</div>
			<div class="auth-form" data-auth-form="register">
				<?php
				$APPLICATION->IncludeComponent(
					"bitrix:main.register",
					"rogozhskaya",
					[
						"AUTH" => "Y",
						"REQUIRED_FIELDS" => ["EMAIL", "PASSWORD", "CONFIRM_PASSWORD"],
						"SET_TITLE" => "N",
						"SHOW_FIELDS" => ["NAME", "LAST_NAME", "EMAIL", "PERSONAL_PHONE", "PASSWORD", "CONFIRM_PASSWORD"],
						"SUCCESS_PAGE" => $arResult["AUTH_SUCCESS_URL"],
						"USER_PROPERTY" => [],
						"USE_BACKURL_LINK" => "Y",
					],
					false
				);
				?>
			</div>
		</div>
	</div>
	<?php
	return;
}

if ($arParams["SET_TITLE"] === "Y") {
	$APPLICATION->SetTitle("Профиль");
}

$rogozhskayaAccountTitle = "Профиль";
$rogozhskayaAccountActive = "profile";
$rogozhskayaAccountPaths = [
	"orders" => $arResult["PATH_TO_ORDERS"],
	"profile" => $arResult["PATH_TO_PRIVATE"],
	"addresses" => $arResult["PATH_TO_PROFILE"],
	"favorites" => SITE_DIR . "favorites/",
];
$rogozhskayaAccountBreadcrumbs = rogozhskayaAccountBreadcrumbs("Профиль", "Личный кабинет", $arResult["PATH_TO_ORDERS"]);

include $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_begin.php";

$APPLICATION->IncludeComponent(
	"bitrix:main.profile",
	"rogozhskaya",
	[
		"SET_TITLE" => "N",
		"AJAX_MODE" => $arParams["AJAX_MODE_PRIVATE"],
		"SEND_INFO" => $arParams["SEND_INFO_PRIVATE"],
		"CHECK_RIGHTS" => $arParams["CHECK_RIGHTS_PRIVATE"],
		"EDITABLE_EXTERNAL_AUTH_ID" => $arParams["EDITABLE_EXTERNAL_AUTH_ID"],
		"DISABLE_SOCSERV_AUTH" => $arParams["DISABLE_SOCSERV_AUTH"],
	],
	$component
);

include $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/account_end.php";
