<?php
/**
 * PAGINE E MENU DEL SITO.
 *
 * Prepara quello che serve al menu principale del design:
 *
 *   Racconti · Temi · Il progetto · Redazione · Archivio
 *
 * e ai link del footer:
 *
 *   Seguici   Instagram · TikTok · YouTube
 *   Legale    Privacy · Cookie · Crediti
 *
 * - crea le pagine "Il progetto", "Redazione", "Archivio" e, per il footer,
 *   "Dichiarazione di accessibilità" e "Crediti" (solo se mancano)
 * - con Polylang crea anche le loro copie in inglese e le collega
 * - mette in ordine le voci del menu "Principale" (e "Main" per l'inglese)
 * - crea i menu "Footer · Seguici" e "Footer · Legale", ma solo se le loro
 *   posizioni sono vuote: un menu del footer scelto a mano non viene toccato
 *
 * Le colonne "Esplora" e "Accessibilità" del footer non hanno bisogno di un
 * menu: il tema mostra le voci del menu principale e la pagina della
 * dichiarazione (vedi inc/menu.php).
 *
 * I social e le pagine Privacy e Cookie sono quelli ufficiali di NABA, letti
 * da www.naba.it il 2 dicembre 2026. Si cambiano in Aspetto > Menu.
 *
 * Si può rifare quante volte si vuole: quello che c'è già viene riusato.
 * NON CANCELLA MAI NIENTE: le voci in più restano in fondo al menu e le
 * pagine vecchie restano dove sono. La voce "Chi siamo", se c'è, diventa
 * "Il progetto" (la pagina "Chi siamo" resta, solo fuori dal menu).
 * Il selettore di lingua può restare nel menu: il tema non lo mostra tra
 * le voci, perché le lingue hanno il loro posto nella barra.
 *
 * In Local: tasto destro sul sito > "Open site shell", poi
 *
 *   wp eval-file wp-content/themes/moi-child/setup/pagine-e-menu.php
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$polylang = function_exists( 'pll_languages_list' );
$base     = $polylang ? pll_default_language() : 'it';
$lingue   = $polylang ? pll_languages_list() : array( 'it' );

/* ---------- Che cosa vogliamo ---------- */

// Le pagine: per ogni lingua il titolo e l'indirizzo
$pagine = array(
	'progetto'  => array(
		'it' => array( 'Il progetto', 'il-progetto' ),
		'en' => array( 'The project', 'the-project' ),
	),
	'redazione' => array(
		'it' => array( 'Redazione', 'redazione' ),
		'en' => array( 'Editorial team', 'editorial-team' ),
	),
	'archivio'  => array(
		'it' => array( 'Archivio', 'archivio' ),
		'en' => array( 'Archive', 'archive' ),
	),
);

// Le pagine del footer: esistono, ma non entrano nel menu principale
$pagine_footer = array(
	'accessibilita' => array(
		'it' => array( 'Dichiarazione di accessibilità', 'accessibilita' ),
		'en' => array( 'Accessibility statement', 'accessibility-statement' ),
	),
	'crediti'       => array(
		'it' => array( 'Crediti', 'crediti' ),
		'en' => array( 'Credits', 'credits' ),
	),
);

// I menu del footer: la posizione, poi per ogni lingua il nome del menu e le
// sue voci. Una voce è un testo con un indirizzo (https://...) oppure con la
// chiave di una pagina del footer (qui sopra).
$social = array(
	array( 'Instagram', 'https://www.instagram.com/naba/' ),
	array( 'TikTok', 'https://www.tiktok.com/@naba_official' ),
	array( 'YouTube', 'https://www.youtube.com/user/NABAMilano' ),
);

$menu_footer = array(
	'footer-seguici' => array(
		'it' => array(
			'nome' => 'Footer · Seguici',
			'voci' => $social,
		),
		'en' => array(
			'nome' => 'Footer · Follow us',
			'voci' => $social,
		),
	),
	'footer-legale'  => array(
		'it' => array(
			'nome' => 'Footer · Legale',
			'voci' => array(
				array( 'Privacy', 'https://www.naba.it/it/privacy-policy' ),
				array( 'Cookie', 'https://www.naba.it/it/cookie-policy' ),
				array( 'Crediti', 'crediti' ),
			),
		),
		'en' => array(
			'nome' => 'Footer · Legal',
			'voci' => array(
				array( 'Privacy', 'https://www.naba.it/en/privacy-policy' ),
				array( 'Cookies', 'https://www.naba.it/en/cookie-policy' ),
				array( 'Credits', 'crediti' ),
			),
		),
	),
);

