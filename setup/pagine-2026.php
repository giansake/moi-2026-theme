<?php
/**
 * LE PAGINE "IL PROGETTO", "ARCHIVIO" E "REDAZIONE".
 *
 * - "Il progetto" (/il-progetto/) e "The project" (/en/the-project/)
 *   prendono il template "MOI Progetto"; se il loro contenuto è vuoto ci
 *   mette il testo dell'edizione (setup/progetto-testi.json), da cambiare
 *   poi in bacheca
 * - "Archivio" (/archivio/) e "Archive" (/en/archive/) prendono il
 *   template "MOI Archivio": le edizioni stanno in inc/edizione.php, punto 7
 * - "Redazione" (/redazione/) e "Editorial team" (/en/editorial-team/)
 *   prendono il template "MOI Redazione" (i contenuti sono in bacheca: vedi
 *   page-templates/template-redazione.php)
 * - "Crediti" (/crediti/) e "Credits" (/en/credits/): se sono vuote, chi ha
 *   fatto che cosa (sempre da setup/progetto-testi.json, "crediti")
 *
 * Le pagine si cercano per indirizzo. Un contenuto già scritto NON SI TOCCA.
 * Si può rifare quante volte si vuole. NON CANCELLA MAI NIENTE.
 *
 * In Local: tasto destro sul sito > "Open site shell", poi
 *
 *   wp eval-file wp-content/themes/moi-child/setup/pagine-2026.php
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$testi = json_decode( file_get_contents( __DIR__ . '/progetto-testi.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

if ( ! $testi ) {
	WP_CLI::error( 'setup/progetto-testi.json non si legge: controlla le virgole e le virgolette.' );
}

$pagine = array(
	'il-progetto' => 'page-templates/template-progetto.php',
	'the-project' => 'page-templates/template-progetto.php',
	'archivio'    => 'page-templates/template-archivio.php',
	'archive'     => 'page-templates/template-archivio.php',
	'redazione'      => 'page-templates/template-redazione.php',
	'editorial-team' => 'page-templates/template-redazione.php',
);

foreach ( $pagine as $indirizzo => $template ) {
	$pagina = get_page_by_path( $indirizzo );

	if ( ! $pagina ) {
		WP_CLI::warning( "Pagina /$indirizzo/ non trovata: saltata." );
		continue;
	}

	update_post_meta( $pagina->ID, '_wp_page_template', $template );
	WP_CLI::log( "/$indirizzo/ ($pagina->ID): template " . basename( $template ) );

	// Il testo dell'edizione, solo nelle pagine del progetto ancora vuote
	foreach ( array( 'it', 'en' ) as $lingua ) {
		if ( $testi[ $lingua ]['pagina'] !== $indirizzo ) {
			continue;
		}

		if ( '' !== trim( $pagina->post_content ) ) {
			WP_CLI::log( "  il contenuto c'è già: non lo tocco" );
			continue;
		}

		$blocchi = '';
		foreach ( $testi[ $lingua ]['paragrafi'] as $paragrafo ) {
			$blocchi .= '<!-- wp:paragraph --><p>' . esc_html( $paragrafo ) . "</p><!-- /wp:paragraph -->\n\n";
		}
		$blocchi .= '<!-- wp:paragraph --><p><strong>' . esc_html( $testi[ $lingua ]['firma'] ) . "</strong></p><!-- /wp:paragraph -->\n";

		wp_update_post(
			array(
				'ID'           => $pagina->ID,
				'post_content' => $blocchi,
			)
		);
		WP_CLI::log( '  testo dell\'edizione scritto (' . count( $testi[ $lingua ]['paragrafi'] ) . ' paragrafi)' );
	}
}

// I crediti: solo nelle pagine ancora vuote
foreach ( $testi['crediti'] as $lingua => $crediti ) {
	$pagina = get_page_by_path( $crediti['pagina'] );

	if ( ! $pagina ) {
		WP_CLI::warning( "Pagina /{$crediti['pagina']}/ non trovata: saltata." );
		continue;
	}

	if ( '' !== trim( $pagina->post_content ) ) {
		WP_CLI::log( "/{$crediti['pagina']}/: il contenuto c'è già, non lo tocco" );
		continue;
	}

	$blocchi = '';
	foreach ( $crediti['blocchi'] as $blocco ) {
		if ( 'h2' === $blocco[0] ) {
			$blocchi .= '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( $blocco[1] ) . "</h2><!-- /wp:heading -->\n\n";
		} elseif ( 'li' === $blocco[0] ) {
			$voci = '';
			foreach ( $blocco[1] as $voce ) {
				$voci .= '<!-- wp:list-item --><li>' . esc_html( $voce ) . '</li><!-- /wp:list-item -->';
			}
			$blocchi .= '<!-- wp:list --><ul class="wp-block-list">' . $voci . "</ul><!-- /wp:list -->\n\n";
		} else {
			$blocchi .= '<!-- wp:paragraph --><p>' . esc_html( $blocco[1] ) . "</p><!-- /wp:paragraph -->\n\n";
		}
	}

	wp_update_post(
		array(
			'ID'           => $pagina->ID,
			'post_content' => $blocchi,
		)
	);
	WP_CLI::log( "/{$crediti['pagina']}/ ($pagina->ID): crediti scritti" );
}

WP_CLI::success( 'Pagine "Il progetto", "Archivio" e "Crediti" a posto.' );
