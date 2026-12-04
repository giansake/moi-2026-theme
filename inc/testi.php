<?php
/**
 * I TESTI DEL SITO, MODIFICABILI DALLA BACHECA
 *
 * Titoli, occhielli, frasi d'apertura e descrizioni si scrivono in bacheca:
 *   Il progetto, Redazione, Archivio   nei campi della pagina: ogni lingua ha
 *                                      la sua pagina, quindi i suoi campi
 *   Home, Racconti, Temi, footer       in "Testi del sito" (menu a sinistra),
 *                                      italiano e inglese affiancati
 * Le etichette dell'interfaccia (bottoni, filtri, "Chiudi", i messaggi per il
 * lettore di schermo) restano nel tema, tradotte in languages/en_US.po.
 *
 * Qui sotto c'è il testo di partenza di ogni campo. Serve due volte:
 *   - sul sito: se il campo è vuoto si vede lui;
 *   - in bacheca: un campo vuoto si apre già scritto con lui, nella lingua
 *     della pagina, così si corregge solo quello che serve. Aggiornando la
 *     pagina il testo resta salvato nel campo.
 * Un campo svuotato torna al testo di partenza: una frase non si toglie da qui.
 * TRANNE i campi facoltativi (moi_testi_facoltativi(), qui sotto): le frasi
 * sotto i titoli e nelle card di "Il tema in breve", "I team" e "Come
 * lavoriamo". Per loro il campo vuoto resta vuoto, sul sito e in bacheca:
 * si vedono solo il titolo della sezione, il modulo e il titolo delle card.
 *
 * I campi: acf-json/group_progetto.json, group_redazione.json,
 * group_archivio.json e group_testi_sito.json. Il nome di un campo è la
 * chiave qui sotto; nei "Testi del sito" ha in più _it o _en.
 *
 * Indice
 *   1. I testi di partenza
 *   2. Leggere un testo: moi_testo()
 *   3. "Testi del sito": la pagina delle opzioni
 *   4. In bacheca i campi vuoti si aprono già scritti
 *   5. Le edizioni passate (pagina Archivio)
 *   6. I campi che si scrivono solo nella pagina italiana
 */

defined( 'ABSPATH' ) || exit;


/* -------------------------------------------------------------------------
 * 1. I testi di partenza
 *
 * Per gruppo: la pagina che li usa ("sito" = i Testi del sito). Sono in
 * italiano; in inglese li traduce languages/en_US.po, come prima.
 * ---------------------------------------------------------------------- */

