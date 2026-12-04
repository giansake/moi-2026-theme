<?php
/**
 * MOI 2026 · L'elenco dei racconti (archivio dei workshop).
 *
 * QUESTO FILE LO GESTISCE SOLO CHI INSEGNA.
 *
 * Che cosa mostra l'elenco lo decide l'indirizzo della pagina:
 *
 *   /workshop/                            tutti i workshop
 *   /workshop/?cerca=parola               quelli che contengono la parola
 *   /workshop/?aree=moda-e-abito          quelli di un'area
 *   /workshop/?giorni=lunedi              quelli di lunedì
 *   /workshop/?docenti=diego-terna        quelli di un docente
 *   /workshop/?temi=mondi-possibili       quelli di un tema
 *   /workshop/?giorni=lunedi,martedi      quelli di lunedì OPPURE di martedì
 *   /workshop/?giorni=lunedi&temi=...     quelli di lunedì E di quel tema
 *   /workshop/?ordina=titolo              in ordine alfabetico (di solito: i più recenti)
 *
 * Così un elenco filtrato si può copiare e mandare a qualcuno, funziona
 * anche senza JavaScript, e le card della Home (giorni e temi) sono link
 * normali.
 *
 * Come funziona. I workshop sono pochi (un centinaio), quindi il tema li
 * legge tutti una volta per pagina e ne fa un INDICE: per ognuno i docenti,
 * i giorni, il tema, le aree e le parole in cui cercare. Su quell'indice
 * decide quali racconti escono e conta quanti ne restano per ogni filtro.
 * A WordPress passa solo l'elenco dei racconti da mostrare.
 *
 * Indice
 * 1. Che cosa c'è nell'indirizzo: ricerca, filtri, ordine
 * 2. L'indice dei racconti
 * 3. Quali racconti escono, e quanti
 * 4. Le voci dei filtri
 * 5. Gli indirizzi dell'elenco
 * 6. WordPress prepara l'elenco
 * 7. Prima che la pagina compaia
 *
 * Template: archive-workshop.php e template-parts/archivio/,
 * template-parts/testata/cerca.php, template-parts/card/giorno.php,
 * template-parts/card/tema.php
 */

defined( 'ABSPATH' ) || exit;


/* -------------------------------------------------------------------------
 * 1. Che cosa c'è nell'indirizzo: ricerca, filtri, ordine
 * ---------------------------------------------------------------------- */

// Siamo nell'elenco dei racconti? Vale anche per la pagina di un tema,
// di un'area o di un giorno, che usano lo stesso template.
function moi_e_elenco() {
	return is_post_type_archive( 'workshop' ) || is_tax( moi_tassonomie() );
}

// La parola cercata (vuota se non si sta cercando nulla).
function moi_cerca() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$parola = isset( $_GET['cerca'] ) ? wp_unslash( $_GET['cerca'] ) : '';

	return is_string( $parola ) ? trim( sanitize_text_field( $parola ) ) : '';
}

/**
 * I filtri dell'elenco, nell'ordine in cui si vedono nel pannello.
 * La chiave è il nome che il filtro ha nell'indirizzo: è al plurale apposta,
 * perché "giorno", "tipo" e "area" WordPress li usa già per le pagine delle
 * tassonomie (/giorno/lunedi/).
 *
 *   nome         il titolo del gruppo
 *   tassonomia   da dove arrivano le voci. I docenti non hanno una
 *                tassonomia: sono un campo del workshop
 */
function moi_filtri() {
	return array(
		'aree'    => array(
			'nome'       => __( 'Area', 'moi' ),
			'tassonomia' => 'area',
		),
		'giorni'  => array(
			'nome'       => __( 'Giorno', 'moi' ),
			'tassonomia' => 'giorno',
		),
		'docenti' => array(
			'nome'       => __( 'Docente', 'moi' ),
			'tassonomia' => '',
		),
		'temi'    => array(
			'nome'       => __( 'Tema', 'moi' ),
			'tassonomia' => 'tipo', // la tassonomia "tipo" contiene i temi
		),
	);
}