// I menu: il nome (se va creato) e i testi delle due voci che non sono pagine
$menu = array(
	'it' => array(
		'nome'     => 'Principale',
		'racconti' => 'Racconti',
		'temi'     => 'Temi',
	),
	'en' => array(
		'nome'     => 'Main',
		'racconti' => 'Stories',
		'temi'     => 'Themes',
	),
);

// Voci di prima che cambiano pagina: "Chi siamo" diventa "Il progetto"
$vecchie = array( 'progetto' => 'chi-siamo' );

if ( ! isset( $pagine['progetto'][ $base ] ) ) {
	WP_CLI::error( 'La lingua di base del sito deve essere l\'italiano (Lingue > Lingue in Polylang).' );
}

/* ---------- Le posizioni dei menu ---------- */

// Con Polylang ogni posizione ha un menu per lingua, e il sito li legge dalle
// impostazioni di Polylang: per questo vanno scritti anche lì. Nelle
// impostazioni del tema resta solo il menu della lingua di base.

// Quale menu c'è in una posizione, per una lingua (0 = nessuno).
$menu_in_posizione = function ( $dove, $lingua ) use ( $polylang, $base ) {
	if ( $polylang ) {
		$di_polylang = (array) PLL()->options->get( 'nav_menus' );
		$tema        = get_option( 'stylesheet' );

		if ( ! empty( $di_polylang[ $tema ][ $dove ][ $lingua ] ) ) {
			return (int) $di_polylang[ $tema ][ $dove ][ $lingua ];
		}
	}

	if ( $lingua !== $base ) {
		return 0;
	}

	$del_tema = (array) get_option( 'theme_mods_' . get_option( 'stylesheet' ) );

	return empty( $del_tema['nav_menu_locations'][ $dove ] ) ? 0 : (int) $del_tema['nav_menu_locations'][ $dove ];
};

// Mette un menu in una posizione, per una lingua.
$metti_in_posizione = function ( $dove, $lingua, $menu_id ) use ( $polylang, $base ) {
	if ( $lingua === $base ) {
		$del_tema                   = (array) get_option( 'theme_mods_' . get_option( 'stylesheet' ) );
		$posizioni                  = empty( $del_tema['nav_menu_locations'] ) ? array() : (array) $del_tema['nav_menu_locations'];
		$posizioni[ $dove ]         = $menu_id;
		set_theme_mod( 'nav_menu_locations', $posizioni );
	}

	if ( $polylang ) {
		$di_polylang                              = (array) PLL()->options->get( 'nav_menus' );
		$tema                                     = get_option( 'stylesheet' );
		$di_polylang[ $tema ][ $dove ][ $lingua ] = $menu_id;
		PLL()->options->set( 'nav_menus', $di_polylang );
	}
};

/* ---------- Le pagine ---------- */

$id_pagine = array(); // $id_pagine['progetto']['it'] = ID della pagina
$id_nuove  = 0;

$crea_pagina = function ( $titolo, $indirizzo, $lingua ) use ( $polylang, &$id_nuove ) {
	$id = wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $titolo,
			'post_name'   => $indirizzo,
		)
	);

	if ( $polylang ) {
		pll_set_post_language( $id, $lingua );
	}

	++$id_nuove;
	WP_CLI::log( "Pagina creata: $titolo ($lingua)" );

	return $id;
};

foreach ( array_merge( $pagine, $pagine_footer ) as $chiave => $per_lingua ) {

	// Prima la pagina nella lingua di base
	list( $titolo, $indirizzo ) = $per_lingua[ $base ];
	$pagina                     = get_page_by_path( $indirizzo );
	$id_base                    = $pagina ? $pagina->ID : $crea_pagina( $titolo, $indirizzo, $base );
	$id_pagine[ $chiave ][ $base ] = $id_base;

	// Poi le copie nelle altre lingue, collegate alla prima
	foreach ( $lingue as $lingua ) {
		if ( $lingua === $base || ! isset( $per_lingua[ $lingua ] ) ) {
			continue;
		}

		$id_copia = (int) pll_get_post( $id_base, $lingua );

		if ( ! $id_copia ) {
			list( $titolo, $indirizzo ) = $per_lingua[ $lingua ];
			$pagina                     = get_page_by_path( $indirizzo );
			$id_copia                   = $pagina ? $pagina->ID : $crea_pagina( $titolo, $indirizzo, $lingua );

			$collegate            = pll_get_post_translations( $id_base );
			$collegate[ $base ]   = $id_base;
			$collegate[ $lingua ] = $id_copia;
			pll_save_post_translations( $collegate );
		}

		$id_pagine[ $chiave ][ $lingua ] = $id_copia;
	}
}

