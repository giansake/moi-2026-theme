<?php
/**
 * MOI 2026 · I menu del sito: quello principale e quelli del footer.
 *
 * QUESTO FILE LO GESTISCE SOLO CHI INSEGNA.
 *
 * I menu si gestiscono dalla bacheca, in Aspetto > Menu (con Polylang c'è
 * una posizione per ogni lingua):
 *
 *   Menu principale          la barra in alto e il menu del telefono
 *   Footer · Esplora         footer, colonna "Esplora"
 *   Footer · Seguici         footer, colonna "Seguici" (i social)
 *   Footer · Accessibilità   footer, colonna "Accessibilità"
 *   Footer · Legale          footer, riga in fondo (Privacy · Cookie · Crediti)
 *
 * Se una posizione è vuota il tema mette le sue voci di riserva (in fondo a
 * questo file). Solo "Seguici" non ne ha: senza menu la colonna non c'è.
 * Le voci di "Seguici" hanno davanti l'icona del loro social (punto 3.4),
 * che il tema riconosce dall'indirizzo del link.
 *
 * Template: template-parts/testata/menu.php e menu-mobile.php,
 *           template-parts/piede/colonne.php e legale.php
 *
 * Indice
 * 1. Le posizioni dei menu del footer
 * 2. Stampare un menu
 * 3. Il menu della bacheca: i ritocchi (e le icone dei social)
 * 4. Le voci di riserva
 */

defined( 'ABSPATH' ) || exit;


/* -------------------------------------------------------------------------
 * 1. Le posizioni dei menu del footer
 * (La posizione "Menu principale" la crea già il tema base, si chiama "primary".)
 * ---------------------------------------------------------------------- */

function moi_posizioni_dei_menu() {
	register_nav_menus(
		array(
			'footer-esplora'       => __( 'Footer · Esplora', 'moi' ),
			'footer-seguici'       => __( 'Footer · Seguici', 'moi' ),
			'footer-accessibilita' => __( 'Footer · Accessibilità', 'moi' ),
			'footer-legale'        => __( 'Footer · Legale', 'moi' ),
		)
	);
}
add_action( 'after_setup_theme', 'moi_posizioni_dei_menu' );

// Questo menu è uno di quelli del tema? (Li riconosciamo dalla posizione.)
function moi_menu_del_tema( $args ) {
	return in_array( $args->theme_location, array( 'primary', 'footer-esplora', 'footer-seguici', 'footer-accessibilita', 'footer-legale' ), true );
}


/* -------------------------------------------------------------------------
 * 2. Stampare un menu
 * ---------------------------------------------------------------------- */

/**
 * Stampa il menu di una posizione come elenco <ul> con la classe indicata.
 * Risponde vero se l'ha stampato, falso se in quella posizione non c'è un menu.
 *
 *   moi_menu( 'footer-seguici', 'piede-elenco' );
 */
function moi_menu( $posizione, $classe ) {
	if ( ! has_nav_menu( $posizione ) ) {
		return false;
	}

	wp_nav_menu(
		array(
			'theme_location' => $posizione,
			'container'      => false,
			'menu_class'     => $classe,
			'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
			'depth'          => 1,
			'fallback_cb'    => false,
		)
	);

	return true;
}

// Il menu principale: nella barra in alto e nel pannello del telefono.
function moi_menu_principale( $classe ) {
	if ( ! moi_menu( 'primary', $classe ) ) {
		moi_elenco_link( moi_voci_principali(), $classe );
	}
}

// Footer, "Esplora": se non ha un menu suo, mostra le voci del menu principale.
function moi_menu_esplora( $classe ) {
	if ( ! moi_menu( 'footer-esplora', $classe ) ) {
		moi_menu_principale( $classe );
	}
}

// Footer, "Accessibilità": se non ha un menu suo, mostra la pagina della dichiarazione (se c'è).
function moi_menu_accessibilita( $classe ) {
	if ( ! moi_menu( 'footer-accessibilita', $classe ) ) {
		moi_elenco_link( moi_voci_pagine( array( 'accessibilita' => __( 'Dichiarazione di accessibilità', 'moi' ) ) ), $classe );
	}
}

