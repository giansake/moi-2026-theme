<?php
/**
 * IMMAGINE CON SEGNAPOSTO: un'immagine dentro il suo riquadro.
 *
 * Il riquadro ha sempre la stessa forma e il fondo grigio. Se l'immagine
 * manca resta solo il grigio: è il segnaposto. Così la pagina ha già la
 * sua forma e non si sposta nulla quando l'immagine arriva.
 *
 * Si richiama così (qui: la copertina di un workshop nella card):
 *
 *   get_template_part(
 *       'template-parts/componenti/immagine',
 *       null,
 *       array(
 *           'immagine' => get_field( 'copertina' ),
 *           'misura'   => 'card',
 *           'forma'    => 'card',
 *       )
 *   );
 *
 *   immagine   il campo immagine letto con get_field(): può essere vuoto
 *   misura     quale versione del file usare: 'card' (900px) oppure 'large'
 *   forma      la forma del riquadro: 'card' (alto 240px) oppure '16-9'
 *
 * CSS: css/componenti.css, punto 5 "Immagine e segnaposto"
 */

defined( 'ABSPATH' ) || exit;

$immagine = ! empty( $args['immagine'] ) ? $args['immagine'] : array();
$misura   = ! empty( $args['misura'] ) ? $args['misura'] : 'large';
$forma    = ! empty( $args['forma'] ) ? $args['forma'] : '16-9';

// L'indirizzo del file nella misura chiesta. Se quella misura non c'è, il file originale
$indirizzo = '';
if ( $immagine ) {
	$indirizzo = isset( $immagine['sizes'][ $misura ] ) ? $immagine['sizes'][ $misura ] : $immagine['url'];
}
?>
<span class="immagine immagine-<?php echo esc_attr( $forma ); ?>">
	<?php if ( $indirizzo ) : ?>
		<img src="<?php echo esc_url( $indirizzo ); ?>" alt="<?php echo esc_attr( $immagine['alt'] ); ?>" loading="lazy" decoding="async">
	<?php endif; ?>
</span>
