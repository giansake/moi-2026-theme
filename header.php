<?php
/**
 * HEADER del sito MOI 2026 (prende il posto di quello di Understrap; il tema base non si tocca).
 *
 * COSA FA: logo, menu principale (desktop da 1200px), lingue, lente che apre la barra di ricerca,
 * bottone "Menu" che apre il menu mobile (telefono e tablet).
 * Dal prototipo Figma: 3 Organismi/Header/Desktop e /Mobile, 3 Organismi/Navigazione/Menu desktop
 * e Menu mobile aperto, 2 Molecole/Campo di ricerca.
 * Il menu si gestisce dalla bacheca, Aspetto > Menu, posizione "Primary Menu" (di Understrap);
 * se è vuota si vedono le voci di moi_voci_principali() (functions.php).
 * CSS: css/custom.css, sezione "COPPIA 1" (classi testata-..., menu-mobile-..., campo-ricerca).
 * JS: js/custom.js, sezione "COPPIA 1" (apre e chiude ricerca e menu mobile).
 */

defined( 'ABSPATH' ) || exit;

// Il menu principale: quello della bacheca oppure le voci di riserva
$menu_principale = function ( $classe ) {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => $classe,
				'depth'          => 1,
			)
		);
	} else {
		moi_elenco_link( moi_voci_principali(), $classe );
	}
};

// Le lingue: con Polylang i link a tutte le lingue (quella attuale segnata), senza Polylang solo IT
$lingue = function ( $classe ) {
	echo '<ul class="' . esc_attr( $classe ) . '">';
	if ( function_exists( 'pll_the_languages' ) ) {
		foreach ( pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) ) as $lingua ) {
			$corrente = $lingua['current_lang'] ? ' aria-current="true"' : '';
			printf(
				'<li><a href="%1$s" lang="%2$s" hreflang="%2$s"%3$s>%4$s</a></li>',
				esc_url( $lingua['url'] ),
				esc_attr( $lingua['locale'] ),
				$corrente, // testo fisso, non viene dall'utente
				esc_html( strtoupper( $lingua['slug'] ) )
			);
		}
	} else {
		echo '<li><span aria-current="true">IT</span></li>';
	}
	echo '</ul>';
};

// I 10 temi per la tendina della voce "Temi" (desktop e mobile), nell'ordine ufficiale:
// la posizione nell'elenco dà il numero del simbolo (img/tema-01.svg ... img/tema-10.svg)
$ordine_temi = array(
	'mondi-possibili',
	'identita-in-movimento',
	'la-materia-cambia-forma',
	'oltre-limmagine',
	'storie-da-inventare',
	'corpi-suoni-spazi',
	'nuove-nature',
	'futuri-artificiali',
	'progettare-limpossibile',
	'cambiare-prospettiva',
);
$temi_menu = get_terms( array( 'taxonomy' => 'tema', 'hide_empty' => false ) );
$temi_menu = is_wp_error( $temi_menu ) ? array() : $temi_menu;
usort(
	$temi_menu,
	function ( $a, $b ) use ( $ordine_temi ) {
		return (int) array_search( $a->slug, $ordine_temi, true ) - (int) array_search( $b->slug, $ordine_temi, true );
	}
);

