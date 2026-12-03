<?php
/**
 * MOI 2026 · L'edizione: giorni, temi e aree.
 *
 * QUESTO FILE LO GESTISCE SOLO CHI INSEGNA.
 *
 * Ogni workshop si classifica in tre modi (le tassonomie, registrate in
 * functions.php, parte 3):
 *   giorno   i giorni in cui si tiene        lunedì, martedì...
 *   tipo     il tema: uno dei 10 ufficiali   Mondi possibili...
 *   area     di che cosa si occupa           Moda e abito...
 *
 * Attenzione al nome: la tassonomia si chiama "tipo" (in bacheca: Workshop >
 * Tipi), ma quello che contiene sono i 10 temi di MOI 2026. Nel codice del
 * tema chi legge il tema di un workshop usa moi_tema().
 *
 * Qui ci sono gli elenchi dei termini. Sono la cosa che cambia da un anno
 * all'altro: per una nuova edizione si riscrive questo file.
 * Il tema crea da solo in bacheca i termini che mancano (punto 5) e li tiene
 * nell'ordine in cui sono scritti qui (punto 6).
 *
 * Ogni termine ha uno "slug" (il nome negli indirizzi: moda-e-abito) e un
 * nome. Il nome è scritto dentro __( ... ): così in inglese esce la
 * traduzione che sta in languages/en_US.po.
 *
 * Indice
 * 1. Quali tassonomie
 * 2. I giorni
 * 3. I temi (tassonomia "tipo")
 * 4. Le aree
 * 5. Creare in bacheca i termini che mancano
 * 6. I termini sempre nello stesso ordine
 * 7. Le edizioni passate (pagina "Archivio")
 */

defined( 'ABSPATH' ) || exit;

// Il numero di questi elenchi. Quando aggiungi un termine, cambia il numero
// (2026.2, 2026.3...): alla prima pagina aperta il tema crea quello che manca.
if ( ! defined( 'MOI_EDIZIONE' ) ) {
	define( 'MOI_EDIZIONE', '2026.1' );
}


/* -------------------------------------------------------------------------
 * 1. Quali tassonomie
 * ---------------------------------------------------------------------- */

// Le tre tassonomie dei workshop.
function moi_tassonomie() {
	return array( 'giorno', 'tipo', 'area' );
}

/**
 * L'elenco dei termini di una tassonomia: slug => dati del termine.
 *
 *   moi_elenco( 'area' )
 */
function moi_elenco( $tassonomia ) {
	switch ( $tassonomia ) {
		case 'giorno':
			return moi_giorni();
		case 'tipo':
			return moi_temi(); // la tassonomia "tipo" contiene i temi
		case 'area':
			return moi_aree();
	}

	return array();
}


/* -------------------------------------------------------------------------
 * 2. I giorni
 *
 * La settimana di workshop: da lunedì 30 novembre a venerdì 4 dicembre 2026.
 * Per ogni giorno: la data (anno-mese-giorno: dice quale card è "Oggi"
 * nella Home), il nome, il numero del giorno, il mese per esteso e
 * abbreviato. Con questi pezzi il tema scrive "30 nov" e "1–2 dicembre".
 * ---------------------------------------------------------------------- */

function moi_giorni() {
	return array(
		'lunedi'    => array(
			'data'       => '2026-11-30',
			'nome'       => __( 'Lunedì', 'moi' ),
			'numero'     => 30,
			'mese'       => __( 'novembre', 'moi' ),
			'mese_breve' => __( 'nov', 'moi' ),
		),
		'martedi'   => array(
			'data'       => '2026-12-01',
			'nome'       => __( 'Martedì', 'moi' ),
			'numero'     => 1,
			'mese'       => __( 'dicembre', 'moi' ),
			'mese_breve' => __( 'dic', 'moi' ),
		),
		'mercoledi' => array(
			'data'       => '2026-12-02',
			'nome'       => __( 'Mercoledì', 'moi' ),
			'numero'     => 2,
			'mese'       => __( 'dicembre', 'moi' ),
			'mese_breve' => __( 'dic', 'moi' ),
		),
		'giovedi'   => array(
			'data'       => '2026-12-03',
			'nome'       => __( 'Giovedì', 'moi' ),
			'numero'     => 3,
			'mese'       => __( 'dicembre', 'moi' ),
			'mese_breve' => __( 'dic', 'moi' ),
		),
		'venerdi'   => array(
			'data'       => '2026-12-04',
			'nome'       => __( 'Venerdì', 'moi' ),
			'numero'     => 4,
			'mese'       => __( 'dicembre', 'moi' ),
			'mese_breve' => __( 'dic', 'moi' ),
		),
	);
}