/**
 * Le voci scelte per un filtro: un elenco di slug. Se il filtro non è
 * nell'indirizzo, un elenco vuoto.
 *
 *   moi_filtro_scelto( 'giorni' )   con ?giorni=lunedi,martedi dà lunedi e martedi
 */
function moi_filtro_scelto( $filtro ) {
	$filtri = moi_filtri();

	if ( ! isset( $filtri[ $filtro ] ) ) {
		return array();
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$valore = isset( $_GET[ $filtro ] ) ? wp_unslash( $_GET[ $filtro ] ) : array();

	// Da un link arriva una riga sola (giorni=lunedi,martedi); dal modulo
	// dei filtri senza JavaScript arriva un elenco (giorni[]=lunedi&giorni[]=martedi)
	if ( is_string( $valore ) ) {
		$valore = explode( ',', $valore );
	}

	// sanitize_title lascia solo lettere minuscole, numeri e trattini
	$scelti = array();
	foreach ( (array) $valore as $voce ) {
		if ( is_string( $voce ) ) {
			$scelti[] = sanitize_title( $voce );
		}
	}

	// Nella pagina di un termine (/giorno/lunedi/) quel termine vale come scelto
	$tassonomia = $filtri[ $filtro ]['tassonomia'];
	if ( $tassonomia && is_tax( $tassonomia ) ) {
		$scelti[] = sanitize_title( get_query_var( $tassonomia ) );
	}

	return array_values( array_unique( array_filter( $scelti ) ) );
}

// Tutte le scelte insieme: il nome del filtro => le sue voci scelte.
function moi_scelte() {
	$scelte = array();

	foreach ( array_keys( moi_filtri() ) as $filtro ) {
		$scelte[ $filtro ] = moi_filtro_scelto( $filtro );
	}

	return $scelte;
}

// I modi di ordinare l'elenco: il nome nell'indirizzo => come si legge.
// Il primo è quello di tutti i giorni, e nell'indirizzo non si scrive.
function moi_ordini() {
	return array(
		'recenti' => __( 'più recenti', 'moi' ),
		'titolo'  => __( 'titolo A–Z', 'moi' ),
	);
}

// L'ordine scelto. Se nell'indirizzo non c'è, o non esiste: i più recenti.
function moi_ordine() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$ordine = isset( $_GET['ordina'] ) && is_string( $_GET['ordina'] ) ? sanitize_key( wp_unslash( $_GET['ordina'] ) ) : '';

	return array_key_exists( $ordine, moi_ordini() ) ? $ordine : 'recenti';
}


/* -------------------------------------------------------------------------
 * 2. L'indice dei racconti
 * ---------------------------------------------------------------------- */

// Solo parole, minuscole e senza accenti, separate da uno spazio: così
// "citta" trova "Città" e le virgolette o i trattini non danno fastidio
// ("ITA-05" diventa "ita 05").
function moi_testo_semplice( $testo ) {
	$testo = strtolower( remove_accents( wp_strip_all_tags( $testo ) ) );

	// Tutto ciò che non è una lettera o un numero diventa uno spazio
	return trim( preg_replace( '/[^\p{L}\p{N}]+/u', ' ', $testo ) );
}

/**
 * L'indice: una riga per ogni workshop pubblicato nella lingua della pagina,
 * in ordine alfabetico. Il numero del workshop => i suoi dati:
 *
 *   aree, giorni, temi   gli slug dei termini spuntati
 *   docenti              gli slug dei docenti (il nome scritto come uno slug)
 *   nomi                 slug del docente => nome del docente
 *   testo                titolo, codice, docenti e termini: è dove si cerca
 *
 * Si costruisce una volta sola per pagina (e per lingua).
 *
 *   $lingua   la lingua dei workshop (it, en). Di solito non serve: vale
 *             quella della pagina. Lo passano i suggerimenti della ricerca
 *             (inc/suggerimenti.php), che non hanno una pagina
 */
