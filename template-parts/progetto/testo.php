<?php
/**
 * IL PROGETTO · IL TESTO: il testo dell'edizione, di Guido Tattoni e
 * Simone Domenico Liscio. Si vedono una frase scelta, gli autori e un
 * riassunto; il testo completo (il contenuto della pagina, nell'editor) si
 * apre con "Leggi tutto il testo". È un <details>: funziona anche senza
 * JavaScript, e chi cerca nella pagina (Cmd+F) lo trova anche chiuso.
 *
 * Riceve da page-templates/template-progetto.php:
 *   citazione   la frase scelta dal testo
 *   autori      chi lo firma, con il ruolo
 *   riassunto   due righe su che cosa dice
 *
 * CSS: css/progetto.css, punto 4 "Il testo"
 */

defined( 'ABSPATH' ) || exit;

$citazione = isset( $args['citazione'] ) ? $args['citazione'] : '';
$autori    = isset( $args['autori'] ) ? $args['autori'] : '';
$riassunto = isset( $args['riassunto'] ) ? $args['riassunto'] : '';
?>
<section class="progetto-sezione progetto-testo" id="testo" aria-labelledby="testo-titolo">

	<div class="progetto-intestazione">
		<p class="progetto-occhiello"><?php echo esc_html( moi_testo( 'progetto', 'testo_occhiello' ) ); ?></p>
		<h2 class="progetto-titolo" id="testo-titolo"><?php echo esc_html( moi_testo( 'progetto', 'testo_titolo' ) ); ?></h2>
	</div>

	<?php if ( $citazione ) : ?>
		<blockquote class="progetto-citazione">
			<p>«<?php echo esc_html( trim( $citazione, '«»"“” ' ) ); ?>»</p>
		</blockquote>
	<?php endif; ?>

	<?php if ( $autori ) : ?>
		<p class="progetto-autori"><?php echo esc_html( $autori ); ?></p>
	<?php endif; ?>

	<?php if ( $riassunto ) : ?>
		<p class="progetto-riassunto"><?php echo esc_html( $riassunto ); ?></p>
	<?php endif; ?>

	<?php if ( get_the_content() ) : ?>
		<details class="progetto-completo">
			<summary class="bottone bottone-vuoto">
				<span class="progetto-completo-apri"><?php esc_html_e( 'Leggi tutto il testo', 'moi' ); ?></span>
				<span class="progetto-completo-chiudi"><?php esc_html_e( 'Chiudi il testo', 'moi' ); ?></span>
			</summary>
			<div class="progetto-completo-testo">
				<?php the_content(); ?>
			</div>
		</details>
	<?php endif; ?>

</section>
