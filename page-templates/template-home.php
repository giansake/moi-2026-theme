<?php
/**
 * Template Name: MOI Home
 * Template Post Type: page
 *
 * COSA FA: la homepage del sito, ricreata dal prototipo Figma
 * (pagine "03b · Prototipo mobile", "03c · Prototipo tablet", "03a · Prototipo desktop").
 * Quattro blocchi: copertina, giorno per giorno, ultimi racconti, esplora per tema.
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * CSS: css/custom.css, sezione "HOME" (classi home-... e card-...)
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

// I 10 temi ufficiali di MOI 2026, nell'ordine ufficiale (setup/workshop-ufficiali.json).
// La chiave è lo slug del termine "tema"; il nome si traduce con il file .po.
// Il simbolo di ogni tema è img/tema-01.svg ... img/tema-10.svg, nello stesso ordine.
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

// Il file del simbolo di un tema: 'oltre-limmagine' => .../img/tema-04.svg
$simbolo_tema = function ( $slug ) use ( $temi, $cartella_img ) {
	$numero = array_search( $slug, array_keys( $temi ), true ) + 1;
	return $cartella_img . '/tema-' . sprintf( '%02d', $numero ) . '.svg';
};
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus)
?>
<div class="wrapper template-home p-0" id="content" tabindex="-1">

	<?php
	/*
	 * COPERTINA, mobile first.
	 * Telefono: titolo, "Intensive workshop" e date uno sotto l'altro, fascia di moduli in fondo.
	 * Tablet e desktop (da 768px): moduli su tutto lo sfondo, date in basso a destra.
	 */
	?>
	<section class="home-copertina position-relative overflow-hidden d-flex flex-column">

		<?php // I testi: titolo e date ?>
		<div class="home-copertina-contenuto">

			<h1 class="home-copertina-titolo">
				<img class="img-fluid d-block"
					src="<?php echo esc_url( $cartella_img . '/titolo-moi-2026.svg' ); ?>"
					alt="<?php esc_attr_e( 'Matter of Identity 2026', 'moi' ); ?>"
					width="440" height="220">
			</h1>

			<div class="home-copertina-date">
				<p class="home-copertina-workshop"><?php esc_html_e( 'Intensive workshop', 'moi' ); ?></p>
				<p class="home-copertina-periodo"><?php esc_html_e( '30 nov – 4 dic', 'moi' ); ?></p>
			</div>

		</div>

		<?php
		// I moduli: solo decorazione (alt vuoto, i lettori di schermo li saltano).
		// <picture>: il telefono scarica solo l'SVG leggero della fascia (22 KB),
		// tablet e desktop scaricano l'immagine grande del campo intero.
		?>
		<picture class="home-copertina-sfondo">
			<source media="(min-width: 768px)" srcset="<?php echo esc_url( $cartella_img . '/copertina-campo.png' ); ?>" width="1440" height="480">
			<img class="home-copertina-campo"
				src="<?php echo esc_url( $cartella_img . '/copertina-campo-mobile.svg' ); ?>"
				alt="" width="390" height="90">
		</picture>

	</section>

	<?php
	/*
	 * GIORNO PER GIORNO: cinque card, una per giorno del workshop.
	 * Telefono e tablet: le card scorrono in orizzontale con il dito.
	 * Desktop (da 1200px): le cinque card stanno affiancate.
	 * Ogni card porta all'archivio dei workshop (per ora non c'è un elenco per giorno).
	 */
	$giorni = array(
		__( 'Lunedì', 'moi' ),
		__( 'Martedì', 'moi' ),
		__( 'Mercoledì', 'moi' ),
		__( 'Giovedì', 'moi' ),
		__( 'Venerdì', 'moi' ),
	);
	?>
	<section class="home-sezione home-giorni">
		<h2 class="visually-hidden"><?php esc_html_e( 'Giorno per giorno', 'moi' ); ?></h2>

		<ul class="home-giorni-lista list-unstyled d-flex">
			<?php foreach ( $giorni as $numero => $giorno ) : ?>
				<li class="home-giorni-voce flex-shrink-0">
					<a class="card-giorno d-block position-relative overflow-hidden" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>">

						<?php // Il pattern del giorno: giorno-1.svg ... giorno-5.svg, solo decorazione ?>
						<img class="card-giorno-pattern position-absolute top-0 start-0"
							src="<?php echo esc_url( $cartella_img . '/giorno-' . ( $numero + 1 ) . '.svg' ); ?>"
							alt="" width="248" height="288" loading="lazy">

						<span class="card-giorno-nome d-block position-relative"><?php echo esc_html( $giorno ); ?></span>
						<span class="card-giorno-link d-block position-relative">
							<?php esc_html_e( 'Racconti del giorno', 'moi' ); ?> <span aria-hidden="true">→</span>
						</span>

					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<?php
	/*
	 * ULTIMI RACCONTI: sei workshop presi a caso a ogni visita.
	 * Stessa domanda di snippets/loop-workshop.php, ma 6 workshop in ordine casuale.
	 * Telefono: una colonna, i primi 3. Tablet (da 768px): due colonne, i primi 4.
	 * Desktop (da 1200px): tre colonne, tutti e 6.
	 */
	$racconti = new WP_Query(
		array(
			'post_type'      => 'workshop',
			'posts_per_page' => 6,
			'orderby'        => 'rand',
		)
	);
	?>
	<?php if ( $racconti->have_posts() ) : ?>
		<section class="home-sezione home-racconti">

			<?php // Titolo della sezione e link a tutti i workshop ?>
			<div class="home-racconti-testa d-flex flex-column flex-md-row justify-content-md-between align-items-md-center">
				<h2 class="home-sezione-titolo"><?php esc_html_e( 'Ultimi racconti', 'moi' ); ?></h2>
				<a class="home-racconti-tutti" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>">
					<?php esc_html_e( 'Tutti i racconti', 'moi' ); ?> <span aria-hidden="true">→</span>
				</a>
			</div>

			<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
				<?php while ( $racconti->have_posts() ) : ?>
					<?php
					$racconti->the_post();
					$copertina   = get_field( 'copertina' );
					$elenco_tipi = get_the_terms( get_the_ID(), 'tipo' );

					// Il tema del workshop (uno dei 10): serve per il simbolo e per le informazioni
					$elenco_temi = get_the_terms( get_the_ID(), 'tema' );
					$slug_tema   = ( $elenco_temi && ! is_wp_error( $elenco_temi ) ) ? $elenco_temi[0]->slug : '';
					$ha_tema     = isset( $temi[ $slug_tema ] );

					// Posizione della card: 0, 1, 2...
					// La 4ª si vede da tablet in su, la 5ª e la 6ª solo su desktop.
					$posizione  = $racconti->current_post;
					$visibilita = '';
					if ( 3 === $posizione ) {
						$visibilita = ' d-none d-md-block';
					} elseif ( $posizione >= 4 ) {
						$visibilita = ' d-none d-xl-block';
					}
					?>
					<div class="col<?php echo esc_attr( $visibilita ); ?>">
						<a class="card-racconto d-flex flex-column h-100" href="<?php the_permalink(); ?>">

							<?php // Immagine di copertina: WordPress sceglie la misura giusta per lo schermo (srcset) ?>
							<div class="card-racconto-immagine">
								<?php if ( $copertina ) : ?>
									<?php echo wp_get_attachment_image( $copertina['ID'], 'card', false, array( 'class' => 'w-100 h-100', 'sizes' => '(min-width: 1200px) 421px, (min-width: 768px) 50vw, 100vw', 'alt' => '' ) ); ?>
								<?php endif; ?>
							</div>

							<?php // Barra in basso: titolo e informazioni a sinistra, simbolo del tema a destra ?>
							<div class="card-racconto-barra d-flex align-items-center">
								<div class="card-racconto-testi flex-grow-1">
									<h3 class="card-racconto-titolo"><?php the_title(); ?></h3>
									<p class="card-racconto-meta">
										<?php // Tema · tipo · docenti · date, separati dal punto in mezzo (solo quelli compilati) ?>
										<?php if ( $ha_tema ) : ?>
											<span class="card-racconto-dato"><?php echo esc_html( $temi[ $slug_tema ] ); ?></span>
										<?php endif; ?>
										<?php if ( $elenco_tipi && ! is_wp_error( $elenco_tipi ) ) : ?>
											<span class="card-racconto-dato"><?php echo esc_html( $elenco_tipi[0]->name ); ?></span>
										<?php endif; ?>
										<?php if ( have_rows( 'docenti' ) ) : ?>
											<?php // I nomi stanno attaccati: così prima della virgola non resta uno spazio ?>
											<span class="card-racconto-dato"><?php while ( have_rows( 'docenti' ) ) : the_row(); ?><span class="card-docente-nome"><?php the_sub_field( 'nome' ); ?></span><?php endwhile; ?></span>
										<?php endif; ?>
										<?php if ( get_field( 'date' ) ) : ?>
											<span class="card-racconto-dato"><?php the_field( 'date' ); ?></span>
										<?php endif; ?>
									</p>
								</div>
								<?php if ( $ha_tema ) : ?>
									<?php // Il simbolo del tema: solo decorazione ?>
									<img class="card-racconto-simbolo flex-shrink-0"
										src="<?php echo esc_url( $simbolo_tema( $slug_tema ) ); ?>"
										alt="" width="96" height="96" loading="lazy">
								<?php endif; ?>
							</div>

						</a>
					</div>
				<?php endwhile; ?>
				<?php // Fine del giro: si torna al contenuto della pagina ?>
				<?php wp_reset_postdata(); ?>
			</div>

		</section>
	<?php endif; ?>

	<?php
	/*
	 * ESPLORA PER TEMA: i dieci temi ufficiali ($temi, in cima al file), ognuno con il suo simbolo.
	 * Telefono: due colonne, simbolo sopra il nome. Tablet (da 768px): cinque colonne.
	 * Desktop (da 1200px): cinque colonne, simbolo accanto al nome.
	 * Ogni riquadro porta alla pagina del tema (/tema/mondi-possibili/) con i suoi workshop.
	 */
	?>
	<section class="home-sezione home-temi">
		<h2 class="home-sezione-titolo"><?php esc_html_e( 'Esplora per tema', 'moi' ); ?></h2>
		<p class="home-temi-intro"><?php esc_html_e( 'Dieci temi del workshop. Ogni tema ha il suo modulo dell’identità.', 'moi' ); ?></p>

		<ul class="row row-cols-2 row-cols-md-5 g-3 list-unstyled mb-0">
			<?php foreach ( $temi as $slug => $tema ) : ?>
				<?php
				// La pagina del tema; se il tema non c'è ancora (script non lanciato), l'archivio di tutti i workshop
				$link_tema = get_term_link( $slug, 'tema' );
				if ( is_wp_error( $link_tema ) ) {
					$link_tema = get_post_type_archive_link( 'workshop' );
				}
				?>
				<li class="col">
					<a class="card-tema d-flex flex-column flex-xl-row h-100" href="<?php echo esc_url( $link_tema ); ?>">
						<?php // Il simbolo del tema: solo decorazione ?>
						<img class="card-tema-simbolo flex-shrink-0"
							src="<?php echo esc_url( $simbolo_tema( $slug ) ); ?>"
							alt="" width="32" height="32" loading="lazy">
						<span class="card-tema-nome"><?php echo esc_html( $tema ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<?php
	/*
	 * TORNA SU: cerchio fisso in basso a destra. Compare dopo uno schermo di scorrimento
	 * (lo fa js/custom.js, sezione HOME). È un link a #page: funziona anche senza JavaScript.
	 */
	?>
	<a class="torna-su" href="#page" aria-label="<?php esc_attr_e( 'Torna all’inizio della pagina', 'moi' ); ?>">
		<svg width="48" height="48" viewBox="0 0 48 48" aria-hidden="true" focusable="false">
			<path d="M24 30V18M18 23.5L24 17.5L30 23.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square"/>
		</svg>
	</a>

</div>

<?php
get_footer();
