<?php
/**
 * CAMPO DI MODULI: un campo di moduli dell'identità che si addensa verso
 * l'angolo in alto a destra (e, più debole, in basso a destra) e lontano
 * diventa polvere. Idea, disegno e codice di Loveth Redaelli (ramo
 * loveth-redaelli, inc/intestazione-moduli.php, variante "campo").
 * Si usa a destra dell'apertura di una pagina (per ora "Redazione"):
 *
 *   get_template_part( 'template-parts/componenti/apertura-pagina', null, array(
 *       ...
 *       'lato'           => 'template-parts/componenti/campo-moduli',
 *       'lato_argomenti' => array( 'seme' => 3 ),
 *   ) );
 *
 *   seme   un numero: cambia la composizione. Ogni pagina ha la sua, sempre
 *          la stessa a ogni visita (non è un caso vero, è un calcolo)
 *
 * È un solo SVG scritto nella pagina: i 13 moduli sono quelli di
 * img/pattern/giorno-1.svg, mai ridisegnati. Ogni modulo riceve i suoi
 * colori (--s il fondo, --g il segno) e il suo ritardo (--d): entrano prima
 * i grandi vicino all'angolo, poi l'onda si allarga. Qualche modulo ogni
 * tanto gira di un quarto. Con "Ferma movimento" è tutto fermo.
 * È una decorazione: i lettori di schermo la saltano.
 *
 * CSS: css/componenti.css, punto 17 "Campo di moduli"
 */

defined( 'ABSPATH' ) || exit;

$seme = ! empty( $args['seme'] ) ? (int) $args['seme'] : 1;

// Numeri "a caso" che per lo stesso seme sono sempre gli stessi
$caso = function () use ( &$seme ) {
	$seme = ( $seme * 1103515245 + 12345 ) % 2147483648;
	return $seme / 2147483648;
};

