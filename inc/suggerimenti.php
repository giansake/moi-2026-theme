<?php
/**
 * MOI 2026 · I suggerimenti della ricerca.
 *
 * QUESTO FILE LO GESTISCE SOLO CHI INSEGNA.
 *
 * Mentre si scrive nella barra di ricerca (template-parts/testata/cerca.php)
 * sotto il campo compare un elenco di racconti. L'idea e il primo codice
 * sono di Loveth Redaelli (ramo loveth-redaelli).
 *
 * Come funziona: dopo due lettere js/moi.js (punto 2) chiede a WordPress
 *   /wp-json/moi/v1/suggerimenti?cerca=tern&lang=it
 * e riceve al massimo 6 racconti, in JSON. La ricerca è la stessa
 * dell'elenco dei racconti (inc/archivio.php: moi_indice_racconti() e
 * moi_racconto_passa()), quindi i suggerimenti sono i primi risultati che
 * si vedrebbero premendo "Cerca". Prima i racconti in cui la parola è nel
 * titolo, poi gli altri (docente, tema, area, codice).
 *
 * Indice
 * 1. L'indirizzo /wp-json/moi/v1/suggerimenti
 * 2. La risposta
 * 3. Cosa serve a js/moi.js: l'indirizzo, la lingua, le frasi tradotte
 */

defined( 'ABSPATH' ) || exit;


/* -------------------------------------------------------------------------
 * 1. L'indirizzo
 * ---------------------------------------------------------------------- */

function moi_suggerimenti_indirizzo() {
	register_rest_route(
		'moi/v1',
		'/suggerimenti',
		array(
			'methods'             => 'GET',
			'callback'            => 'moi_suggerimenti',
			// Tutti possono chiedere: si leggono solo workshop pubblicati
			'permission_callback' => '__return_true',
			'args'                => array(
				'cerca' => array(
					'type'              => 'string',
					'required'          => true,
					'sanitize_callback' => 'sanitize_text_field',
				),
				'lang'  => array(
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_key',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'moi_suggerimenti_indirizzo' );


/* -------------------------------------------------------------------------
 * 2. La risposta
 *
 *   {
 *     "totale": 12,                    quanti racconti in tutto
 *     "racconti": [                    i primi 6
 *       { "titolo": "...", "indirizzo": "...", "docenti": "Diego Terna",
 *         "tema": "Nuove nature", "numero": 7 }
 *     ]
 *   }
 * ---------------------------------------------------------------------- */

function moi_suggerimenti( WP_REST_Request $richiesta ) {
	$cerca  = trim( (string) $richiesta['cerca'] );
	$lingua = (string) $richiesta['lang'];

	if ( mb_strlen( $cerca ) < 2 ) {
		return rest_ensure_response( array( 'totale' => 0, 'racconti' => array() ) );
	}

	// Solo una lingua che Polylang conosce; i nomi dei temi nella sua lingua
	if ( function_exists( 'pll_languages_list' ) ) {
		$slug   = pll_languages_list( array( 'fields' => 'slug' ) );
		$locale = pll_languages_list( array( 'fields' => 'locale' ) );
		$indice = array_search( $lingua, $slug, true );
		if ( false === $indice ) {
			$lingua = '';
		} elseif ( ! empty( $locale[ $indice ] ) ) {
			switch_to_locale( $locale[ $indice ] );
		}
	} else {
		$lingua = '';
	}

	// moi_racconto_passa() legge la parola da cercare nell'indirizzo (?cerca=),
	// come nell'elenco dei racconti: qui è già lì

	$nel_titolo = array();
	$altri      = array();
	$prima      = preg_split( '/\s+/', moi_testo_semplice( $cerca ), -1, PREG_SPLIT_NO_EMPTY );
	$prima      = $prima ? $prima[0] : '';

	foreach ( moi_indice_racconti( $lingua ) as $id => $riga ) {
		if ( ! moi_racconto_passa( $riga ) ) {
			continue;
		}
		$titolo = ' ' . moi_testo_semplice( get_the_title( $id ) );
		if ( $prima && false !== strpos( $titolo, ' ' . $prima ) ) {
			$nel_titolo[] = $id;
		} else {
			$altri[] = $id;
		}
	}

	$trovati  = array_merge( $nel_titolo, $altri );
	$racconti = array();

	foreach ( array_slice( $trovati, 0, 6 ) as $id ) {
		$tema       = moi_tema( $id );
		$racconti[] = array(
			'titolo'    => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
			'indirizzo' => get_permalink( $id ),
			'docenti'   => implode( ', ', moi_docenti( $id ) ),
			'tema'      => $tema ? moi_nome_termine( $tema ) : '',
			'numero'    => moi_numero_tema( $tema ),
		);
	}

	return rest_ensure_response(
		array(
			'totale'   => count( $trovati ),
			'racconti' => $racconti,
		)
	);
}



/* -------------------------------------------------------------------------
 * 3. Cosa serve a js/moi.js
 *
 * wp_localize_script() scrive nella pagina un oggetto JavaScript,
 * window.moiCerca, prima di js/moi.js. Le frasi passano da __(): così
 * sono tradotte come tutte le altre (languages/en_US.po).
 * ---------------------------------------------------------------------- */

function moi_suggerimenti_per_js() {
	$lingua = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : '';

	wp_localize_script(
		'moi',
		'moiCerca',
		array(
			'indirizzo' => rest_url( 'moi/v1/suggerimenti' ),
			'lingua'    => $lingua,
			'simboli'   => get_stylesheet_directory_uri() . '/img/temi/',
			'testi'     => array(
				'cercando'  => __( 'Ricerca in corso…', 'moi' ),
				'trovati'   => __( 'Racconti suggeriti', 'moi' ),
				'nessuno'   => __( 'Nessun racconto trovato. Prova con un’altra parola.', 'moi' ),
				'errore'    => __( 'I suggerimenti non sono disponibili. Premi Invio per cercare.', 'moi' ),
				/* translators: %d: quanti racconti trovati in tutto */
				'tutti'     => __( 'Vedi tutti i risultati · %d', 'moi' ),
				/* translators: %d: quanti suggerimenti (1) */
				'uno'       => __( '%d suggerimento: frecce su e giù per scegliere, Invio per aprire.', 'moi' ),
				/* translators: %d: quanti suggerimenti (più di 1) */
				'tanti'     => __( '%d suggerimenti: frecce su e giù per scegliere, Invio per aprire.', 'moi' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'moi_suggerimenti_per_js', 20 );
