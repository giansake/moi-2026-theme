<?php
/**
 * HOME · LA COPERTINA: il titolo "Matter of Identity 2026", "Intensive
 * workshop", le date, e il campo di moduli del poster.
 *
 * Il titolo è un disegno (img/titolo-moi-2026.svg), ma non è un'immagine
 * normale: è un riquadro del colore del testo ritagliato con la forma del
 * disegno (CSS mask, come le icone). Così segue da solo il modo chiaro e il
 * modo scuro. Chi usa un lettore di schermo sente il testo nascosto accanto.
 *
 * Il campo di moduli è una decorazione (alt vuoto). Per ora è un'immagine
 * ferma, una per ogni schermo:
 *   img/pattern/copertina-campo-mobile.svg   telefono: una fascia in fondo
 *   img/pattern/copertina-campo-tablet.png   da 768px: dietro a tutta la copertina
 *   img/pattern/copertina-campo.png          da 1024px
 *
 * Le date arrivano da inc/edizione.php: moi_periodo() scrive "30 nov – 4 dic".
 *
 * CSS: css/home.css, punto 2 "La copertina"
 */

defined( 'ABSPATH' ) || exit;

$cartella = get_stylesheet_directory_uri() . '/img/pattern/';
?>
<section class="home-copertina">

	<div class="home-copertina-contenuto">

		<h1 class="home-copertina-titolo">
			<span class="visually-hidden">Matter of Identity 2026</span>
			<span class="home-copertina-lettering" aria-hidden="true"></span>
		</h1>

		<div class="home-copertina-date">
			<p class="home-copertina-workshop"><?php esc_html_e( 'Intensive workshop', 'moi' ); ?></p>
			<p class="home-copertina-periodo"><?php echo esc_html( moi_periodo() ); ?></p>
		</div>

	</div>

	<?php // <picture> sceglie l'immagine giusta per lo schermo: il browser ne scarica una sola ?>
	<picture class="home-copertina-sfondo">
		<source media="(min-width: 1024px)" srcset="<?php echo esc_url( $cartella . 'copertina-campo.png' ); ?>" width="1440" height="480">
		<source media="(min-width: 768px)" srcset="<?php echo esc_url( $cartella . 'copertina-campo-tablet.png' ); ?>" width="834" height="480">
		<img class="home-copertina-campo" src="<?php echo esc_url( $cartella . 'copertina-campo-mobile.svg' ); ?>" alt="" width="390" height="90" decoding="async">
	</picture>

</section>
