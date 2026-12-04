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
 * 6. Le pagine dei temi
 * 7. Le pagine "Il progetto" e "Archivio"
 * 8. Il racconto impaginato con le foto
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


/* -------------------------------------------------------------------------
 * 6. Le pagine dei temi
 *
 * Ogni tema ha la sua pagina (template "MOI Tema", page-templates/template-tema.php):
 * /temi/nuove-nature/, e in inglese /en/themes/new-natures/. Il campo "tema"
 * della pagina dice quale tema mostra; la pagina "Temi" (/temi/) ha il campo
 * vuoto e mostra tutti e dieci. Le pagine le crea setup/pagine-dei-temi.php.
 *
 * Un link a un tema si scrive sempre con moi_link_tema( 'nuove-nature' ):
 * porta alla pagina del tema nella lingua in cui si sta leggendo.
 * ---------------------------------------------------------------------- */

/**
 * Tutte le pagine dei temi: lo slug del tema => la lingua => l'ID della pagina.
 * La pagina "Temi", che non ha un tema, sta sotto lo slug vuoto ''.
 * Si cerca una volta sola per pagina aperta (static).
 */
function moi_pagine_dei_temi() {
	static $pagine = null;

	if ( null !== $pagine ) {
		return $pagine;
	}

	$pagine  = array();
	$base    = function_exists( 'pll_default_language' ) ? pll_default_language() : 'it';
	$trovate = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'meta_key'         => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_key
			'meta_value'       => 'page-templates/template-tema.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_value
			'lang'             => '', // tutte le lingue (Polylang)
			'orderby'          => 'ID',
			'order'            => 'ASC',
			'suppress_filters' => false,
		)
	);

	foreach ( $trovate as $id ) {
		// Il campo "tema" salva il numero del termine
		$termine = get_term( (int) get_post_meta( $id, 'tema', true ), 'tipo' );
		$slug    = ( $termine && ! is_wp_error( $termine ) ) ? $termine->slug : '';

		$lingua = function_exists( 'pll_get_post_language' ) ? pll_get_post_language( $id ) : '';
		$lingua = $lingua ? $lingua : $base;

		// Se per errore ci sono due pagine dello stesso tema, vale la prima
		if ( ! isset( $pagine[ $slug ][ $lingua ] ) ) {
			$pagine[ $slug ][ $lingua ] = $id;
		}
	}

	return $pagine;
}

/**
 * L'ID della pagina di un tema nella lingua in cui si sta leggendo (se in
 * quella lingua manca, quella in italiano). 0 se la pagina non c'è.
 *
 *   moi_pagina_del_tema( 'nuove-nature' )   la pagina del tema
 *   moi_pagina_del_tema()                   la pagina "Temi"
 */
function moi_pagina_del_tema( $slug = '' ) {
	$pagine = moi_pagine_dei_temi();

	if ( empty( $pagine[ $slug ] ) ) {
		return 0;
	}

	$lingua = function_exists( 'pll_current_language' ) ? pll_current_language() : '';
	$base   = function_exists( 'pll_default_language' ) ? pll_default_language() : 'it';

	if ( $lingua && isset( $pagine[ $slug ][ $lingua ] ) ) {
		return $pagine[ $slug ][ $lingua ];
	}

	return isset( $pagine[ $slug ][ $base ] ) ? $pagine[ $slug ][ $base ] : (int) reset( $pagine[ $slug ] );
}

/**
 * L'indirizzo della pagina di un tema. Se la pagina non c'è ancora:
 * l'elenco dei racconti filtrato per quel tema.
 *
 *   echo esc_url( moi_link_tema( $tema->slug ) );
 */
function moi_link_tema( $slug ) {
	$id = moi_pagina_del_tema( $slug );

	return $id ? get_permalink( $id ) : moi_link_filtro( 'tipo', $slug );
}

// L'indirizzo della pagina "Temi". Se non c'è: i temi nella Home.
function moi_link_temi() {
	$id = moi_pagina_del_tema();

	return $id ? get_permalink( $id ) : moi_home() . '#temi';
}

// Il tema della pagina che si sta guardando (il campo "tema"), oppure null.
function moi_tema_della_pagina( $id = 0 ) {
	$tema = get_field( 'tema', $id ? $id : get_the_ID() );

	return ( $tema instanceof WP_Term && 'tipo' === $tema->taxonomy ) ? $tema : null;
}