// Stampa l'elenco dei temi: simbolo (decorativo) e nome, ogni voce porta alla pagina del tema
$elenco_temi = function ( $classe, $id ) use ( $temi_menu, $ordine_temi ) {
	if ( ! $temi_menu ) {
		return;
	}
	echo '<ul class="' . esc_attr( $classe ) . '" id="' . esc_attr( $id ) . '" hidden>';
	foreach ( $temi_menu as $tema ) {
		$posizione = array_search( $tema->slug, $ordine_temi, true );
		$simbolo   = sprintf( '%s/img/tema-%02d.svg', get_stylesheet_directory_uri(), false === $posizione ? 1 : $posizione + 1 );
		$corrente  = is_tax( 'tema', $tema->term_id ) ? ' aria-current="page"' : '';
		printf(
			'<li><a href="%1$s"%2$s><img src="%3$s" width="20" height="20" alt="">%4$s</a></li>',
			esc_url( get_term_link( $tema ) ),
			$corrente, // testo fisso, non viene dall'utente
			esc_url( $simbolo ),
			esc_html( $tema->name )
		);
	}
	echo '</ul>';
};
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php // Favicon: modulo "Più con angoli" su bordeaux (SVG per i browser, PNG 180px per iPhone) ?>
	<link rel="icon" href="<?php echo esc_url( get_stylesheet_directory_uri() . '/img/favicon.svg' ); ?>" type="image/svg+xml">
	<link rel="apple-touch-icon" href="<?php echo esc_url( get_stylesheet_directory_uri() . '/img/favicon-180.png' ); ?>">
	<meta name="theme-color" content="#561317">
	<?php
	// Prima che la pagina si disegni: "js" su <html> (il CSS sa che JavaScript c'è) e
	// "movimento-fermo" se il sistema o la scelta salvata chiedono niente animazioni.
	// È l'unico JS scritto nel template: in custom.js arriverebbe troppo tardi (animazioni per un attimo).
	?>
	<script>
		(function (radice) {
			radice.classList.add('js');
			var scelta = null;
			try { scelta = window.localStorage.getItem('moi-movimento'); } catch (errore) {}
			var fermo = scelta ? scelta === 'fermo' : window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			if (fermo) { radice.classList.add('movimento-fermo'); }
			// Tema chiaro o scuro: la scelta salvata ("moi-tema"), altrimenti quello del sistema.
			// Si mette subito su <html>, così la pagina non lampeggia di bianco prima di diventare scura.
			var tema = null;
			try { tema = window.localStorage.getItem('moi-tema'); } catch (errore) {}
			if (tema !== 'chiaro' && tema !== 'scuro') { tema = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'scuro' : 'chiaro'; }
			radice.dataset.tema = tema;
			<?php if ( is_front_page() ) : ?>
			// Home, prima visita (o ?apertura=1): fondo del tema subito (bianco o bordeaux, come l'apertura), così la Home non lampeggia
			// prima dell'apertura. Se l'apertura non parte (niente WebGL, risparmio dati) custom.js toglie la classe.
			var vista = null;
			try { vista = window.localStorage.getItem('moi-apertura'); } catch (errore) {}
			if (/[?&]apertura=1(&|$)/.test(window.location.search) || vista !== 'vista') { radice.classList.add('apertura-in-arrivo'); }
			<?php endif; ?>
		}(document.documentElement));
	</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php do_action( 'wp_body_open' ); ?>