/* -------------------------------------------------------------------------
 * 3. I temi (tassonomia "tipo")
 *
 * I 10 temi ufficiali di MOI 2026, nell'ordine della lista ufficiale
 * (setup/workshop-ufficiali.json). Sono i termini della tassonomia "tipo".
 * Il numero dice quale simbolo ha il tema: il tema 4 usa
 * img/temi/tema-04.svg e img/temi/tema-04-premuto.svg.
 * ---------------------------------------------------------------------- */

function moi_temi() {
	return array(
		'mondi-possibili'         => array(
			'nome'   => __( 'Mondi possibili', 'moi' ),
			'numero' => 1,
		),
		'identita-in-movimento'   => array(
			'nome'   => __( 'Identità in movimento', 'moi' ),
			'numero' => 2,
		),
		'la-materia-cambia-forma' => array(
			'nome'   => __( 'La materia cambia forma', 'moi' ),
			'numero' => 3,
		),
		'oltre-limmagine'         => array(
			'nome'   => __( 'Oltre l’immagine', 'moi' ),
			'numero' => 4,
		),
		'storie-da-inventare'     => array(
			'nome'   => __( 'Storie da inventare', 'moi' ),
			'numero' => 5,
		),
		'corpi-suoni-spazi'       => array(
			'nome'   => __( 'Corpi, suoni, spazi', 'moi' ),
			'numero' => 6,
		),
		'nuove-nature'            => array(
			'nome'   => __( 'Nuove nature', 'moi' ),
			'numero' => 7,
		),
		'futuri-artificiali'      => array(
			'nome'   => __( 'Futuri artificiali', 'moi' ),
			'numero' => 8,
		),
		'progettare-limpossibile' => array(
			'nome'   => __( 'Progettare l’impossibile', 'moi' ),
			'numero' => 9,
		),
		'cambiare-prospettiva'    => array(
			'nome'   => __( 'Cambiare prospettiva', 'moi' ),
			'numero' => 10,
		),
	);
}


/* -------------------------------------------------------------------------
 * 4. Le aree
 *
 * Di che cosa si occupa il workshop. Sono le 14 aree dei filtri
 * dell'archivio, nello stesso ordine del design.
 * ---------------------------------------------------------------------- */

function moi_aree() {
	return array(
		'animazione-e-motion'     => array( 'nome' => __( 'Animazione e motion', 'moi' ) ),
		'moda-e-abito'            => array( 'nome' => __( 'Moda e abito', 'moi' ) ),
		'tessile-e-materiali'     => array( 'nome' => __( 'Tessile e materiali', 'moi' ) ),
		'performance-e-corpo'     => array( 'nome' => __( 'Performance e corpo', 'moi' ) ),
		'suono-e-musica'          => array( 'nome' => __( 'Suono e musica', 'moi' ) ),
		'cinema-e-video'          => array( 'nome' => __( 'Cinema e video', 'moi' ) ),
		'illustrazione-e-fumetto' => array( 'nome' => __( 'Illustrazione e fumetto', 'moi' ) ),
		'tipografia-e-lettering'  => array( 'nome' => __( 'Tipografia e lettering', 'moi' ) ),
		'editoria-e-scrittura'    => array( 'nome' => __( 'Editoria e scrittura', 'moi' ) ),
		'brand-e-comunicazione'   => array( 'nome' => __( 'Brand e comunicazione', 'moi' ) ),
		'design-e-oggetti'        => array( 'nome' => __( 'Design e oggetti', 'moi' ) ),
		'immagine-e-fotografia'   => array( 'nome' => __( 'Immagine e fotografia', 'moi' ) ),
		'ambiente-e-natura'       => array( 'nome' => __( 'Ambiente e natura', 'moi' ) ),
		'ai-dati-e-tecnologia'    => array( 'nome' => __( 'AI, dati e tecnologia', 'moi' ) ),
	);
}


