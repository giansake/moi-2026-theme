<?php
/**
 * PAGINA NON TROVATA (404) del sito MOI 2026: prende il posto di quella di Understrap.
 *
 * COSA FA: intestazione bordeaux come Redazione e Il progetto (classi pagina-intestazione-...),
 * una frase che spiega cosa è successo, la ricerca nei racconti e quattro strade per ripartire.
 * CSS: css/custom.css, sezione "PAGINE" (classi pagina-...) e "COPPIA 1" (campo-ricerca).
 */

defined( 'ABSPATH' ) || exit;

get_header();

$cartella_img = get_stylesheet_directory_uri() . '/img';
?>

<?php // id="content": qui arriva il link "Vai al contenuto" (tabindex -1 per ricevere il focus) ?>
<main class="wrapper template-404 p-0" id="content" tabindex="-1">

	<?php // INTESTAZIONE: occhiello, titolo (l'unico H1), frase; i moduli sono solo decorazione ?>
	<section class="pagina-intestazione position-relative overflow-hidden">
		<p class="pagina-intestazione-occhiello"><?php esc_html_e( 'MOI 2026 · Errore 404', 'moi' ); ?></p>
		<h1 class="pagina-intestazione-titolo"><?php esc_html_e( 'Questa pagina non c’è', 'moi' ); ?></h1>
		<p class="pagina-intestazione-intro"><?php esc_html_e( 'L’indirizzo è sbagliato oppure la pagina è stata spostata. Cerca un racconto o riparti da una di queste pagine.', 'moi' ); ?></p>

		<picture class="pagina-intestazione-sfondo">
			<source media="(min-width: 1200px)" srcset="<?php echo esc_url( $cartella_img . '/intestazione-campo.png' ); ?>" width="480" height="320">
			<img class="pagina-intestazione-campo"
				src="<?php echo esc_url( $cartella_img . '/intestazione-campo-mobile.png' ); ?>"
				alt="" width="390" height="72">
		</picture>
	</section>

	<?php // RICERCA: lo stesso campo dell'header (classi campo-ricerca), cerca solo nei racconti ?>
	<section class="home-sezione pagina-404-ricerca" aria-labelledby="pagina-404-cerca">
		<h2 class="home-sezione-titolo" id="pagina-404-cerca"><?php esc_html_e( 'Cerca un racconto', 'moi' ); ?></h2>
		<form role="search" aria-label="<?php esc_attr_e( 'Cerca nei racconti', 'moi' ); ?>" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="visually-hidden" for="pagina-404-campo"><?php esc_html_e( 'Cerca nei racconti', 'moi' ); ?></label>
			<div class="testata-riga pagina-404-riga">
				<div class="campo-ricerca">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
						<circle cx="10.5" cy="10.5" r="6.5"/>
						<path d="M15.5 15.5L21 21"/>
					</svg>
					<input class="campo-ricerca-testo" type="search" id="pagina-404-campo" name="s"
						placeholder="<?php esc_attr_e( 'Docente, tema, workshop', 'moi' ); ?>">
				</div>
				<input type="hidden" name="post_type" value="workshop">
				<button class="campo-ricerca-invia" type="submit"><?php esc_html_e( 'Cerca', 'moi' ); ?></button>
			</div>
		</form>

		<?php // QUATTRO STRADE per ripartire: le pagine principali del sito ?>
		<h2 class="visually-hidden"><?php esc_html_e( 'Riparti da qui', 'moi' ); ?></h2>
		<ul class="pagina-404-strade list-unstyled d-flex flex-wrap mb-0">
			<li><a class="home-racconti-tutti" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>"><?php esc_html_e( 'Tutti i racconti', 'moi' ); ?> <span aria-hidden="true">→</span></a></li>
			<li><a class="home-racconti-tutti" href="<?php echo esc_url( moi_pagina( 'temi' ) ? moi_pagina( 'temi' ) : home_url( '/#temi' ) ); ?>"><?php esc_html_e( 'I 10 temi', 'moi' ); ?> <span aria-hidden="true">→</span></a></li>
			<li><a class="home-racconti-tutti" href="<?php echo esc_url( home_url( '/il-progetto/' ) ); ?>"><?php esc_html_e( 'Il progetto', 'moi' ); ?> <span aria-hidden="true">→</span></a></li>
			<li><a class="home-racconti-tutti" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'moi' ); ?> <span aria-hidden="true">→</span></a></li>
		</ul>
	</section>

</main>

<?php
get_footer();