function moi_indice_racconti( $lingua = '' ) {
	static $indici = array();

	if ( ! $lingua && function_exists( 'pll_current_language' ) ) {
		$lingua = (string) pll_current_language();
	}
	if ( isset( $indici[ $lingua ] ) ) {
		return $indici[ $lingua ];
	}

	$indice  = array();
	$domanda = array(
		'post_type'      => 'workshop',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	);

	// Polylang: solo i workshop della lingua in cui si sta leggendo
	if ( $lingua ) {
		$domanda['lang'] = $lingua;
	}

	foreach ( get_posts( $domanda ) as $racconto ) {
		$riga   = array( 'nomi' => array() );
		$parole = array( $racconto->post_title, moi_codice( $racconto->ID ) );

		// I docenti
		foreach ( moi_docenti( $racconto->ID ) as $nome ) {
			$riga['nomi'][ sanitize_title( $nome ) ] = $nome;
			$parole[]                                = $nome;
		}
		$riga['docenti'] = array_keys( $riga['nomi'] );

		// I termini: aree, giorni, tema
		foreach ( moi_filtri() as $filtro => $dati ) {
			if ( ! $dati['tassonomia'] ) {
				continue;
			}

			$riga[ $filtro ] = array();
			foreach ( moi_termini_del_workshop( $dati['tassonomia'], $racconto->ID ) as $termine ) {
				$riga[ $filtro ][] = $termine->slug;
				$parole[]          = moi_nome_termine( $termine );
			}
		}

		$riga['testo']            = moi_testo_semplice( implode( ' ', $parole ) );
		$indice[ $racconto->ID ] = $riga;
	}

	$indici[ $lingua ] = $indice;

	return $indice;
}


/* -------------------------------------------------------------------------
 * 3. Quali racconti escono, e quanti
 * ---------------------------------------------------------------------- */

/**
 * Una riga dell'indice passa? Guarda la parola cercata e i filtri scelti.
 *
 *   $tranne   un filtro da NON guardare: serve per contare (vedi moi_conteggi)
 */
function moi_racconto_passa( $riga, $tranne = '' ) {
	// La ricerca: tutte le parole scritte devono esserci, e ognuna come
	// inizio di una parola del racconto. "tern" trova "Terna", ma "terna" non
	// trova "International". Lo spazio davanti serve proprio a questo
	$cercate = preg_split( '/\s+/', moi_testo_semplice( moi_cerca() ), -1, PREG_SPLIT_NO_EMPTY );
	foreach ( $cercate as $parola ) {
		if ( false === strpos( ' ' . $riga['testo'], ' ' . $parola ) ) {
			return false;
		}
	}

	// I filtri: dentro un filtro basta una voce (lunedì OPPURE martedì),
	// tra un filtro e l'altro servono tutti (lunedì E quel tema)
	foreach ( moi_scelte() as $filtro => $scelti ) {
		if ( $filtro === $tranne || ! $scelti ) {
			continue;
		}
		if ( ! array_intersect( $scelti, $riga[ $filtro ] ) ) {
			return false;
		}
	}

	return true;
}

// I numeri dei workshop che escono nell'elenco.
function moi_racconti_trovati() {
	static $trovati = null;

	if ( null === $trovati ) {
		$trovati = array();
		foreach ( moi_indice_racconti() as $id => $riga ) {
			if ( moi_racconto_passa( $riga ) ) {
				$trovati[] = $id;
			}
		}
	}

	return $trovati;
}

// Quanti racconti escono.
function moi_quanti_racconti() {
	return count( moi_racconti_trovati() );
}

/**
 * Il numero accanto a ogni voce di un filtro: slug => quanti racconti.
 * Dice quanti racconti ha quella voce tra quelli che passano la ricerca e
 * GLI ALTRI filtri: per questo il filtro stesso non si guarda. Così, con
 * "lunedì" scelto, accanto a "martedì" si legge quanti se ne aggiungono.
 *
 *   moi_conteggi( 'giorni' )
 */