/* -------------------------------------------------------------------------
 * 5. Creare in bacheca i termini che mancano
 *
 * I termini degli elenchi devono esistere anche in bacheca (Workshop >
 * Giorni, Tipi, Aree), altrimenti non si possono spuntare.
 * Un termine c'è già se ha lo stesso slug: "Mondi Possibili", creato a mano,
 * ha lo slug mondi-possibili e quindi non viene creato una seconda volta.
 * Il tema li crea da solo: la prima volta, e ogni volta che cambia
 * MOI_EDIZIONE. Crea solo quello che manca: non rinomina e non cancella.
 * ---------------------------------------------------------------------- */

// Lascia i nomi come sono scritti qui sopra, in italiano, anche quando la
// pagina aperta è in inglese: in bacheca i termini hanno il nome italiano.
function moi_testo_originale( $traduzione, $testo ) {
	return $testo;
}

// Crea i termini che mancano. Si può chiamare tutte le volte che si vuole.
function moi_crea_termini() {
	add_filter( 'gettext_moi', 'moi_testo_originale', 10, 2 );

	foreach ( moi_tassonomie() as $tassonomia ) {
		foreach ( moi_elenco( $tassonomia ) as $slug => $termine ) {
			if ( ! get_term_by( 'slug', $slug, $tassonomia ) ) {
				wp_insert_term( $termine['nome'], $tassonomia, array( 'slug' => $slug ) );
			}
		}
	}

	remove_filter( 'gettext_moi', 'moi_testo_originale', 10 );
}

// Se gli elenchi sono cambiati (o il tema è appena arrivato): crea i termini
// e fa ricalcolare gli indirizzi (/tipo/..., /area/..., /giorno/...).
function moi_edizione_aggiornata() {
	if ( MOI_EDIZIONE === get_option( 'moi_edizione' ) ) {
		return;
	}

	moi_crea_termini();
	flush_rewrite_rules();
	update_option( 'moi_edizione', MOI_EDIZIONE );
}
add_action( 'init', 'moi_edizione_aggiornata', 20 ); // 20 = dopo che functions.php ha registrato le tassonomie


/* -------------------------------------------------------------------------
 * 6. I termini sempre nello stesso ordine
 *
 * WordPress mette i termini in ordine alfabetico: giovedì verrebbe prima di
 * lunedì. Qui li rimettiamo nell'ordine degli elenchi, in bacheca e nel sito.
 * I termini aggiunti a mano, che negli elenchi non ci sono, vanno in fondo.
 * ---------------------------------------------------------------------- */

// Riordina un gruppo di termini di una tassonomia.
function moi_ordina_termini( $termini, $tassonomia ) {
	$posti = array_flip( array_keys( moi_elenco( $tassonomia ) ) ); // slug => posto nell'elenco: 0, 1, 2...

	usort(
		$termini,
		function ( $a, $b ) use ( $posti ) {
			$posto_a = isset( $posti[ $a->slug ] ) ? $posti[ $a->slug ] : PHP_INT_MAX;
			$posto_b = isset( $posti[ $b->slug ] ) ? $posti[ $b->slug ] : PHP_INT_MAX;

			if ( $posto_a === $posto_b ) {
				return strcasecmp( $a->name, $b->name );
			}

			return $posto_a < $posto_b ? -1 : 1;
		}
	);

	return $termini;
}

// Ogni volta che WordPress prepara l'elenco dei termini di una delle nostre
// tassonomie (le caselle da spuntare in bacheca, i filtri del sito).
function moi_termini_in_ordine( $termini, $tassonomie, $richiesta ) {
	$tassonomie = (array) $tassonomie;

	// Solo una tassonomia alla volta, e solo se è una delle nostre
	if ( 1 !== count( $tassonomie ) || ! in_array( reset( $tassonomie ), moi_tassonomie(), true ) ) {
		return $termini;
	}

	// Se chi chiede vuole un altro ordine (per esempio per numero di workshop), lo lasciamo
	if ( isset( $richiesta['orderby'] ) && 'name' !== $richiesta['orderby'] ) {
		return $termini;
	}

	// A volte WordPress restituisce solo i numeri o i nomi: lì non c'è nulla da riordinare
	if ( ! $termini || ! ( reset( $termini ) instanceof WP_Term ) ) {
		return $termini;
	}

	return moi_ordina_termini( $termini, reset( $tassonomie ) );
}
add_filter( 'get_terms', 'moi_termini_in_ordine', 10, 3 );

