<?php
/**
 * WORKSHOP UFFICIALI MOI 2026 (lista ufficiale dei temi).
 *
 * Crea i 10 temi (tassonomia "tema") e un workshop per ogni voce della lista
 * ufficiale, con titolo e tema. Codice del workshop (ENG-01, ITA-05...) salvato
 * come dato nascosto _moi_ufficiale. Docenti, date, immagini e testi restano
 * vuoti: si compilano dalla bacheca.
 * I dati stanno in setup/workshop-ufficiali.json.
 *
 * In Local: tasto destro sul sito > "Open site shell", poi
 *
 *   Creare:     wp eval-file wp-content/themes/moi-child/setup/workshop-ufficiali.php
 *   Cancellare: wp eval-file wp-content/themes/moi-child/setup/workshop-ufficiali.php cancella
 *
 * Si può lanciare più volte: i workshop che ci sono già (stesso codice) non
 * vengono duplicati, ma titolo e tema vengono riallineati alla lista.
 * "cancella" toglie solo i workshop creati da qui (i temi restano).
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( ! taxonomy_exists( 'tema' ) ) {
	WP_CLI::error( 'Manca la tassonomia "tema": attiva il tema MOI 2026 (functions.php la registra).' );
}

$dati = json_decode( file_get_contents( __DIR__ . '/workshop-ufficiali.json' ), true );

// I workshop già creati da questo script, per codice: ENG-01 => ID
$gia_presenti = array();
foreach ( get_posts(
	array(
		'post_type'      => 'workshop',
		'post_status'    => 'any',
		'meta_key'       => '_moi_ufficiale',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'lang'           => '', // con Polylang: tutte le lingue
	)
) as $id ) {
	$gia_presenti[ get_post_meta( $id, '_moi_ufficiale', true ) ] = $id;
}

/* ---------- Cancellare ---------- */

if ( isset( $args[0] ) && 'cancella' === $args[0] ) {
	foreach ( $gia_presenti as $id ) {
		wp_delete_post( $id, true );
	}
	WP_CLI::success( count( $gia_presenti ) . ' workshop ufficiali cancellati (i temi restano).' );
	return;
}

/* ---------- I 10 temi ---------- */

foreach ( $dati['temi'] as $tema ) {
	$termine = get_term_by( 'slug', $tema['slug'], 'tema' );
	if ( ! $termine ) {
		$nuovo = wp_insert_term( $tema['nome'], 'tema', array( 'slug' => $tema['slug'] ) );
		if ( is_wp_error( $nuovo ) ) {
			WP_CLI::error( $tema['nome'] . ': ' . $nuovo->get_error_message() );
		}
		WP_CLI::log( 'Tema creato: ' . $tema['nome'] );
	}
}

/* ---------- I workshop ---------- */

$creati    = 0;
$allineati = 0;
foreach ( $dati['workshop'] as $workshop ) {
	$codice = $workshop['codice'];

	if ( isset( $gia_presenti[ $codice ] ) ) {
		$id = $gia_presenti[ $codice ];
		wp_update_post(
			array(
				'ID'         => $id,
				'post_title' => $workshop['titolo'],
			)
		);
		$allineati++;
	} else {
		$id = wp_insert_post(
			array(
				'post_type'   => 'workshop',
				'post_status' => 'publish',
				'post_title'  => $workshop['titolo'],
			)
		);
		update_post_meta( $id, '_moi_ufficiale', $codice );
		// Con Polylang attivo il workshop nasce in italiano
		if ( function_exists( 'pll_set_post_language' ) ) {
			pll_set_post_language( $id, 'it' );
		}
		$creati++;
	}

	wp_set_object_terms( $id, $workshop['tema'], 'tema' );
}

WP_CLI::success( $creati . ' workshop creati, ' . $allineati . ' già presenti riallineati. Totale nella lista: ' . count( $dati['workshop'] ) . '.' );
