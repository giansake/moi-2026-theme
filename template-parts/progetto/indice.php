<?php
/**
 * IL PROGETTO · INDICE: i link alle sezioni della pagina, subito sotto
 * l'apertura. Sul telefono vanno a capo (non scorrono di lato).
 *
 * CSS: css/progetto.css, punto 2 "Indice"
 */

defined( 'ABSPATH' ) || exit;

$voci = array(
	'tema'     => __( 'Il tema', 'moi' ),
	'testo'    => __( 'Il testo', 'moi' ),
	'temi'     => __( 'Dieci temi', 'moi' ),
	'racconti' => __( 'Racconti', 'moi' ),
);

// "L'intervista", tra "Il tema" e "Il testo", come nella pagina. Solo se il
// video c'è (nella pagina, o in quella italiana): senza video la sezione
// non si vede e il link porterebbe nel vuoto
$video = get_field( 'intervista_video' );
if ( ! $video && function_exists( 'pll_get_post' ) ) {
	$italiana = pll_get_post( get_the_ID(), 'it' );
	$video    = $italiana ? get_field( 'intervista_video', $italiana ) : '';
}
if ( $video ) {
	$voci = array_slice( $voci, 0, 1, true )
		+ array( 'intervista' => get_field( 'intervista_occhiello' ) ? get_field( 'intervista_occhiello' ) : __( 'L\'intervista', 'moi' ) )
		+ array_slice( $voci, 1, null, true );
}
?>
<nav class="progetto-indice" aria-label="<?php esc_attr_e( 'In questa pagina', 'moi' ); ?>">
	<ul class="progetto-indice-lista">
		<?php foreach ( $voci as $ancora => $voce ) : ?>
			<li><a class="progetto-indice-voce" href="#<?php echo esc_attr( $ancora ); ?>"><?php echo esc_html( $voce ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</nav>