/**
 * In che lingua si tiene un workshop: 'it' oppure 'en'. Lo dice il codice
 * della lista ufficiale: ITA-28 in italiano, ENG-10 in inglese.
 * Senza codice: '' (il workshop esce solo sotto "Tutti").
 */
function moi_lingua_workshop( $id = 0 ) {
	$prefisso = strtoupper( substr( moi_codice( $id ), 0, 4 ) );

	if ( 'ITA-' === $prefisso ) {
		return 'it';
	}
	if ( 'ENG-' === $prefisso ) {
		return 'en';
	}

	return '';
}

/**
 * I workshop pubblicati di un tema, nella lingua della pagina, in ordine
 * di titolo. Restituisce un elenco di post.
 *
 *   foreach ( moi_workshop_del_tema( $tema ) as $workshop ) { ... }
 */
function moi_workshop_del_tema( $tema ) {
	if ( ! $tema ) {
		return array();
	}

	$richiesta = array(
		'post_type'      => 'workshop',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
		'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_tax_query
			array(
				'taxonomy' => 'tipo',
				'terms'    => $tema->term_id,
			),
		),
	);

	// Con Polylang: solo i workshop scritti nella lingua della pagina
	if ( function_exists( 'pll_current_language' ) && pll_current_language() ) {
		$richiesta['lang'] = pll_current_language();
	}

	$risultato = new WP_Query( $richiesta );

	return $risultato->posts;
}


/* -------------------------------------------------------------------------
 * 7. Le pagine "Il progetto" e "Archivio"
 *
 * In più: moi_id_youtube(), l'ID del video dell'intervista.
 * Si riconoscono dal loro template ("MOI Progetto", "MOI Archivio"), non
 * dall'indirizzo: così i link restano giusti anche se in bacheca si cambia
 * il titolo o l'indirizzo della pagina.
 * ---------------------------------------------------------------------- */

/**
 * L'ID di un video YouTube (11 caratteri) da un link incollato in bacheca:
 * youtube.com/watch?v=..., youtu.be/..., /embed/, /shorts/, /live/, anche
 * youtube-nocookie.com, o l'ID da solo. '' se il link non è di YouTube.
 * Lo usa l'intervista di "Il progetto" (page-templates/template-progetto.php).
 *
 *   moi_id_youtube( 'https://youtu.be/M7lc1UVf-VE?si=abc' )   // 'M7lc1UVf-VE'
 */
function moi_id_youtube( $link ) {
	$link = trim( (string) $link );

	if ( preg_match( '~^[A-Za-z0-9_-]{11}$~', $link ) ) {
		return $link;
	}
	if ( preg_match( '~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/|live/|v/))([A-Za-z0-9_-]{11})~i', $link, $trovato ) ) {
		return $trovato[1];
	}

	return '';
}

/**
 * L'ID della pagina con un certo template, nella lingua in cui si sta
 * leggendo (se in quella lingua manca, la prima che c'è). 0 se non c'è.
 *
 *   moi_pagina_con_template( 'page-templates/template-progetto.php' )
 */
function moi_pagina_con_template( $template ) {
	static $trovate = array();

	if ( ! isset( $trovate[ $template ] ) ) {
		$trovate[ $template ] = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => 'publish',
				'posts_per_page'   => -1,
				'fields'           => 'ids',
				'meta_key'         => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_key
				'meta_value'       => $template, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_value
				'lang'             => '', // tutte le lingue (Polylang)
				'orderby'          => 'ID',
				'order'            => 'ASC',
				'suppress_filters' => false,
			)
		);
	}

	$pagine = $trovate[ $template ];
	if ( ! $pagine ) {
		return 0;
	}

	$lingua = function_exists( 'pll_current_language' ) ? pll_current_language() : '';
	if ( $lingua && function_exists( 'pll_get_post_language' ) ) {
		foreach ( $pagine as $id ) {
			if ( pll_get_post_language( $id ) === $lingua ) {
				return (int) $id;
			}
		}
	}

	return (int) $pagine[0];
}

// La pagina "Il progetto" (template "MOI Progetto"), oppure 0
function moi_pagina_progetto() {
	return moi_pagina_con_template( 'page-templates/template-progetto.php' );
}

// La pagina "Archivio" (template "MOI Archivio"), oppure 0
function moi_pagina_archivio() {
	return moi_pagina_con_template( 'page-templates/template-archivio.php' );
}

