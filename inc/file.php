<?php
/**
 * MOI 2026 · Quali file CSS e JS si caricano, e in che ordine.
 *
 * QUESTO FILE LO GESTISCE SOLO CHI INSEGNA.
 *
 * Ordine in ogni pagina (a parità di selettore vince chi arriva dopo):
 *
 *   css/child-theme.min.css   Bootstrap 5 + Understrap, già pronto, NON si modifica
 *   css/token.css             le variabili del design system
 *   css/base.css              la pagina: font, colori, link, tastiera
 *   css/componenti.css        i pezzi che tornano in più pagine
 *   css/testata.css           la barra in alto, il menu, la ricerca
 *   css/piede.css             il footer
 *   css/home.css              SOLO nella Home
 *   css/splash.css            SOLO nella Home: la splash della prima visita
 *   css/archivio.css          SOLO nell'elenco dei racconti
 *   css/articolo.css          SOLO nella pagina di un workshop
 *   css/tema.css              SOLO nella pagina di un tema (template "MOI Tema")
 *   css/progetto.css          SOLO nella pagina "Il progetto" (template "MOI Progetto")
 *   css/edizioni.css          SOLO nella pagina "Archivio" (template "MOI Archivio")
 *   css/redazione.css         SOLO nella pagina "Redazione" (template "MOI Redazione")
 *   css/custom.css            prove e aggiunte: sempre per ultimo
 *
 *   js/child-theme.min.js     JS di Bootstrap (menu, finestre, pannelli), NON si modifica
 *   js/moi.js                 il JS del tema (menu, ricerca, "Ferma movimento", "Torna su")
 *   js/campo.js               i campi di moduli che respirano (copertina, fascia del footer, aperture)
 *   js/archivio.js            SOLO nell'elenco dei racconti: i filtri
 *   js/tema.js                SOLO nella pagina di un tema: i chip delle lingue
 *   js/articolo.js            SOLO nella pagina di un workshop con la galleria o il crittogramma
 *   js/custom.js              il JS per prove e aggiunte
 *
 *   js/splash.js              NON si carica da qui: lo chiede inc/splash.php,
 *   js/vendor/three.*.min.js  solo nella Home e solo alla prima visita
 *
 * Un CSS che serve a una sola pagina si carica solo lì: le altre restano leggere.
 */

defined( 'ABSPATH' ) || exit;


/*
 * PROXIMA NOVA arriva da Adobe Fonts (non si può tenere nel tema: la licenza
 * non lo permette). Qui va il codice del "web project", sette lettere: è la
 * parte finale dell'indirizzo https://use.typekit.net/XXXXXXX.css
 * Se è vuoto il sito usa il font di sistema.
 *
 * Il codice qui sotto è del web project di chi insegna. Il sito pubblico
 * deve usare quello dell'account Adobe di NABA: si mette in wp-config.php,
 * senza toccare il tema, e vince su questo:
 *   define( 'MOI_ADOBE_FONTS', 'xxxxxxx' );
 */
