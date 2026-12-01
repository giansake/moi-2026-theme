<?php
/**
 * MOI 2026: funzioni del tema MOI (costruito sul tema base Understrap).
 *
 * QUESTO FILE LO GESTISCE SOLO CHI INSEGNA.
 * Qui si decide quali file CSS e JS vengono caricati
 * e quali contenuti esistono (workshop, tipo).
 * Se serve una modifica, chiedila a chi insegna.
 *
 * Indice
 * 1. CSS e JS: Understrap (Bootstrap) + i nostri custom.css e custom.js
 * 2. Impostazioni di base del tema
 * 3. Contenuti: workshop, tipo, tema
 * 4. Protezione se il plugin dei campi manca
 */

defined( 'ABSPATH' ) || exit;


/* -------------------------------------------------------------------------
 * 1. CSS e JS
 *
 * Ordine di caricamento in ogni pagina:
 *   css/child-theme.min.css   Bootstrap 5 + Understrap, già pronto, NON si modifica
 *   css/custom.css            il NOSTRO CSS, vince sul precedente
 *   js/child-theme.min.js     JS di Bootstrap (menu a tendina, ecc.), NON si modifica
 *   js/custom.js              il NOSTRO JS
 * ---------------------------------------------------------------------- */

// Understrap carica i file del tema base: li togliamo, usiamo quelli del tema MOI.
function moi_togli_file_base() {
	wp_dequeue_style( 'understrap-styles' );
	wp_deregister_style( 'understrap-styles' );
	wp_dequeue_script( 'understrap-scripts' );
	wp_deregister_script( 'understrap-scripts' );
}
add_action( 'wp_enqueue_scripts', 'moi_togli_file_base', 20 );

// Versione di un file = data dell'ultima modifica,
// così il browser prende sempre l'ultima versione salvata.
function moi_versione( $file ) {
	return filemtime( get_stylesheet_directory() . $file );
}

function moi_file() {
	$cartella = get_stylesheet_directory_uri();

	wp_enqueue_style( 'child-understrap-styles', $cartella . '/css/child-theme.min.css', array(), moi_versione( '/css/child-theme.min.css' ) );
	wp_enqueue_style( 'moi-custom', $cartella . '/css/custom.css', array( 'child-understrap-styles' ), moi_versione( '/css/custom.css' ) );

	wp_enqueue_script( 'child-understrap-scripts', $cartella . '/js/child-theme.min.js', array(), moi_versione( '/js/child-theme.min.js' ), true );
	wp_enqueue_script( 'moi-custom', $cartella . '/js/custom.js', array( 'child-understrap-scripts' ), moi_versione( '/js/custom.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'moi_file' );

// Understrap: usare Bootstrap 5 (non il 4).
function moi_bootstrap_5() {
	return 'bootstrap5';
}
add_filter( 'theme_mod_understrap_bootstrap_version', 'moi_bootstrap_5', 20 );


/* -------------------------------------------------------------------------
 * 2. Impostazioni di base del tema
 * ---------------------------------------------------------------------- */

function moi_setup() {
	// Dimensione "card": larga al massimo 900px, proporzioni originali.
	// Si usa così: $copertina['sizes']['card']
	add_image_size( 'card', 900, 900, false );
}
add_action( 'after_setup_theme', 'moi_setup' );


/* -------------------------------------------------------------------------
 * 3. Contenuti: workshop, tipo, tema
 *
 * Dal 2026 il sito racconta solo i workshop di Milano (Roma ha un sito suo),
 * quindi non c'è più la tassonomia "città".
 * Il "tema" è una delle 10 macrocategorie ufficiali di MOI 2026
 * (Mondi possibili, Identità in movimento...): i termini li crea
 * setup/workshop-ufficiali.php.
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

	// Tipo: da definire con il tema dell'anno. Indirizzo: /tipo/nome-del-tipo/
	register_taxonomy(
		'tipo',
		'workshop',
		array(
			'labels'            => array(
				'name'          => 'Tipi',
				'singular_name' => 'Tipo',
				'all_items'     => 'Tutti i tipi',
				'edit_item'     => 'Modifica tipo',
				'add_new_item'  => 'Aggiungi tipo',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'tipo' ),
		)
	);

	// Tema: le 10 macrocategorie ufficiali. Indirizzo: /tema/mondi-possibili/
	register_taxonomy(
		'tema',
		'workshop',
		array(
			'labels'            => array(
				'name'          => 'Temi',
				'singular_name' => 'Tema',
				'all_items'     => 'Tutti i temi',
				'edit_item'     => 'Modifica tema',
				'add_new_item'  => 'Aggiungi tema',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'tema' ),
		)
	);
}
add_action( 'init', 'moi_contenuti' );

// Quando il tema viene attivato, WordPress ricalcola gli indirizzi.
function moi_attivazione() {
	moi_contenuti();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'moi_attivazione' );

// Elenchi di workshop (archivio, tipo, tema): tutti in una pagina, in ordine alfabetico.
function moi_tutti_i_workshop( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'workshop' ) || $query->is_tax( array( 'tipo', 'tema' ) ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'orderby', 'title' );
		$query->set( 'order', 'ASC' );
	}
}
add_action( 'pre_get_posts', 'moi_tutti_i_workshop' );

// Le pagine di un tipo o di un tema usano lo stesso template dell'archivio workshop.
function moi_template_tipo( $template ) {
	if ( is_tax( array( 'tipo', 'tema' ) ) ) {
		return get_stylesheet_directory() . '/archive-workshop.php';
	}
	return $template;
}
add_filter( 'template_include', 'moi_template_tipo' );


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
 * Quali campi si copiano nella versione inglese lo dice wpml-config.xml.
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
	return array_unique( $chiavi );
}
add_filter( 'pll_copy_post_metas', 'moi_copia_promemoria_campi', 30, 3 );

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