/**
 * Un numero da 1 a 20 scritto in lettere ("nove"; in inglese "nine"),
 * oltre il 20 in cifre. Serve per le frasi come "Nove edizioni".
 */
function moi_numero_in_lettere( $numero ) {
	$lettere = array(
		1  => __( 'una', 'moi' ),
		2  => __( 'due', 'moi' ),
		3  => __( 'tre', 'moi' ),
		4  => __( 'quattro', 'moi' ),
		5  => __( 'cinque', 'moi' ),
		6  => __( 'sei', 'moi' ),
		7  => __( 'sette', 'moi' ),
		8  => __( 'otto', 'moi' ),
		9  => __( 'nove', 'moi' ),
		10 => __( 'dieci', 'moi' ),
		11 => __( 'undici', 'moi' ),
		12 => __( 'dodici', 'moi' ),
		13 => __( 'tredici', 'moi' ),
		14 => __( 'quattordici', 'moi' ),
		15 => __( 'quindici', 'moi' ),
		16 => __( 'sedici', 'moi' ),
		17 => __( 'diciassette', 'moi' ),
		18 => __( 'diciotto', 'moi' ),
		19 => __( 'diciannove', 'moi' ),
		20 => __( 'venti', 'moi' ),
	);

	return isset( $lettere[ $numero ] ) ? $lettere[ $numero ] : (string) $numero;
}



/* -------------------------------------------------------------------------
 * 8. Il racconto impaginato con le foto
 *
 * L'idea è di Loveth Redaelli (ramo loveth-redaelli): le foto della
 * galleria entrano nel racconto. Se la galleria ha almeno
 * MOI_COPPIA_FOTO_MINIME foto e il racconto almeno MOI_COPPIA_BLOCCHI_MINIMI
 * blocchi, le prime due foto escono dalla galleria e stanno affiancate tra
 * i paragrafi ("coppia"); le altre vanno nella pellicola, prima dell'ultimo
 * blocco del racconto.
 * ---------------------------------------------------------------------- */

// Le due soglie: cambiale qui per avere la coppia di foto più o meno spesso
if ( ! defined( 'MOI_COPPIA_FOTO_MINIME' ) ) {
	define( 'MOI_COPPIA_FOTO_MINIME', 4 );
}
if ( ! defined( 'MOI_COPPIA_BLOCCHI_MINIMI' ) ) {
	define( 'MOI_COPPIA_BLOCCHI_MINIMI', 5 );
}


/**
 * Divide il testo del racconto (HTML dell'editor) nei suoi blocchi:
 * un paragrafo, una citazione, un elenco, una linea, una foto. Un titoletto
 * resta attaccato al blocco che viene dopo, così non resta mai da solo.
 *
 * get_field( 'descrizione' ) arriva già con i suoi <p>: SCF li aggiunge.
 *
 * @param string $html Il testo del campo "descrizione".
 * @return string[] I blocchi, ognuno con il suo HTML.
 */
function moi_racconto_a_blocchi( $html ) {
	$html = trim( (string) $html );
	if ( '' === $html ) {
		return array();
	}
	if ( ! class_exists( 'DOMDocument' ) ) {
		return array( $html );
	}

	// DOMDocument legge l'HTML; gli errori (tag che non conosce) li teniamo per noi
	$documento    = new DOMDocument();
	$stato_errori = libxml_use_internal_errors( true );
	$documento->loadHTML( '<?xml encoding="utf-8" ?><div id="moi-racconto">' . $html . '</div>', LIBXML_HTML_NODEFDTD );
	libxml_clear_errors();
	libxml_use_internal_errors( $stato_errori );

	$radice = $documento->getElementById( 'moi-racconto' );
	if ( ! $radice ) {
		return array( $html );
	}

	$blocchi   = array();
	$titoletto = '';
	foreach ( $radice->childNodes as $nodo ) {
		$pezzo = trim( $documento->saveHTML( $nodo ) );
		if ( '' === $pezzo ) {
			continue;
		}
		if ( in_array( strtolower( $nodo->nodeName ), array( 'h2', 'h3', 'h4', 'h5', 'h6' ), true ) ) {
			$titoletto .= $pezzo . "\n";
			continue;
		}
		$blocchi[] = $titoletto . $pezzo;
		$titoletto = '';
	}
	if ( $titoletto ) {
		$blocchi[] = $titoletto;
	}

	// La firma ("A cura di…") non resta in fondo al testo: va nella testata (moi_autore)
	if ( $blocchi && moi_firma_racconto( end( $blocchi ) ) ) {
		array_pop( $blocchi );
	}

	return $blocchi;
}