function moi_conteggi( $filtro ) {
	static $conteggi = array();

	if ( ! isset( $conteggi[ $filtro ] ) ) {
		$conteggi[ $filtro ] = array();

		foreach ( moi_indice_racconti() as $riga ) {
			if ( ! isset( $riga[ $filtro ] ) || ! moi_racconto_passa( $riga, $filtro ) ) {
				continue;
			}
			foreach ( $riga[ $filtro ] as $slug ) {
				$conteggi[ $filtro ][ $slug ] = isset( $conteggi[ $filtro ][ $slug ] ) ? $conteggi[ $filtro ][ $slug ] + 1 : 1;
			}
		}
	}

	return $conteggi[ $filtro ];
}


/* -------------------------------------------------------------------------
 * 4. Le voci dei filtri
 * ---------------------------------------------------------------------- */

// Per mettere i nomi in ordine alfabetico senza badare a maiuscole e accenti.
function moi_ordine_alfabetico( $uno, $altro ) {
	return strcmp( moi_testo_semplice( $uno ), moi_testo_semplice( $altro ) );
}

/**
 * Le voci di un filtro: slug => come si legge.
 * Aree, giorni e temi arrivano dagli elenchi di inc/edizione.php, nel loro
 * ordine. I docenti arrivano dai workshop, in ordine alfabetico.
 *
 *   moi_voci_filtro( 'aree' )
 */
function moi_voci_filtro( $filtro ) {
	$filtri = moi_filtri();
	$voci   = array();

	if ( ! isset( $filtri[ $filtro ] ) ) {
		return $voci;
	}

	if ( 'docenti' === $filtro ) {
		foreach ( moi_indice_racconti() as $riga ) {
			$voci += $riga['nomi'];
		}
		uasort( $voci, 'moi_ordine_alfabetico' );

		return $voci;
	}

	foreach ( moi_elenco( $filtri[ $filtro ]['tassonomia'] ) as $slug => $dati ) {
		// Un giorno si scrive con la sua data: "30 nov"
		$voci[ $slug ] = 'giorni' === $filtro ? $dati['numero'] . ' ' . $dati['mese_breve'] : $dati['nome'];
	}

	return $voci;
}

/**
 * I filtri attivi in questo momento, da mostrare come etichette che si
 * possono togliere: "Area: Moda e abito ✕".
 * Per ognuno: il testo e l'indirizzo dell'elenco SENZA quel filtro.
 */
function moi_filtri_attivi() {
	$attivi = array();
	$scelte = moi_scelte();
	$cerca  = moi_cerca();

	if ( '' !== $cerca ) {
		$attivi[] = array(
			/* translators: %s: la parola cercata */
			'testo' => sprintf( __( 'Cerca: %s', 'moi' ), $cerca ),
			'link'  => moi_indirizzo_elenco( $scelte, '', moi_ordine() ),
		);
	}

	foreach ( moi_filtri() as $filtro => $dati ) {
		$voci = moi_voci_filtro( $filtro );

		foreach ( $scelte[ $filtro ] as $slug ) {
			$senza            = $scelte;
			$senza[ $filtro ] = array_diff( $scelte[ $filtro ], array( $slug ) );

			$attivi[] = array(
				'testo' => $dati['nome'] . ': ' . ( isset( $voci[ $slug ] ) ? $voci[ $slug ] : $slug ),
				'link'  => moi_indirizzo_elenco( $senza, $cerca, moi_ordine() ),
			);
		}
	}

	return $attivi;
}

// "6 racconti", "1 racconto".
function moi_testo_quanti( $quanti ) {
	/* translators: %s: quanti racconti */
	return sprintf( _n( '%s racconto', '%s racconti', $quanti, 'moi' ), number_format_i18n( $quanti ) );
}


/* -------------------------------------------------------------------------
 * 5. Gli indirizzi dell'elenco
 * ---------------------------------------------------------------------- */

/**
 * L'indirizzo dell'elenco dei racconti, nella lingua della pagina, con dentro
 * quello che gli si passa. Scrive solo quello che serve, sempre nello stesso
 * ordine: lo stesso elenco ha sempre lo stesso indirizzo.
 *
 *   $scelte   il nome del filtro => le voci scelte (come moi_scelte())
 *   $cerca    la parola cercata
 *   $ordine   'recenti' oppure 'titolo'
 */