function moi_testi_di_partenza() {
	return array(

		// La pagina "Il progetto" (page-templates/template-progetto.php)
		'progetto'  => array(
			'occhiello'          => __( 'Matter of Identity · edizione 2026', 'moi' ),
			'titolo'             => __( 'Fantasia', 'moi' ),
			'introduzione'       => __( 'Che cosa succede quando immaginiamo? Per cinque giorni, ottanta workshop mettono alla prova la fantasia. Incontrano altri linguaggi, sbagliano, riprovano e scoprono che forma può prendere un’idea.', 'moi' ),
			'luogo'              => __( 'NABA Milano', 'moi' ),
			'idee_occhiello'     => __( 'Il tema in breve', 'moi' ),
			'idee_titolo'        => __( 'Da uno sguardo nasce un’idea', 'moi' ),
			'idee_intro'         => __( 'Tutto comincia da ciò che percepiamo. Un’immagine, un suono, un gesto suggeriscono qualcosa che ancora non c’è. La fantasia è lo spazio tra quello che vediamo e quello che potrebbe esistere.', 'moi' ),
			'idea_1_titolo'      => __( 'Osservare', 'moi' ),
			'idea_1_testo'       => __( 'Fermarsi su un dettaglio, ascoltare un suono, seguire un gesto. La percezione mette in relazione ciò che incontriamo e il modo in cui lo viviamo.', 'moi' ),
			'idea_2_titolo'      => __( 'Immaginare', 'moi' ),
			'idea_2_testo'       => __( 'Un personaggio o un mondo inventato possono coinvolgerci anche quando sappiamo che non sono reali. È lo spazio del «come se».', 'moi' ),
			'idea_3_titolo'      => __( 'Dare forma', 'moi' ),
			'idea_3_testo'       => __( 'Un’intuizione diventa una prova, poi una scelta, poi un progetto. Nei workshop le mani e i materiali verificano quello che la mente ha immaginato.', 'moi' ),
			'testo_occhiello'    => __( 'Il «come se»', 'moi' ),
			'testo_titolo'       => __( 'Dentro un’altra possibilità', 'moi' ),
			'citazione'          => __( 'tutto possiede il carattere del come-se.', 'moi' ),
			'autori'             => 'Guido Tattoni e Simone Domenico Liscio',
			'riassunto'          => __( 'Siamo a teatro. Sappiamo che gli attori interpretano una parte, eppure seguiamo la storia, ci lasciamo coinvolgere. La fantasia rende possibile questa esperienza: entriamo in un mondo che esiste davanti a noi nella forma del «come se».', 'moi' ),
			'temi_occhiello'     => __( 'Dieci temi', 'moi' ),
			'temi_titolo'        => __( 'Da quale tema vuoi cominciare?', 'moi' ),
			'temi_testo'         => __( 'Corpi, immagini, materia, storie: dieci temi attraversano i workshop. Comincia da quello che ti incuriosisce e segui chi ci ha lavorato.', 'moi' ),
			'racconti_occhiello' => __( 'Voci dai workshop', 'moi' ),
			'racconti_titolo'    => __( 'Tra le idee e le mani', 'moi' ),
		),

		// La pagina "Redazione" (page-templates/template-redazione.php)
		'redazione' => array(
			'occhiello'                => __( 'MOI 2026 · Chi racconta', 'moi' ),
			'introduzione'             => __( 'Tra i tavoli dei workshop ci sono idee, gesti e voci da raccogliere. La redazione di MOI 2026 le racconta con testi, fotografie, video e animazioni. Qui incontri i team che danno forma a queste storie.', 'moi' ),
			'team_titolo'              => __( 'I team', 'moi' ),
			'team_intro'               => __( 'Sei team, modi diversi di raccontare la stessa settimana. Esplora i loro contributi e incontra le persone che lavorano a MOI.', 'moi' ),
			'team_copy_nome'           => __( 'Team Copy', 'moi' ),
			'team_copy_descrizione'    => __( 'Interviste e racconti', 'moi' ),
			'team_social_nome'         => __( 'Team Social', 'moi' ),
			'team_social_descrizione'  => __( 'Storie e contenuti social', 'moi' ),
			'team_video_nome'          => __( 'Team Media', 'moi' ),
			'team_video_descrizione'   => __( 'Riprese e montaggio', 'moi' ),
			'team_motion_nome'         => __( 'Team Motion', 'moi' ),
			'team_motion_descrizione'  => __( 'Animazioni e identità in movimento', 'moi' ),
			'team_web_nome'            => __( 'Team Web', 'moi' ),
			'team_web_descrizione'     => __( 'Progetto e sviluppo del sito', 'moi' ),
			'team_supervisori_nome'    => __( 'Team Supervisori', 'moi' ),
			'team_supervisori_descrizione' => __( 'Coordinamento e revisione', 'moi' ),
			'foto_titolo'              => __( 'La redazione al lavoro', 'moi' ),
			'metodo_titolo'            => __( 'Come lavoriamo', 'moi' ),
			'metodo_intro'             => __( 'Il racconto comincia in aula, tra una domanda e un gesto. Poi passa attraverso la scrittura, la scelta delle immagini e la revisione.', 'moi' ),
			'passo_1_titolo'           => __( 'In aula', 'moi' ),
			'passo_1_testo'            => __( 'Osserviamo ciò che accade: una prova, un confronto, un dettaglio. Raccogliamo appunti, immagini e domande.', 'moi' ),
			'passo_2_titolo'           => __( 'Intervista e riprese', 'moi' ),
			'passo_2_testo'            => __( 'Le interviste danno spazio alle voci dei workshop. Fotografie e riprese ne seguono i gesti, i passaggi e le persone.', 'moi' ),
			'passo_3_titolo'           => __( 'Revisione e pubblicazione', 'moi' ),
			'passo_3_testo'            => __( 'Testi e immagini vengono messi in relazione. La revisione serve a rendere il racconto chiaro e a curare attribuzioni e crediti.', 'moi' ),
			'contatti_titolo'          => __( 'Contatti', 'moi' ),
		),

		// La pagina "Archivio" (page-templates/template-archivio.php). La frase
		// d'apertura non è qui: di partenza conta le edizioni (punto 5)
		'archivio'  => array(
			'occhiello' => 'Matter of Identity',
		),

		// I Testi del sito: la Home, l'elenco dei racconti, le pagine dei temi, il footer
		'sito'      => array(
			'sottotitolo'          => __( 'Intensive workshop', 'moi' ),
			'home_giorni_titolo'   => __( 'Giorno per giorno', 'moi' ),
			'home_racconti_titolo' => __( 'Ultimi racconti', 'moi' ),
			'home_temi_titolo'     => __( 'Esplora per tema', 'moi' ),
			'home_temi_testo'      => __( 'Dieci temi del workshop. Ogni tema ha il suo modulo dell’identità.', 'moi' ),
			'racconti_titolo'      => __( 'Racconti', 'moi' ),
			'temi_racconti_testo'  => __( 'Ogni workshop ha il suo racconto.', 'moi' ),
			'temi_altri_testo'     => __( 'Ogni tema tiene insieme i workshop che partono dalla stessa domanda.', 'moi' ),
			'piede_info'           => __( 'Intensive workshop · 30 nov – 4 dic 2026 · NABA Milano', 'moi' ),
			'piede_diritti'        => __( '© 2026 NABA – Nuova Accademia di Belle Arti', 'moi' ),
		),
	);
}