// Footer, riga legale: se non ha un menu suo, mostra Privacy, Cookie e Crediti (solo le pagine che ci sono).
function moi_menu_legale( $classe ) {
	if ( moi_menu( 'footer-legale', $classe ) ) {
		return;
	}

	$voci = array();

	// La pagina della privacy è quella scelta in Impostazioni > Privacy
	if ( get_privacy_policy_url() ) {
		$voci[] = array(
			'testo'     => __( 'Privacy', 'moi' ),
			'indirizzo' => get_privacy_policy_url(),
			'attuale'   => is_privacy_policy() ? 'page' : '',
		);
	}

	$altre = moi_voci_pagine(
		array(
			'cookie'  => __( 'Cookie', 'moi' ),
			'crediti' => __( 'Crediti', 'moi' ),
		)
	);

	moi_elenco_link( array_merge( $voci, $altre ), $classe );
}

// Siamo nella pagina "Temi" ('page') o nella pagina di un tema ('true')? Altrimenti ''.
function moi_dentro_i_temi() {
	if ( ! is_page_template( 'page-templates/template-tema.php' ) ) {
		return '';
	}

	return moi_tema_della_pagina( get_queried_object_id() ) ? 'true' : 'page';
}

// Siamo dentro un racconto, o nell'elenco di un tipo? Allora nel menu resta segnata "Racconti".
function moi_dentro_i_racconti() {
	return is_singular( 'workshop' ) || is_tax( get_object_taxonomies( 'workshop' ) );
}


/* -------------------------------------------------------------------------
 * 3. Il menu della bacheca: quattro ritocchi (i primi tre valgono per tutti i menu del tema)
 * ---------------------------------------------------------------------- */

// 1. Il selettore di lingua di Polylang non esce in mezzo alle voci: le lingue
// hanno il loro posto, nella barra e nel footer (template-parts/testata/lingue.php).
function moi_menu_senza_lingue( $voci, $args ) {
	if ( ! moi_menu_del_tema( $args ) ) {
		return $voci;
	}

	return array_filter(
		$voci,
		function ( $voce ) {
			return ! array_intersect( array( 'lang-item', 'pll-parent-menu-item' ), (array) $voce->classes );
		}
	);
}
add_filter( 'wp_nav_menu_objects', 'moi_menu_senza_lingue', 10, 2 );

// 2. Quale voce è "quella in cui ci si trova" (aria-current, la usa anche il CSS).
function moi_voce_attuale( $attributi, $voce, $args ) {
	if ( ! moi_menu_del_tema( $args ) ) {
		return $attributi;
	}

	// Un link a un punto della pagina (#temi) non è la pagina in cui si è
	if ( isset( $attributi['href'] ) && false !== strpos( $attributi['href'], '#' ) ) {
		unset( $attributi['aria-current'] );
	}

	// Dentro un racconto resta segnata la voce "Racconti"
	if ( 'post_type_archive' === $voce->type && 'workshop' === $voce->object && moi_dentro_i_racconti() ) {
		$attributi['aria-current'] = 'true';
	}

	// In una pagina figlia resta segnata la voce della pagina madre: nella
	// pagina di un tema (/temi/nuove-nature/) la voce "Temi"
	if ( 'post_type' === $voce->type && 'page' === $voce->object && is_page() && empty( $attributi['aria-current'] )
		&& in_array( (int) $voce->object_id, get_post_ancestors( get_queried_object_id() ), true ) ) {
		$attributi['aria-current'] = 'true';
	}

	return $attributi;
}
add_filter( 'nav_menu_link_attributes', 'moi_voce_attuale', 10, 3 );

// 3. Lo stesso menu può uscire più volte nella pagina (barra, telefono, footer):
// senza id, così non ce ne sono due uguali.
function moi_voce_senza_id( $id, $voce, $args ) {
	return moi_menu_del_tema( $args ) ? '' : $id;
}
add_filter( 'nav_menu_item_id', 'moi_voce_senza_id', 10, 3 );

