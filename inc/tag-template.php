<?php
/**
 * MOI 2026 · Piccole funzioni da usare nei template.
 *
 * QUESTO FILE LO GESTISCE SOLO CHI INSEGNA.
 * Ogni funzione prepara un pezzetto che torna in tanti punti del sito,
 * così nei template basta una riga.
 *
 * moi_icona() stampa da sola. Le altre restituiscono un testo o un elenco:
 * nei template si stampano con echo esc_html( ... ).
 *
 * Indice
 * 1. Icone
 * 2. I termini di un workshop: giorni, tema, aree
 * 3. Il codice, i docenti, le date
 * 4. La settimana dei workshop
 * 5. I workshop suggeriti
 */

defined( 'ABSPATH' ) || exit;


/* -------------------------------------------------------------------------
 * 1. Icone
 * ---------------------------------------------------------------------- */


/**
 * Un'icona del tema, presa da img/icone/NOME.svg.
 *
 *   moi_icona( 'lente' );
 *
 * È un quadratino del colore del testo che ha intorno, ritagliato con la
 * forma dell'icona (CSS: css/componenti.css, "Icone"). Così segue da sola
 * il modo chiaro, il modo scuro e i colori di hover.
 * Chi usa un lettore di schermo non la sente: il testo va scritto accanto,
 * anche solo con la classe "visually-hidden".
 *
 * Per aggiungere un'icona: il file SVG in img/icone/ e una riga in
 * css/componenti.css (.icona-NOME).
 */
function moi_icona( $nome ) {
	echo '<span class="icona icona-' . esc_attr( $nome ) . '" aria-hidden="true"></span>';
}


/* -------------------------------------------------------------------------
 * 2. I termini di un workshop: giorni, tema, aree
 *
 * Gli elenchi dei termini e il loro ordine stanno in inc/edizione.php.
 * Le tassonomie sono 'giorno', 'tipo' (che contiene i temi) e 'area'.
 * In tutte queste funzioni $id è il numero del workshop: se non lo scrivi,
 * vale il workshop del Loop in cui ti trovi.
 * ---------------------------------------------------------------------- */

/**
 * I termini di un workshop in una tassonomia, nell'ordine di inc/edizione.php.
 * Se non ce ne sono, un elenco vuoto.
 *
 *   foreach ( moi_termini_del_workshop( 'area' ) as $area ) { ... }
 */
function moi_termini_del_workshop( $tassonomia, $id = 0 ) {
	$termini = get_the_terms( $id ? $id : get_the_ID(), $tassonomia );

	if ( ! $termini || is_wp_error( $termini ) ) {
		return array();
	}

	return moi_ordina_termini( $termini, $tassonomia );
}

/**
 * Il nome di un termine nella lingua della pagina.
 * Per i termini degli elenchi di inc/edizione.php è il nome scritto lì (in
 * inglese la sua traduzione, da languages/en_US.po): così è uguale su tutti
 * i siti, anche se in bacheca qualcuno ha scritto "Mondi Possibili".
 * Per un termine aggiunto a mano è il nome scritto in bacheca.
 *
 *   echo esc_html( moi_nome_termine( $area ) );
 */
function moi_nome_termine( $termine ) {
	$elenco = moi_elenco( $termine->taxonomy );

	return isset( $elenco[ $termine->slug ] ) ? $elenco[ $termine->slug ]['nome'] : $termine->name;
}

// Il tema di un workshop (uno dei 10): è il suo termine nella tassonomia
// "tipo". Se non è stato scelto: null.
function moi_tema( $id = 0 ) {
	$temi = moi_termini_del_workshop( 'tipo', $id );

	return $temi ? $temi[0] : null;
}

/**
 * Il numero di un tema, da 1 a 10: dice quale simbolo usare
 * (img/temi/tema-04.svg). Per un tema aggiunto a mano, che negli elenchi
 * non c'è: 0.
 */
function moi_numero_tema( $tema ) {
	$temi = moi_temi();

	return ( $tema && isset( $temi[ $tema->slug ] ) ) ? $temi[ $tema->slug ]['numero'] : 0;
}


/* -------------------------------------------------------------------------
 * 3. Il codice, i docenti, le date
 * ---------------------------------------------------------------------- */

/**
 * Il codice ufficiale del workshop, per esempio ITA-28.
 * Lo scrive setup/workshop-ufficiali.php quando crea i workshop della lista
 * ufficiale. Un workshop creato a mano non ce l'ha: testo vuoto.
 */
function moi_codice( $id = 0 ) {
	return (string) get_post_meta( $id ? $id : get_the_ID(), '_moi_ufficiale', true );
}

/**
 * I nomi dei docenti di un workshop, uno per riga del campo "Docenti".
 *
 *   echo esc_html( implode( ', ', moi_docenti() ) );
 */
function moi_docenti( $id = 0 ) {
	$nomi  = array();
	$righe = get_field( 'docenti', $id ? $id : get_the_ID() );

	if ( is_array( $righe ) ) {
		foreach ( $righe as $riga ) {
			if ( ! empty( $riga['nome'] ) ) {
				$nomi[] = $riga['nome'];
			}
		}
	}

	return $nomi;
}

