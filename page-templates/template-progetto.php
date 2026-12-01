<?php
/**
 * Template Name: MOI Il progetto
 * Template Post Type: page
 *
 * COSA FA: la pagina "Il progetto": cos'è MOI, i cinque giorni, i dieci temi, chi racconta.
 * Dal prototipo Figma (Pagina · Il progetto · mobile, tablet e desktop), con due correzioni:
 * al posto delle 10 "aree" del prototipo ci sono i 10 temi ufficiali (come nella Home)
 * e al posto di Tesi · Antitesi · Sintesi (solo testo segnaposto) c'è il testo della pagina.
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * Contenuti dalla bacheca: "Cos'è MOI" è il testo della pagina (the_content).
 * CSS: css/custom.css, sezione "PAGINE" (classi pagina-...) e le classi della Home
 * (home-sezione, home-giorni, card-giorno, card-tema, torna-su).
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

// I 10 temi ufficiali di MOI 2026: stessa lista, stesso ordine e stessi simboli della Home
// (page-templates/template-home.php). Il simbolo è img/tema-01.svg ... img/tema-10.svg.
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

// Tablet: dove va a capo il nome di ogni tema (dopo quante parole), come nella Home
$a_capo_tema = array(
	'mondi-possibili'         => 1,
	'identita-in-movimento'   => 2,
	'la-materia-cambia-forma' => 2,
	'oltre-limmagine'         => 1,
	'storie-da-inventare'     => 2,
	'corpi-suoni-spazi'       => 2,
	'nuove-nature'            => 1,
	'futuri-artificiali'      => 1,
	'progettare-limpossibile' => 1,
	'cambiare-prospettiva'    => 1,
);

// Il file del simbolo di un tema, a riposo o premuto: .../img/tema-04.svg, .../img/tema-04-premuto.svg
$simbolo_tema = function ( $slug, $stato = '' ) use ( $temi, $cartella_img ) {
	$numero = array_search( $slug, array_keys( $temi ), true ) + 1;
	return $cartella_img . '/tema-' . sprintf( '%02d', $numero ) . ( $stato ? '-' . $stato : '' ) . '.svg';
};

// I cinque giorni del workshop (30 nov – 4 dic 2026)
$giorni = array(
	__( 'Lunedì', 'moi' ),
	__( 'Martedì', 'moi' ),
	__( 'Mercoledì', 'moi' ),
	__( 'Giovedì', 'moi' ),
	__( 'Venerdì', 'moi' ),
);

// I team che raccontano i workshop: la chiave dà l'icona (img/team-copy.svg) e l'ancora
// nella sua sottopagina della Redazione (redazione/team-copy/). Se la pagina Redazione non c'è, la sezione non si vede.
$team = array(
	'copy'   => __( 'Team Copy', 'moi' ),
	'social' => __( 'Team Social', 'moi' ),
	'video'  => __( 'Team Video', 'moi' ),
	'motion' => __( 'Team Motion', 'moi' ),
	'web'    => __( 'Team Web', 'moi' ),
);
$pagina_redazione = moi_pagina( 'redazione' );
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus).
// <main>: il contenuto principale della pagina, per chi si muove tra le zone con il lettore di schermo
?>
<main class="wrapper template-progetto p-0" id="content" tabindex="-1">

	<?php
	/*
	 * INTESTAZIONE: come nella pagina Redazione (fondo bordeaux, occhiello, H1, frase di apertura,
	 * campo di moduli decorativo: striscia su telefono e tablet, campo a destra su desktop).
	 */
	?>
	<section class="pagina-intestazione position-relative overflow-hidden">
		<p class="pagina-intestazione-occhiello"><?php esc_html_e( 'MOI 2026 · Intensive workshop · 30 nov – 4 dic', 'moi' ); ?></p>
		<h1 class="pagina-intestazione-titolo"><?php esc_html_e( 'Il progetto', 'moi' ); ?></h1>
		<p class="pagina-intestazione-intro"><?php esc_html_e( 'Cos’è Matter of Identity, come sono fatti i cinque giorni di workshop, quali sono i dieci temi e chi li racconta.', 'moi' ); ?></p>

		<?php // I moduli: solo decorazione (alt vuoto). Telefono e tablet: striscia 390 × 72; desktop: campo 480 × 320 ?>
		<picture class="pagina-intestazione-sfondo">
			<source media="(min-width: 1200px)" srcset="<?php echo esc_url( $cartella_img . '/intestazione-campo.png' ); ?>" width="480" height="320">
			<img class="pagina-intestazione-campo"
				src="<?php echo esc_url( $cartella_img . '/intestazione-campo-mobile.png' ); ?>"
				alt="" width="390" height="72">
		</picture>
	</section>

	<?php // INDICE DELLA PAGINA: link alle sezioni con un id (ancore) ?>
	<nav class="pagina-indice" aria-label="<?php esc_attr_e( 'In questa pagina', 'moi' ); ?>">
		<ul class="pagina-indice-voci list-unstyled d-flex flex-wrap mb-0">
			<li><a href="#cose-moi"><?php esc_html_e( 'Cos’è MOI', 'moi' ); ?></a></li>
			<li><a href="#giorni"><?php esc_html_e( 'Cinque giorni', 'moi' ); ?></a></li>
			<li><a href="#temi"><?php esc_html_e( 'Dieci temi', 'moi' ); ?></a></li>
			<?php if ( $pagina_redazione ) : ?>
				<li><a href="#chi-racconta"><?php esc_html_e( 'Chi racconta', 'moi' ); ?></a></li>
			<?php endif; ?>
		</ul>
	</nav>

	<?php // COS'È MOI: il testo della pagina, scritto in bacheca, in una colonna comoda da leggere ?>
	<section class="home-sezione pagina-sezione" id="cose-moi" aria-labelledby="cose-moi-titolo">
		<h2 class="home-sezione-titolo mb-4" id="cose-moi-titolo"><?php esc_html_e( 'Cos’è MOI', 'moi' ); ?></h2>
		<div class="pagina-contenuto">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</section>

	<?php
	/*
	 * CINQUE GIORNI: le stesse card della Home (card-giorno), una per giorno.
	 * Qui non sono link (i racconti non sono divisi per giorno): solo il nome e il pattern.
	 * Sotto la fila, un solo link a tutti i racconti.
	 * Telefono e tablet: scorrono in orizzontale. Desktop: tutte e cinque affiancate.
	 */
	?>
	<section class="home-sezione pagina-sezione home-giorni" id="giorni" aria-labelledby="giorni-titolo">
		<h2 class="home-sezione-titolo" id="giorni-titolo"><?php esc_html_e( 'Cinque giorni', 'moi' ); ?></h2>
		<p class="pagina-intro"><?php esc_html_e( 'Da lunedì 30 novembre a venerdì 4 dicembre 2026, a NABA Milano.', 'moi' ); ?></p>

		<ul class="home-giorni-lista list-unstyled d-flex mb-0">
			<?php $date_giorni = array( __( '30 nov', 'moi' ), __( '1 dic', 'moi' ), __( '2 dic', 'moi' ), __( '3 dic', 'moi' ), __( '4 dic', 'moi' ) ); ?>
			<?php foreach ( $giorni as $numero => $giorno ) : ?>
				<li class="home-giorni-voce flex-shrink-0">
					<div class="card-giorno position-relative overflow-hidden">
						<?php // Il pattern del giorno: giorno-1.svg ... giorno-5.svg, solo decorazione ?>
						<img class="card-giorno-pattern position-absolute top-0 start-0"
							src="<?php echo esc_url( $cartella_img . '/giorno-' . ( $numero + 1 ) . '.svg' ); ?>"
							alt="" width="248" height="288" loading="lazy">
						<span class="card-giorno-nome d-block position-relative"><?php echo esc_html( $giorno ); ?></span>
						<?php // La data, come nella Home ?>
						<span class="card-giorno-data d-block position-relative"><?php echo esc_html( $date_giorni[ $numero ] ); ?></span>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>

		<p class="mt-4 mb-0">
			<a class="home-racconti-tutti" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>">
				<?php esc_html_e( 'Tutti i racconti', 'moi' ); ?> <span aria-hidden="true">→</span>
			</a>
		</p>
	</section>

	<?php
	/*
	 * DIECI TEMI: gli stessi riquadri della Home (card-tema), su fondo sabbia.
	 * Ogni riquadro porta alla pagina del tema con i suoi workshop.
	 */
	?>
	<section class="home-sezione home-sezione-sabbia home-temi pagina-sezione" id="temi" aria-labelledby="temi-titolo">
		<h2 class="home-sezione-titolo" id="temi-titolo"><?php esc_html_e( 'Dieci temi', 'moi' ); ?></h2>
		<p class="home-temi-intro"><?php esc_html_e( 'I workshop sono raccolti in dieci temi. Ogni tema ha il suo modulo dell’identità e porta ai suoi racconti.', 'moi' ); ?></p>

		<ul class="row row-cols-1 row-cols-md-5 g-3 list-unstyled mb-0">
			<?php foreach ( $temi as $slug => $tema ) : ?>
				<?php
				// La pagina del tema; se il tema non c'è ancora, l'archivio di tutti i workshop
				$link_tema = get_term_link( $slug, 'tema' );
				if ( is_wp_error( $link_tema ) ) {
					$link_tema = get_post_type_archive_link( 'workshop' );
				}
				// Il nome in due righe (si vedono separate solo sul tablet, vedi $a_capo_tema)
				$parole = explode( ' ', $tema );
				$prima  = implode( ' ', array_slice( $parole, 0, $a_capo_tema[ $slug ] ) );
				$resto  = implode( ' ', array_slice( $parole, $a_capo_tema[ $slug ] ) );
				?>
				<li class="col">
					<a class="card-tema d-flex h-100" href="<?php echo esc_url( $link_tema ); ?>">
						<?php // Il simbolo del tema (solo decorazione): a riposo e premuto (si scambiano in custom.css) ?>
						<img class="card-tema-simbolo simbolo-riposo flex-shrink-0"
							src="<?php echo esc_url( $simbolo_tema( $slug ) ); ?>"
							alt="" width="32" height="32" loading="lazy">
						<img class="card-tema-simbolo simbolo-premuto flex-shrink-0"
							src="<?php echo esc_url( $simbolo_tema( $slug, 'premuto' ) ); ?>"
							alt="" width="32" height="32">
						<span class="card-tema-nome">
							<span class="card-tema-riga"><?php echo esc_html( $prima ); ?></span>
							<?php if ( $resto ) : ?>
								<span class="card-tema-riga"><?php echo esc_html( $resto ); ?></span>
							<?php endif; ?>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<?php
	/*
	 * CHI RACCONTA: un link per ogni team, con la sua icona (decorativa) e il nome;
	 * porta alla sottopagina del team (redazione/team-…). Sotto, il link a tutta la redazione.
	 */
	?>
	<?php if ( $pagina_redazione ) : ?>
		<section class="home-sezione pagina-sezione" id="chi-racconta" aria-labelledby="chi-racconta-titolo">
			<h2 class="home-sezione-titolo mb-4" id="chi-racconta-titolo"><?php esc_html_e( 'Chi racconta', 'moi' ); ?></h2>

			<ul class="row row-cols-1 row-cols-md-3 row-cols-xl-5 g-3 list-unstyled mb-0">
				<?php foreach ( $team as $chiave => $nome ) : ?>
					<li class="col">
						<a class="pagina-team-link d-flex align-items-center h-100" href="<?php echo esc_url( trailingslashit( $pagina_redazione ) . 'team-' . $chiave . '/' ); ?>">
							<?php // L'icona del team: solo decorazione, il nome è scritto accanto ?>
							<img class="pagina-team-icona flex-shrink-0"
								src="<?php echo esc_url( $cartella_img . '/team-' . $chiave . '.svg' ); ?>"
								alt="" width="24" height="24" loading="lazy">
							<span><?php echo esc_html( $nome ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>

			<p class="mt-4 mb-0">
				<a class="home-racconti-tutti" href="<?php echo esc_url( $pagina_redazione ); ?>">
					<?php esc_html_e( 'Tutta la redazione', 'moi' ); ?> <span aria-hidden="true">→</span>
				</a>
			</p>
		</section>
	<?php endif; ?>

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