// 4. "Seguici": davanti al nome di ogni social la sua icona, come nel footer
// di Loveth (ramo loveth-redaelli). Il social si riconosce dall'indirizzo del
// link, così la redazione cambia gli indirizzi dalla bacheca e l'icona resta.
// Un link che non è di questi tre resta solo testo.
// Icone: img/icone/, classi .icona-instagram... in css/componenti.css, punto 2
// CSS: css/piede.css, punto 5
function moi_icona_social( $titolo, $voce, $args ) {
	if ( empty( $args->theme_location ) || 'footer-seguici' !== $args->theme_location ) {
		return $titolo;
	}

	$sito   = (string) wp_parse_url( $voce->url, PHP_URL_HOST );
	$social = array( 'instagram', 'youtube', 'tiktok' );

	foreach ( $social as $nome ) {
		if ( false !== strpos( $sito, $nome ) ) {
			return '<span class="icona icona-' . $nome . '" aria-hidden="true"></span><span class="piede-social-nome">' . $titolo . '</span>';
		}
	}

	return $titolo;
}
add_filter( 'nav_menu_item_title', 'moi_icona_social', 10, 3 );


/* -------------------------------------------------------------------------
 * 4. Le voci di riserva: si vedono solo se in Aspetto > Menu la posizione
 * è vuota.
 * Ogni voce ha: il testo, l'indirizzo e se è la pagina attuale ('page',
 * 'true' oppure niente).
 * ---------------------------------------------------------------------- */

// Le voci del menu principale.
function moi_voci_principali() {
	if ( is_post_type_archive( 'workshop' ) ) {
		$racconti = 'page';
	} else {
		$racconti = moi_dentro_i_racconti() ? 'true' : '';
	}

	$voci = array(
		array(
			'testo'     => __( 'Racconti', 'moi' ),
			'indirizzo' => get_post_type_archive_link( 'workshop' ),
			'attuale'   => $racconti,
		),
		array(
			'testo'     => __( 'Temi', 'moi' ),
			'indirizzo' => moi_link_temi(),
			'attuale'   => moi_dentro_i_temi(),
		),
	);

	// Le pagine entrano nel menu solo se esistono, con il titolo che hanno nella bacheca
	$pagine = moi_voci_pagine(
		array(
			'il-progetto' => '',
			'redazione'   => '',
			'archivio'    => '',
		)
	);

	return array_merge( $voci, $pagine );
}

/**
 * Le voci per un gruppo di pagine: entrano solo quelle che esistono.
 * Si passa l'indirizzo della pagina e il testo del link; se il testo è
 * vuoto si usa il titolo che la pagina ha nella bacheca.
 *
 *   moi_voci_pagine( array( 'crediti' => 'Crediti', 'redazione' => '' ) );
 */
function moi_voci_pagine( $pagine ) {
	$voci = array();

	foreach ( $pagine as $indirizzo => $testo ) {
		$id = moi_pagina( $indirizzo );

		if ( $id ) {
			$voci[] = array(
				'testo'     => $testo ? $testo : get_the_title( $id ),
				'indirizzo' => get_permalink( $id ),
				'attuale'   => is_page( $id ) ? 'page' : '',
			);
		}
	}

	return $voci;
}

// L'ID della pagina pubblicata con quell'indirizzo, nella lingua in cui si sta leggendo. 0 se non c'è.
function moi_pagina( $indirizzo ) {
	$pagina = get_page_by_path( $indirizzo );

	if ( ! $pagina ) {
		return 0;
	}

	$id = function_exists( 'pll_get_post' ) ? (int) pll_get_post( $pagina->ID ) : $pagina->ID;

	return ( $id && 'publish' === get_post_status( $id ) ) ? $id : 0;
}

// Stampa un elenco <ul> di link. Se non ci sono voci non stampa nulla.
function moi_elenco_link( $voci, $classe ) {
	if ( ! $voci ) {
		return;
	}

	echo '<ul class="' . esc_attr( $classe ) . '">';

	foreach ( $voci as $voce ) {
		printf(
			'<li><a href="%1$s"%2$s>%3$s</a></li>',
			esc_url( $voce['indirizzo'] ),
			$voce['attuale'] ? ' aria-current="' . esc_attr( $voce['attuale'] ) . '"' : '',
			esc_html( $voce['testo'] )
		);
	}

	echo '</ul>';
}