function moi_indirizzo_elenco( $scelte = array(), $cerca = '', $ordine = 'recenti' ) {
	$parti = array();

	// add_query_arg non tocca i valori: spazi e accenti li sistemiamo qui
	if ( '' !== $cerca ) {
		$parti['cerca'] = rawurlencode( $cerca );
	}

	foreach ( array_keys( moi_filtri() ) as $filtro ) {
		if ( ! empty( $scelte[ $filtro ] ) ) {
			$parti[ $filtro ] = implode( ',', $scelte[ $filtro ] );
		}
	}

	if ( 'recenti' !== $ordine && array_key_exists( $ordine, moi_ordini() ) ) {
		$parti['ordina'] = $ordine;
	}

	return add_query_arg( $parti, get_post_type_archive_link( 'workshop' ) );
}

/**
 * L'indirizzo dell'elenco filtrato per un solo termine: lo usano le card
 * dei giorni e le tessere dei temi della Home.
 *
 *   moi_link_filtro( 'giorno', 'lunedi' )         /workshop/?giorni=lunedi
 *   moi_link_filtro( 'tipo', 'mondi-possibili' )  /workshop/?temi=mondi-possibili
 */
function moi_link_filtro( $tassonomia, $slug ) {
	foreach ( moi_filtri() as $filtro => $dati ) {
		if ( $tassonomia && $dati['tassonomia'] === $tassonomia ) {
			return moi_indirizzo_elenco( array( $filtro => array( $slug ) ) );
		}
	}

	return moi_indirizzo_elenco();
}

// L'indirizzo dell'elenco senza ricerca e senza filtri. L'ordine resta.
function moi_link_azzera() {
	return moi_indirizzo_elenco( array(), '', moi_ordine() );
}


/* -------------------------------------------------------------------------
 * 6. WordPress prepara l'elenco
 * ---------------------------------------------------------------------- */

// Prima che WordPress cerchi i workshop dell'elenco, gli diciamo quali
// mostrare e in che ordine. Parte dopo moi_tutti_i_workshop (functions.php),
// che li mette tutti in una pagina: per questo il 20.
function moi_prepara_i_racconti( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ! $query->is_post_type_archive( 'workshop' ) && ! $query->is_tax( moi_tassonomie() ) ) {
		return;
	}

	// Quali: quelli trovati nell'indice. Se non ce n'è nessuno gli passiamo
	// uno 0, altrimenti WordPress li mostrerebbe tutti
	$trovati = moi_racconti_trovati();
	$query->set( 'post__in', $trovati ? $trovati : array( 0 ) );
	$query->set( 'posts_per_page', -1 );

	// In che ordine. I workshop sono stati creati tutti lo stesso giorno
	// dalla lista ufficiale, quindi "più recenti" vuol dire: modificati per
	// ultimi. A parità, in ordine alfabetico
	if ( 'titolo' === moi_ordine() ) {
		$query->set( 'orderby', 'title' );
		$query->set( 'order', 'ASC' );
	} else {
		$query->set(
			'orderby',
			array(
				'modified' => 'DESC',
				'title'    => 'ASC',
			)
		);
	}
}
add_action( 'pre_get_posts', 'moi_prepara_i_racconti', 20 );

/**
 * Mescola in modo equilibrato i racconti con la foto e quelli senza: le card
 * senza foto non finiscono tutte vicine, ma sparse in modo uniforme
 * nell'elenco. Dentro ciascun gruppo l'ordine scelto (recenti, A-Z) resta.
 *
 * @param WP_Post[] $racconti I workshop, già in ordine.
 * @return WP_Post[]
 */
