<?php
/**
 * ARTICOLO · SUGGERITI: altri due workshop da leggere.
 *
 * Quali: prima quelli dello stesso tema, presi a caso; se non bastano, altri
 * workshop a caso (moi_suggeriti in inc/tag-template.php). Mai quello della
 * pagina. Se in questa lingua non ci sono altri workshop, non esce nulla.
 *
 * Dove:
 *   telefono   sotto il racconto, uno sotto l'altro
 *   tablet     sotto il racconto, affiancati
 *   desktop    nella colonna di destra, e restano fermi mentre si scorre
 *
 * Ogni suggerito è la card dei racconti (template-parts/card/racconto.php),
 * la stessa della Home e dell'elenco, qui senza la riga dei docenti.
 *
 * Si usa dentro il Loop del workshop.
 * CSS: css/articolo.css, punto 5 "Suggeriti" e css/componenti.css, punto 1 (la card)
 */

defined( 'ABSPATH' ) || exit;

$scelti = moi_suggeriti( 2 );

if ( ! $scelti ) {
	return;
}

// Un secondo Loop, solo con i workshop scelti e nell'ordine in cui sono stati scelti
$suggeriti = new WP_Query(
	array(
		'post_type'      => 'workshop',
		'post__in'       => $scelti,
		'orderby'        => 'post__in',
		'posts_per_page' => count( $scelti ),
		'no_found_rows'  => true,
	)
);
?>
<aside class="suggeriti" aria-labelledby="suggeriti-titolo">

	<h2 class="suggeriti-titolo" id="suggeriti-titolo"><?php esc_html_e( 'Continua tra i racconti', 'moi' ); ?></h2>

	<?php
	// row-cols-1 = una card per riga sul telefono, row-cols-md-2 = due dal
	// tablet, row-cols-xl-1 = di nuovo una dal desktop, dove la colonna è stretta
	?>
	<div class="row row-cols-1 row-cols-md-2 row-cols-xl-1 g-3 g-md-4">
		<?php while ( $suggeriti->have_posts() ) : ?>
			<?php $suggeriti->the_post(); ?>
			<div class="col">
				<?php
				get_template_part(
					'template-parts/card/racconto',
					null,
					array(
						'docenti' => false,
						'titolo'  => 'h3',
					)
				);
				?>
			</div>
		<?php endwhile; ?>
		<?php // Fine del giro: si torna al workshop della pagina ?>
		<?php wp_reset_postdata(); ?>
	</div>

</aside>
