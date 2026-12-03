<?php
/**
 * MOI 2026: funzioni del tema MOI (costruito sul tema base Understrap).
 *
 * QUESTO FILE LO GESTISCE SOLO CHI INSEGNA.
 * È la sala macchine: da qui parte tutto quello che il tema carica
 * (CSS, JS, impostazioni) e quali contenuti esistono (i workshop e le
 * loro tassonomie: tipo, area, giorno).
 * Se serve una modifica, chiedila a chi insegna.
 *
 * Indice
 * 1. CSS e JS: quali file si caricano (inc/file.php)
 * 2. Impostazioni e funzioni del tema (cartella inc/)
 * 3. Contenuti: workshop e le sue tassonomie
 * 4. Protezione se il plugin dei campi manca
 * 5. Due lingue con Polylang: italiano e inglese
 * 6. Esercizi
 */

defined( 'ABSPATH' ) || exit;


/* -------------------------------------------------------------------------
 * 1. CSS e JS
 *
 * Quali file si caricano, e in che ordine, lo decide inc/file.php:
 * prima Bootstrap, poi il CSS del tema (token, base, componenti e il file
 * della pagina in cui siamo), per ultimo css/custom.css.
 * Lì si imposta anche il font, Proxima Nova, che arriva da Adobe Fonts.
 * ---------------------------------------------------------------------- */

require_once get_stylesheet_directory() . '/inc/file.php';


/* -------------------------------------------------------------------------
 * 2. Impostazioni e funzioni del tema
 *
 * Ogni file della cartella inc/ fa una cosa sola:
 *   impostazioni.php   la dimensione "card" delle immagini, la favicon, il
 *                      colore della barra del browser, chiaro e scuro, il movimento
 *   tag-template.php   piccole funzioni per i template, per esempio moi_icona()
 *   menu.php           i menu (principale e footer) e la voce della pagina in cui ci si trova
 *   lingue.php         le lingue del sito (Polylang)
 *   archivio.php       l'elenco dei racconti: la ricerca
 *   suggerimenti.php   i racconti suggeriti sotto la barra di ricerca
 *   edizione.php       gli elenchi dell'anno: giorni, temi, aree
 *   splash.php         la splash della Home: quando si vede e quando si scarica
 *   testi.php          i testi del sito che si scrivono in bacheca (campi delle
 *                      pagine e "Testi del sito"), con i loro testi di partenza
 * ---------------------------------------------------------------------- */

require_once get_stylesheet_directory() . '/inc/edizione.php';
require_once get_stylesheet_directory() . '/inc/impostazioni.php';
require_once get_stylesheet_directory() . '/inc/tag-template.php';
require_once get_stylesheet_directory() . '/inc/menu.php';
require_once get_stylesheet_directory() . '/inc/lingue.php';
require_once get_stylesheet_directory() . '/inc/archivio.php';
require_once get_stylesheet_directory() . '/inc/suggerimenti.php';
require_once get_stylesheet_directory() . '/inc/splash.php';
require_once get_stylesheet_directory() . '/inc/testi.php';


/* -------------------------------------------------------------------------
 * 3. Contenuti: workshop e le sue tassonomie
 *
 * Dal 2026 il sito racconta solo i workshop di Milano (Roma ha un sito suo),
 * quindi non c'è più la tassonomia "città".
 *
 * Una tassonomia è un modo di raggruppare i workshop. Ne abbiamo tre:
 *   tipo     il tema: uno dei 10 ufficiali   /tipo/mondi-possibili/
 *   area     di che cosa si occupa           /area/moda-e-abito/
 *   giorno   i giorni in cui si tiene        /giorno/lunedi/
 * "Tipo" è il nome con cui la tassonomia è nata: oggi contiene i temi.
 * I termini di ognuna (i 10 temi, i 5 giorni...) sono scritti in
 * inc/edizione.php: il tema li crea da solo in bacheca, nel menu Workshop.
 * ---------------------------------------------------------------------- */

