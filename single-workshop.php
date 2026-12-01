<?php
/**
 * SINGOLO WORKSHOP. Indirizzo: /workshop/nome-del-workshop/
 * CSS: css/custom.css, sezione "COPPIA 5 · Singolo workshop"
 * Design: Figma "MOI 2026", frame "Pagina · Articolo · desktop · solo testo".
 *
 * Il workshop non ha il testo dell'editor: tutto arriva dai campi
 * del gruppo "Workshop", letti con get_field() e the_field().
 *
 * La pagina ha tre parti:
 * 1. APERTURA: fascia di moduli, occhiello, titolo, sottotitolo, metadati
 * 2. CORPO: la colonna di lettura (campo "descrizione") e, a destra, i Suggeriti
 * 3. SCHEDA: copertina, galleria, video, docenti, luogo e date, redazione
 */

get_header();
$cartella_img = get_stylesheet_directory_uri() . '/img/';
?>

<div class="workshop">

	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php
		$copertina   = get_field( 'copertina' );
		$video       = get_field( 'video' );
		$descrizione = get_field( 'descrizione' );
		$tipi        = get_the_terms( get_the_ID(), 'tipo' );

		/*
		 * TEMPO DI LETTURA: contiamo le parole e le battute (i caratteri)
		 * del testo senza i tag HTML. Si leggono circa 200 parole al minuto.
		 */
		$testo_pulito = trim( wp_strip_all_tags( (string) $descrizione ) );
		$parole       = count( preg_split( '/\s+/u', $testo_pulito, -1, PREG_SPLIT_NO_EMPTY ) );
		$minuti       = max( 1, (int) round( $parole / 200 ) );
		$battute      = mb_strlen( $testo_pulito );
		?>

		<?php // 1. APERTURA ?>
		<div class="workshop-apertura">
			<div class="container">

				<?php // La fascia di moduli del tema: solo decorazione, i lettori di schermo la saltano ?>
				<div class="apertura-moduli" aria-hidden="true">
					<img src="<?php echo esc_url( $cartella_img . 'pattern-apertura.svg' ); ?>" alt="" width="1296" height="288">
				</div>

				<div class="apertura-testi">
					<?php // Occhiello: il modulo del tema e i "tipi" del workshop ?>
					<div class="apertura-occhiello">
						<img src="<?php echo esc_url( $cartella_img . 'moduli/modulo-05-tre-rombi.svg' ); ?>" alt="" width="24" height="24" aria-hidden="true">
						<span>
							<?php if ( $tipi && ! is_wp_error( $tipi ) ) : ?>
								<?php echo esc_html( implode( ' · ', wp_list_pluck( $tipi, 'name' ) ) ); ?>
							<?php else : ?>
								<?php esc_html_e( 'Workshop', 'moi' ); ?>
							<?php endif; ?>
						</span>
					</div>

					<h1 class="apertura-titolo"><?php the_title(); ?></h1>

					<?php if ( get_field( 'sottotitolo_en' ) ) : ?>
						<p class="apertura-sottotitolo"><?php the_field( 'sottotitolo_en' ); ?></p>
					<?php endif; ?>

					<?php // Metadati: chi tiene il workshop e quando ?>
					<div class="apertura-metadati">
						<?php while ( have_rows( 'docenti' ) ) : ?>
							<?php the_row(); ?>
							<span><?php the_sub_field( 'nome' ); ?></span>
						<?php endwhile; ?>
						<?php if ( get_field( 'date' ) ) : ?>
							<span><?php the_field( 'date' ); ?></span>
						<?php endif; ?>
					</div>
				</div>

			</div>
		</div>

		<?php // 2. CORPO ?>
		<div class="workshop-corpo container">
			<div class="row">

				<?php // Colonna di lettura: colonne 2-7 della griglia ?>
				<div class="col-lg-6 offset-lg-1">

					<?php if ( $testo_pulito ) : ?>
						<span class="workshop-lettura d-block">
							<?php
							/* translators: 1: minuti di lettura, 2: numero di battute */
							printf( esc_html__( 'Lettura %1$d min · %2$d battute', 'moi' ), (int) $minuti, (int) $battute );
							?>
						</span>
					<?php endif; ?>

					<?php
					/*
					 * IL TESTO: il campo "descrizione" (editor WYSIWYG).
					 * Dall'editor la redazione può usare:
					 * - Citazione (blockquote)   diventa la citazione grande
					 * - Linea orizzontale (hr)   diventa la "Pausa", una fascia di moduli
					 * - Immagine con didascalia  diventa la foto larga quanto il testo
					 */
					?>
					<div class="workshop-testo"><?php the_field( 'descrizione' ); ?></div>

					<?php // 3. SCHEDA: le altre informazioni del workshop ?>
					<div class="workshop-scheda">

						<?php if ( $copertina ) : ?>
							<figure class="workshop-foto">
								<img src="<?php echo esc_url( $copertina['sizes']['large'] ); ?>" alt="<?php echo esc_attr( $copertina['alt'] ); ?>">
								<?php if ( $copertina['caption'] ) : ?>
									<figcaption><?php echo esc_html( $copertina['caption'] ); ?></figcaption>
								<?php endif; ?>
							</figure>
						<?php endif; ?>

						<?php // Galleria: fino a 12 immagini ?>
						<?php get_template_part( 'snippets/galleria-workshop' ); ?>

						<?php if ( $video ) : ?>
							<div class="workshop-video">
								<video src="<?php echo esc_url( $video ); ?>" controls playsinline preload="metadata"></video>
							</div>
						<?php endif; ?>

						<?php if ( have_rows( 'docenti' ) ) : ?>
							<span class="workshop-etichetta d-block"><?php esc_html_e( 'Docenti', 'moi' ); ?></span>
							<?php
							/*
							 * IL RIPETITORE "docenti": un piccolo Loop dentro il Loop.
							 * have_rows( 'docenti' )  "c'è ancora un docente?"
							 * the_row()               "prepara il prossimo": da qui the_sub_field() parla di lui
							 * the_sub_field( 'nome' ) stampa un campo della riga
							 */
							?>
							<?php while ( have_rows( 'docenti' ) ) : ?>
								<?php the_row(); ?>
								<div class="workshop-docente">
									<span class="workshop-docente-nome d-block"><?php the_sub_field( 'nome' ); ?></span>
									<span class="workshop-docente-bio d-block"><?php the_sub_field( 'bio' ); ?></span>
								</div>
							<?php endwhile; ?>
						<?php endif; ?>

						<?php if ( get_field( 'luogo' ) || get_field( 'date' ) ) : ?>
							<span class="workshop-etichetta d-block"><?php esc_html_e( 'Dove e quando', 'moi' ); ?></span>
							<span class="workshop-luogo d-block"><?php the_field( 'luogo' ); ?></span>
							<span class="workshop-date d-block"><?php the_field( 'date' ); ?></span>
						<?php endif; ?>

						<?php // Tipo del workshop come etichette cliccabili ?>
						<?php get_template_part( 'snippets/tag-workshop' ); ?>

						<?php if ( get_field( 'crediti' ) ) : ?>
							<span class="workshop-etichetta d-block"><?php esc_html_e( 'Redazione', 'moi' ); ?></span>
							<span class="workshop-crediti d-block"><?php the_field( 'crediti' ); ?></span>
						<?php endif; ?>

						<a class="workshop-indietro" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>"><?php esc_html_e( 'Tutti i workshop', 'moi' ); ?></a>
					</div>
				</div>

				<?php // Suggeriti: colonne 9-12, restano fermi mentre si scorre ?>
				<div class="col-lg-4 offset-lg-1">
					<?php get_template_part( 'snippets/suggeriti-workshop' ); ?>
				</div>

			</div>
		</div>

	<?php endwhile; ?>

</div>

<?php
get_footer();
