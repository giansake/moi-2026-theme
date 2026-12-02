<?php
/**
 * Template Name: MOI Tema
 * Template Post Type: page
 *
 * LA PAGINA DI UN TEMA: tutti i workshop di uno dei 10 temi.
 * Indirizzi: /temi/nuove-nature/, in inglese /en/themes/new-natures/.
 *
 * Quale tema mostra lo dice il campo "Tema" della pagina (nella colonna a
 * destra dell'editor). Il testo sotto il titolo è il contenuto della pagina.
 * Se il campo è vuoto la pagina è l'indice dei temi: è la pagina "Temi"
 * (/temi/), che mostra tutti e dieci. Le pagine le crea setup/pagine-dei-temi.php.
 *
 * La pagina è fatta di pezzi, ognuno con il suo file in template-parts/tema/:
 *   apertura   occhiello, nome del tema, testo e il campo di moduli del tema
 *   racconti   "I 4 workshop del tema": i chip delle lingue e le card
 *   altri      "Gli altri 9 temi" (nella pagina "Temi": tutti e 10)
 *
 * La classe "tema-07" su <main> dice al CSS di che tema è la pagina.
 *
 * CSS: css/tema.css (la pagina), css/componenti.css (card, chip, tessere, simbolo)
 * JS: js/tema.js (i chip delle lingue, senza ricaricare la pagina)
 * Design: "Tema 07 · Nuove nature · Desktop 1440 · Light" (non è nel Figma).
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<?php while ( have_posts() ) : ?>
	<?php
	the_post();

	// Il tema della pagina e il suo numero, sempre con due cifre: "tema-07".
	// Nella pagina "Temi" il tema non c'è: nessuna classe
	$tema        = moi_tema_della_pagina();
	$numero      = moi_numero_tema( $tema );
	$classe_tema = $numero ? ' tema-' . sprintf( '%02d', $numero ) : ' tema-indice';

	// I pezzi ricevono il tema e i suoi workshop, così la ricerca si fa una volta sola
	$pezzi = array(
		'tema'     => $tema,
		'workshop' => moi_workshop_del_tema( $tema ),
	);
	?>

	<main class="tema-pagina<?php echo esc_attr( $classe_tema ); ?>">

		<?php get_template_part( 'template-parts/tema/apertura', null, $pezzi ); ?>

		<?php if ( $tema ) : ?>
			<?php get_template_part( 'template-parts/tema/racconti', null, $pezzi ); ?>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/tema/altri', null, $pezzi ); ?>

	</main>

<?php endwhile; ?>

<?php
get_footer();
