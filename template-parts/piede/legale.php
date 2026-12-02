<?php
/**
 * LA RIGA LEGALE in fondo al footer:
 * logo NABA · diritti · Privacy · Cookie · Crediti · "Torna su".
 *
 * I link si gestiscono dalla bacheca, in Aspetto > Menu: posizione
 * "Footer · Legale". Che cosa esce se è vuota: inc/menu.php.
 *
 * CSS: css/piede.css, punto 8   JS: js/moi.js ("Torna su")
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="piede-legale">

	<?php // Il logo è largo il doppio (344x96): così resta nitido sugli schermi ad alta densità ?>
	<img class="piede-logo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/img/logo-naba-bianco.png' ); ?>" alt="<?php esc_attr_e( 'NABA – Nuova Accademia di Belle Arti', 'moi' ); ?>" width="172" height="48" loading="lazy" decoding="async">

	<p class="piede-diritti"><?php esc_html_e( '© 2026 NABA – Nuova Accademia di Belle Arti', 'moi' ); ?></p>

	<?php moi_menu_legale( 'piede-legali' ); ?>

	<?php // Senza JS è un link normale all'inizio della pagina; con JS la pagina risale piano (js/moi.js).
	// Tra il testo e la freccia c'è uno spazio che non va a capo (&nbsp;): uno spazio normale qui sparirebbe ?>
	<a class="piede-su" href="#page"><?php esc_html_e( 'Torna su', 'moi' ); ?>&nbsp;<span aria-hidden="true">↑</span></a>

</div>
