<?php
/**
 * Template Name: MOI Il progetto
 * Template Post Type: page
 *
 * COSA FA: la pagina "Il progetto", dalle tavole Figma «03 · IL PROGETTO / EDIZIONE»
 * (mobile, tablet, desktop, chiaro e DARK BORDEAUX). Dall'alto:
 *   1. Apertura bordeaux: occhiello, titolo del tema dell'edizione (H1), frase, quattro etichette,
 *      MOI fatto di moduli (decorazione: striscia su telefono e tablet, a destra su desktop)
 *   2. Indice della pagina: link alle sezioni
 *   3. Il tema in breve (bianco): tre idee in tre riquadri verde acqua
 *   4. Il testo dell'edizione (rosa): titolo, citazione con etichetta, firme, riassunto e
 *      "Approfondisci il tema", che apre il testo completo della pagina (the_content) senza JavaScript (<details>)
 *   5. Dieci temi (bianco): card bianche, ogni tema porta alla sua pagina
 *   6. Leggi i racconti (rosa): due bottoni, archivio dei workshop e pagina Archivio
 * Tema scuro (Figma DARK BORDEAUX): tutte le sezioni bordeaux, idee verde acqua e card dei temi bianche.
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * CSS: css/custom.css, sezione "PAGINE · Redazione e Il progetto" (classi pagina-... ed edizione-...).
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

// Le tre idee del tema in breve: titolo e frase
$idee = array(
	array( __( 'Percezione', 'moi' ), __( 'Da ciò che vediamo a come lo viviamo: la percezione è il punto di partenza per incontrare i diversi linguaggi artistici.', 'moi' ) ),
	array( __( 'Come se', 'moi' ), __( 'A teatro sappiamo che la scena è finzione. Eppure entriamo nella storia: è l’esperienza del «come se».', 'moi' ) ),
	array( __( 'Dalla fantasia al progetto', 'moi' ), __( 'Dal design al cinema, dalle nuove tecnologie alle pratiche sperimentali: la fantasia apre possibilità da esplorare insieme.', 'moi' ) ),
);

// I 10 temi, nell'ordine ufficiale (lo stesso della tendina Temi nell'header).
// Il numero dà il simbolo: img/tema-01.svg ... img/tema-10.svg
$temi = array(
	'mondi-possibili'         => __( 'Mondi possibili', 'moi' ),
	'identita-in-movimento'   => __( 'Identità in movimento', 'moi' ),
	'la-materia-cambia-forma' => __( 'La materia cambia forma', 'moi' ),
	'oltre-limmagine'         => __( 'Oltre l’immagine', 'moi' ),
	'storie-da-inventare'     => __( 'Storie da inventare', 'moi' ),
	'corpi-suoni-spazi'       => __( 'Corpi, suoni, spazi', 'moi' ),
	'nuove-nature'            => __( 'Nuove nature', 'moi' ),
	'futuri-artificiali'      => __( 'Futuri artificiali', 'moi' ),
	'progettare-limpossibile' => __( 'Progettare l’impossibile', 'moi' ),
	'cambiare-prospettiva'    => __( 'Cambiare prospettiva', 'moi' ),
);

// Le etichette dell'apertura
$etichette = array(
	__( '30 nov – 4 dic 2026', 'moi' ),
	__( 'NABA Milano', 'moi' ),
	__( '80 workshop', 'moi' ),
	__( '10 temi', 'moi' ),
);

$archivio_workshop = get_post_type_archive_link( 'workshop' );
$pagina_archivio   = moi_pagina( 'archivio' );
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus).
// <main>: il contenuto principale della pagina, per chi si muove tra le zone con il lettore di schermo
?>
<main class="wrapper template-progetto p-0" id="content" tabindex="-1">

	<?php // 1. APERTURA: testi a sinistra; da desktop "MOI" fatto di moduli a destra ?>
	<section class="pagina-intestazione edizione-apertura position-relative overflow-hidden" aria-labelledby="progetto-titolo">
		<div class="pagina-intestazione-testi">
			<p class="pagina-intestazione-occhiello"><?php esc_html_e( 'Matter of Identity · edizione 2026', 'moi' ); ?></p>
			<h1 class="pagina-intestazione-titolo" id="progetto-titolo"><?php esc_html_e( 'Fantasia', 'moi' ); ?></h1>
			<p class="pagina-intestazione-intro"><?php esc_html_e( 'Che cos’è la fantasia? Quanto conta in ciò che creiamo? MOI 2026 parte da queste domande e le porta nei workshop, tra linguaggi artistici, esperienze e possibilità da esplorare.', 'moi' ); ?></p>
			<ul class="edizione-etichette list-unstyled d-flex flex-wrap mb-0">
				<?php foreach ( $etichette as $etichetta ) : ?>
					<li><?php echo esc_html( $etichetta ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php // Solo decorazione (alt vuoto). Telefono e tablet: striscia di moduli 390 × 72; desktop: MOI in moduli 640 × 220 ?>
		<picture class="pagina-intestazione-sfondo">
			<source media="(min-width: 1200px)" srcset="<?php echo esc_url( $cartella_img . '/moi-in-moduli.png' ); ?>" width="640" height="220">
			<img class="pagina-intestazione-campo"
				src="<?php echo esc_url( $cartella_img . '/intestazione-campo-mobile.png' ); ?>"
				alt="" width="390" height="72">
		</picture>
	</section>

	<?php // 2. INDICE DELLA PAGINA: link alle sezioni con un id (ancore) ?>
	<nav class="pagina-indice" aria-label="<?php esc_attr_e( 'In questa pagina', 'moi' ); ?>">
		<ul class="pagina-indice-voci list-unstyled d-flex flex-wrap mb-0">
			<li><a href="#tema"><?php esc_html_e( 'Il tema', 'moi' ); ?></a></li>
			<li><a href="#testo"><?php esc_html_e( 'Da dove partiamo', 'moi' ); ?></a></li>
			<li><a href="#temi"><?php esc_html_e( 'Dieci temi', 'moi' ); ?></a></li>
			<li><a href="#racconti"><?php esc_html_e( 'Racconti', 'moi' ); ?></a></li>
		</ul>
	</nav>

	<?php // 3. IL TEMA IN BREVE: tre riquadri verde acqua (uno sotto l'altro, da desktop tre colonne) ?>
	<section class="pagina-sezione" id="tema" aria-labelledby="tema-titolo">
		<p class="pagina-occhiello"><?php esc_html_e( 'Il tema in breve', 'moi' ); ?></p>
		<h2 class="pagina-titolo" id="tema-titolo"><?php esc_html_e( 'Entrare nel «come se»', 'moi' ); ?></h2>
		<p class="pagina-intro"><?php esc_html_e( 'Una scena, un personaggio, un mondo che prende forma. Sappiamo che è finzione, ma possiamo farne esperienza. Il tema di questa edizione nasce da qui: dal rapporto tra ciò che percepiamo e ciò che immaginiamo.', 'moi' ); ?></p>

		<ol class="row row-cols-1 row-cols-xl-3 g-3 g-xl-4 list-unstyled mb-0">
			<?php foreach ( $idee as $numero => $idea ) : ?>
				<li class="col">
					<div class="edizione-idea h-100">
						<?php // Il campo astratto richiama percezione, possibilità e connessione; il titolo ne esplicita il significato. ?>
						<img class="pagina-modulo" src="<?php echo esc_url( $cartella_img . '/team-modulo-' . array( 'video', 'motion', 'web' )[ $numero ] . '.svg' ); ?>" alt="" width="96" height="96">
						<h3 class="edizione-idea-titolo"><?php echo esc_html( $idea[0] ); ?></h3>
						<p class="edizione-idea-testo mb-0"><?php echo esc_html( $idea[1] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>

	<?php
	/*
	 * 4. IL TESTO DELL'EDIZIONE: firme, riassunto e "Approfondisci il tema".
	 * <details> apre e chiude il testo completo da solo, anche senza JavaScript;
	 * il testo completo è il contenuto della pagina, scritto in bacheca.
	 */
	?>
	<section class="pagina-sezione pagina-sezione-rosa edizione-sezione-testo" id="testo" aria-labelledby="testo-titolo">
		<p class="pagina-occhiello"><?php esc_html_e( 'Da dove partiamo', 'moi' ); ?></p>
		<h2 class="pagina-titolo" id="testo-titolo"><?php esc_html_e( 'La fantasia, a partire dall’esperienza', 'moi' ); ?></h2>
		<?php // La citazione: una frase breve del testo, con l'etichetta che dice da dove viene ?>
		<figure class="edizione-citazione">
			<blockquote class="edizione-citazione-frase mb-0">
				<p class="mb-0"><?php esc_html_e( '«tutto possiede il carattere del come-se.»', 'moi' ); ?></p>
			</blockquote>
			<figcaption class="edizione-citazione-etichetta"><?php esc_html_e( 'Dal documento Matter of Identity – Fantasy', 'moi' ); ?></figcaption>
		</figure>
		<p class="edizione-firme"><?php esc_html_e( 'Testo di riferimento: Guido Tattoni, Dean · Simone Domenico Liscio, Short Programs Course Leader', 'moi' ); ?></p>
		<p class="pagina-intro"><?php esc_html_e( 'Nel documento dell’edizione, Guido Tattoni e Simone Domenico Liscio ripartono dalla fenomenologia e dalle lezioni di Edmund Husserl sulla fantasia. Il teatro offre un esempio: chi guarda sa che l’azione non è reale, ma accede comunque a un’esperienza diversa.', 'moi' ); ?></p>

		<?php
		while ( have_posts() ) :
			the_post();
			if ( get_the_content() ) :
				?>
				<details class="edizione-testo">
					<summary class="pagina-bottone"><?php esc_html_e( 'Approfondisci il tema', 'moi' ); ?></summary>
					<div class="pagina-contenuto"><?php the_content(); ?></div>
				</details>
				<?php
			endif;
		endwhile;
		?>
	</section>

	<?php
	/*
	 * 5. DIECI TEMI: card bianche con simbolo e nome, ogni tema porta alla sua pagina.
	 * Telefono: uno sotto l'altro. Tablet: due colonne. Desktop: cinque colonne.
	 */
	?>
	<section class="pagina-sezione pagina-sezione-sabbia" id="temi" aria-labelledby="temi-titolo">
		<p class="pagina-occhiello"><?php esc_html_e( 'Dieci temi', 'moi' ); ?></p>
		<h2 class="pagina-titolo" id="temi-titolo"><?php esc_html_e( 'Dieci temi, nuove prospettive', 'moi' ); ?></h2>
		<p class="pagina-intro"><?php esc_html_e( 'Ogni tema apre un percorso tra i workshop. Esplora i racconti e scopri come una stessa domanda prende forme diverse.', 'moi' ); ?></p>

		<ul class="row row-cols-1 row-cols-md-2 row-cols-xl-5 g-2 g-md-3 list-unstyled mb-0">
			<?php $numero = 0; ?>
			<?php foreach ( $temi as $slug => $tema ) : ?>
				<?php
				++$numero;
				// La pagina del tema; se il tema non c'è ancora, l'archivio di tutti i workshop
				$link_tema = get_term_link( $slug, 'tema' );
				if ( is_wp_error( $link_tema ) ) {
					$link_tema = $archivio_workshop;
				}
				?>
				<li class="col">
					<?php
					// La stessa card dei temi della Home (card-tema): il simbolo gira al passaggio del mouse,
					// il nome si sottolinea, premuta diventa gialla con il simbolo "premuto"; fondo sabbia come in Home
					?>
					<a class="card-tema d-flex h-100" href="<?php echo esc_url( $link_tema ); ?>">
						<img class="card-tema-simbolo simbolo-riposo flex-shrink-0" src="<?php echo esc_url( $cartella_img . '/tema-' . sprintf( '%02d', $numero ) . '.svg' ); ?>"
							alt="" width="32" height="32" loading="lazy">
						<img class="card-tema-simbolo simbolo-premuto flex-shrink-0" src="<?php echo esc_url( $cartella_img . '/tema-' . sprintf( '%02d', $numero ) . '-premuto.svg' ); ?>"
							alt="" width="32" height="32">
						<span class="card-tema-nome"><?php echo esc_html( $tema ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<?php // 6. LEGGI I RACCONTI: fondo bianco (il rosa resta solo a «Il testo»), bottone pieno e bottone con bordo ?>
	<section class="pagina-sezione" id="racconti" aria-labelledby="racconti-titolo">
		<p class="pagina-occhiello"><?php esc_html_e( 'Dalle domande ai workshop', 'moi' ); ?></p>
		<h2 class="pagina-titolo" id="racconti-titolo"><?php esc_html_e( 'La fantasia prende forma nei racconti', 'moi' ); ?></h2>
		<div class="edizione-bottoni d-flex flex-column flex-md-row">
			<a class="pagina-bottone pagina-bottone-pieno" href="<?php echo esc_url( $archivio_workshop ); ?>"><?php esc_html_e( 'Leggi i racconti', 'moi' ); ?></a>
			<?php if ( $pagina_archivio ) : ?>
				<a class="pagina-bottone" href="<?php echo esc_url( $pagina_archivio ); ?>"><?php esc_html_e( 'Sfoglia l’archivio', 'moi' ); ?></a>
			<?php endif; ?>
		</div>
	</section>

	<?php
	/*
	 * TORNA SU: lo stesso della Home (CSS sezione HOME, JS sezione HOME).
	 * La casella la fa comparire JS dopo uno schermo di scorrimento: senza JavaScript resta nascosta
	 * e per tornare su c'è il link "Torna su" nel footer.
	 */
	?>
	<a class="torna-su" href="#page" aria-label="<?php esc_attr_e( 'Torna all’inizio della pagina', 'moi' ); ?>">
		<?php // La freccia: 8 quadratini come i moduli del poster (--i = ordine per l'animazione) ?>
		<svg width="48" height="48" viewBox="0 0 48 48" fill="currentColor" aria-hidden="true" focusable="false">
			<rect x="21" y="11" width="6" height="6" style="--i:0"/>
			<rect x="15" y="17" width="6" height="6" style="--i:1"/>
			<rect x="27" y="17" width="6" height="6" style="--i:1"/>
			<rect x="21" y="17" width="6" height="6" style="--i:2"/>
			<rect x="9" y="23" width="6" height="6" style="--i:2"/>
			<rect x="33" y="23" width="6" height="6" style="--i:2"/>
			<rect x="21" y="23" width="6" height="6" style="--i:3"/>
			<rect x="21" y="29" width="6" height="6" style="--i:4"/>
		</svg>
	</a>

</main>

<?php
get_footer();
