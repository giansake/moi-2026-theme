<?php
/**
 * AREE DEI WORKSHOP UFFICIALI MOI 2026 (prima assegnazione).
 *
 * La lista ufficiale non dice di che area è un workshop (Moda e abito, Suono
 * e musica...). Questo file ne propone una o due per ogni workshop, così il
 * filtro "Area" dell'elenco dei racconti ha qualcosa da mostrare.
 * È una proposta: la redazione la corregge dalla bacheca, nel riquadro "Aree"
 * di ogni workshop.
 *
 * I dati stanno in setup/aree-workshop.json: codice del workshop => le sue
 * aree (in cima al file c'è come sono state scelte e quali workshop restano
 * senza). Le 14 aree le crea il tema da solo: l'elenco è in inc/edizione.php.
 *
 * In Local: tasto destro sul sito > "Open site shell", poi
 *
 *   wp eval-file wp-content/themes/moi-child/setup/aree-workshop.php
 *
 * Prima servono i workshop: setup/workshop-ufficiali.php.
 * Si può lanciare più volte. Scrive le aree SOLO nei workshop che non ne
 * hanno ancora nessuna: quello che la redazione ha già scelto in bacheca non
 * viene toccato.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( ! taxonomy_exists( 'area' ) || ! function_exists( 'moi_aree' ) ) {
	WP_CLI::error( 'Manca la tassonomia "area": attiva il tema MOI 2026 (functions.php la registra).' );
}

$dati = json_decode( file_get_contents( __DIR__ . '/aree-workshop.json' ), true );

if ( empty( $dati['aree'] ) ) {
	WP_CLI::error( 'Non riesco a leggere setup/aree-workshop.json.' );
}

// Le aree le crea il tema (inc/edizione.php): qui controlliamo che ci siano
moi_crea_termini();

// Da 'moda-e-abito' al numero del termine
$id_aree = array();
foreach ( array_keys( moi_aree() ) as $slug ) {
	$termine = get_term_by( 'slug', $slug, 'area' );
	if ( $termine ) {
		$id_aree[ $slug ] = (int) $termine->term_id;
	}
}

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

$scritti    = 0;
$gia_scelti = 0;
$senza      = 0;
foreach ( $con_codice as $id ) {
	$codice = get_post_meta( $id, '_moi_ufficiale', true );

	// Nessuna area proposta per questo workshop
	if ( empty( $dati['aree'][ $codice ] ) ) {
		$senza++;
		continue;
	}

	// La redazione ha già scelto: non si tocca
	if ( wp_get_object_terms( $id, 'area', array( 'fields' => 'ids' ) ) ) {
		$gia_scelti++;
		continue;
	}

	$numeri = array();
	foreach ( $dati['aree'][ $codice ] as $slug ) {
		if ( ! isset( $id_aree[ $slug ] ) ) {
			WP_CLI::error( 'L\'area "' . $slug . '" (workshop ' . $codice . ') è nella lista ma non in inc/edizione.php.' );
		}
		$numeri[] = $id_aree[ $slug ];
	}

	wp_set_object_terms( $id, $numeri, 'area' );
	$scritti++;
}

WP_CLI::success( $scritti . ' workshop con le aree scritte ora, ' . $gia_scelti . ' le avevano già, ' . $senza . ' restano senza area.' );