/*
 * I campi facoltativi: niente testo di partenza. Vuoto in bacheca = niente
 * sul sito (né la frase, né il suo paragrafo). Deciso il 4 dicembre 2026.
 */
function moi_testi_facoltativi() {
	return array(
		'progetto'  => array( 'idee_intro', 'idea_1_testo', 'idea_2_testo', 'idea_3_testo' ),
		'redazione' => array(
			'team_copy_descrizione',
			'team_social_descrizione',
			'team_video_descrizione',
			'team_motion_descrizione',
			'team_web_descrizione',
			'team_supervisori_descrizione',
			'metodo_intro',
			'passo_1_testo',
			'passo_2_testo',
			'passo_3_testo',
		),
	);
}

// Questo campo è facoltativo?
function moi_testo_facoltativo( $gruppo, $nome ) {
	$facoltativi = moi_testi_facoltativi();

	return isset( $facoltativi[ $gruppo ] ) && in_array( $nome, $facoltativi[ $gruppo ], true );
}


/* -------------------------------------------------------------------------
 * 2. Leggere un testo: moi_testo()
 *
 *   moi_testo( 'redazione', 'team_titolo' )        dalla pagina in cui si è
 *   moi_testo( 'progetto', 'titolo', $pagina )     da un'altra pagina
 *   moi_testo( 'sito', 'home_giorni_titolo' )      dai Testi del sito, nella
 *                                                  lingua della pagina
 *
 * Restituisce il testo del campo, oppure quello di partenza se il campo è
 * vuoto (un campo facoltativo vuoto dà ''). Il testo va ancora protetto
 * quando si stampa (esc_html).
 * ---------------------------------------------------------------------- */

function moi_testo( $gruppo, $nome, $dove = 0 ) {
	static $testi = array();

	// I testi di partenza nella lingua di adesso (una volta per lingua)
	$locale = get_locale();
	if ( ! isset( $testi[ $locale ] ) ) {
		$testi[ $locale ] = moi_testi_di_partenza();
	}
	$partenza = isset( $testi[ $locale ][ $gruppo ][ $nome ] ) ? $testi[ $locale ][ $gruppo ][ $nome ] : '';
	if ( moi_testo_facoltativo( $gruppo, $nome ) ) {
		$partenza = '';
	}

	if ( ! function_exists( 'get_field' ) ) {
		return $partenza;
	}

	if ( 'sito' === $gruppo ) {
		$valore = get_field( $nome . '_' . moi_lingua_dei_testi(), 'option' );
	} else {
		$valore = get_field( $nome, $dove ? $dove : get_the_ID() );
	}

	return ( is_string( $valore ) && '' !== trim( $valore ) ) ? trim( $valore ) : $partenza;
}

// La lingua della pagina, per i Testi del sito: "en" oppure "it"
function moi_lingua_dei_testi() {
	$lingua = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : '';

	return 'en' === $lingua ? 'en' : 'it';
}

