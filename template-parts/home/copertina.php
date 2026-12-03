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
 * Il campo di moduli è una decorazione (alt vuoto), uno per ogni schermo,
 * tutti dal Figma ("Campo poster"):
 *   img/pattern/copertina-campo-mobile.svg   telefono: una fascia in fondo
 *   img/pattern/copertina-campo-tablet.svg   da 768px: dietro a tutta la copertina
 *   img/pattern/copertina-campo.svg          da 1024px
 * I moduli respirano: js/campo.js legge l'SVG scelto e lo ridisegna su una
 * tela, con ogni modulo che cresce e cala (data-campo="copertina"). Con
 * "Ferma movimento" resta l'immagine ferma.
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
			<p class="home-copertina-workshop"><?php echo esc_html( moi_testo( 'sito', 'sottotitolo' ) ); ?></p>
			<p class="home-copertina-periodo"><?php echo esc_html( moi_periodo() ); ?></p>
		</div>

	</div>

	<?php // <picture> sceglie l'immagine giusta per lo schermo: il browser ne scarica una sola ?>
	<picture class="home-copertina-sfondo">
		<source media="(min-width: 1024px)" srcset="<?php echo esc_url( $cartella . 'copertina-campo.svg' ); ?>" width="1440" height="480">
		<source media="(min-width: 768px)" srcset="<?php echo esc_url( $cartella . 'copertina-campo-tablet.svg' ); ?>" width="834" height="480">
		<img class="home-copertina-campo" data-campo="copertina" src="<?php echo esc_url( $cartella . 'copertina-campo-mobile.svg' ); ?>" alt="" width="390" height="90" decoding="async">
	</picture>

</section>