// Lo stesso ordine quando WordPress legge i termini di un solo workshop
// (get_the_terms): per esempio la colonna "Giorni" nell'elenco in bacheca.
function moi_termini_del_post_in_ordine( $termini, $id, $tassonomia ) {
	if ( is_array( $termini ) && in_array( $tassonomia, moi_tassonomie(), true ) ) {
		return moi_ordina_termini( $termini, $tassonomia );
	}

	return $termini;
}
add_filter( 'get_the_terms', 'moi_termini_del_post_in_ordine', 10, 3 );

// In bacheca WordPress sposta in cima le caselle già spuntate. Per i nostri
// elenchi le lasciamo al loro posto: i giorni restano in fila, da lunedì a venerdì.
function moi_caselle_al_loro_posto( $impostazioni ) {
	if ( isset( $impostazioni['taxonomy'] ) && in_array( $impostazioni['taxonomy'], moi_tassonomie(), true ) ) {
		$impostazioni['checked_ontop'] = false;
	}

	return $impostazioni;
}
add_filter( 'wp_terms_checklist_args', 'moi_caselle_al_loro_posto' );


/* -------------------------------------------------------------------------
 * 7. Le edizioni passate (pagina "Archivio")
 *
 * Una riga per edizione, dalla più recente. Ogni edizione ha il suo sito su
 * workshop.naba.it (il sito di NABA: qui ci sono solo i link).
 *   anno    l'anno
 *   tema    il tema di quell'edizione, se si sa ('' = non si mostra)
 *   nota    una riga al posto del tema, se serve ("luglio 2019")
 *   siti    i siti: una città e il suo indirizzo. Con due città la
 *           tessera mostra le due città, ognuna con il suo link
 * L'edizione di quest'anno non sta qui: la tessera "In corso" la costruisce
 * la pagina, da moi_giorni() e dalla pagina "Il progetto".
 * Nuovo anno: l'edizione appena finita va in cima a questo elenco.
 * ---------------------------------------------------------------------- */

function moi_edizioni() {
	return array(
		array(
			'anno' => 2025,
			'tema' => 'Between',
			'nota' => '',
			'siti' => array(
				array(
					'citta'     => 'milano',
					'indirizzo' => 'https://workshop.naba.it/2025/milano/',
				),
				array(
					'citta'     => 'roma',
					'indirizzo' => 'https://workshop.naba.it/2025/roma/',
				),
			),
		),
		array(
			'anno' => 2024,
			'tema' => '',
			'nota' => '',
			'siti' => array( array( 'citta' => 'milano', 'indirizzo' => 'https://workshop.naba.it/2024/' ) ),
		),
		array(
			'anno' => 2023,
			'tema' => '',
			'nota' => '',
			'siti' => array( array( 'citta' => 'milano', 'indirizzo' => 'https://workshop.naba.it/2023/' ) ),
		),
		array(
			'anno' => 2022,
			'tema' => '',
			'nota' => '',
			'siti' => array( array( 'citta' => 'milano', 'indirizzo' => 'https://workshop.naba.it/2022/' ) ),
		),
		array(
			'anno' => 2021,
			'tema' => '',
			'nota' => '',
			'siti' => array( array( 'citta' => 'milano', 'indirizzo' => 'https://workshop.naba.it/2021/' ) ),
		),
		array(
			'anno' => 2020,
			'tema' => '',
			'nota' => '',
			'siti' => array( array( 'citta' => 'milano', 'indirizzo' => 'https://workshop.naba.it/2020/' ) ),
		),
		array(
			'anno' => 2019,
			'tema' => '',
			'nota' => __( 'luglio 2019', 'moi' ),
			'siti' => array( array( 'citta' => 'milano', 'indirizzo' => 'https://workshop.naba.it/luglio2019/' ) ),
		),
		array(
			'anno' => 2018,
			'tema' => '',
			'nota' => '',
			'siti' => array( array( 'citta' => 'milano', 'indirizzo' => 'https://workshop.naba.it/2018/' ) ),
		),
	);
}

// I nomi delle città delle edizioni, tradotti
function moi_citta() {
	return array(
		'milano' => __( 'Milano', 'moi' ),
		'roma'   => __( 'Roma', 'moi' ),
	);
}
