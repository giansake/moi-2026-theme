<?php
/**
 * WORKSHOP DI PROVA (facoltativo).
 *
 * Crea 5 workshop con testi e immagini veri dell'edizione 2025 di Milano.
 * Ognuno ha anche tema, aree e giorni, così i filtri dell'archivio
 * hanno qualcosa da mostrare.
 * Testi e immagini sono già qui nel tema, in setup/demo/: non serve internet.
 * Servono per avere contenuto nei template: si cancellano quando arrivano
 * i workshop 2026.
 *
 * In Local: tasto destro sul sito > "Open site shell", poi
 *
 *   Creare:     wp eval-file wp-content/themes/moi-child/setup/contenuti-demo.php
 *   Cancellare: wp eval-file wp-content/themes/moi-child/setup/contenuti-demo.php cancella
 *
 * Prima vanno attivati il plugin Secure Custom Fields e il tema MOI 2026.
 *
 * Se i workshop di prova ci sono già, non li crea di nuovo: riallinea solo
 * tema, aree e giorni a quelli scritti in setup/demo/workshop.json.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( ! function_exists( 'update_field' ) || ! acf_get_field_type( 'repeater' ) ) {
	WP_CLI::error( 'Prima installa e attiva il plugin Secure Custom Fields (ACF free non ha Ripetitore e Galleria).' );
}

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$cartella = __DIR__ . '/demo';
$elenco   = json_decode( file_get_contents( $cartella . '/workshop.json' ), true );

// Assegna a un workshop tema, aree e giorni. Il tema sta nella tassonomia "tipo".
// $termini arriva da workshop.json: 'tipo' => [ 'mondi-possibili' ], 'giorno' => [ 'lunedi', 'martedi' ]...
// I termini li ha già creati il tema (inc/edizione.php): qui li cerchiamo per slug.
function moi_demo_termini( $id_workshop, $termini ) {
	foreach ( $termini as $tassonomia => $slug_scelti ) {
		$id_termini = array();
		foreach ( $slug_scelti as $slug ) {
			$termine = get_term_by( 'slug', $slug, $tassonomia );
			if ( $termine ) {
				$id_termini[] = (int) $termine->term_id;
			} else {
				WP_CLI::warning( 'Manca il termine "' . $slug . '" in "' . $tassonomia . '": controlla inc/edizione.php.' );
			}
		}
		wp_set_object_terms( $id_workshop, $id_termini, $tassonomia );
	}
}

$gia_presenti = get_posts(
	array(
		'post_type'      => array( 'workshop', 'attachment' ),
		'post_status'    => 'any',
		'meta_key'       => '_moi_demo',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	)
);

/* ---------- Cancellare ---------- */

if ( isset( $args[0] ) && 'cancella' === $args[0] ) {
	foreach ( $gia_presenti as $id ) {
		if ( 'attachment' === get_post_type( $id ) ) {
			wp_delete_attachment( $id, true );
		} else {
			wp_delete_post( $id, true );
		}
	}
	WP_CLI::success( count( $gia_presenti ) . ' contenuti di prova cancellati.' );
	return;
}

/* ---------- Ci sono già: riallineare tema, aree e giorni ---------- */

if ( $gia_presenti ) {
	// Il workshop di prova si riconosce dal titolo
	$termini_per_titolo = array();
	foreach ( $elenco as $workshop ) {
		$termini_per_titolo[ $workshop['titolo'] ] = $workshop['termini'];
	}

	$allineati = 0;
	foreach ( $gia_presenti as $id ) {
		$titolo = get_post_field( 'post_title', $id );
		if ( 'workshop' === get_post_type( $id ) && isset( $termini_per_titolo[ $titolo ] ) ) {
			moi_demo_termini( $id, $termini_per_titolo[ $titolo ] );
			$allineati++;
		}
	}

	WP_CLI::success( 'I workshop di prova ci sono già: ho riallineato tema, aree e giorni di ' . $allineati . ' workshop.' );
	return;
}

/* ---------- Creare ---------- */

// Copia un'immagine di setup/demo/immagini nella libreria media e restituisce il suo ID.
function moi_demo_immagine( $cartella, $file, $id_workshop, $titolo ) {
	$copia = wp_tempnam( $file );
	copy( $cartella . '/immagini/' . $file, $copia );
	$id_immagine = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $copia,
		),
		$id_workshop,
		$titolo
	);
	if ( is_wp_error( $id_immagine ) ) {
		WP_CLI::warning( $file . ': ' . $id_immagine->get_error_message() );
		return 0;
	}
	update_post_meta( $id_immagine, '_moi_demo', 1 );
	update_post_meta( $id_immagine, '_wp_attachment_image_alt', $titolo );
	return $id_immagine;
}

foreach ( $elenco as $workshop ) {
	$id = wp_insert_post(
		array(
			'post_type'   => 'workshop',
			'post_status' => 'publish',
			'post_title'  => $workshop['titolo'],
		)
	);
	update_post_meta( $id, '_moi_demo', 1 );

	// Tema, aree e giorni
	moi_demo_termini( $id, $workshop['termini'] );

	// I campi di testo: descrizione, luogo, date...
	foreach ( $workshop['campi'] as $nome => $valore ) {
		update_field( 'field_moi_' . $nome, $valore, $id );
	}

	// Il ripetitore "docenti": una riga per docente, con nome e bio.
	$righe = array();
	foreach ( $workshop['docenti'] as $docente ) {
		$righe[] = array(
			'field_moi_docenti_nome' => $docente['nome'],
			'field_moi_docenti_bio'  => $docente['bio'],
		);
	}
	update_field( 'field_moi_docenti', $righe, $id );

	// La copertina e la galleria. WordPress copia le immagini nella libreria media.
	if ( $workshop['copertina'] ) {
		update_field( 'field_moi_copertina', moi_demo_immagine( $cartella, $workshop['copertina'], $id, $workshop['titolo'] ), $id );
	}
	$galleria = array();
	foreach ( $workshop['galleria'] as $file ) {
		$galleria[] = moi_demo_immagine( $cartella, $file, $id, $workshop['titolo'] );
	}
	update_field( 'field_moi_galleria', array_filter( $galleria ), $id );

	WP_CLI::log( 'Creato: ' . $workshop['titolo'] . ' (' . ( 1 + count( $galleria ) ) . ' immagini, ' . count( $righe ) . ' docenti)' );
}

WP_CLI::success( count( $elenco ) . ' workshop di prova creati.' );