function moi_alterna_foto( $racconti ) {
	$con   = array();
	$senza = array();
	foreach ( $racconti as $racconto ) {
		if ( get_field( 'copertina', $racconto->ID ) ) {
			$con[] = $racconto;
		} else {
			$senza[] = $racconto;
		}
	}
	if ( ! $con || ! $senza ) {
		return $racconti;
	}

	// Ogni posto va al gruppo che è più "indietro" rispetto alla sua quota
	$totale    = count( $racconti );
	$in_ordine = array();
	$c         = 0;
	$s         = 0;
	for ( $posto = 1; $posto <= $totale; $posto++ ) {
		$quota_senza = $posto * count( $senza ) / $totale;
		if ( $s < count( $senza ) && ( $s < $quota_senza - 0.5 || $c >= count( $con ) ) ) {
			$in_ordine[] = $senza[ $s++ ];
		} else {
			$in_ordine[] = $con[ $c++ ];
		}
	}
	return $in_ordine;
}

// L'elenco dei racconti esce con le card con e senza foto alternate
function moi_elenco_equilibrato( $racconti, $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return $racconti;
	}
	if ( ! $query->is_post_type_archive( 'workshop' ) && ! $query->is_tax( moi_tassonomie() ) ) {
		return $racconti;
	}
	return moi_alterna_foto( $racconti );
}
add_filter( 'the_posts', 'moi_elenco_equilibrato', 10, 2 );

// Gli indirizzi scritti in un altro modo portano a quello giusto.
function moi_indirizzo_in_ordine() {
	// La ricerca di WordPress (/?s=parola) non ha una pagina sua: porta
	// all'elenco dei racconti
	if ( is_search() ) {
		wp_safe_redirect( moi_indirizzo_elenco( array(), trim( get_search_query( false ) ) ), 301 );
		exit;
	}

	if ( ! is_post_type_archive( 'workshop' ) ) {
		return;
	}

	// Il modulo dei filtri, senza JavaScript, scrive l'indirizzo a modo suo:
	// un pezzo per ogni voce (giorni[]=lunedi&giorni[]=martedi), la ricerca
	// anche se è vuota, l'ordine anche se è quello di tutti i giorni
	$da_riscrivere = false;

	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	foreach ( array_keys( moi_filtri() ) as $filtro ) {
		if ( isset( $_GET[ $filtro ] ) && is_array( $_GET[ $filtro ] ) ) {
			$da_riscrivere = true;
		}
	}
	if ( isset( $_GET['cerca'] ) && '' === moi_cerca() ) {
		$da_riscrivere = true;
	}
	if ( isset( $_GET['ordina'] ) && 'recenti' === moi_ordine() ) {
		$da_riscrivere = true;
	}
	// phpcs:enable

	if ( $da_riscrivere ) {
		wp_safe_redirect( moi_indirizzo_elenco( moi_scelte(), moi_cerca(), moi_ordine() ) );
		exit;
	}
}
add_action( 'template_redirect', 'moi_indirizzo_in_ordine' );


/* -------------------------------------------------------------------------
 * 7. Prima che la pagina compaia
 *
 * Due cose che il CSS deve sapere subito, prima di disegnare la pagina
 * (per questo stanno nella <head> e non in js/archivio.js):
 * - che JavaScript funziona: <html> prende la classe "con-js". Senza, i
 *   filtri restano tutti aperti nella pagina (css/archivio.css, punto 8);
 * - se sul desktop i filtri erano stati nascosti: <html> prende la classe
 *   "filtri-chiusi". Il browser ricorda la scelta ("chiusi" o "aperti").
 * ---------------------------------------------------------------------- */

function moi_filtri_iniziali() {
	if ( ! moi_e_elenco() ) {
		return;
	}

	$js = "( function () {
	var pagina = document.documentElement;
	pagina.classList.add( 'con-js' );
	try {
		if ( window.localStorage.getItem( 'moi-filtri' ) === 'chiusi' ) {
			pagina.classList.add( 'filtri-chiusi' );
		}
	} catch ( errore ) {}
} )();";

	wp_print_inline_script_tag( $js, array( 'id' => 'moi-filtri-iniziali' ) );
}
add_action( 'wp_head', 'moi_filtri_iniziali', 1 );
