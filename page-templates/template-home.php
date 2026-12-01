<?php
/**
 * Template Name: MOI Home
 * Template Post Type: page
 *
 * COSA FA: la homepage del sito, ricreata dal prototipo Figma
 * (pagina "03a · Prototipo desktop", frame "Pagina · Home · desktop").
 * Per ora contiene solo la copertina: titolo MOI 2026 a sinistra,
 * "Intensive workshop" e le date a destra, sopra il campo di moduli colorati.
 * CSS: css/custom.css, sezione "HOME"
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';
?>

<div class="wrapper template-home p-0">

	<?php
	/*
	 * COPERTINA, mobile first.
	 * Telefono: titolo, "Intensive workshop" e date uno sotto l'altro, fascia di moduli in fondo.
	 * Desktop (da 768px): moduli su tutto lo sfondo, date in basso a destra.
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
				<p class="home-copertina-giorni"><?php esc_html_e( '30 nov – 4 dic', 'moi' ); ?></p>
			</div>

		</div>

		<?php
		// I moduli: solo decorazione (alt vuoto, i lettori di schermo li saltano).
		// <picture>: il telefono scarica solo l'SVG leggero della fascia (22 KB),
		// il desktop scarica l'immagine grande del campo intero.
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
	 * Telefono: le card scorrono in orizzontale con il dito.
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
	<section class="home-giorni">
		<h2 class="visually-hidden"><?php esc_html_e( 'Giorno per giorno', 'moi' ); ?></h2>

		<ul class="home-giorni-lista list-unstyled d-flex">
			<?php foreach ( $giorni as $numero => $giorno ) : ?>
				<li class="home-giorni-voce flex-shrink-0">
					<a class="card-giorno d-block position-relative overflow-hidden text-decoration-none" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>">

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
	 * Telefono: una colonna e solo i primi 3. Da 768px: due colonne. Da 1200px: tre colonne.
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
		<section class="home-racconti">

			<?php // Titolo della sezione e link a tutti i workshop ?>
			<div class="home-racconti-testa d-flex flex-column flex-md-row justify-content-md-between align-items-md-center">
				<h2 class="home-racconti-titolo"><?php esc_html_e( 'Ultimi racconti', 'moi' ); ?></h2>
				<a class="home-racconti-tutti" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>">
					<?php esc_html_e( 'Tutti i racconti', 'moi' ); ?> <span aria-hidden="true">→</span>
				</a>
			</div>

			<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
				<?php while ( $racconti->have_posts() ) : ?>
					<?php
					$racconti->the_post();
					// Posizione della card: 0, 1, 2... (serve per nascondere le ultime 3 sul telefono)
					$posizione  = $racconti->current_post;
					$copertina  = get_field( 'copertina' );
					$elenco_tipi = get_the_terms( get_the_ID(), 'tipo' );
					// PROVVISORIO: il simbolo del tema cambia con la posizione della card.
					// Quando i workshop avranno un tema, qui si userà il tema vero.
					$numero_tema = sprintf( '%02d', ( $posizione % 10 ) + 1 );
					?>
					<div class="col<?php echo $posizione >= 3 ? ' d-none d-md-block' : ''; ?>">
						<a class="card-racconto d-flex flex-column h-100 text-decoration-none" href="<?php the_permalink(); ?>">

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
										<?php // Tipo · docenti · date, separati dal punto in mezzo ?>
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
								<img class="card-racconto-simbolo flex-shrink-0"
									src="<?php echo esc_url( $cartella_img . '/tema-' . $numero_tema . '.svg' ); ?>"
									alt="" width="96" height="96" loading="lazy">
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
	 * ESPLORA PER TEMA: i dieci temi del workshop, ognuno con il suo simbolo (img/tema-01.svg ...).
	 * Telefono: due colonne, simbolo sopra il nome. Da 768px: tre colonne.
	 * Da 1200px: cinque colonne, simbolo accanto al nome.
	 * Ogni tema porta all'archivio dei workshop (per ora non c'è un elenco per tema).
	 */
	$temi = array(
		__( 'Mondi possibili', 'moi' ),
		__( 'Identità in movimento', 'moi' ),
		__( 'La materia cambia forma', 'moi' ),
		__( 'Oltre l’immagine', 'moi' ),
		__( 'Storie da inventare', 'moi' ),
		__( 'Corpi, suoni, spazi', 'moi' ),
		__( 'Nuove nature', 'moi' ),
		__( 'Futuri artificiali', 'moi' ),
		__( 'Progettare l’impossibile', 'moi' ),
		__( 'Cambiare prospettiva', 'moi' ),
	);
	?>
	<section class="home-temi">
		<h2 class="home-temi-titolo"><?php esc_html_e( 'Esplora per tema', 'moi' ); ?></h2>
		<p class="home-temi-intro"><?php esc_html_e( 'Dieci temi del workshop. Ogni tema ha il suo modulo dell’identità.', 'moi' ); ?></p>

		<ul class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 list-unstyled mb-0">
			<?php foreach ( $temi as $numero => $tema ) : ?>
				<li class="col">
					<a class="card-tema d-flex flex-column flex-xl-row h-100 text-decoration-none" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>">
						<?php // Il simbolo del tema: solo decorazione ?>
						<img class="card-tema-simbolo flex-shrink-0"
							src="<?php echo esc_url( $cartella_img . '/tema-' . sprintf( '%02d', $numero + 1 ) . '.svg' ); ?>"
							alt="" width="32" height="32" loading="lazy">
						<span class="card-tema-nome"><?php echo esc_html( $tema ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

</div>

<?php
get_footer();
