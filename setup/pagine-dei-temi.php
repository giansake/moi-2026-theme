<?php
/**
 * LE PAGINE DEI TEMI.
 *
 * Crea la pagina di ogni tema, con il template "MOI Tema"
 * (page-templates/template-tema.php):
 *
 *   /temi/                  la pagina "Temi": tutti e dieci
 *   /temi/nuove-nature/     la pagina di un tema: tutti i suoi workshop
 *
 * - con Polylang crea anche le copie in inglese (/en/themes/new-natures/)
 *   e le collega a quelle italiane
 * - nel campo "Tema" di ogni pagina mette il suo tema
 * - il testo sotto il titolo arriva da setup/temi-testi.json (bozze: poi si
 *   cambia in bacheca, nell'editor della pagina)
 * - nel menu principale la voce "Temi" smette di portare ai temi della Home
 *   (/#temi) e porta alla pagina "Temi"
 *
 * Una pagina c'è già se è una pagina "MOI Tema" con lo stesso tema, nella
 * stessa lingua: allora non si crea e NON SI TOCCA, neanche il suo testo.
 * Si può rifare quante volte si vuole. NON CANCELLA MAI NIENTE.
 *
 * In Local: tasto destro sul sito > "Open site shell", poi
 *
 *   wp eval-file wp-content/themes/moi-child/setup/pagine-dei-temi.php
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( ! function_exists( 'update_field' ) ) {
	WP_CLI::error( 'Serve il plugin Secure Custom Fields: installalo e attivalo, poi rilancia.' );
}

$polylang = function_exists( 'pll_languages_list' );
$base     = $polylang ? pll_default_language() : 'it';
$lingue   = $polylang ? pll_languages_list() : array( 'it' );
$template = 'page-templates/template-tema.php';
$testi    = json_decode( file_get_contents( __DIR__ . '/temi-testi.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

if ( ! $testi ) {
	WP_CLI::error( 'setup/temi-testi.json non si legge: controlla le virgole e le virgolette.' );
}

// I nomi dei temi in inglese: dalle traduzioni del tema (languages/en_US.mo)
$inglese = new MO();
$inglese->import_from_file( dirname( __DIR__ ) . '/languages/en_US.mo' );

// Il nome di un tema in una lingua. Il nome italiano è in inc/edizione.php
$nome_del_tema = function ( $slug, $lingua ) use ( $inglese ) {
	add_filter( 'gettext_moi', 'moi_testo_originale', 10, 2 ); // i nomi in italiano, anche se il sito è in inglese
	$temi = moi_temi();
	remove_filter( 'gettext_moi', 'moi_testo_originale', 10 );

	return 'en' === $lingua ? $inglese->translate( $temi[ $slug ]['nome'] ) : $temi[ $slug ]['nome'];
};

// Le pagine "MOI Tema" che ci sono già: lo slug del tema ('' per "Temi") => la lingua => ID
$esistenti = moi_pagine_dei_temi();
$create    = 0;

// Crea una pagina "MOI Tema". $tema è il termine, oppure null per la pagina "Temi"
$crea = function ( $titolo, $indirizzo, $testo, $lingua, $madre, $tema ) use ( $polylang, $template, &$create ) {
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $titolo,
			'post_name'    => $indirizzo,
			'post_content' => '<!-- wp:paragraph --><p>' . esc_html( $testo ) . '</p><!-- /wp:paragraph -->',
			'post_parent'  => $madre,
			'menu_order'   => $tema ? moi_numero_tema( $tema ) : 0,
		),
		true
	);

	if ( is_wp_error( $id ) ) {
		WP_CLI::error( "Pagina non creata ($titolo): " . $id->get_error_message() );
	}

	update_post_meta( $id, '_wp_page_template', $template );

	if ( $polylang ) {
		pll_set_post_language( $id, $lingua );
	}

	// Il campo "Tema" (vuoto nella pagina "Temi")
	update_field( 'field_moi_tema', $tema ? $tema->term_id : '', $id );

	++$create;
	WP_CLI::log( "Pagina creata: $titolo ($lingua) " . get_permalink( $id ) );

	return $id;
};

// Collega le versioni di una pagina nelle diverse lingue
$collega = function ( $per_lingua ) use ( $polylang ) {
	if ( $polylang && count( $per_lingua ) > 1 ) {
		pll_save_post_translations( $per_lingua );
	}
};


/* ---------- 1. La pagina "Temi", in ogni lingua ---------- */

