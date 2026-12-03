<?php
/**
 * L'ILLUSTRAZIONE A MODULI DELLE INTESTAZIONI (un pezzo di template, non una pagina).
 *
 * COSA FA: disegna dentro la pagina un SVG fatto con i 13 moduli dell'identità MOI 2026
 * (gli stessi di img/giorno-1.svg). Essendo dentro la pagina, ogni modulo si può animare da solo
 * e i colori funzionano anche nel tema scuro. Solo decorazione: aria-hidden, niente testo.
 *
 * Si usa così (Redazione, Temi, Archivio, 404, Il progetto):
 *   get_template_part( 'inc/intestazione-moduli', null, array( 'variante' => 'campo', 'seme' => 3 ) );
 *
 * Varianti:
 * - 'campo': un campo di moduli che cresce verso l'angolo in alto a destra (come intestazione-campo.png).
 *   'seme' cambia la composizione: ogni pagina ha la sua, sempre la stessa a ogni visita.
 * - 'moi': la scritta MOI fatta di moduli (come moi-in-moduli.png), con una polvere di moduli piccoli intorno.
 *
 * Il movimento è in css/custom.css, sezione "INTESTAZIONI · ILLUSTRAZIONE A MODULI".
 * Ogni modulo riceve --d (ritardo d'entrata), --s (colore del fondo) e --g (colore del segno).
 */

defined( 'ABSPATH' ) || exit;

$variante = isset( $args['variante'] ) ? $args['variante'] : 'campo';
$seme     = isset( $args['seme'] ) ? (int) $args['seme'] : 1;

// Un generatore di numeri "a caso" che dà sempre la stessa sequenza per lo stesso seme
// (così la composizione non cambia a ogni visita e non tocca il caso di PHP)
$caso = function () use ( &$seme ) {
	$seme = ( $seme * 1103515245 + 12345 ) % 2147483648;
	return $seme / 2147483648;
};

