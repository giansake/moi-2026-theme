<?php
/**
 * TORNA SU: la casella con la freccia che resta in basso a destra mentre
 * si scorre, e riporta all'inizio della pagina.
 *
 * Si usa così, in fondo a un template (per ora solo nella Home):
 *
 *   get_template_part( 'template-parts/componenti/torna-su' );
 *
 * All'inizio non si vede: la mostra js/moi.js dopo uno schermo di
 * scorrimento, e la nasconde quando arriva il footer, che ha già il suo
 * "Torna su". Senza JS resta nascosta.
 *
 * La freccia è fatta di 8 quadratini. "--i" è il loro ordine, dalla punta
 * allo stelo: col mouse sopra salgono uno dopo l'altro.
 * La casella non ha testo: quello che fa lo dice aria-label.
 *
 * CSS: css/componenti.css, punto 9 "Torna su"   JS: js/moi.js, punto 5
 */

defined( 'ABSPATH' ) || exit;
?>
<a class="torna-su" href="#page" aria-label="<?php esc_attr_e( 'Torna all’inizio della pagina', 'moi' ); ?>">
	<svg class="torna-su-freccia" width="30" height="24" viewBox="0 0 30 24" fill="currentColor" aria-hidden="true" focusable="false">
		<rect style="--i: 0" x="12" y="0" width="6" height="6" />
		<rect style="--i: 1" x="6" y="6" width="6" height="6" />
		<rect style="--i: 2" x="12" y="6" width="6" height="6" />
		<rect style="--i: 3" x="18" y="6" width="6" height="6" />
		<rect style="--i: 4" x="0" y="12" width="6" height="6" />
		<rect style="--i: 5" x="12" y="12" width="6" height="6" />
		<rect style="--i: 6" x="24" y="12" width="6" height="6" />
		<rect style="--i: 7" x="12" y="18" width="6" height="6" />
	</svg>
</a>