// Un testo italiano del tema in inglese, anche dove il sito è in italiano
// (la bacheca): lo traduce languages/en_US.mo, caricato a parte
function moi_in_inglese( $testo ) {
	if ( ! is_textdomain_loaded( 'moi-en' ) ) {
		load_textdomain( 'moi-en', get_stylesheet_directory() . '/languages/en_US.mo' );
	}

	return translate( $testo, 'moi-en' ); // phpcs:ignore WordPress.WP.I18n
}


/* -------------------------------------------------------------------------
 * 3. "Testi del sito": la pagina delle opzioni
 *
 * Una voce nel menu della bacheca, sotto Pagine. La possono aprire anche gli
 * Editori (chi può modificare le pagine). I campi: acf-json/group_testi_sito.json
 * ---------------------------------------------------------------------- */

function moi_pagina_testi_del_sito() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title'      => 'Testi del sito',
			'menu_title'      => 'Testi del sito',
			'menu_slug'       => 'moi-testi',
			'capability'      => 'edit_pages',
			'icon_url'        => 'dashicons-editor-paste-text',
			'position'        => 21,
			'redirect'        => false,
			'post_id'         => 'options',
			'autoload'        => true,
			'update_button'   => 'Salva i testi',
			'updated_message' => 'Testi salvati.',
		)
	);
}
add_action( 'acf/init', 'moi_pagina_testi_del_sito' );


/* -------------------------------------------------------------------------
 * 4. In bacheca i campi vuoti si aprono già scritti
 *
 * Solo nella schermata di modifica: un campo di testo vuoto prende il testo
 * di partenza, nella lingua della pagina (nei Testi del sito: quella che dice
 * il nome, _it o _en). Si riconoscono dalla chiave: field_moi_progetto_...,
 * field_moi_redazione_..., field_moi_archivio_..., field_moi_sito_...
 * ---------------------------------------------------------------------- */

function moi_testo_in_bacheca( $valore, $dove, $campo ) {
	if ( ! is_admin() || wp_doing_ajax() || empty( $campo['key'] ) ) {
		return $valore;
	}
	if ( null !== $valore && ( ! is_string( $valore ) || '' !== trim( $valore ) ) ) {
		return $valore; // il campo ha già un testo
	}
	if ( ! preg_match( '/^field_moi_(progetto|redazione|archivio|sito)_/', $campo['key'], $trovato ) ) {
		return $valore;
	}

	$gruppo = $trovato[1];
	$nome   = $campo['name'];

	// Un campo facoltativo vuoto si apre vuoto
	if ( moi_testo_facoltativo( $gruppo, $nome ) ) {
		return $valore;
	}

	if ( 'sito' === $gruppo ) {
		if ( ! preg_match( '/^(.+)_(it|en)$/', $nome, $parti ) ) {
			return $valore;
		}
		$nome   = $parti[1];
		$lingua = $parti[2];
	} else {
		$lingua = function_exists( 'pll_get_post_language' ) ? (string) pll_get_post_language( (int) $dove ) : 'it';
	}

	$testi = moi_testi_di_partenza(); // in bacheca sono in italiano
	if ( ! isset( $testi[ $gruppo ][ $nome ] ) ) {
		return $valore;
	}

	return 'en' === $lingua ? moi_in_inglese( $testi[ $gruppo ][ $nome ] ) : $testi[ $gruppo ][ $nome ];
}
add_filter( 'acf/load_value', 'moi_testo_in_bacheca', 20, 3 );


/* -------------------------------------------------------------------------
 * 5. Le edizioni passate (pagina Archivio)
 *
 * L'elenco si scrive nella pagina Archivio italiana, campo "Le edizioni":
 * una riga per edizione, dalla più recente. Vale anche per la pagina
 * inglese (la nota ha la sua colonna in inglese). Finché l'elenco è vuoto
 * si vede quello scritto nel tema, moi_edizioni() in inc/edizione.php, e in
 * bacheca il campo si apre già riempito con lui.
 *
 * Restituisce le edizioni nella forma di moi_edizioni(): anno, tema, nota, siti.
 * ---------------------------------------------------------------------- */