$madri = array();

foreach ( $lingue as $lingua ) {
	if ( ! isset( $testi['temi'][ $lingua ] ) ) {
		WP_CLI::warning( "Lingua \"$lingua\": in setup/temi-testi.json non c'è la pagina \"Temi\", la salto." );
		continue;
	}

	$dati             = $testi['temi'][ $lingua ];
	$madri[ $lingua ] = ! empty( $esistenti[''][ $lingua ] )
		? $esistenti[''][ $lingua ]
		: $crea( $dati['titolo'], $dati['indirizzo'], $dati['testo'], $lingua, 0, null );
}

$collega( $madri );


/* ---------- 2. Le pagine dei dieci temi, in ogni lingua ---------- */

foreach ( array_keys( moi_temi() ) as $slug ) {
	$tema = get_term_by( 'slug', $slug, 'tipo' );

	if ( ! $tema ) {
		WP_CLI::warning( "Il tema \"$slug\" non è in bacheca (Workshop > Tipi): salto la sua pagina." );
		continue;
	}

	$versioni = array();

	foreach ( $lingue as $lingua ) {
		if ( empty( $madri[ $lingua ] ) || ! isset( $testi['pagine'][ $slug ][ $lingua ] ) ) {
			continue;
		}

		if ( ! empty( $esistenti[ $slug ][ $lingua ] ) ) {
			$versioni[ $lingua ] = $esistenti[ $slug ][ $lingua ];
			continue;
		}

		$titolo              = $nome_del_tema( $slug, $lingua );
		$indirizzo           = $lingua === $base ? $slug : sanitize_title( $titolo );
		$versioni[ $lingua ] = $crea( $titolo, $indirizzo, $testi['pagine'][ $slug ][ $lingua ], $lingua, $madri[ $lingua ], $tema );
	}

	$collega( $versioni );
}


/* ---------- 3. La voce "Temi" del menu principale ---------- */

// Il menu principale di ogni lingua: Polylang tiene le posizioni nelle sue impostazioni
$menu_per_lingua = array();
if ( $polylang ) {
	$di_polylang = (array) PLL()->options->get( 'nav_menus' );
	$stile       = get_option( 'stylesheet' );
	foreach ( $lingue as $lingua ) {
		if ( ! empty( $di_polylang[ $stile ]['primary'][ $lingua ] ) ) {
			$menu_per_lingua[ $lingua ] = (int) $di_polylang[ $stile ]['primary'][ $lingua ];
		}
	}
}
if ( empty( $menu_per_lingua[ $base ] ) ) {
	$posizioni = get_nav_menu_locations();
	if ( ! empty( $posizioni['primary'] ) ) {
		$menu_per_lingua[ $base ] = (int) $posizioni['primary'];
	}
}

foreach ( $menu_per_lingua as $lingua => $menu_id ) {
	if ( empty( $madri[ $lingua ] ) ) {
		continue;
	}

	foreach ( (array) wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) ) as $voce ) {
		// Solo la vecchia voce che porta ai temi della Home: stesso posto, stesso testo
		if ( 'custom' !== $voce->type || '#temi' !== substr( $voce->url, -5 ) ) {
			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			$voce->db_id,
			array(
				'menu-item-title'     => $voce->title,
				'menu-item-type'      => 'post_type',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $madri[ $lingua ],
				'menu-item-position'  => $voce->menu_order,
				'menu-item-status'    => 'publish',
			)
		);

		WP_CLI::log( "Menu ($lingua): la voce \"{$voce->title}\" ora porta a " . get_permalink( $madri[ $lingua ] ) );
	}
}

flush_rewrite_rules();

WP_CLI::success( $create ? "Pagine create: $create." : 'Le pagine dei temi c\'erano già tutte: nessuna pagina creata.' );
