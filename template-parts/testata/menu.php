<?php
/**
 * IL MENU NELLA BARRA: si vede dal desktop (1200px).
 *
 * Le voci arrivano dalla bacheca: Aspetto > Menu, posizione "Menu principale".
 * Dietro le voci viaggia una sola scia arancio che segue il mouse e il Tab,
 * e la voce cliccata si riempie di giallo da sinistra: il movimento è di
 * Loveth Redaelli (CSS: css/testata.css "La scia arancio", JS: js/moi.js
 * punto 1). La voce della pagina in cui ci si trova ha aria-current: è
 * quella gialla.
 * Figma: 3 Organismi/Navigazione/Menu desktop
 */

defined( 'ABSPATH' ) || exit;
?>
<nav class="testata-menu" aria-label="<?php esc_attr_e( 'Principale', 'moi' ); ?>">
	<?php moi_menu_principale( 'testata-voci' ); ?>
</nav>