// I 13 moduli dal file del tema. Nei moduli con il quadrato di fondo il
// primo tracciato è il fondo (colore --s), gli altri il segno (colore --g)
$sorgente = file_get_contents( get_stylesheet_directory() . '/img/pattern/giorno-1.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
if ( ! $sorgente ) {
	return;
}
preg_match_all( '/<symbol id="m(\d+)" viewBox="0 0 96 96">(.*?)<\/symbol>/s', $sorgente, $trovati, PREG_SET_ORDER );
$simboli = '';
foreach ( $trovati as $trovato ) {
	$tracciati = preg_replace( '/<path /', '<path style="fill:var(--g)" ', $trovato[2] );
	$tracciati = preg_replace( '/<path style="fill:var\(--g\)" d="M96 0(\.0+\d*)?H0V96(\.0+\d*)?H96V0(\.0+\d*)?Z"\/>/', '<path style="fill:var(--s)" d="M96 0H0V96H96V0Z"/>', $tracciati, 1 );
	$simboli  .= '<symbol id="campo-m' . (int) $trovato[1] . '" viewBox="0 0 96 96">' . $tracciati . '</symbol>';
}

// I colori dell'identità (sono il disegno, come nei file SVG): a coppie
// fondo e segno per i moduli grandi, da soli per i piccoli
$coppie  = array(
	array( '#fab516', '#e43a5c' ),
	array( '#f15f65', '#fab516' ),
	array( '#f38023', '#fab516' ),
	array( '#1ebaab', '#f182b3' ),
	array( '#f182b3', '#1ebaab' ),
	array( '#eca3c8', '#e42d27' ),
	array( '#fab516', '#f38023' ),
);
$singoli = array( '#e42d27', '#f15f65', '#f38023', '#1ebaab', '#f182b3', '#fab516' );

// Solo i moduli uguali girati di un quarto possono girare senza scatti
$simmetrici = array( 0, 1, 5, 6, 7, 8, 9, 10, 12 );

// La griglia: 20 x 13 caselle da 24. Due fuochi: in alto a destra (forte)
// e in basso a destra (più debole)
$colonne   = 20;
$righe     = 13;
$passo     = 24;
$fuochi    = array( array( $colonne - 1, 0, 1 ), array( $colonne - 3, $righe - 1, 0.7 ) );
$diagonale = sqrt( $colonne * $colonne + $righe * $righe );
$moduli    = array();

for ( $riga = 0; $riga < $righe; $riga++ ) {
	for ( $colonna = 0; $colonna < $colonne; $colonna++ ) {
		// t: quanto la casella è lontana dal fuoco più vicino (0 sul fuoco, 1 lontanissima)
		$t = 1;
		foreach ( $fuochi as $fuoco ) {
			$t = min( $t, sqrt( pow( $colonna - $fuoco[0], 2 ) + pow( $riga - $fuoco[1], 2 ) ) / ( $diagonale * 0.62 * $fuoco[2] ) );
		}
		// Più è lontana, più è probabile che resti vuota
		if ( $caso() > 1.05 - $t * 0.75 ) {
			continue;
		}
		$forza = 1 - $t + ( $caso() - 0.5 ) * 0.25;
		if ( $forza > 0.78 ) {
			$quota = 1;
		} elseif ( $forza > 0.6 ) {
			$quota = 0.66;
		} elseif ( $forza > 0.42 ) {
			$quota = 0.42;
		} elseif ( $forza > 0.25 ) {
			$quota = 0.25;
		} else {
			$quota = 0.12;
		}
		$lato    = round( ( $passo - 2 ) * $quota, 1 );
		$modulo  = (int) floor( $caso() * 13 );
		$coppia  = $coppie[ (int) floor( $caso() * count( $coppie ) ) ];
		$singolo = $singoli[ (int) floor( $caso() * count( $singoli ) ) ];
		$grande  = $quota >= 0.66;
		$classe  = 'campo-modulo';
		if ( $quota >= 1 && in_array( $modulo, $simmetrici, true ) && $caso() < 0.3 ) {
			$classe .= ' campo-modulo-gira';
		} elseif ( $quota <= 0.25 ) {
			$classe .= ' campo-modulo-polvere';
		}
		$moduli[] = array(
			'x'       => $colonna * $passo + ( $passo - $lato ) / 2,
			'y'       => $riga * $passo + ( $passo - $lato ) / 2,
			'lato'    => $lato,
			'modulo'  => $modulo,
			'fondo'   => $grande ? $coppia[0] : $singolo,
			'segno'   => $grande ? $coppia[1] : $singolo,
			'ritardo' => (int) ( $t * 1100 + $caso() * 160 ),
			'classe'  => $classe,
		);
	}
}

$giro = 0;
?>
<?php // xMaxYMin slice: in una striscia larga e bassa si taglia, ma l'angolo in alto a destra resta sempre ?>
<svg class="campo-moduli" viewBox="0 0 <?php echo (int) ( $colonne * $passo ); ?> <?php echo (int) ( $righe * $passo ); ?>" preserveAspectRatio="xMaxYMin slice" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
	<defs><?php echo $simboli; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tracciati SVG del tema ?></defs>
	<?php foreach ( $moduli as $modulo ) : ?>
		<?php
		$stile = '--d:' . $modulo['ritardo'] . 'ms;--s:' . $modulo['fondo'] . ';--g:' . $modulo['segno'];
		if ( false !== strpos( $modulo['classe'], 'gira' ) ) {
			$stile .= ';--pausa:' . ( 5 + ( $giro++ % 4 ) * 2.5 ) . 's';
		}
		?>
		<use href="#campo-m<?php echo (int) $modulo['modulo']; ?>" class="<?php echo esc_attr( $modulo['classe'] ); ?>" x="<?php echo esc_attr( $modulo['x'] ); ?>" y="<?php echo esc_attr( $modulo['y'] ); ?>" width="<?php echo esc_attr( $modulo['lato'] ); ?>" height="<?php echo esc_attr( $modulo['lato'] ); ?>" style="<?php echo esc_attr( $stile ); ?>"/>
	<?php endforeach; ?>
</svg>
