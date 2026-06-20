<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$dir = SITE_DIR;
$curPage = $APPLICATION->GetCurPage(false);
$isHome = ($curPage === "/" || $curPage === "/index.php");
$isFavorites = (strpos($curPage, "/favorites") === 0);
$bodyClass = $APPLICATION->GetProperty("body_class", "page-default");
if ($bodyClass === "page-default" && preg_match('#^/catalog/[^/]+/[^/?]+/?$#', $curPage)) {
	$bodyClass = "page-product";
} elseif ($bodyClass === "page-default" && strpos($curPage, "/catalog/") === 0) {
	$bodyClass = "page-catalog";
}
?>
		</main>
	</div>
</div>

<footer class="footer">
	<div class="container">
		<div class="footer__grid">
			<div class="footer__col">
				<div class="footer__logo">☦ Рогожская Лавка</div>
				<p>Старообрядческий интернет-магазин. Иконы, книги, церковная утварь и всё необходимое для молитвы и православного дома.</p>
			</div>
			<div class="footer__col">
				<h4>Каталог</h4>
				<a href="<?=$dir?>catalog/ikony/">Иконы</a>
				<a href="<?=$dir?>catalog/knigi/">Книги</a>
				<a href="<?=$dir?>catalog/svechi/">Свечи и ладан</a>
				<a href="<?=$dir?>catalog/kresty/">Нательные кресты</a>
			</div>
			<div class="footer__col">
				<h4>Покупателям</h4>
				<a href="<?=$dir?>about/delivery/">Доставка и оплата</a>
				<a href="<?=$dir?>sale/">Скидки</a>
				<a href="<?=$dir?>about/">О нас</a>
				<a href="<?=$dir?>about/contacts/">Контакты</a>
			</div>
			<div class="footer__col footer__contacts">
				<h4>Контакты</h4>
				<a href="tel:+74957400603"><svg class="icon" viewBox="0 0 24 24" style="width:16px;height:16px;color:var(--gold)"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg> +7 (495) 740-06-03</a>
				<a href="mailto:shop@rogozhskaya-lavka.ru"><svg class="icon" viewBox="0 0 24 24" style="width:16px;height:16px;color:var(--gold)"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg> shop@rogozhskaya-lavka.ru</a>
			</div>
		</div>
	</div>
	<div class="footer__bottom">© <?=date("Y")?> Рогожская Лавка. Все права защищены.</div>
</footer>

<div class="overlay" id="overlay"></div>
<aside class="drawer" id="drawer">
	<div class="drawer__head">
		<span class="drawer__logo">☦ Рогожская Лавка</span>
		<button class="drawer__close" id="drawerClose" aria-label="Закрыть" type="button"><svg class="icon" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
	</div>
	<nav class="drawer__nav">
		<a href="<?=$dir?>">Главная</a>
		<a href="<?=$dir?>catalog/">Каталог</a>
		<a href="<?=$dir?>about/">О нас</a>
		<a href="<?=$dir?>sale/">Скидки</a>
		<a href="<?=$dir?>about/delivery/">Доставка</a>
	</nav>
	<nav class="catmenu" id="drawerCatalog">
		<div class="sidebar__title" style="color:var(--gold-bright)"><a href="<?=$dir?>catalog/" style="color:inherit">Каталог</a></div>
		<?php require $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/catalog_drawer_menu.php"; ?>
	</nav>
</aside>

<nav class="bottom-nav">
	<a href="<?=$dir?>" class="bottom-nav__item<?=$isHome ? " is-active" : ""?>"><svg class="icon" viewBox="0 0 24 24"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/></svg>Главная</a>
	<a href="<?=$dir?>catalog/" class="bottom-nav__item"><svg class="icon" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>Каталог</a>
	<a href="<?=$dir?>favorites/" class="bottom-nav__item<?=$isFavorites ? " is-active" : ""?>"><svg class="icon" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>Избранное</a>
	<?php
	$rogozhskayaCartPlacement = "bottom";
	require $_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/include/cart_line.php";
	?>
	<a href="<?=$dir?>personal/" class="bottom-nav__item"><svg class="icon" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Профиль</a>
</nav>

</body>
</html>
