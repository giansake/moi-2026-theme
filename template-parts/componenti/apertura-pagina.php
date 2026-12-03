<?php
/**
 * APERTURA DI UNA PAGINA: la fascia bordeaux in cima alle pagine
 * "Il progetto" e "Archivio".
 *
 * Si usa così:
 *
 *   get_template_part( 'template-parts/componenti/apertura-pagina', null, array(
 *       'occhiello' => 'Matter of Identity',
 *       'titolo'    => 'Archivio',
 *       'testo'     => 'Nove edizioni. Scegline una per aprire il suo sito.',
 *   ) );
 *
 *   occhiello   la scritta piccola e gialla sopra il titolo
 *   titolo      il titolo, enorme e maiuscolo (è l'h1 della pagina)
 *   testo       una frase sotto il titolo (facoltativa)
 *   pillole     un elenco di dati brevi in pillole: "30 nov – 4 dic 2026",
 *               "80 workshop" (facoltativo; non sono link)
 *   lato        un pezzo di template-parts da mettere a destra, per esempio
 *               'template-parts/componenti/moi-moduli' (facoltativo)
 *   lato_argomenti  gli argomenti per quel pezzo, per esempio
 *               array( 'seme' => 3 ) per il campo di moduli (facoltativo)
 *
 * CSS: css/componenti.css, punto 14 "Apertura di una pagina"
 */

defined( 'ABSPATH' ) || exit;

$occhiello = isset( $args['occhiello'] ) ? $args['occhiello'] : '';
$titolo    = isset( $args['titolo'] ) ? $args['titolo'] : get_the_title();
$testo     = isset( $args['testo'] ) ? $args['testo'] : '';
$pillole   = ! empty( $args['pillole'] ) ? (array) $args['pillole'] : array();
$lato      = ! empty( $args['lato'] ) ? $args['lato'] : '';
$lato_arg  = ! empty( $args['lato_argomenti'] ) ? (array) $args['lato_argomenti'] : array();
?>
<header class="apertura-pagina">
	<div class="apertura-pagina-dentro">

		<div class="apertura-pagina-testi">
			<?php if ( $occhiello ) : ?>
				<p class="apertura-pagina-occhiello"><?php echo esc_html( $occhiello ); ?></p>
			<?php endif; ?>

			<h1 class="apertura-pagina-titolo"><?php echo esc_html( $titolo ); ?></h1>

			<?php if ( $testo ) : ?>
				<p class="apertura-pagina-testo"><?php echo esc_html( $testo ); ?></p>
			<?php endif; ?>

			<?php if ( $pillole ) : ?>
				<ul class="apertura-pagina-pillole">
					<?php foreach ( $pillole as $pillola ) : ?>
						<li class="pillola"><?php echo esc_html( $pillola ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php if ( $lato ) : ?>
			<div class="apertura-pagina-lato">
				<?php get_template_part( $lato, null, $lato_arg ); ?>
			</div>
		<?php endif; ?>

	</div>
</header>
