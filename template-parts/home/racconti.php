<?php
/**
 * HOME · ULTIMI RACCONTI: sei workshop presi a caso, diversi a ogni visita.
 *
 * Quanti se ne vedono dipende dallo schermo (classi di Bootstrap):
 *   telefono   3, uno sotto l'altro
 *   tablet     4, su due colonne
 *   desktop    6, su tre colonne
 * Polylang mostra da solo i workshop della lingua della pagina. Se in quella
 * lingua non ce ne sono ancora, la sezione non esce.
 *
 * Card: template-parts/card/racconto.php
 * CSS: css/home.css, punto 4 "Ultimi racconti"
 */

defined( 'ABSPATH' ) || exit;

// no_found_rows: non serve contare tutti i workshop, ne bastano sei
$racconti = new WP_Query(
	array(
		'post_type'      => 'workshop',
		'posts_per_page' => 6,
		'orderby'        => 'rand',
		'no_found_rows'  => true,
	)
);

if ( ! $racconti->have_posts() ) {
	return;
}

// Le card con e senza foto alternate, non tutte vicine (inc/archivio.php)
$racconti->posts = moi_alterna_foto( $racconti->posts );

// A che card siamo: serve per nascondere le ultime sugli schermi piccoli
$posto = 0;
?>
<section class="home-sezione home-racconti" aria-labelledby="home-racconti-titolo">

	<?php // Telefono: titolo e link uno sotto l'altro. Da tablet: sulla stessa riga, il link a destra ?>
	<div class="home-racconti-testa d-flex flex-column flex-md-row align-items-start align-items-md-baseline justify-content-md-between">
		<h2 class="home-sezione-titolo" id="home-racconti-titolo"><?php echo esc_html( moi_testo( 'sito', 'home_racconti_titolo' ) ); ?></h2>
		<a class="home-racconti-tutti" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>"><?php esc_html_e( 'Tutti i racconti', 'moi' ); ?>&nbsp;<span aria-hidden="true">→</span></a>
	</div>

	<?php
	// row-cols-1 = una card per riga sul telefono, row-cols-md-2 = due dal
	// tablet, row-cols-xl-3 = tre dal desktop. g-3 e g-md-4 = lo spazio tra le card
	?>
	<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 g-md-4">
		<?php while ( $racconti->have_posts() ) : ?>
			<?php
			$racconti->the_post();
			$posto++;

			// La quarta card si vede da tablet in su, la quinta e la sesta solo sul desktop
			$quando = '';
			if ( 4 === $posto ) {
				$quando = ' d-none d-md-block';
			} elseif ( $posto > 4 ) {
				$quando = ' d-none d-xl-block';
			}
			?>
			<div class="col<?php echo esc_attr( $quando ); ?>">
				<?php get_template_part( 'template-parts/card/racconto', null, array( 'titolo' => 'h3' ) ); ?>
			</div>
		<?php endwhile; ?>
		<?php // Fine del giro: si torna al contenuto della pagina ?>
		<?php wp_reset_postdata(); ?>
	</div>

</section>