<div class="site" id="page">

	<header class="testata" id="wrapper-navbar">

		<?php // Primo link della pagina: salta direttamente al contenuto (si vede solo con la tastiera) ?>
		<a class="skip-link visually-hidden-focusable" href="#content"><?php esc_html_e( 'Vai al contenuto', 'moi' ); ?></a>

		<div class="testata-barra">

			<a class="testata-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">MOI 2026</a>

			<?php // Menu principale: si vede da 1200px, sotto c'è il bottone "Menu" ?>
			<nav class="testata-menu" aria-label="<?php esc_attr_e( 'Menu principale', 'moi' ); ?>">
				<?php $menu_principale( 'testata-voci' ); ?>
				<?php // La tendina dei 10 temi: si apre dalla voce "Temi" (js/custom.js, COPPIA 1) ?>
				<?php $elenco_temi( 'testata-temi', 'testata-temi' ); ?>
			</nav>

			<div class="testata-azioni">
				<?php $lingue( 'testata-lingue' ); ?>

				<?php // Barra di ricerca (cerca nei racconti): nascosta; premendo la lente si allunga verso sinistra dalla lente ?>
				<div class="testata-ricerca" id="testata-ricerca" hidden>
					<form role="search" aria-label="<?php esc_attr_e( 'Cerca nei racconti', 'moi' ); ?>" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label class="visually-hidden" for="testata-campo"><?php esc_html_e( 'Cerca nei racconti', 'moi' ); ?></label>
						<div class="testata-riga">
							<div class="campo-ricerca">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
									<circle cx="10.5" cy="10.5" r="6.5"/>
									<path d="M15.5 15.5L21 21"/>
								</svg>
								<input class="campo-ricerca-testo" type="search" id="testata-campo" name="s"
									value="<?php echo esc_attr( get_search_query() ); ?>"
									placeholder="<?php esc_attr_e( 'Docente, tema, workshop', 'moi' ); ?>">
							</div>
							<input type="hidden" name="post_type" value="workshop">
							<button class="campo-ricerca-invia" type="submit"><?php esc_html_e( 'Cerca', 'moi' ); ?></button>
						</div>
					</form>
				</div>

				<?php
				// Tema chiaro / scuro: bottone a due stati (aria-pressed = tema scuro attivo).
				// Si vede la luna nel tema chiaro e il sole nel tema scuro (css/custom.css, COPPIA 1 · TEMA SCURO)
				?>
				<button class="testata-bottone testata-tema" type="button" aria-pressed="false">
					<svg class="testata-tema-luna" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
						<path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/>
					</svg>
					<svg class="testata-tema-sole" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
						<circle cx="12" cy="12" r="4.5"/>
						<path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8"/>
					</svg>
					<span class="visually-hidden"><?php esc_html_e( 'Tema scuro', 'moi' ); ?></span>
				</button>

				<?php // La lente: apre e chiude la barra di ricerca qui accanto (sul telefono si apre sotto l'header) ?>
				<button class="testata-bottone testata-cerca" type="button" aria-expanded="false" aria-controls="testata-ricerca">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
						<circle cx="10.5" cy="10.5" r="6.5"/>
						<path d="M15.5 15.5L21 21"/>
					</svg>
					<span class="visually-hidden"><?php esc_html_e( 'Cerca', 'moi' ); ?></span>
				</button>

				<?php // Telefono e tablet: apre il menu mobile ?>
				<button class="testata-bottone testata-apri-menu" type="button" aria-expanded="false" aria-controls="menu-mobile">
					<svg width="18" height="18" viewBox="0 0 18 18" fill="currentColor" aria-hidden="true" focusable="false">
						<rect x="0" y="1" width="4" height="4"/><rect x="7" y="1" width="4" height="4"/><rect x="14" y="1" width="4" height="4"/>
						<rect x="0" y="7" width="4" height="4"/><rect x="7" y="7" width="4" height="4"/><rect x="14" y="7" width="4" height="4"/>
						<rect x="0" y="13" width="4" height="4"/><rect x="7" y="13" width="4" height="4"/><rect x="14" y="13" width="4" height="4"/>
					</svg>
					<?php esc_html_e( 'Menu', 'moi' ); ?>
				</button>
			</div>

		</div>

		<?php // Menu mobile: pannello che si apre sopra la pagina (telefono e tablet) ?>
		<div class="menu-mobile-velo" aria-hidden="true" hidden></div>
		<div class="menu-mobile" id="menu-mobile" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu principale', 'moi' ); ?>" hidden>
			<button class="menu-mobile-chiudi" type="button"><?php esc_html_e( 'Chiudi', 'moi' ); ?> <span aria-hidden="true">×</span></button>
			<nav aria-label="<?php esc_attr_e( 'Navigazione principale', 'moi' ); ?>">
			<?php $menu_principale( 'menu-mobile-voci' ); ?>
			<?php // I 10 temi: js/custom.js li sposta sotto la voce "Temi" e li apre e chiude da lì ?>
			<?php $elenco_temi( 'menu-mobile-temi', 'menu-mobile-temi' ); ?>
			<?php $lingue( 'menu-mobile-lingue' ); ?>
			</nav>
		</div>

	</header>
