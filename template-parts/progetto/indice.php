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
?>
<nav class="progetto-indice" aria-label="<?php esc_attr_e( 'In questa pagina', 'moi' ); ?>">
	<ul class="progetto-indice-lista">
		<?php foreach ( $voci as $ancora => $voce ) : ?>
			<li><a class="progetto-indice-voce" href="#<?php echo esc_attr( $ancora ); ?>"><?php echo esc_html( $voce ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</nav>
