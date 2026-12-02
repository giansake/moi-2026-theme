<?php
/**
 * IL PROGETTO · RACCONTI: la chiusura della pagina. Una sola azione
 * principale ("Leggi i racconti", l'elenco dei workshop) e una secondaria
 * ("Sfoglia l'archivio", le edizioni passate).
 *
 * CSS: css/progetto.css, punto 5 "Racconti"
 */

defined( 'ABSPATH' ) || exit;

// La pagina "Archivio" nella lingua in cui si legge (template "MOI Archivio")
$archivio = moi_pagina_archivio();
?>
<section class="progetto-sezione progetto-racconti" id="racconti" aria-labelledby="racconti-titolo">

	<div class="progetto-intestazione">
		<p class="progetto-occhiello"><?php esc_html_e( 'Ottanta workshop, ottanta racconti', 'moi' ); ?></p>
		<h2 class="progetto-titolo" id="racconti-titolo"><?php esc_html_e( 'La fantasia, raccontata giorno per giorno', 'moi' ); ?></h2>
	</div>

	<p class="progetto-azioni">
		<a class="bottone bottone-pieno" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>"><?php esc_html_e( 'Leggi i racconti', 'moi' ); ?></a>
		<?php if ( $archivio ) : ?>
			<a class="bottone bottone-vuoto" href="<?php echo esc_url( get_permalink( $archivio ) ); ?>"><?php esc_html_e( 'Sfoglia l’archivio', 'moi' ); ?></a>
		<?php endif; ?>
	</p>

</section>
