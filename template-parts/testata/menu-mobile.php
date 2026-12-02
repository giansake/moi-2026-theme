<?php
/**
 * IL MENU DEL TELEFONO (e del tablet): un pannello che scende da sotto la barra.
 *
 * Lo apre il bottone "Menu" (azioni.php), sotto i 1200px.
 * È un "offcanvas" di Bootstrap: velo dietro, il tasto Esc lo chiude, il Tab
 * resta dentro e alla chiusura si torna sul bottone "Menu".
 * Dentro: "Chiudi", le stesse voci del menu della barra, le lingue.
 * Figma: 3 Organismi/Navigazione/Menu mobile aperto
 * CSS: css/testata.css "Il menu del telefono"   JS: js/moi.js
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="offcanvas offcanvas-top menu-mobile" id="menu-mobile" tabindex="-1" aria-labelledby="menu-mobile-titolo">

	<h2 class="visually-hidden" id="menu-mobile-titolo"><?php esc_html_e( 'Menu', 'moi' ); ?></h2>

	<button class="bottone-chiudi menu-mobile-chiudi" type="button" data-bs-dismiss="offcanvas">
		<?php esc_html_e( 'Chiudi', 'moi' ); ?> <span aria-hidden="true">×</span>
	</button>

	<nav aria-label="<?php esc_attr_e( 'Principale', 'moi' ); ?>">
		<?php moi_menu_principale( 'menu-mobile-voci' ); ?>
	</nav>

	<?php get_template_part( 'template-parts/testata/lingue', null, array( 'classe' => 'menu-mobile-lingue' ) ); ?>

</div>