function moi_lista_edizioni( $pagina = 0 ) {
	$italiana = moi_pagina_italiana( $pagina ? $pagina : get_the_ID() );
	$righe    = ( $italiana && function_exists( 'get_field' ) ) ? get_field( 'edizioni', $italiana ) : array();

	if ( empty( $righe ) || ! is_array( $righe ) ) {
		return moi_edizioni();
	}

	$inglese  = 'en' === moi_lingua_dei_testi();
	$edizioni = array();
	foreach ( $righe as $riga ) {
		$siti = array();
		foreach ( array_keys( moi_citta() ) as $citta ) {
			$indirizzo = isset( $riga[ 'sito_' . $citta ] ) ? trim( (string) $riga[ 'sito_' . $citta ] ) : '';
			if ( $indirizzo ) {
				$siti[] = array(
					'citta'     => $citta,
					'indirizzo' => $indirizzo,
				);
			}
		}

		// Senza anno o senza un sito la riga non si mostra
		if ( empty( $riga['anno'] ) || ! $siti ) {
			continue;
		}

		$nota = isset( $riga['nota'] ) ? trim( (string) $riga['nota'] ) : '';
		if ( $inglese && ! empty( $riga['nota_en'] ) ) {
			$nota = trim( (string) $riga['nota_en'] );
		}

		$edizioni[] = array(
			'anno' => (int) $riga['anno'],
			'tema' => isset( $riga['tema'] ) ? trim( (string) $riga['tema'] ) : '',
			'nota' => $nota,
			'siti' => $siti,
		);
	}

	return $edizioni ? $edizioni : moi_edizioni();
}

// In bacheca, l'elenco vuoto della pagina italiana si apre con le edizioni del tema
function moi_edizioni_in_bacheca( $valore, $dove ) {
	if ( ! is_admin() || wp_doing_ajax() || ! empty( $valore ) || ! moi_pagina_e_italiana( (int) $dove ) ) {
		return $valore;
	}

	$chiave = 'field_moi_archivio_edizioni_';
	$righe  = array();
	foreach ( moi_edizioni() as $edizione ) {
		$riga = array(
			$chiave . 'anno'    => $edizione['anno'],
			$chiave . 'tema'    => $edizione['tema'],
			$chiave . 'nota'    => $edizione['nota'],
			$chiave . 'nota_en' => $edizione['nota'] ? moi_in_inglese( $edizione['nota'] ) : '',
		);
		foreach ( array_keys( moi_citta() ) as $citta ) {
			$riga[ $chiave . 'sito_' . $citta ] = '';
		}
		foreach ( $edizione['siti'] as $sito ) {
			$riga[ $chiave . 'sito_' . $sito['citta'] ] = $sito['indirizzo'];
		}
		$righe[] = $riga;
	}

	return $righe;
}
add_filter( 'acf/load_value/key=field_moi_archivio_edizioni', 'moi_edizioni_in_bacheca', 20, 2 );


/* -------------------------------------------------------------------------
 * 6. I campi che si scrivono solo nella pagina italiana
 *
 * Le persone dei team (Redazione) e le edizioni (Archivio) valgono per tutte
 * e due le lingue: si scrivono nella pagina italiana. Nella pagina inglese
 * questi campi non si vedono, e al loro posto c'è un avviso.
 * Nei file acf-json: classe "moi-solo-italiano" sui campi, "moi-solo-tradotta"
 * sull'avviso.
 * ---------------------------------------------------------------------- */

// La pagina nella lingua principale (l'italiano). Senza Polylang: la stessa
function moi_pagina_italiana( $pagina ) {
	if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_default_language' ) ) {
		$italiana = pll_get_post( $pagina, pll_default_language() );
		return $italiana ? (int) $italiana : (int) $pagina;
	}

	return (int) $pagina;
}

// È la pagina italiana? Una pagina appena creata, senza lingua, conta come italiana
function moi_pagina_e_italiana( $pagina ) {
	if ( ! function_exists( 'pll_get_post_language' ) || ! function_exists( 'pll_default_language' ) ) {
		return true;
	}
	$lingua = pll_get_post_language( $pagina );

	return ! $lingua || pll_default_language() === $lingua;
}

function moi_campo_per_lingua( $campo ) {
	$classe = isset( $campo['wrapper']['class'] ) ? (string) $campo['wrapper']['class'] : '';
	if ( false === strpos( $classe, 'moi-solo-' ) ) {
		return $campo;
	}

	global $post;
	$italiana = $post ? moi_pagina_e_italiana( $post->ID ) : true;

	if ( false !== strpos( $classe, 'moi-solo-italiano' ) && ! $italiana ) {
		return false;
	}
	if ( false !== strpos( $classe, 'moi-solo-tradotta' ) && $italiana ) {
		return false;
	}

	return $campo;
}
add_filter( 'acf/prepare_field', 'moi_campo_per_lingua' );
