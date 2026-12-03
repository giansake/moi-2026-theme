<?php
/**
 * I BOTTONI A DESTRA DELLA BARRA: lente, modo scuro, lingue, "Menu".
 *
 * La lente apre la barra di ricerca (cerca.php).
 * La luna passa al modo scuro, il sole torna al chiaro (js/moi.js, punto 6).
 * Il bottone è nascosto (hidden) finché JS non lo accende: senza JS non
 * farebbe nulla. aria-pressed="true" vuol dire "modo scuro acceso".
 * Le lingue si vedono qui solo dal desktop: sotto stanno nel pannello "Menu".
 * "Menu" si vede sotto i 1200px e apre il pannello (menu-mobile.php).
 * data-bs-toggle e data-bs-target sono di Bootstrap: dicono cosa aprire.
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="testata-azioni">

	<button class="testata-bottone testata-bottone-icona" type="button" data-bs-toggle="modal" data-bs-target="#cerca" aria-haspopup="dialog">
		<?php moi_icona( 'lente' ); ?>
		<span class="visually-hidden"><?php esc_html_e( 'Cerca', 'moi' ); ?></span>
	</button>

	<button class="testata-bottone testata-bottone-icona testata-modo" type="button" aria-pressed="false" hidden>
		<?php moi_icona( 'luna' ); ?>
		<?php moi_icona( 'sole' ); ?>
		<span class="visually-hidden"><?php esc_html_e( 'Modo scuro', 'moi' ); ?></span>
	</button>

	<?php get_template_part( 'template-parts/testata/lingue', null, array( 'classe' => 'testata-lingue' ) ); ?>

	<?php // aria-expanded dice se il pannello è aperto: lo aggiorna js/moi.js, e il CSS colora il bottone di giallo ?>
	<button class="testata-bottone testata-apri-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu-mobile" aria-controls="menu-mobile" aria-expanded="false">
		<?php moi_icona( 'menu' ); ?>
		<?php esc_html_e( 'Menu', 'moi' ); ?>
	</button>

</div>