function moi_contenuti() {
	// Il tipo di contenuto "workshop". Indirizzi: /workshop/ e /workshop/nome-del-workshop/
	register_post_type(
		'workshop',
		array(
			'labels'        => array(
				'name'          => 'Workshop',
				'singular_name' => 'Workshop',
				'add_new'       => 'Aggiungi workshop',
				'add_new_item'  => 'Aggiungi workshop',
				'edit_item'     => 'Modifica workshop',
				'all_items'     => 'Tutti i workshop',
				'search_items'  => 'Cerca workshop',
				'not_found'     => 'Nessun workshop trovato',
			),
			'public'        => true,
			'has_archive'   => true,
			'menu_position' => 5,
			'menu_icon'     => 'dashicons-art',
			'show_in_rest'  => true,
			// Solo il titolo: tutto il resto sono campi SCF (gruppo "Workshop").
			'supports'      => array( 'title', 'revisions' ),
			'rewrite'       => array( 'slug' => 'workshop' ),
		)
	);

	// Le tre tassonomie: sono fatte allo stesso modo, cambiano solo
	// il nome e le etichette che si leggono in bacheca.
	$tassonomie = array(
		'tipo'   => array(
			'name'          => 'Tipi',
			'singular_name' => 'Tipo',
			'all_items'     => 'Tutti i tipi',
			'edit_item'     => 'Modifica tipo',
			'add_new_item'  => 'Aggiungi tipo',
		),
		'area'   => array(
			'name'          => 'Aree',
			'singular_name' => 'Area',
			'all_items'     => 'Tutte le aree',
			'edit_item'     => 'Modifica area',
			'add_new_item'  => 'Aggiungi area',
		),
		'giorno' => array(
			'name'          => 'Giorni',
			'singular_name' => 'Giorno',
			'all_items'     => 'Tutti i giorni',
			'edit_item'     => 'Modifica giorno',
			'add_new_item'  => 'Aggiungi giorno',
		),
	);

	foreach ( $tassonomie as $nome => $etichette ) {
		register_taxonomy(
			$nome,
			'workshop',
			array(
				'labels'            => $etichette,
				'public'            => true,
				'hierarchical'      => true, // in bacheca: caselle da spuntare
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => $nome ), // l'indirizzo: /tipo/..., /area/...
			)
		);
	}
}
add_action( 'init', 'moi_contenuti' );

// Quando il tema viene attivato, WordPress ricalcola gli indirizzi.
function moi_attivazione() {
	moi_contenuti();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'moi_attivazione' );

// Elenchi di workshop (archivio, tipo, area, giorno): tutti in una pagina, in ordine alfabetico.
function moi_tutti_i_workshop( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'workshop' ) || $query->is_tax( moi_tassonomie() ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'orderby', 'title' );
		$query->set( 'order', 'ASC' );
	}
}
add_action( 'pre_get_posts', 'moi_tutti_i_workshop' );

// Le pagine di un tipo, un'area o un giorno usano lo stesso template dell'archivio workshop.
function moi_template_tassonomie( $template ) {
	if ( is_tax( moi_tassonomie() ) ) {
		return get_stylesheet_directory() . '/archive-workshop.php';
	}
	return $template;
}
add_filter( 'template_include', 'moi_template_tassonomie' );

