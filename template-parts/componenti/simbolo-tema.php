<?php
/**
 * SIMBOLO DEL TEMA: il modulo dell'identità che appartiene a uno dei 10 temi.
 *
 * Si usa così:
 *
 *   get_template_part(
 *       'template-parts/componenti/simbolo-tema',
 *       null,
 *       array(
 *           'numero' => moi_numero_tema( moi_tema() ),
 *           'misura' => 'grande',
 *       )
 *   );
 *
 *   numero   il numero del tema, da 1 a 10 (inc/edizione.php, punto 3)
 *   misura   'grande' (96px, nella card di un racconto), 'piccolo' (32px,
 *            nella tessera di un tema), 'minimo' (24px, nell'occhiello
 *            di un articolo) oppure 'campo' (riempie la sua casella: il campo
 *            di moduli in cima alla pagina di un tema)
 *   premuto  true = solo il simbolo "premuto", fisso, sul fondo giallo (nel
 *            campo di moduli). Di solito no
 *
 * Stampa due immagini: il simbolo a riposo e quello "premuto", che si vede
 * solo mentre si preme il link che lo contiene. Il simbolo è una decorazione
 * (aria-hidden): il nome del tema va sempre scritto accanto, a parole.
 *
 * File: img/temi/tema-04.svg e img/temi/tema-04-premuto.svg
 * CSS: css/componenti.css, punto 8 "Simbolo del tema"
 */

defined( 'ABSPATH' ) || exit;

$numero  = ! empty( $args['numero'] ) ? (int) $args['numero'] : 0;
$misura  = ! empty( $args['misura'] ) ? $args['misura'] : 'grande';
$premuto = ! empty( $args['premuto'] );

// Le misure, e il lato in pixel di ognuna (per 'campo' è solo indicativo:
// la misura vera la dà la casella). Una misura che non esiste diventa 'grande'
$lati = array(
	'grande'  => 96,
	'piccolo' => 32,
	'minimo'  => 24,
	'campo'   => 64,
);
if ( ! isset( $lati[ $misura ] ) ) {
	$misura = 'grande';
}

// Il nome del file ha sempre due cifre: tema-04
$file = '/img/temi/tema-' . sprintf( '%02d', $numero );

// Un tema senza numero, o senza il suo file, non ha simbolo: non si stampa nulla
if ( $numero < 1 || ! file_exists( get_stylesheet_directory() . $file . '.svg' ) ) {
	return;
}

$indirizzo = get_stylesheet_directory_uri() . $file;
$lato      = $lati[ $misura ];
?>
<?php if ( $premuto || 'campo' === $misura ) : ?>
<?php // Nel campo di moduli il simbolo non cambia mai: basta un'immagine, a riposo oppure premuta ?>
<span class="simbolo-tema simbolo-tema-<?php echo esc_attr( $misura ); ?><?php echo $premuto ? ' simbolo-tema-fisso-premuto' : ''; ?>" aria-hidden="true">
	<img src="<?php echo esc_url( $indirizzo . ( $premuto ? '-premuto.svg' : '.svg' ) ); ?>" alt="" width="<?php echo esc_attr( $lato ); ?>" height="<?php echo esc_attr( $lato ); ?>" decoding="async">
</span>
<?php else : ?>
<span class="simbolo-tema simbolo-tema-<?php echo esc_attr( $misura ); ?>" aria-hidden="true">
	<img class="simbolo-riposo" src="<?php echo esc_url( $indirizzo . '.svg' ); ?>" alt="" width="<?php echo esc_attr( $lato ); ?>" height="<?php echo esc_attr( $lato ); ?>" decoding="async">
	<img class="simbolo-premuto" src="<?php echo esc_url( $indirizzo . '-premuto.svg' ); ?>" alt="" width="<?php echo esc_attr( $lato ); ?>" height="<?php echo esc_attr( $lato ); ?>" decoding="async">
</span>
<?php endif; ?>
