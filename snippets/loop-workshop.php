<?php
/**
 * ELENCO DI TUTTI I WORKSHOP come card, in ordine alfabetico.
 * Si usa nelle pagine dove WordPress NON ha già preparato l'elenco
 * (per esempio una pagina o un template personalizzato):
 *
 *   <?php get_template_part( 'snippets/loop-workshop' ); ?>
 *
 * Qui il Loop si fa con una domanda nostra (WP_Query) invece di quella della pagina.
 * Per mostrarne solo alcuni, cambia -1 con un numero (per esempio 6).
 */

$workshop = new WP_Query(
	array(
		'post_type'      => 'workshop',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);
?>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
	<?php while ( $workshop->have_posts() ) : ?>
		<?php $workshop->the_post(); ?>
		<div class="col">
			<?php get_template_part( 'snippets/card-workshop' ); ?>
		</div>
	<?php endwhile; ?>
	<?php // Fine del giro: si torna al contenuto della pagina ?>
	<?php wp_reset_postdata(); ?>
</div>