/**
 * Quando si tiene il workshop, scritto a partire dai giorni spuntati:
 *
 *   un giorno solo             30 novembre
 *   giorni di fila             1–2 dicembre
 *   a cavallo di due mesi      30 novembre – 1 dicembre
 *   giorni staccati            30 novembre, 2–3 dicembre
 *
 * Se non è spuntato nessun giorno, vale il testo scritto nel campo "Date".
 *
 *   echo esc_html( moi_date() );
 *
 * Dove c'è poco posto (le card) si chiede il mese abbreviato, "30 nov – 1 dic":
 *
 *   echo esc_html( moi_date( 0, true ) );
 */
function moi_date( $id = 0, $breve = false ) {
	$id     = $id ? $id : get_the_ID();
	$giorni = moi_giorni();
	$slug   = array_keys( $giorni ); // lunedi è al posto 0, martedi al posto 1...
	$mese   = $breve ? 'mese_breve' : 'mese';

	// A che posto stanno i giorni spuntati: per esempio 0, 1 e 3
	$spuntati = array();
	foreach ( moi_termini_del_workshop( 'giorno', $id ) as $termine ) {
		$posto = array_search( $termine->slug, $slug, true );
		if ( false !== $posto ) {
			$spuntati[] = $posto;
		}
	}

	if ( ! $spuntati ) {
		return (string) get_field( 'date', $id );
	}

	// I giorni di fila stanno insieme in un gruppo: 0 e 1, poi 3 da solo
	$gruppi = array();
	foreach ( $spuntati as $posto ) {
		$ultimo = count( $gruppi ) - 1;
		if ( $ultimo >= 0 && end( $gruppi[ $ultimo ] ) === $posto - 1 ) {
			$gruppi[ $ultimo ][] = $posto;
		} else {
			$gruppi[] = array( $posto );
		}
	}

	// Ogni gruppo diventa un testo: dal suo primo al suo ultimo giorno
	$testi = array();
	foreach ( $gruppi as $gruppo ) {
		$primo  = $giorni[ $slug[ reset( $gruppo ) ] ];
		$ultimo = $giorni[ $slug[ end( $gruppo ) ] ];

		if ( 1 === count( $gruppo ) ) {
			$testi[] = $primo['numero'] . ' ' . $primo[ $mese ];
		} elseif ( $primo['mese'] === $ultimo['mese'] ) {
			$testi[] = $primo['numero'] . '–' . $ultimo['numero'] . ' ' . $ultimo[ $mese ];
		} else {
			$testi[] = $primo['numero'] . ' ' . $primo[ $mese ] . ' – ' . $ultimo['numero'] . ' ' . $ultimo[ $mese ];
		}
	}

	return implode( ', ', $testi );
}


/* -------------------------------------------------------------------------
 * 4. La settimana dei workshop
 * ---------------------------------------------------------------------- */

/**
 * Da quando a quando durano i workshop, in breve: "30 nov – 4 dic".
 * Il primo e l'ultimo giorno sono quelli di inc/edizione.php, punto 2.
 *
 *   echo esc_html( moi_periodo() );
 */
function moi_periodo() {
	$giorni = array_values( moi_giorni() );
	$primo  = $giorni[0];
	$ultimo = $giorni[ count( $giorni ) - 1 ];

	return $primo['numero'] . ' ' . $primo['mese_breve'] . ' – ' . $ultimo['numero'] . ' ' . $ultimo['mese_breve'];
}


/* -------------------------------------------------------------------------
 * 5. I workshop suggeriti
 * ---------------------------------------------------------------------- */

/**
 * Quali workshop suggerire accanto a un articolo: prima quelli dello stesso
 * tema, presi a caso; se non bastano, altri workshop a caso.
 * Restituisce i loro numeri (ID), non i workshop: per mostrarli serve un
 * Loop, come in template-parts/articolo/suggeriti.php.
 * Polylang lascia passare solo i workshop della lingua della pagina.
 *
 *   $numeri = moi_suggeriti();      due workshop
 *   $numeri = moi_suggeriti( 4 );   quattro
 */
function moi_suggeriti( $quanti = 2, $id = 0 ) {
	$id   = $id ? $id : get_the_ID();
	$tema = moi_tema( $id );

	// Quello che vale per tutte e due le ricerche: workshop a caso, mai quello
	// della pagina. 'fields' => 'ids' = ci bastano i numeri
	$richiesta = array(
		'post_type'      => 'workshop',
		'posts_per_page' => $quanti,
		'post__not_in'   => array( $id ),
		'orderby'        => 'rand',
		'fields'         => 'ids',
		'no_found_rows'  => true,
	);

	// Prima ricerca: i workshop dello stesso tema
	$scelti = array();
	if ( $tema ) {
		$stesso_tema = new WP_Query(
			array_merge(
				$richiesta,
				array(
					'tax_query' => array(
						array(
							'taxonomy' => 'tipo',
							'terms'    => $tema->term_id,
						),
					),
				)
			)
		);
		$scelti      = $stesso_tema->posts;
	}

	// Seconda ricerca, solo se ne mancano: altri workshop, diversi da quelli già scelti
	if ( count( $scelti ) < $quanti ) {
		$altri  = new WP_Query(
			array_merge(
				$richiesta,
				array(
					'posts_per_page' => $quanti - count( $scelti ),
					'post__not_in'   => array_merge( array( $id ), $scelti ),
				)
			)
		);
		$scelti = array_merge( $scelti, $altri->posts );
	}

	return $scelti;
}
