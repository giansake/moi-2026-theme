<?php
/**
 * SUGGERITI: altri due workshop, scelti a caso, con link alla loro pagina.
 * Si usa in single-workshop.php, nella colonna di destra.
 * Polylang mostra da solo i workshop della lingua della pagina.
 * CSS: css/custom.css, sezione "COPPIA 5 · Singolo workshop"
 *
 * Il simbolo a destra del titolo è un modulo del brand. Finché i "tipi"
 * non sono abbinati ai temi, il modulo si sceglie in base al numero (ID)
 * del workshop, così ogni workshop ha sempre lo stesso.
 */

$suggeriti = new WP_Query(
	array(
		'post_type'      => 'workshop',
		'posts_per_page' => 2,
		'post__not_in'   => array( get_the_ID() ),
		'orderby'        => 'rand',
	)
);

$moduli = array(
	'modulo-01-piu-con-angoli',
	'modulo-02-stella-concava',
	'modulo-03-scacchiera',
	'modulo-04-rombi-annidati',
	'modulo-05-tre-rombi',
	'modulo-06-cornice',
	'modulo-07-quattro-rombi',
	'modulo-08-girandola',
	'modulo-09-quattro-quadrati',
	'modulo-10-piastrelle',
	'modulo-11-quadrifoglio',
	'modulo-12-busta',
	'modulo-13-croce-con-punti',
);
?>
<?php if ( $suggeriti->have_posts() ) : ?>
	<div class="suggeriti">
		<span class="suggeriti-titolo d-block"><?php esc_html_e( 'Suggeriti', 'moi' ); ?></span>

		<?php while ( $suggeriti->have_posts() ) : ?>
			<?php $suggeriti->the_post(); ?>
			<?php
			$copertina = get_field( 'copertina' );
			$modulo    = $moduli[ get_the_ID() % count( $moduli ) ];
			?>
			<a class="suggerito" href="<?php the_permalink(); ?>">
				<span class="suggerito-immagine d-block">
					<?php if ( $copertina ) : ?>
						<img src="<?php echo esc_url( $copertina['sizes']['card'] ); ?>" alt="">
					<?php endif; ?>
				</span>
				<span class="suggerito-barra">
					<span class="suggerito-nome"><?php the_title(); ?></span>
					<img class="suggerito-simbolo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/img/moduli/' . $modulo . '.svg' ); ?>" alt="" width="96" height="96" aria-hidden="true">
				</span>
			</a>
		<?php endwhile; ?>
		<?php wp_reset_postdata(); ?>
	</div>
<?php endif; ?>
