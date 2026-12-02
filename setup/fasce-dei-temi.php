<?php
/**
 * LE FASCE DEI TEMI: la fascia di moduli in cima alla pagina di un workshop.
 *
 * In Figma ne è disegnata una sola, quella del tema 05 "Storie da inventare":
 * img/pattern/apertura-05.svg. È una griglia di 54 colonne per 12 righe e
 * il modulo che si vede di più è il simbolo del tema (i tre rombi); qua e là
 * ci sono gli altri moduli dell'identità.
 *
 * Questo file scrive le fasce degli altri nove temi a partire da quella:
 * stessa griglia, stessi posti, ma i due moduli si scambiano di ruolo.
 * Per il tema 03, per esempio:
 *   dove c'erano i tre rombi (tema 05)   ora c'è la scacchiera (tema 03)
 *   dove c'era la scacchiera             ora ci sono i tre rombi
 * I simboli sono quelli di img/temi/tema-NN.svg, usati interi.
 *
 * In Local: tasto destro sul sito > "Open site shell", poi
 *
 *   wp eval-file wp-content/themes/moi-child/setup/fasce-dei-temi.php
 *
 * Si può lanciare più volte: riscrive img/pattern/apertura-01.svg ...
 * apertura-10.svg, tranne la 05, che è l'originale e non viene toccata.
 * Va rilanciato quando in Figma cambia la fascia 05 o il simbolo di un tema.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$cartella  = dirname( __DIR__ ) . '/img/';
$originale = 5;

/**
 * La "firma" di un disegno: quali colori usa e quante volte.
 * Ogni modulo dell'identità ha la sua, diversa da tutte le altre: così
 * riconosciamo un modulo dentro la fascia a qualunque misura sia disegnato.
 */
function moi_firma_modulo( $svg ) {
	preg_match_all( '/fill="(#[0-9a-fA-F]{6})"/', $svg, $trovati );

	$colori = array_count_values( array_map( 'strtoupper', $trovati[1] ) );
	ksort( $colori );

	return wp_json_encode( $colori );
}

// 1. I simboli dei dieci temi: il disegno, il suo riquadro e la sua firma
$simboli = array();
$firme   = array(); // firma => numero del tema

for ( $numero = 1; $numero <= 10; $numero++ ) {
	$file = $cartella . 'temi/tema-' . sprintf( '%02d', $numero ) . '.svg';

	if ( ! file_exists( $file ) ) {
		WP_CLI::error( 'Manca il simbolo del tema ' . $numero . ': ' . $file );
	}

	$svg = file_get_contents( $file );

	// Il riquadro (viewBox) e tutto quello che sta tra <svg ...> e </svg>
	if ( ! preg_match( '/<svg[^>]*viewBox="([^"]+)"[^>]*>(.*)<\/svg>/s', $svg, $pezzi ) ) {
		WP_CLI::error( 'Non riesco a leggere ' . $file );
	}

	$simboli[ $numero ] = array(
		'riquadro' => $pezzi[1],
		'disegno'  => trim( $pezzi[2] ),
	);

	$firma = moi_firma_modulo( $pezzi[2] );
	if ( isset( $firme[ $firma ] ) ) {
		WP_CLI::error( 'I simboli dei temi ' . $firme[ $firma ] . ' e ' . $numero . ' hanno gli stessi colori: non si possono distinguere.' );
	}
	$firme[ $firma ] = $numero;
}

// 2. La fascia originale
$file_originale = $cartella . 'pattern/apertura-' . sprintf( '%02d', $originale ) . '.svg';

if ( ! file_exists( $file_originale ) ) {
	WP_CLI::error( 'Manca la fascia originale: ' . $file_originale );
}

$fascia = file_get_contents( $file_originale );

// Dentro la fascia ogni modulo è un <symbol>, uno per ogni misura in cui compare
$modello = '/<symbol id="([^"]+)" viewBox="[^"]+">(.*?)<\/symbol>/s';

// Controllo: quante volte compare nella fascia il simbolo di ogni tema
preg_match_all( $modello, $fascia, $nella_fascia, PREG_SET_ORDER );

$presenti = array();
foreach ( $nella_fascia as $simbolo ) {
	$firma = moi_firma_modulo( $simbolo[2] );
	if ( isset( $firme[ $firma ] ) ) {
		$presenti[ $firme[ $firma ] ] = true;
	}
}

if ( empty( $presenti[ $originale ] ) ) {
	WP_CLI::error( 'Nella fascia originale non trovo il simbolo del tema ' . $originale . '.' );
}

// 3. Una fascia per ogni altro tema
$scritte = 0;

for ( $numero = 1; $numero <= 10; $numero++ ) {
	if ( $numero === $originale ) {
		continue;
	}

	if ( empty( $presenti[ $numero ] ) ) {
		WP_CLI::warning( 'Nella fascia originale il simbolo del tema ' . $numero . ' non compare: nella sua fascia mancheranno i tre rombi.' );
	}

	$nuova = preg_replace_callback(
		$modello,
		function ( $simbolo ) use ( $firme, $simboli, $numero, $originale ) {
			$firma = moi_firma_modulo( $simbolo[2] );
			$tema  = isset( $firme[ $firma ] ) ? $firme[ $firma ] : 0;

			// Lo scambio: l'originale diventa il tema che stiamo scrivendo, e viceversa
			if ( $tema === $originale ) {
				$nuovo = $simboli[ $numero ];
			} elseif ( $tema === $numero ) {
				$nuovo = $simboli[ $originale ];
			} else {
				return $simbolo[0]; // un altro modulo: resta com'è
			}

			return '<symbol id="' . $simbolo[1] . '" viewBox="' . $nuovo['riquadro'] . '">' . $nuovo['disegno'] . '</symbol>';
		},
		$fascia
	);

	// La nota in cima al file dice che cosa è e da dove viene
	$nuova = preg_replace(
		'/<!--.*?-->/s',
		'<!-- Fascia di moduli dell\'apertura (tema ' . sprintf( '%02d', $numero ) . '). Scritta da setup/fasce-dei-temi.php a partire da apertura-05.svg, non modificare a mano. -->',
		$nuova,
		1
	);

	file_put_contents( $cartella . 'pattern/apertura-' . sprintf( '%02d', $numero ) . '.svg', $nuova );
	$scritte++;
}

WP_CLI::success( $scritte . ' fasce scritte in img/pattern/ (apertura-01.svg ... apertura-10.svg, la 05 è l\'originale).' );
