<?php
/**
 * WORKSHOP DI PROVA (facoltativo).
 *
 * Crea 5 workshop con testi e immagini veri dell'edizione 2025 di Milano.
 * Testi e immagini sono già qui nel tema, in setup/demo/: non serve internet.
 * Servono per avere contenuto nei template: si cancellano quando arrivano
 * i workshop 2026.
 *
 * In Local: tasto destro sul sito > "Open site shell", poi
 *
 *   Creare:     wp eval-file wp-content/themes/moi-child/setup/contenuti-demo.php
 *   Cancellare: wp eval-file wp-content/themes/moi-child/setup/contenuti-demo.php cancella
 *
 * Prima vanno attivati il plugin Advanced Custom Fields e il tema MOI 2026.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( ! function_exists( 'update_field' ) ) {
	WP_CLI::error( 'Prima attiva il plugin Advanced Custom Fields.' );
}

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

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

if ( $gia_presenti ) {
	WP_CLI::success( 'I workshop di prova ci sono già: non faccio nulla.' );
	return;
}

/* ---------- Creare ---------- */

$cartella = __DIR__ . '/demo';
$elenco   = json_decode( file_get_contents( $cartella . '/workshop.json' ), true );

foreach ( $elenco as $workshop ) {
	$id = wp_insert_post(
		array(
			'post_type'   => 'workshop',
			'post_status' => 'publish',
			'post_title'  => $workshop['titolo'],
		)
	);
	update_post_meta( $id, '_moi_demo', 1 );

	// I campi di testo: docente, descrizione, luogo...
	foreach ( $workshop['campi'] as $nome => $valore ) {
		update_field( 'field_moi_' . $nome, $valore, $id );
	}

	// Le immagini: copertina e galleria. WordPress le copia nella libreria media.
	foreach ( $workshop['immagini'] as $nome => $file ) {
		$copia = wp_tempnam( $file );
		copy( $cartella . '/immagini/' . $file, $copia );
		$id_immagine = media_handle_sideload(
			array(
				'name'     => $file,
				'tmp_name' => $copia,
			),
			$id,
			$workshop['titolo']
		);
		if ( is_wp_error( $id_immagine ) ) {
			WP_CLI::warning( $file . ': ' . $id_immagine->get_error_message() );
			continue;
		}
		update_post_meta( $id_immagine, '_moi_demo', 1 );
		update_post_meta( $id_immagine, '_wp_attachment_image_alt', $workshop['titolo'] );
		update_field( 'field_moi_' . $nome, $id_immagine, $id );
	}

	WP_CLI::log( 'Creato: ' . $workshop['titolo'] . ' (' . count( $workshop['immagini'] ) . ' immagini)' );
}

WP_CLI::success( count( $elenco ) . ' workshop di prova creati.' );