if ( ! defined( 'MOI_ADOBE_FONTS' ) ) {
	define( 'MOI_ADOBE_FONTS', 'stk1wyy' );
}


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

	// 1. Il font, se c'è il codice di Adobe Fonts
	if ( MOI_ADOBE_FONTS ) {
		wp_enqueue_style( 'moi-font', 'https://use.typekit.net/' . rawurlencode( MOI_ADOBE_FONTS ) . '.css', array(), null );
	}

	// 2. Bootstrap
	wp_enqueue_style( 'child-understrap-styles', $cartella . '/css/child-theme.min.css', array(), moi_versione( '/css/child-theme.min.css' ) );

	// 3. Il CSS del tema: prima quello di tutte le pagine, poi quello della pagina in cui siamo
	$fogli = array( 'token', 'base', 'componenti', 'testata', 'piede' );

	if ( is_front_page() ) {
		$fogli[] = 'home';
		$fogli[] = 'splash';
	}

	if ( moi_e_elenco() ) {
		$fogli[] = 'archivio';
	}

	if ( is_singular( 'workshop' ) ) {
		$fogli[] = 'articolo';
	}

	if ( is_page_template( 'page-templates/template-tema.php' ) ) {
		$fogli[] = 'tema';
	}

	if ( is_page_template( 'page-templates/template-progetto.php' ) ) {
		$fogli[] = 'progetto';
	}

	if ( is_page_template( 'page-templates/template-archivio.php' ) ) {
		$fogli[] = 'edizioni';
	}

	if ( is_page_template( 'page-templates/template-redazione.php' ) ) {
		$fogli[] = 'redazione';
	}

	foreach ( $fogli as $foglio ) {
		wp_enqueue_style( 'moi-' . $foglio, $cartella . '/css/' . $foglio . '.css', array( 'child-understrap-styles' ), moi_versione( '/css/' . $foglio . '.css' ) );
	}

	// 4. custom.css: per ultimo, così vince su tutto
	wp_enqueue_style( 'moi-custom', $cartella . '/css/custom.css', array( 'child-understrap-styles' ), moi_versione( '/css/custom.css' ) );

	// 5. JavaScript, in fondo alla pagina
	wp_enqueue_script( 'child-understrap-scripts', $cartella . '/js/child-theme.min.js', array(), moi_versione( '/js/child-theme.min.js' ), true );
	wp_enqueue_script( 'moi', $cartella . '/js/moi.js', array( 'child-understrap-scripts' ), moi_versione( '/js/moi.js' ), true );

	// I campi di moduli che respirano: copertina, fascia del footer, aperture (in ogni pagina c'è almeno la fascia)
	wp_enqueue_script( 'moi-campo', $cartella . '/js/campo.js', array( 'moi' ), moi_versione( '/js/campo.js' ), true );

	// Solo nell'elenco dei racconti: i filtri che aggiornano la pagina da soli
	if ( moi_e_elenco() ) {
		wp_enqueue_script( 'moi-archivio', $cartella . '/js/archivio.js', array( 'child-understrap-scripts', 'moi' ), moi_versione( '/js/archivio.js' ), true );
	}

	// Solo nella pagina di un tema: i chip delle lingue
	if ( is_page_template( 'page-templates/template-tema.php' ) ) {
		wp_enqueue_script( 'moi-tema', $cartella . '/js/tema.js', array( 'moi' ), moi_versione( '/js/tema.js' ), true );
	}

	// Solo nella pagina di un workshop con la galleria (la pellicola delle foto
	// e il visore) o con il campo "Crittogramma" acceso (il bottone che cifra il racconto)
	if ( is_singular( 'workshop' ) && ( get_field( 'galleria', get_queried_object_id() ) || get_field( 'crittogramma', get_queried_object_id() ) ) ) {
		wp_enqueue_script( 'moi-articolo', $cartella . '/js/articolo.js', array( 'moi' ), moi_versione( '/js/articolo.js' ), true );
	}

	wp_enqueue_script( 'moi-custom', $cartella . '/js/custom.js', array( 'child-understrap-scripts', 'moi' ), moi_versione( '/js/custom.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'moi_file' );

// Il browser apre subito il collegamento con Adobe Fonts, così il font arriva prima.
function moi_collegamento_font( $indirizzi, $tipo ) {
	if ( 'preconnect' === $tipo && MOI_ADOBE_FONTS ) {
		$indirizzi[] = array(
			'href'        => 'https://use.typekit.net',
			'crossorigin' => 'anonymous',
		);
		$indirizzi[] = 'https://p.typekit.net';
	}
	return $indirizzi;
}
add_filter( 'wp_resource_hints', 'moi_collegamento_font', 10, 2 );

// Understrap: usare Bootstrap 5 (non il 4).
function moi_bootstrap_5() {
	return 'bootstrap5';
}
add_filter( 'theme_mod_understrap_bootstrap_version', 'moi_bootstrap_5', 20 );
