<?php
/**
 * MOI 2026 · La splash: l'apertura animata della Home, alla prima visita.
 *
 * QUESTO FILE LO GESTISCE SOLO CHI INSEGNA.
 *
 * La splash è fatta di quattro pezzi:
 *   template-parts/splash/splash.php   il livello che copre la pagina (HTML)
 *   css/splash.css                     il suo aspetto
 *   js/splash.js                       la stanza che si muove
 *   js/vendor/three.*.min.js           three.js, la libreria che disegna in 3D
 *
 * Gli ultimi due pesano (circa 750 KB): per questo NON si caricano come gli
 * altri file. Li chiede il pezzetto di JS qui sotto, solo quando la splash
 * si deve vedere davvero:
 *   - siamo nella Home;
 *   - è la prima visita (dopo, il browser ricorda "moi-splash: vista");
 *   - oppure l'indirizzo contiene ?splash=1 (per rivederla e per le prove).
 * Nelle altre pagine e dalla seconda visita la splash non costa niente.
 *
 * Il JS sta nella <head>, e non in un file, perché deve partire PRIMA che la
 * pagina compaia: mette su <html> la classe "splash-in-arrivo", che copre la
 * Home (css/splash.css), così non la si vede lampeggiare prima della splash.
 * Se dopo 5 secondi la splash non è partita (file mancante, JS bloccato) la
 * classe si toglie e la Home torna visibile.
 *
 * Per spegnere la splash: togliere la riga di questo file da functions.php.
 */

defined( 'ABSPATH' ) || exit;

function moi_splash_iniziale() {
	// Solo nella Home, e non nell'anteprima di Aspetto > Personalizza
	if ( ! is_front_page() || is_customize_preview() ) {
		return;
	}

	$modulo = get_stylesheet_directory_uri() . '/js/splash.js?ver=' . moi_versione( '/js/splash.js' );

	$js = "( function () {
	var pagina = document.documentElement;
	var richiesta = /[?&]splash=1(&|$)/.test( window.location.search );
	var vista = true;
	try {
		vista = window.localStorage.getItem( 'moi-splash' ) === 'vista';
	} catch ( errore ) {}
	if ( vista && ! richiesta ) {
		return;
	}

	function togli() {
		pagina.classList.remove( 'splash-in-arrivo' );
	}

	pagina.classList.add( 'splash-in-arrivo' );

	var modulo = document.createElement( 'script' );
	modulo.type = 'module';
	modulo.src = " . wp_json_encode( $modulo ) . ";
	modulo.onerror = togli;
	document.head.appendChild( modulo );

	window.setTimeout( function () {
		if ( ! pagina.classList.contains( 'splash-aperta' ) ) {
			togli();
		}
	}, 5000 );
} )();";

	wp_print_inline_script_tag( $js, array( 'id' => 'moi-splash' ) );
}
add_action( 'wp_head', 'moi_splash_iniziale', 1 );
