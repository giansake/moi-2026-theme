<?php
/**
 * WORKSHOP UFFICIALI MOI 2026 (lista ufficiale dei temi).
 *
 * Crea un workshop per ogni voce della lista ufficiale, con titolo, tema,
 * docenti, giorni e aula. Il codice del workshop (ENG-01, ITA-05...) è
 * salvato come dato nascosto _moi_ufficiale: nei template si legge con
 * moi_codice(). Immagini, testi e biografie restano vuoti: si compilano
 * dalla bacheca. Le aree le propone un altro file: setup/aree-workshop.php.
 * I dati stanno in setup/workshop-ufficiali.json (in cima al file c'è da dove
 * arrivano). I 10 temi li crea il tema da solo: l'elenco è in inc/edizione.php.
 *
 * In Local: tasto destro sul sito > "Open site shell", poi
 *
 *   Creare:     wp eval-file wp-content/themes/moi-child/setup/workshop-ufficiali.php
 *   Cancellare: wp eval-file wp-content/themes/moi-child/setup/workshop-ufficiali.php cancella
 *
 * Si può lanciare più volte: i workshop che ci sono già (stesso codice) non
 * vengono duplicati, ma titolo e tema vengono riallineati alla lista.
 * Docenti, giorni e aula si scrivono solo dove sono ancora vuoti: quello che
 * la redazione ha già compilato in bacheca non viene toccato.
 * "cancella" toglie solo i workshop creati da qui (i temi restano).
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( ! taxonomy_exists( 'tipo' ) || ! function_exists( 'moi_crea_termini' ) ) {
	WP_CLI::error( 'Manca la tassonomia "tipo": attiva il tema MOI 2026 (functions.php la registra).' );
}

if ( ! function_exists( 'update_field' ) || ! acf_get_field_type( 'repeater' ) ) {
	WP_CLI::error( 'Prima installa e attiva il plugin Secure Custom Fields (ACF free non ha il Ripetitore dei docenti).' );
}

$dati = json_decode( file_get_contents( __DIR__ . '/workshop-ufficiali.json' ), true );

// Tutti i workshop con un codice ufficiale. Con Polylang ci sono anche le
// versioni inglesi, che hanno lo stesso codice della versione italiana.
$con_codice = get_posts(
	array(
		'post_type'      => 'workshop',
		'post_status'    => 'any',
		'meta_key'       => '_moi_ufficiale',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'lang'           => '', // con Polylang: tutte le lingue
	)
);

/* ---------- Cancellare ---------- */

if ( isset( $args[0] ) && 'cancella' === $args[0] ) {
	foreach ( $con_codice as $id ) {
		wp_delete_post( $id, true );
	}
	WP_CLI::success( count( $con_codice ) . ' workshop ufficiali cancellati (i temi restano).' );
	return;
}

/* ---------- I 10 temi ---------- */

// I temi li crea il tema (inc/edizione.php): qui controlliamo solo che ci
// siano tutti quelli della lista, e ne teniamo da parte i numeri.
moi_crea_termini();

$id_temi = array();
foreach ( $dati['temi'] as $tema ) {
	$termine = get_term_by( 'slug', $tema['slug'], 'tipo' );
	if ( ! $termine ) {
		WP_CLI::error( 'Il tema "' . $tema['nome'] . '" è nella lista ma non in inc/edizione.php.' );
	}
	$id_temi[ $tema['slug'] ] = (int) $termine->term_id;
}

// I workshop già creati, per codice: ENG-01 => ID. Con Polylang teniamo la
// versione nella lingua principale del sito: è quella che riallineiamo.
$gia_presenti = array();
foreach ( $con_codice as $id ) {
	$lingua = function_exists( 'pll_get_post_language' ) ? pll_get_post_language( $id ) : '';
	if ( $lingua && pll_default_language() !== $lingua ) {
		continue;
	}
	$gia_presenti[ get_post_meta( $id, '_moi_ufficiale', true ) ] = $id;
}

// I giorni: da 'lunedi' al numero del termine
$id_giorni = array();
foreach ( array_keys( moi_giorni() ) as $slug ) {
	$id_giorni[ $slug ] = (int) get_term_by( 'slug', $slug, 'giorno' )->term_id;
}

/* ---------- I workshop ---------- */

$creati    = 0;
$allineati = 0;
$compilati = 0;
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

	wp_set_object_terms( $id, $id_temi[ $workshop['tema'] ], 'tipo' ); // il tema sta nella tassonomia "tipo"

	// Docenti, giorni e aula: solo dove in bacheca non c'è ancora nulla.
	$compilato = false;

	// Docenti: una riga del ripetitore per ogni nome (la bio resta vuota)
	if ( ! get_post_meta( $id, 'docenti', true ) && ! empty( $workshop['docenti'] ) ) {
		$righe = array();
		foreach ( $workshop['docenti'] as $nome ) {
			$righe[] = array(
				'field_moi_docenti_nome' => $nome,
				'field_moi_docenti_bio'  => '',
			);
		}
		update_field( 'field_moi_docenti', $righe, $id );
		$compilato = true;
	}

	// Giorni: i termini della tassonomia "giorno"
	if ( ! get_the_terms( $id, 'giorno' ) && ! empty( $workshop['giorni'] ) ) {
		$scelti = array();
		foreach ( $workshop['giorni'] as $slug ) {
			$scelti[] = $id_giorni[ $slug ];
		}
		wp_set_object_terms( $id, $scelti, 'giorno' );
		$compilato = true;
	}

	// Aula: nel campo "Luogo e aula". Una sola: "Aula E0.1". Più di una: "Aule M0.2 e M1.1"
	if ( ! get_post_meta( $id, 'luogo', true ) && ! empty( $workshop['aula'] ) ) {
		$una_sola = preg_match( '/^[A-Z][0-9]\.[0-9]$/', $workshop['aula'] );
		update_field( 'field_moi_luogo', ( $una_sola ? 'Aula ' : 'Aule ' ) . $workshop['aula'], $id );
		$compilato = true;
	}

	if ( $compilato ) {
		$compilati++;
	}
}

WP_CLI::success( $creati . ' workshop creati, ' . $allineati . ' già presenti riallineati, ' . $compilati . ' compilati con docenti, giorni o aula. Totale nella lista: ' . count( $dati['workshop'] ) . '.' );
