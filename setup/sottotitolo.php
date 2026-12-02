<?php
/**
 * SOTTOTITOLO: dal vecchio campo "sottotitolo_en" al campo "sottotitolo".
 *
 * Il primo campo del workshop si chiamava "Sottotitolo inglese": una riga in
 * inglese sotto il titolo italiano. Con Polylang ogni workshop ha la sua
 * copia inglese, quindi basta un "Sottotitolo" nella lingua di ogni copia
 * (come nel gruppo di campi che Giada aveva provato nel suo ramo).
 *
 * Questo file copia i valori già scritti nel campo nuovo. Il valore vecchio
 * resta nel database (non si vede più da nessuna parte): cancellarlo è una
 * scelta da fare a parte.
 *
 * In Local: tasto destro sul sito > "Open site shell", poi
 *
 *   wp eval-file wp-content/themes/moi-child/setup/sottotitolo.php
 *
 * Si può lanciare più volte: scrive solo dove il campo nuovo è ancora vuoto.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

global $wpdb;

// Tutti i workshop (ogni stato, ogni lingua) che hanno il vecchio campo pieno
$righe = $wpdb->get_results(
	"SELECT m.post_id, m.meta_value
	 FROM {$wpdb->postmeta} m
	 JOIN {$wpdb->posts} p ON p.ID = m.post_id
	 WHERE m.meta_key = 'sottotitolo_en'
	   AND m.meta_value <> ''
	   AND p.post_type = 'workshop'"
);

$copiati = 0;
$saltati = 0;

foreach ( $righe as $riga ) {
	$id = (int) $riga->post_id;

	// Il campo nuovo ha già qualcosa: lo ha scritto la redazione, non si tocca
	if ( '' !== (string) get_post_meta( $id, 'sottotitolo', true ) ) {
		++$saltati;
		continue;
	}

	// Il valore e, accanto, il riferimento che SCF usa per riconoscere il campo
	update_post_meta( $id, 'sottotitolo', wp_slash( $riga->meta_value ) );
	update_post_meta( $id, '_sottotitolo', 'field_moi_sottotitolo' );
	++$copiati;
}

WP_CLI::success( sprintf( 'Sottotitoli copiati: %d. Già a posto: %d.', $copiati, $saltati ) );
