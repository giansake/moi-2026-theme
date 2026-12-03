<?php
/**
 * PAGINA DI UN TEMA · GLI ALTRI TEMI: la griglia dei temi della Home, con
 * il movimento dei simboli di Giada e Aldin, senza il tema della pagina.
 * Nella pagina "Temi" ci sono tutti e dieci.
 *
 * Non c'è una griglia nuova: è il pezzo comune
 * template-parts/componenti/griglia-temi.php. Qui si scelgono solo i testi
 * e quale tema lasciare fuori.
 *
 * Riceve da page-templates/template-tema.php:
 *   tema   il tema della pagina (null nella pagina "Temi")
 *
 * CSS: css/componenti.css, punto 15 "Griglia dei temi"
 */

defined( 'ABSPATH' ) || exit;

$tema   = isset( $args['tema'] ) ? $args['tema'] : null;
$quanti = count( moi_temi() ) - ( $tema ? 1 : 0 );

if ( $tema ) {
	/* translators: %d: quanti sono gli altri temi */
	$titolo = sprintf( _n( 'L’altro tema', 'Gli altri %d temi', $quanti, 'moi' ), $quanti );
} else {
	/* translators: %d: quanti sono i temi */
	$titolo = sprintf( _n( 'Il tema', 'I %d temi', $quanti, 'moi' ), $quanti );
}

get_template_part(
	'template-parts/componenti/griglia-temi',
	null,
	array(
		'titolo'  => $titolo,
		'testo'   => __( 'Ogni tema raccoglie i workshop che guardano l’identità dallo stesso punto.', 'moi' ),
		'id'      => 'temi',
		'classe'  => 'tema-altri',
		'escludi' => $tema ? $tema->slug : '',
	)
);