// Un tema ha la sua pagina (/temi/nuove-nature/, template "MOI Tema"): il
// vecchio indirizzo /tipo/nuove-nature/ porta lì. Se la pagina non c'è,
// resta l'elenco dei racconti di quel tema.
function moi_tipo_alla_pagina_del_tema() {
	if ( ! is_tax( 'tipo' ) ) {
		return;
	}

	$pagina = moi_pagina_del_tema( get_queried_object()->slug );

	if ( $pagina ) {
		wp_safe_redirect( get_permalink( $pagina ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'moi_tipo_alla_pagina_del_tema', 5 );


/* -------------------------------------------------------------------------
 * 4. Protezione se il plugin dei campi manca
 *
 * I campi dei workshop li gestisce il plugin Secure Custom Fields (SCF).
 * Senza un plugin dei campi, get_field e the_field non esistono e i template
 * darebbero un errore: così invece compare un messaggio chiaro.
 * Con ACF free i campi ci sono, ma mancano Ripetitore e Galleria.
 * ---------------------------------------------------------------------- */

function moi_avviso_campi() {
	if ( ! function_exists( 'get_field' ) ) {
		echo '<div class="notice notice-error"><p>Il tema MOI 2026 ha bisogno del plugin <strong>Secure Custom Fields</strong>: installalo e attivalo da Plugin &gt; Aggiungi nuovo plugin.</p></div>';
	} elseif ( ! acf_get_field_type( 'repeater' ) ) {
		echo '<div class="notice notice-error"><p>Il tema MOI 2026 usa i campi Ripetitore e Galleria, che ACF free non ha: installa e attiva il plugin <strong>Secure Custom Fields</strong> (ACF si spegne da solo).</p></div>';
	}
}
add_action( 'admin_notices', 'moi_avviso_campi' );

function moi_blocco_senza_campi() {
	if ( ! function_exists( 'get_field' ) ) {
		wp_die( 'Il tema MOI 2026 ha bisogno del plugin Secure Custom Fields. Installalo e attivalo in bacheca, da Plugin.' );
	}
}
add_action( 'template_redirect', 'moi_blocco_senza_campi' );


/* -------------------------------------------------------------------------
 * 5. Due lingue con Polylang: italiano e inglese
 *
 * Quali campi si copiano nella versione inglese lo dice wpml-config.xml,
 * e anche che tipo, area e giorno non hanno una versione per lingua.
 * SCF però, accanto a ogni campo, salva un "promemoria" nascosto
 * (per esempio _copertina = field_moi_copertina) che gli dice di che campo
 * si tratta. Polylang non copia i campi nascosti: qui li aggiungiamo,
 * altrimenti nella versione inglese immagini e docenti non si leggerebbero.
 * ---------------------------------------------------------------------- */

function moi_copia_promemoria_campi( $chiavi, $sincronizza, $da ) {
	foreach ( $chiavi as $chiave ) {
		$promemoria = get_post_meta( $da, '_' . $chiave, true );
		if ( is_string( $promemoria ) && 0 === strpos( $promemoria, 'field_' ) ) {
			$chiavi[] = '_' . $chiave;
		}
	}
	// I workshop di prova (setup/contenuti-demo.php): anche la versione inglese
	// resta segnata come prova, così "cancella" toglie anche lei.
	if ( ! $sincronizza && get_post_meta( $da, '_moi_demo', true ) ) {
		$chiavi[] = '_moi_demo';
	}
	// Il codice della lista ufficiale (ITA-28) vale anche per la versione inglese.
	if ( get_post_meta( $da, '_moi_ufficiale', true ) ) {
		$chiavi[] = '_moi_ufficiale';
	}
	return array_unique( $chiavi );
}
add_filter( 'pll_copy_post_metas', 'moi_copia_promemoria_campi', 30, 3 );

// Tipo (il tema), area e giorni sono gli stessi nelle due lingue (wpml-config.xml).
// Quando si crea la versione inglese di un workshop Polylang li copia, e se
// poi si cambiano in una lingua cambiano anche nell'altra.
function moi_copia_termini( $tassonomie ) {
	return array_merge( $tassonomie, moi_tassonomie() );
}
add_filter( 'pll_copy_taxonomies', 'moi_copia_termini' );

// Le pagine di un tipo, un'area o un giorno esistono anche in inglese:
// /en/tipo/mondi-possibili/ mostra i workshop di quel tema scritti in inglese.
function moi_indirizzi_per_lingua( $regole ) {
	return array_merge( $regole, moi_tassonomie() );
}
add_filter( 'pll_rewrite_rules', 'moi_indirizzi_per_lingua' );

// I testi fissi dei template (esc_html_e( '...', 'moi' )) in inglese:
// le traduzioni stanno in languages/en_US.po e en_US.mo.
function moi_traduzioni() {
	load_child_theme_textdomain( 'moi', get_stylesheet_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'moi_traduzioni' );


/* -------------------------------------------------------------------------
 * 6. Esercizi
 *
 * Ogni file .php nella cartella esercizi/ viene caricato qui, come se fosse
 * scritto in questo file. Serve per provare codice (per esempio un tipo di
 * contenuto nuovo) senza toccare functions.php. I file .php di esercizi/
 * non vanno su Git: restano solo sul tuo computer.
 * ---------------------------------------------------------------------- */

foreach ( glob( get_stylesheet_directory() . '/esercizi/*.php' ) as $moi_esercizio ) {
	require_once $moi_esercizio;
}
