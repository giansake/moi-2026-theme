<?php
/**
 * MOI 2026 · Impostazioni di base del tema.
 *
 * QUESTO FILE LO GESTISCE SOLO CHI INSEGNA.
 *
 * Indice
 * 1. Immagini: la dimensione "card"
 * 2. Nella <head> di ogni pagina: favicon, colore del browser, modo chiaro e scuro
 * 3. Movimento: fermo già prima che la pagina compaia
 * 4. Modo chiaro e scuro: scelto già prima che la pagina compaia
 */

defined( 'ABSPATH' ) || exit;


/* -------------------------------------------------------------------------
 * 1. Immagini
 * ---------------------------------------------------------------------- */

function moi_setup() {
	// Dimensione "card": larga al massimo 900px, proporzioni originali.
	// Si usa così: $copertina['sizes']['card']
	add_image_size( 'card', 900, 900, false );
}
add_action( 'after_setup_theme', 'moi_setup' );


/* -------------------------------------------------------------------------
 * 2. Nella <head> di ogni pagina
 *
 * FAVICON: il modulo "Più con angoli" (tema 01) su bordeaux.
 *   img/favicon.svg       per i browser (si vede bene a ogni misura)
 *   img/favicon-32.png    per i browser che non leggono l'SVG (Safari)
 *   img/favicon-180.png   per la schermata Home di iPhone: è un quadrato
 *                         pieno, gli angoli li arrotonda il telefono
 * Se in bacheca si sceglie un'altra icona (Aspetto > Personalizza >
 * Identità del sito), vince quella.
 * ---------------------------------------------------------------------- */

function moi_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	$cartella = get_stylesheet_directory_uri() . '/img/';
	?>
	<link rel="icon" href="<?php echo esc_url( $cartella . 'favicon.svg' ); ?>" type="image/svg+xml">
	<link rel="icon" href="<?php echo esc_url( $cartella . 'favicon-32.png' ); ?>" type="image/png" sizes="32x32">
	<link rel="apple-touch-icon" href="<?php echo esc_url( $cartella . 'favicon-180.png' ); ?>">
	<?php
}
// La favicon si vede sul sito, in bacheca e nella pagina di accesso.
add_action( 'wp_head', 'moi_favicon', 2 );
add_action( 'admin_head', 'moi_favicon' );
add_action( 'login_head', 'moi_favicon' );

function moi_colori_del_browser() {
	// theme-color: il bordeaux (--moi-bordeaux in css/token.css) colora la barra del browser sul telefono.
	// color-scheme: il sito ha un modo chiaro e uno scuro (vedi css/token.css, punto 2, e qui il punto 4).
	?>
	<meta name="theme-color" content="#561317">
	<meta name="color-scheme" content="light dark">
	<?php
}
add_action( 'wp_head', 'moi_colori_del_browser', 2 );


/* -------------------------------------------------------------------------
 * 3. Movimento
 *
 * Il sito si muove (card, simboli, pattern), ma chi guarda può fermarlo:
 * - dal sistema operativo, con l'impostazione "Riduci movimento";
 * - dal sito, con il bottone "Ferma movimento" nel footer, che ricorda la
 *   scelta nel browser ("fermo" oppure "libero").
 * In tutti e due i casi <html> prende la classe "movimento-fermo", e
 * css/base.css spegne animazioni e transizioni.
 *
 * Questo pezzetto di JS sta nella <head>, e non in un file, perché deve
 * partire PRIMA che la pagina compaia: altrimenti si vedrebbe un attimo di
 * movimento. Se JS è spento, ci pensa il CSS dentro <noscript>.
 * ---------------------------------------------------------------------- */

function moi_movimento_iniziale() {
	$js = "( function () {
	try {
		var scelta = window.localStorage.getItem( 'moi-movimento' );
		var sistema = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		if ( scelta === 'fermo' || ( scelta !== 'libero' && sistema ) ) {
			document.documentElement.classList.add( 'movimento-fermo' );
		}
	} catch ( errore ) {}
} )();";

	wp_print_inline_script_tag( $js, array( 'id' => 'moi-movimento' ) );
	?>
	<noscript><style>@media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; } }</style></noscript>
	<?php
}
add_action( 'wp_head', 'moi_movimento_iniziale', 1 );



/* -------------------------------------------------------------------------
 * 4. Modo chiaro e scuro
 *
 * Il sito ha un modo chiaro e uno scuro (i colori sono in css/token.css,
 * punto 2). Quale si vede:
 * - la scelta fatta col bottone luna/sole nella barra in alto
 *   (template-parts/testata/azioni.php), che il browser ricorda
 *   ("chiaro" oppure "scuro");
 * - se non c'è una scelta, il modo del computer o del telefono.
 * <html> prende data-modo="chiaro" oppure data-modo="scuro".
 *
 * Anche questo pezzetto sta nella <head> per partire PRIMA che la pagina
 * compaia: così una pagina scura non lampeggia di bianco. Il bottone e il
 * cambio del modo del sistema li segue js/moi.js, punto 6.
 * ---------------------------------------------------------------------- */

function moi_modo_iniziale() {
	$js = "( function () {
	var modo = null;
	try {
		modo = window.localStorage.getItem( 'moi-modo' );
	} catch ( errore ) {}
	if ( modo !== 'chiaro' && modo !== 'scuro' ) {
		modo = window.matchMedia( '(prefers-color-scheme: dark)' ).matches ? 'scuro' : 'chiaro';
	}
	document.documentElement.setAttribute( 'data-modo', modo );
	// Il fondo della pagina subito, prima del CSS: niente lampo bianco nel modo scuro (anche nella splash)
	document.documentElement.style.backgroundColor = modo === 'scuro' ? '#561317' : '#ffffff';
	document.documentElement.style.colorScheme = modo === 'scuro' ? 'dark' : 'light';
} )();";

	wp_print_inline_script_tag( $js, array( 'id' => 'moi-modo' ) );
}
add_action( 'wp_head', 'moi_modo_iniziale', 1 );