/**
 * Se un blocco del racconto è la firma di chi l'ha scritto ("A cura di Greta
 * Carrera", "Written by…", "Edited by…", "By…"), restituisce il nome.
 * Altrimenti una stringa vuota.
 *
 * @param string $blocco L'HTML di un blocco.
 * @return string Il nome di chi scrive.
 */
function moi_firma_racconto( $blocco ) {
	$testo = trim( html_entity_decode( wp_strip_all_tags( (string) $blocco ), ENT_QUOTES, 'UTF-8' ) );
	if ( mb_strlen( $testo ) > 80 ) {
		return '';
	}
	if ( preg_match( '/^(?:a cura di|testo di|scritto da|written by|edited by|text by|words by|by)\s+(.+?)\.?$/iu', $testo, $trovato ) ) {
		return trim( $trovato[1] );
	}
	return '';
}


/**
 * Il nome di chi ha scritto il racconto del workshop nel Loop: la firma
 * scritta nell'ultimo paragrafo del campo "descrizione". Vuoto se non c'è.
 *
 * @return string
 */
function moi_autore() {
	$nome = moi_autore_qui();
	// La copia inglese spesso non ha la firma: si prende quella della copia italiana (Polylang)
	if ( '' === $nome && function_exists( 'pll_get_post' ) ) {
		$italiana = pll_get_post( get_the_ID(), 'it' );
		if ( $italiana && (int) $italiana !== get_the_ID() ) {
			$html = (string) get_field( 'descrizione', (int) $italiana );
			if ( '' !== $html && preg_match_all( '#<p[^>]*>.*?</p>#is', $html, $paragrafi ) ) {
				$nome = moi_firma_racconto( end( $paragrafi[0] ) );
			}
		}
	}
	return $nome;
}

/**
 * La firma scritta nella copia che si sta guardando. Vuota se non c'è.
 *
 * @return string
 */
function moi_autore_qui() {
	$html = trim( (string) get_field( 'descrizione' ) );
	if ( '' === $html || ! preg_match_all( '#<p[^>]*>.*?</p>#is', $html, $paragrafi ) ) {
		return '';
	}
	return moi_firma_racconto( end( $paragrafi[0] ) );
}


/**
 * Il racconto del workshop nel Loop, diviso nei pezzi che il template stampa
 * uno dopo l'altro (template-parts/articolo/corpo.php):
 *
 *   prima      i primi blocchi (2, o 3 se i blocchi sono almeno 6)
 *   coppia     due foto affiancate, solo se ci sono abbastanza blocchi e foto
 *   mezzo      i blocchi di mezzo
 *   pellicola  le foto della galleria che restano
 *   ultimo     l'ultimo blocco, dopo la pellicola (se i blocchi sono almeno 3)
 *
 * I blocchi sono HTML; le foto sono le immagini del campo "galleria".
 *
 * @return array
 */
function moi_impaginazione_racconto() {
	$blocchi = moi_racconto_a_blocchi( get_field( 'descrizione' ) );
	$foto    = get_field( 'galleria' );
	$foto    = is_array( $foto ) ? array_values( $foto ) : array();
	$quanti  = count( $blocchi );

	// La coppia: le prime due foto, se la galleria e il racconto sono abbastanza lunghi
	$coppia = array();
	if ( $quanti >= MOI_COPPIA_BLOCCHI_MINIMI && count( $foto ) >= MOI_COPPIA_FOTO_MINIME ) {
		$coppia = array_slice( $foto, 0, 2 );
		$foto   = array_slice( $foto, 2 );
	}

	// L'ultimo blocco chiude il racconto dopo la pellicola
	$ultimo = $quanti >= 3 ? array_slice( $blocchi, -1 ) : array();
	$resto  = $ultimo ? array_slice( $blocchi, 0, -1 ) : $blocchi;

	// Senza coppia, tutto il resto sta in "prima": non serve dividerlo
	$quanti_prima = $coppia ? ( $quanti >= 6 ? 3 : 2 ) : count( $resto );

	return array(
		'prima'     => array_slice( $resto, 0, $quanti_prima ),
		'coppia'    => $coppia,
		'mezzo'     => array_slice( $resto, $quanti_prima ),
		'pellicola' => $foto,
		'ultimo'    => $ultimo,
	);
}