/* ---------- Il menu principale ---------- */

foreach ( $lingue as $lingua ) {

	if ( ! isset( $menu[ $lingua ] ) ) {
		WP_CLI::warning( "Lingua \"$lingua\": non ho i testi delle voci, il suo menu resta com'è." );
		continue;
	}

	// 1. Quale menu: quello già nella posizione "Menu principale" di questa
	//    lingua, oppure quello con il nostro nome, oppure uno nuovo
	$menu_id = $menu_in_posizione( 'primary', $lingua );

	if ( ! $menu_id || ! wp_get_nav_menu_object( $menu_id ) ) {
		$trovato = wp_get_nav_menu_object( $menu[ $lingua ]['nome'] );
		$menu_id = $trovato ? (int) $trovato->term_id : (int) wp_create_nav_menu( $menu[ $lingua ]['nome'] );

		$metti_in_posizione( 'primary', $lingua, $menu_id );
	}

	// 2. Le voci che vogliamo, nell'ordine del design
	$home   = $polylang ? pll_home_url( $lingua ) : home_url( '/' );
	$volute = array(
		array(
			'titolo'    => $menu[ $lingua ]['racconti'],
			'tipo'      => 'post_type_archive',
			'oggetto'   => 'workshop',
			'id'        => 0,
			'indirizzo' => '',
			'vecchia'   => 0,
		),
	);

	// "Temi": la pagina "Temi" (setup/pagine-dei-temi.php), se c'è in questa
	// lingua; altrimenti i temi nella Home
	$pagine_temi = moi_pagine_dei_temi();
	if ( ! empty( $pagine_temi[''][ $lingua ] ) ) {
		$volute[] = array(
			'titolo'    => $menu[ $lingua ]['temi'],
			'tipo'      => 'post_type',
			'oggetto'   => 'page',
			'id'        => $pagine_temi[''][ $lingua ],
			'indirizzo' => '',
			'vecchia'   => 0,
			'era_temi'  => true, // riusa la vecchia voce "#temi", se c'è ancora
		);
	} else {
		$volute[] = array(
			'titolo'    => $menu[ $lingua ]['temi'],
			'tipo'      => 'custom',
			'oggetto'   => 'custom',
			'id'        => 0,
			'indirizzo' => $home . '#temi',
			'vecchia'   => 0,
		);
	}

	foreach ( $pagine as $chiave => $per_lingua ) {
		if ( empty( $id_pagine[ $chiave ][ $lingua ] ) ) {
			continue;
		}

		// La pagina che questa voce puntava prima, se ce n'era una
		$vecchia = 0;
		if ( isset( $vecchie[ $chiave ] ) ) {
			$pagina = get_page_by_path( $vecchie[ $chiave ] );
			if ( $pagina ) {
				$vecchia = ( $polylang && $lingua !== $base ) ? (int) pll_get_post( $pagina->ID, $lingua ) : $pagina->ID;
			}
		}

		$volute[] = array(
			'titolo'    => '', // vuoto = il titolo della pagina
			'tipo'      => 'post_type',
			'oggetto'   => 'page',
			'id'        => $id_pagine[ $chiave ][ $lingua ],
			'indirizzo' => '',
			'vecchia'   => $vecchia,
		);
	}

	// 3. Per ogni voce voluta: riusa quella che c'è già, altrimenti la crea
	$attuali = (array) wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );
	$usate   = array();
	$ordine  = 0;
	$testi   = array();

	foreach ( $volute as $voluta ) {
		$voce_id = 0;

		foreach ( $attuali as $voce ) {
			if ( in_array( $voce->db_id, $usate, true ) ) {
				continue;
			}

			// La vecchia voce "#temi" diventa la voce della pagina "Temi"
			if ( ! empty( $voluta['era_temi'] ) && 'custom' === $voce->type && '#temi' === substr( $voce->url, -5 ) ) {
				$voce_id = $voce->db_id;
				break;
			}

			if ( $voce->type !== $voluta['tipo'] ) {
				continue;
			}

			if ( 'post_type_archive' === $voluta['tipo'] ) {
				$uguale = $voce->object === $voluta['oggetto'];
			} elseif ( 'custom' === $voluta['tipo'] ) {
				$uguale = '#temi' === substr( $voce->url, -5 );
			} else {
				$uguale = 'page' === $voce->object && in_array( (int) $voce->object_id, array_filter( array( $voluta['id'], $voluta['vecchia'] ) ), true );
			}

			if ( $uguale ) {
				$voce_id = $voce->db_id;
				break;
			}
		}

		$voce_id = wp_update_nav_menu_item(
			$menu_id,
			$voce_id,
			array(
				'menu-item-title'     => $voluta['titolo'],
				'menu-item-url'       => $voluta['indirizzo'],
				'menu-item-type'      => $voluta['tipo'],
				'menu-item-object'    => $voluta['oggetto'],
				'menu-item-object-id' => $voluta['id'],
				'menu-item-position'  => ++$ordine,
				'menu-item-status'    => 'publish',
			)
		);

		if ( is_wp_error( $voce_id ) ) {
			WP_CLI::warning( 'Voce non salvata: ' . $voce_id->get_error_message() );
			continue;
		}

		$usate[] = $voce_id;
		$testi[] = $voluta['titolo'] ? $voluta['titolo'] : get_the_title( $voluta['id'] );
	}

	// 4. Le altre voci (per esempio il selettore di lingua) restano, in fondo
	$in_fondo = array();

	foreach ( $attuali as $voce ) {
		if ( ! in_array( $voce->db_id, $usate, true ) ) {
			wp_update_post(
				array(
					'ID'         => $voce->db_id,
					'menu_order' => ++$ordine,
				)
			);
			$in_fondo[] = $voce->title;
		}
	}

	WP_CLI::log( "Menu ($lingua): " . implode( ' · ', $testi ) . ( $in_fondo ? '   In fondo, lasciate: ' . implode( ', ', $in_fondo ) : '' ) );
}

