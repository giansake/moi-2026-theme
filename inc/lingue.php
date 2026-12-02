<?php
/**
 * MOI 2026 · Le lingue del sito.
 *
 * QUESTO FILE LO GESTISCE SOLO CHI INSEGNA.
 *
 * Il sito è in italiano e in inglese con il plugin Polylang.
 * Qui ci sono le funzioni che chiedono a Polylang quello che serve ai
 * template. Senza Polylang il sito resta in una lingua sola e funziona lo stesso.
 * (La copia dei campi tra le lingue sta in functions.php, parte 5.)
 */

defined( 'ABSPATH' ) || exit;


/**
 * Le lingue del sito, pronte per un elenco di link.
 * Per ognuna: 'sigla' (IT), 'nome' (Italiano), 'codice' (it-IT),
 * 'indirizzo' (questa stessa pagina in quella lingua) e 'attuale' (vero o falso).
 * Template: template-parts/testata/lingue.php
 */
function moi_lingue() {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return array();
	}

	$lingue = array();

	// raw = Polylang restituisce i dati e non stampa nulla.
	// hide_if_empty 0 = una lingua si vede anche se non ha ancora contenuti.
	$di_polylang = pll_the_languages(
		array(
			'raw'           => 1,
			'hide_if_empty' => 0,
		)
	);

	foreach ( (array) $di_polylang as $lingua ) {
		$lingue[] = array(
			'sigla'     => strtoupper( $lingua['slug'] ),
			'nome'      => $lingua['name'],
			'codice'    => $lingua['locale'],
			'indirizzo' => $lingua['url'],
			'attuale'   => ! empty( $lingua['current_lang'] ),
		);
	}

	return $lingue;
}

// L'indirizzo della home nella lingua in cui si sta leggendo (finisce con "/").
function moi_home() {
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}
