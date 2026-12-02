<?php
/**
 * IL MENU NELLA BARRA: si vede dal desktop (1200px).
 *
 * Le voci arrivano dalla bacheca: Aspetto > Menu, posizione "Menu principale".
 * Dietro le voci c'è un solo rettangolo arancio che scorre da una all'altra
 * (CSS: css/testata.css "Il menu", JS: js/moi.js).
 * La voce della pagina in cui ci si trova ha aria-current: è quella gialla.
 * Figma: 3 Organismi/Navigazione/Menu desktop
 */

defined( 'ABSPATH' ) || exit;
?>
<nav class="testata-menu" aria-label="<?php esc_attr_e( 'Principale', 'moi' ); ?>">
	<?php moi_menu_principale( 'testata-voci' ); ?>
</nav>
