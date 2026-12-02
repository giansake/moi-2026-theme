<?php
/**
 * PAGINA DI UN TEMA · GLI ALTRI TEMI: una riga per ogni altro tema, con il
 * suo simbolo e una freccia. Ogni riga porta alla pagina di quel tema.
 * Nella pagina "Temi" ci sono tutti e dieci.
 *
 * Quante righe affiancate (classi di Bootstrap): 1 sul telefono, 2 sul
 * tablet, 3 sul desktop.
 *
 * Riceve da page-templates/template-tema.php:
 *   tema   il tema della pagina (null nella pagina "Temi")
 *
 * Riga: template-parts/card/tema.php con 'forma' => 'riga'
 * CSS: css/tema.css, punto 4 "Gli altri temi"
 */

defined( 'ABSPATH' ) || exit;

$tema = isset( $args['tema'] ) ? $args['tema'] : null;

// I temi da mostrare: tutti, tranne quello della pagina
$temi = array_keys( moi_temi() );
if ( $tema ) {
	$temi = array_values( array_diff( $temi, array( $tema->slug ) ) );
}

if ( $tema ) {
	/* translators: %d: quanti sono gli altri temi */
	$titolo = sprintf( _n( 'L’altro tema', 'Gli altri %d temi', count( $temi ), 'moi' ), count( $temi ) );
} else {
	/* translators: %d: quanti sono i temi */
	$titolo = sprintf( _n( 'Il tema', 'I %d temi', count( $temi ), 'moi' ), count( $temi ) );
}
?>
<section class="tema-sezione tema-altri" aria-labelledby="tema-altri-titolo">
	<div class="tema-contenitore">

		<h2 class="tema-sezione-titolo" id="tema-altri-titolo"><?php echo esc_html( $titolo ); ?></h2>

		<p class="tema-sezione-intro"><?php esc_html_e( 'Ogni tema raccoglie i workshop che guardano l’identità dallo stesso punto.', 'moi' ); ?></p>

		<ul class="tema-altri-lista row row-cols-1 row-cols-md-2 row-cols-xl-3 list-unstyled">
			<?php foreach ( $temi as $slug ) : ?>
				<li class="col">
					<?php
					get_template_part(
						'template-parts/card/tema',
						null,
						array(
							'slug'  => $slug,
							'forma' => 'riga',
						)
					);
					?>
				</li>
			<?php endforeach; ?>
		</ul>

	</div>
</section>