/* ---------- I menu del footer ---------- */

foreach ( $menu_footer as $dove => $per_lingua ) {
	foreach ( $lingue as $lingua ) {

		if ( ! isset( $per_lingua[ $lingua ] ) ) {
			continue;
		}

		// 1. Se la posizione ha già un menu, qualcuno l'ha scelto a mano: resta com'è
		$menu_id = $menu_in_posizione( $dove, $lingua );

		if ( $menu_id && wp_get_nav_menu_object( $menu_id ) ) {
			WP_CLI::log( "Footer, $dove ($lingua): il menu c'è già, resta com'è." );
			continue;
		}

		// 2. Il menu con il nostro nome, oppure uno nuovo
		$nome    = $per_lingua[ $lingua ]['nome'];
		$trovato = wp_get_nav_menu_object( $nome );
		$menu_id = $trovato ? (int) $trovato->term_id : (int) wp_create_nav_menu( $nome );

		// 3. Le voci, solo se il menu è vuoto
		$testi = array();

		if ( ! wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) ) ) {
			$ordine = 0;

			foreach ( $per_lingua[ $lingua ]['voci'] as $voce ) {
				list( $testo, $indirizzo ) = $voce;

				// La voce porta a una pagina del footer, oppure a un indirizzo scritto per intero
				$pagina = empty( $id_pagine[ $indirizzo ][ $lingua ] ) ? 0 : $id_pagine[ $indirizzo ][ $lingua ];

				if ( ! $pagina && 0 !== strpos( $indirizzo, 'http' ) ) {
					continue;
				}

				$voce_id = wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $testo,
						'menu-item-url'       => $pagina ? '' : $indirizzo,
						'menu-item-type'      => $pagina ? 'post_type' : 'custom',
						'menu-item-object'    => $pagina ? 'page' : 'custom',
						'menu-item-object-id' => $pagina,
						'menu-item-position'  => ++$ordine,
						'menu-item-status'    => 'publish',
					)
				);

				if ( is_wp_error( $voce_id ) ) {
					WP_CLI::warning( 'Voce non salvata: ' . $voce_id->get_error_message() );
					continue;
				}

				$testi[] = $testo;
			}
		}

		// 4. Il menu va nella sua posizione
		$metti_in_posizione( $dove, $lingua, $menu_id );

		WP_CLI::log( "Footer, $dove ($lingua): menu \"$nome\"" . ( $testi ? ': ' . implode( ' · ', $testi ) : ', le voci c\'erano già' ) );
	}
}

WP_CLI::success( $id_nuove ? "Fatto: $id_nuove pagine nuove, menu in ordine." : 'Fatto: le pagine c\'erano già, menu in ordine.' );