// I 13 moduli, presi dal file del tema. Nei moduli con il quadrato di fondo
// il primo tracciato è il fondo (colore --s), gli altri sono il segno (colore --g)
$sorgente = file_get_contents( get_stylesheet_directory() . '/img/giorno-1.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
preg_match_all( '/<symbol id="m(\d+)" viewBox="0 0 96 96">(.*?)<\/symbol>/s', $sorgente, $trovati, PREG_SET_ORDER );
$simboli = '';
foreach ( $trovati as $trovato ) {
	$tracciati = preg_replace( '/<path /', '<path style="fill:var(--g)" ', $trovato[2] );
	// Il quadrato di fondo (M96 0H0V96H96V0Z o simile) prende il colore del fondo
	$tracciati = preg_replace( '/<path style="fill:var\(--g\)" d="M96 0(\.0+\d*)?H0V96(\.0+\d*)?H96V0(\.0+\d*)?Z"\/>/', '<path style="fill:var(--s)" d="M96 0H0V96H96V0Z"/>', $tracciati, 1 );
	$simboli  .= '<symbol id="im' . (int) $trovato[1] . '" viewBox="0 0 96 96">' . $tracciati . '</symbol>';
}

// I colori dell'identità a coppie: fondo e segno (come nei campi di Figma)
$coppie = array(
	array( '#fab516', '#e43a5c' ),
	array( '#f15f65', '#fab516' ),
	array( '#f38023', '#fab516' ),
	array( '#1ebaab', '#f182b3' ),
	array( '#f182b3', '#1ebaab' ),
	array( '#eca3c8', '#e42d27' ),
	array( '#fab516', '#f38023' ),
);
// I segni da soli (moduli senza fondo): un colore pieno
$singoli = array( '#e42d27', '#f15f65', '#f38023', '#1ebaab', '#f182b3', '#fab516' );
// Moduli uguali girati di un quarto: solo questi possono girare da fermi senza scatti
$simmetrici = array( 0, 1, 5, 6, 7, 8, 9, 10, 12 );

$moduli = array(); // ogni voce: x, y, lato, modulo, fondo, segno, ritardo, classe

if ( 'moi' === $variante ) {
	/*
	 * LA SCRITTA MOI: griglia di 15 colonne × 7 righe, passo 52, modulo 40 (come moi-in-moduli.png).
	 * Tre moduli che si alternano dall'alto in basso: cornice corallo, stella su giallo, quadrotti su corallo.
	 */
	$passo   = 52;
	$lato    = 40;
	$lettere = array(
		// M: colonne 0–4
		array( array( 0, 0 ), array( 4, 0 ), array( 0, 1 ), array( 1, 1 ), array( 3, 1 ), array( 4, 1 ), array( 0, 2 ), array( 2, 2 ), array( 4, 2 ), array( 0, 3 ), array( 4, 3 ), array( 0, 4 ), array( 4, 4 ), array( 0, 5 ), array( 4, 5 ), array( 0, 6 ), array( 4, 6 ) ),
		// O: colonne 6–10
		array( array( 7, 0 ), array( 8, 0 ), array( 9, 0 ), array( 6, 1 ), array( 10, 1 ), array( 6, 2 ), array( 10, 2 ), array( 6, 3 ), array( 10, 3 ), array( 6, 4 ), array( 10, 4 ), array( 6, 5 ), array( 10, 5 ), array( 7, 6 ), array( 8, 6 ), array( 9, 6 ) ),
		// I: colonne 12–14
		array( array( 12, 0 ), array( 13, 0 ), array( 14, 0 ), array( 13, 1 ), array( 13, 2 ), array( 13, 3 ), array( 13, 4 ), array( 13, 5 ), array( 12, 6 ), array( 13, 6 ), array( 14, 6 ) ),
	);
	$tipi    = array(
		array( 9, '#f15f65', '#f15f65' ), // cornice corallo
		array( 5, '#fab516', '#e43a5c' ), // stella corallo su giallo
		array( 6, '#f15f65', '#fab516' ), // quadrotti gialli su corallo
	);
	$pieni   = array();
	$conta   = 0;
	foreach ( $lettere as $indice_lettera => $celle ) {
		foreach ( $celle as $cella ) {
			$tipo      = $tipi[ ( $cella[0] + $cella[1] ) % 3 ];
			$pieni[ $cella[0] . '-' . $cella[1] ] = true;
			// Staging: prima la M, poi la O, poi la I; dentro ogni lettera dall'alto in basso
			$moduli[] = array(
				'x'      => $cella[0] * $passo + 6,
				'y'      => $cella[1] * $passo + 6,
				'lato'   => $lato,
				'modulo' => $tipo[0],
				'fondo'  => $tipo[1],
				'segno'  => $tipo[2],
				'ritardo' => $indice_lettera * 380 + $cella[1] * 70 + (int) ( $caso() * 60 ),
				'classe' => ( 0 === $conta++ % 7 ) ? 'intestazione-modulo intestazione-modulo-gira' : 'intestazione-modulo',
			);
		}
	}
	// La polvere: moduli piccoli nelle caselle vuote, arrivano dopo le lettere (follow-through)
	for ( $riga = 0; $riga < 7; $riga++ ) {
		for ( $colonna = 0; $colonna < 15; $colonna++ ) {
			if ( isset( $pieni[ $colonna . '-' . $riga ] ) || $caso() > 0.38 ) {
				continue;
			}
			$piccolo  = $caso() > 0.5 ? 8 : 4;
			$moduli[] = array(
				'x'       => $colonna * $passo + 26 - $piccolo / 2,
				'y'       => $riga * $passo + 26 - $piccolo / 2,
				'lato'    => $piccolo,
				'modulo'  => (int) floor( $caso() * 13 ),
				'fondo'   => $singoli[ (int) floor( $caso() * count( $singoli ) ) ],
				'segno'   => $singoli[ (int) floor( $caso() * count( $singoli ) ) ],
				'ritardo' => 1300 + (int) ( $caso() * 700 ),
				'classe'  => 'intestazione-modulo intestazione-modulo-polvere',
			);
		}
	}
	$larghezza = 15 * $passo;
	$altezza   = 7 * $passo;
	$allinea   = 'xMidYMid meet';
} else {
	/*
	 * IL CAMPO: griglia di 20 × 13 caselle da 24. I moduli sono grandi vicino ai due "fuochi"
	 * (angolo in alto a destra e, più debole, in basso a destra) e diventano polvere lontano.
	 */
	$colonne = 20;
	$righe   = 13;
	$passo   = 24;
	$fuochi  = array( array( $colonne - 1, 0, 1 ), array( $colonne - 3, $righe - 1, 0.7 ) );
	$diagonale = sqrt( $colonne * $colonne + $righe * $righe );
	for ( $riga = 0; $riga < $righe; $riga++ ) {
		for ( $colonna = 0; $colonna < $colonne; $colonna++ ) {
			// t: quanto la casella è lontana dal fuoco più vicino (0 = sul fuoco, 1 = lontanissima)
			$t = 1;
			foreach ( $fuochi as $fuoco ) {
				$distanza = sqrt( pow( $colonna - $fuoco[0], 2 ) + pow( $riga - $fuoco[1], 2 ) ) / ( $diagonale * 0.62 * $fuoco[2] );
				$t        = min( $t, $distanza );
			}
			// Più lontano, più è probabile una casella vuota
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
			$moduli[] = array(
				'x'       => $colonna * $passo + ( $passo - $lato ) / 2,
				'y'       => $riga * $passo + ( $passo - $lato ) / 2,
				'lato'    => $lato,
				'modulo'  => $modulo,
				'fondo'   => $grande ? $coppia[0] : $singolo,
				'segno'   => $grande ? $coppia[1] : $singolo,
				// Staging: entrano prima i moduli grandi vicino al fuoco, poi l'onda si allarga
				'ritardo' => (int) ( $t * 1100 + $caso() * 160 ),
				'classe'  => ( $quota >= 1 && in_array( $modulo, $simmetrici, true ) && $caso() < 0.3 )
					? 'intestazione-modulo intestazione-modulo-gira'
					: ( $quota <= 0.25 ? 'intestazione-modulo intestazione-modulo-polvere' : 'intestazione-modulo' ),
			);
		}
	}
	$larghezza = $colonne * $passo;
	$altezza   = $righe * $passo;
	// Su schermi bassi e larghi (telefono) si taglia, tenendo sempre l'angolo in alto a destra
	$allinea = 'xMaxYMin slice';
}

// I moduli che girano da fermi: uno ogni tanto, ognuno con la sua pausa (secondary action)
$giro = 0;
?>
<svg class="intestazione-moduli intestazione-moduli-<?php echo esc_attr( $variante ); ?>"
	viewBox="0 0 <?php echo (int) $larghezza; ?> <?php echo (int) $altezza; ?>"
	preserveAspectRatio="<?php echo esc_attr( $allinea ); ?>"
	aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
	<defs><?php echo $simboli; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tracciati SVG del tema ?></defs>
	<?php foreach ( $moduli as $modulo ) : ?>
		<?php
		$stile = '--d:' . (int) $modulo['ritardo'] . 'ms;--s:' . $modulo['fondo'] . ';--g:' . $modulo['segno'];
		if ( false !== strpos( $modulo['classe'], 'gira' ) ) {
			$stile .= ';--pausa:' . ( 5 + ( $giro++ % 4 ) * 2.5 ) . 's';
		}
		?>
		<use href="#im<?php echo (int) $modulo['modulo']; ?>" class="<?php echo esc_attr( $modulo['classe'] ); ?>"
			x="<?php echo esc_attr( $modulo['x'] ); ?>" y="<?php echo esc_attr( $modulo['y'] ); ?>"
			width="<?php echo esc_attr( $modulo['lato'] ); ?>" height="<?php echo esc_attr( $modulo['lato'] ); ?>"
			style="<?php echo esc_attr( $stile ); ?>"/>
	<?php endforeach; ?>
</svg>
