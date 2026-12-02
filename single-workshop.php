<?php
/**
 * SINGOLO WORKSHOP (pagina articolo). Indirizzo: /workshop/nome-del-workshop/
 *
 * COSA FA: la pagina di un racconto, dal prototipo Figma "F4 · Articolo solo testo A1 (chiaro e scuro)".
 * Dall'alto:
 * 1. APERTURA (alta il 70% dello schermo sul telefono): il campo di moduli del tema,
 *    poi occhiello (simbolo, tema, codice), titolo H1, sottotitolo, firma (docenti · tipo · date · luogo)
 * 2. CORPO in colonna 680px: "Lettura N min", testo, fascia di moduli, foto 16:9 con didascalia,
 *    slider delle foto (pellicola), video, chi insegna
 * 3. SUGGERITI: tre racconti dello stesso tema
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 *
 * Il workshop non ha il testo dell'editor: tutto arriva dai campi SCF del gruppo
 * "Workshop", letti con get_field() e have_rows(). Molti workshop hanno solo il titolo:
 * ogni blocco compare solo se il suo campo è pieno.
 *
 * CSS: css/custom.css, sezione "COPPIA 5 · Singolo workshop" (classi articolo-...)
 * JS:  js/custom.js, sezione "COPPIA 5 · Singolo workshop" (slider e visore delle foto)
 */

get_header();

// Cartella del tema: da qui prendiamo i simboli e i campi di moduli dei temi in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

// I 10 temi ufficiali nell'ordine ufficiale (lo stesso di template-home.php):
// la posizione nell'elenco dà il numero del simbolo, img/tema-01.svg ... img/tema-10.svg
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
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" dell'header (tabindex -1 per ricevere il focus)
?>
<main class="wrapper articolo" id="content" tabindex="-1">

	<?php while ( have_posts() ) : ?>
		<?php
		the_post();

		// I campi del workshop: ognuno può essere vuoto
		$sottotitolo = get_field( 'sottotitolo_en' );
		$copertina   = get_field( 'copertina' );
		$descrizione = get_field( 'descrizione' );
		$luogo       = get_field( 'luogo' );
		$date        = get_field( 'date' );
		$galleria    = get_field( 'galleria' );
		$video       = get_field( 'video' );
		// Crediti senza formattazione (false, false): le righe diventano voci separate da " · "
		$crediti = get_field( 'crediti', false, false );
		// Il codice ufficiale del workshop (ITA-45, ENG-33...), scritto da setup/workshop-ufficiali.php
		$codice = get_field( '_moi_ufficiale' );

		// Tema (uno dei 10) e tipo del workshop
		$elenco_temi = get_the_terms( get_the_ID(), 'tema' );
		$tema        = ( $elenco_temi && ! is_wp_error( $elenco_temi ) ) ? $elenco_temi[0] : null;
		$numero_tema = $tema ? array_search( $tema->slug, $ordine_temi, true ) : false;
		$elenco_tipi = get_the_terms( get_the_ID(), 'tipo' );
		$tipo        = ( $elenco_tipi && ! is_wp_error( $elenco_tipi ) ) ? $elenco_tipi[0] : null;

		// Il campo di moduli dell'apertura: quello del tema (senza tema, quello di "Storie da inventare")
		$campo = sprintf( '%s/campo-tema-%02d.svg', $cartella_img, false !== $numero_tema ? $numero_tema + 1 : 5 );

		// I docenti in una riga: "Nome Cognome, Nome Cognome"; $ci_sono_bio dice se scrivere il riquadro in fondo
		$nomi_docenti = array();
		$ci_sono_bio  = false;
		while ( have_rows( 'docenti' ) ) {
			the_row();
			if ( get_sub_field( 'nome' ) ) {
				$nomi_docenti[] = get_sub_field( 'nome' );
			}
			if ( get_sub_field( 'bio' ) ) {
				$ci_sono_bio = true;
			}
		}

		// Crediti: una voce per riga ("Testo: team Copy", "Foto: team Social")
		$voci_crediti = $crediti ? array_filter( array_map( 'trim', preg_split( '/\R/', $crediti ) ) ) : array();

		// Tempo di lettura: parole della descrizione diviso 200 parole al minuto, almeno 1 minuto
		$parole = $descrizione ? count( preg_split( '/\s+/u', trim( wp_strip_all_tags( $descrizione ) ), -1, PREG_SPLIT_NO_EMPTY ) ) : 0;
		$minuti = max( 1, (int) round( $parole / 200 ) );
		?>

		<article class="articolo-pagina">

			<?php
			/*
			 * 1. APERTURA (Figma: "Sezione · Apertura · 70svh"). In alto il campo di moduli del tema
			 * (solo decorazione: alt vuoto), in basso titolo e metadati.
			 */
			?>
			<header class="articolo-apertura articolo-larga d-flex flex-column justify-content-between">

				<div class="articolo-campo" aria-hidden="true">
					<img class="articolo-campo-immagine d-block" src="<?php echo esc_url( $campo ); ?>" alt="" width="1296" height="288">
				</div>

				<div class="articolo-intestazione d-flex flex-column">

					<?php if ( $tema || $codice ) : ?>
						<p class="articolo-occhiello d-flex flex-wrap align-items-center">
							<?php if ( $tema ) : ?>
								<a class="articolo-occhiello-tema d-inline-flex align-items-center" href="<?php echo esc_url( get_term_link( $tema ) ); ?>">
									<?php if ( false !== $numero_tema ) : ?>
										<?php // Il simbolo del tema: solo decorazione, il nome è scritto accanto ?>
										<img class="articolo-occhiello-simbolo flex-shrink-0"
											src="<?php echo esc_url( $cartella_img . '/tema-' . sprintf( '%02d', $numero_tema + 1 ) . '.svg' ); ?>"
											alt="" width="20" height="20">
									<?php endif; ?>
									<?php echo esc_html( $tema->name ); ?>
								</a>
							<?php endif; ?>
							<?php if ( $codice ) : ?>
								<span class="articolo-occhiello-voce"><?php echo esc_html( $codice ); ?></span>
							<?php endif; ?>
						</p>
					<?php endif; ?>

					<h1 class="articolo-titolo"><?php the_title(); ?></h1>

					<?php if ( $sottotitolo ) : ?>
						<?php // Il sottotitolo è sempre in inglese: lang="en" per i lettori di schermo ?>
						<p class="articolo-sottotitolo" lang="en"><?php echo esc_html( $sottotitolo ); ?></p>
					<?php endif; ?>

					<?php if ( $nomi_docenti || $tipo || $date || $luogo ) : ?>
						<?php // La firma: le voci sono separate da " · " (lo aggiunge custom.css) ?>
						<p class="articolo-firma">
							<?php if ( $nomi_docenti ) : ?>
								<span class="articolo-firma-voce"><?php echo esc_html( implode( ', ', $nomi_docenti ) ); ?></span>
							<?php endif; ?>
							<?php if ( $tipo ) : ?>
								<span class="articolo-firma-voce"><?php echo esc_html( $tipo->name ); ?></span>
							<?php endif; ?>
							<?php if ( $date ) : ?>
								<span class="articolo-firma-voce"><?php echo esc_html( $date ); ?></span>
							<?php endif; ?>
							<?php if ( $luogo ) : ?>
								<span class="articolo-firma-voce"><?php echo esc_html( $luogo ); ?></span>
							<?php endif; ?>
						</p>
					<?php endif; ?>

				</div>
			</header>

			<?php // 2. CORPO (Figma: "Sezione · Corpo"). Se il workshop ha solo il titolo, niente ?>
			<?php if ( $descrizione || $copertina || $galleria || $video || $ci_sono_bio ) : ?>
			<div class="articolo-corpo">

				<?php
				// Il testo (editor di SCF): paragrafi, grassetti, elenchi e citazioni (<blockquote>).
				// Sopra, il tempo di lettura. Il titolo H2 "Il racconto" si sente ma non si vede:
				// così i titoli vanno in ordine H1 → H2 → H3. Dopo il testo, la fascia di moduli.
				?>
				<?php if ( $descrizione ) : ?>
					<p class="articolo-lettura articolo-colonna">
						<?php
						/* translators: %d: minuti di lettura */
						echo esc_html( sprintf( __( 'Lettura %d min', 'moi' ), $minuti ) );
						?>
					</p>
					<h2 class="visually-hidden"><?php esc_html_e( 'Il racconto', 'moi' ); ?></h2>
					<div class="articolo-testo articolo-colonna"><?php echo wp_kses_post( $descrizione ); ?></div>
					<div class="articolo-fascia articolo-colonna" aria-hidden="true"></div>
				<?php endif; ?>

				<?php
				// FOTO 16:9: la copertina, con didascalia e crediti ("Foto: team Social").
				// Senza copertina i crediti vanno in fondo al corpo.
				$didascalia = $copertina ? array_filter( array_merge( array( $copertina['caption'] ), $voci_crediti ) ) : array();
				?>
				<?php if ( $copertina ) : ?>
					<figure class="articolo-foto articolo-colonna">
						<?php echo wp_get_attachment_image( $copertina['ID'], 'large', false, array( 'class' => 'articolo-foto-immagine d-block w-100', 'sizes' => '(min-width: 768px) 680px, 100vw' ) ); ?>
						<?php if ( $didascalia ) : ?>
							<figcaption class="articolo-didascalia"><?php echo esc_html( implode( ' · ', $didascalia ) ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endif; ?>

				<?php
				/*
				 * SLIDER DELLE FOTO · PELLICOLA. Tutte le foto hanno la stessa altezza e ognuna la sua
				 * larghezza (le sue proporzioni): niente bande ai lati e niente ritagli, orizzontali e
				 * verticali stanno insieme come i fotogrammi di una pellicola. La foto attuale è al centro,
				 * le vicine si vedono ai lati (dicono che si può scorrere).
				 * L'altezza la calcola custom.css con le proporzioni scritte qui:
				 * --rapporto-max (la foto più larga del gruppo), --primo e --ultimo (per centrare anche
				 * la prima e l'ultima), --rapporto su ogni foto.
				 * Sotto: frecce, contatore "03 / 12" e una fila di moduli (uno per foto, quello attivo giallo).
				 * Non parte da solo. Senza JavaScript è una fila che scorre col dito o con la barra.
				 * Ogni foto è un link all'immagine grande: con JavaScript si apre nel visore a schermo intero.
				 * Accessibilità: regione "carosello" con nome, ogni foto è un gruppo "3 di 12",
				 * il contatore è letto a ogni cambio (aria-live), frecce della tastiera quando il focus è dentro.
				 */
				?>
				<?php if ( $galleria ) : ?>
					<?php
					$quante = count( $galleria );
					// Larghezza diviso altezza di ogni foto (1.5 = orizzontale 3:2, 0.67 = verticale 2:3)
					$rapporti = array();
					foreach ( $galleria as $immagine ) {
						$rapporti[] = ( $immagine['width'] && $immagine['height'] ) ? round( $immagine['width'] / $immagine['height'], 4 ) : 1.5;
					}
					$proporzioni = sprintf( '--rapporto-max: %s; --primo: %s; --ultimo: %s;', max( $rapporti ), $rapporti[0], end( $rapporti ) );
					?>
					<section class="articolo-slider articolo-larga" style="<?php echo esc_attr( $proporzioni ); ?>"
						aria-roledescription="<?php esc_attr_e( 'carosello', 'moi' ); ?>"
						aria-label="<?php echo esc_attr( sprintf( /* translators: %d: numero di foto */ _n( 'Foto del workshop, %d immagine', 'Foto del workshop, %d immagini', $quante, 'moi' ), $quante ) ); ?>">

						<ul class="articolo-slider-pista list-unstyled d-flex m-0">
							<?php foreach ( $galleria as $numero => $immagine ) : ?>
								<?php
								/* translators: 1: numero della foto, 2: numero di foto */
								$posizione = sprintf( __( '%1$d di %2$d', 'moi' ), $numero + 1, $quante );
								?>
								<li class="articolo-slider-voce flex-shrink-0" style="--rapporto: <?php echo esc_attr( $rapporti[ $numero ] ); ?>;"
									role="group" aria-roledescription="<?php esc_attr_e( 'foto', 'moi' ); ?>" aria-label="<?php echo esc_attr( $posizione ); ?>">
									<?php // href: il file originale (senza JS); data-grande: la misura "large" per il visore ?>
									<a class="articolo-slider-foto d-block w-100 h-100" href="<?php echo esc_url( $immagine['url'] ); ?>"
										data-grande="<?php echo esc_url( $immagine['sizes']['large'] ); ?>"
										data-didascalia="<?php echo esc_attr( $immagine['caption'] ); ?>"
										<?php echo $immagine['alt'] ? '' : 'aria-label="' . esc_attr( sprintf( /* translators: %s: "3 di 12" */ __( 'Foto %s, ingrandisci', 'moi' ), $posizione ) ) . '"'; ?>>
										<?php echo wp_get_attachment_image( $immagine['ID'], 'large', false, array( 'class' => 'articolo-slider-immagine d-block w-100 h-100', 'sizes' => '(min-width: 768px) 840px, 100vw', 'loading' => $numero ? 'lazy' : 'eager' ) ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>

						<?php if ( $quante > 1 ) : ?>
							<?php // I comandi: li rende attivi js/custom.js (senza JS restano nascosti: la fila scorre lo stesso) ?>
							<div class="articolo-slider-comandi articolo-colonna d-flex flex-wrap align-items-center" hidden>
								<button class="articolo-slider-passo" type="button" data-passo="-1">
									<span aria-hidden="true">←</span><span class="visually-hidden"><?php esc_html_e( 'Foto precedente', 'moi' ); ?></span>
								</button>
								<p class="articolo-slider-conta m-0" aria-live="polite" aria-atomic="true">
									<span class="articolo-slider-adesso">01</span> / <?php echo esc_html( sprintf( '%02d', $quante ) ); ?>
								</p>
								<button class="articolo-slider-passo" type="button" data-passo="1">
									<span aria-hidden="true">→</span><span class="visually-hidden"><?php esc_html_e( 'Foto successiva', 'moi' ); ?></span>
								</button>
								<ul class="articolo-slider-moduli list-unstyled d-flex flex-wrap align-items-center m-0">
									<?php for ( $i = 1; $i <= $quante; $i++ ) : ?>
										<li>
											<button class="articolo-slider-modulo" type="button" data-foto="<?php echo (int) ( $i - 1 ); ?>"<?php echo 1 === $i ? ' aria-current="true"' : ''; ?>>
												<span class="visually-hidden"><?php echo esc_html( sprintf( /* translators: %d: numero della foto */ __( 'Vai alla foto %d', 'moi' ), $i ) ); ?></span>
											</button>
										</li>
									<?php endfor; ?>
								</ul>
							</div>
						<?php endif; ?>

						<p class="articolo-didascalia articolo-colonna">
							<?php esc_html_e( 'Scorri le foto · seleziona una foto per ingrandirla', 'moi' ); ?>
						</p>
					</section>
				<?php endif; ?>

				<?php
				// VIDEO: file MP4 dalla libreria media (mai YouTube o Vimeo), con i comandi,
				// non parte da solo. La copertina fa da immagine d'attesa.
				?>
				<?php if ( $video ) : ?>
					<figure class="articolo-video articolo-colonna">
						<video class="articolo-video-file d-block w-100" controls playsinline preload="metadata"
							<?php echo $copertina ? 'poster="' . esc_url( $copertina['sizes']['large'] ) . '"' : ''; ?>
							aria-label="<?php echo esc_attr( sprintf( /* translators: %s: titolo del workshop */ __( 'Video del workshop %s', 'moi' ), get_the_title() ) ); ?>">
							<?php // Il campo "video" può restituire l'indirizzo oppure un array con ['url'], secondo l'impostazione del campo: vanno bene tutti e due ?>
							<source src="<?php echo esc_url( is_array( $video ) ? $video['url'] : $video ); ?>" type="video/mp4">
						</video>
					</figure>
				<?php endif; ?>

				<?php // CHI INSEGNA: nome e bio di ogni docente, solo se almeno una bio è scritta ?>
				<?php if ( $ci_sono_bio ) : ?>
					<section class="articolo-docenti articolo-colonna" aria-labelledby="articolo-docenti-titolo">
						<h2 class="articolo-docenti-titolo" id="articolo-docenti-titolo"><?php esc_html_e( 'Chi insegna', 'moi' ); ?></h2>
						<?php while ( have_rows( 'docenti' ) ) : ?>
							<?php the_row(); ?>
							<div class="articolo-docente">
								<p class="articolo-docente-nome"><?php the_sub_field( 'nome' ); ?></p>
								<?php if ( get_sub_field( 'bio' ) ) : ?>
									<p class="articolo-docente-bio"><?php the_sub_field( 'bio' ); ?></p>
								<?php endif; ?>
							</div>
						<?php endwhile; ?>
					</section>
				<?php endif; ?>

				<?php // I crediti, se non sono già nella didascalia della foto ?>
				<?php if ( $voci_crediti && ! $copertina ) : ?>
					<p class="articolo-didascalia articolo-colonna"><?php echo esc_html( implode( ' · ', $voci_crediti ) ); ?></p>
				<?php endif; ?>

			</div>
			<?php endif; ?>

		</article>

		<?php
		/*
		 * VISORE DELLE FOTO: finestra a schermo intero (<dialog>) che js/custom.js riempie
		 * con la foto scelta (l'<img> la crea JS). Esc chiude, le frecce scorrono, il focus torna alla foto di partenza.
		 */
		?>
		<?php if ( $galleria ) : ?>
			<dialog class="articolo-visore" aria-label="<?php esc_attr_e( 'Foto della galleria', 'moi' ); ?>">
				<figure class="articolo-visore-figura">
					<figcaption class="articolo-visore-didascalia" aria-live="polite"></figcaption>
				</figure>
				<div class="articolo-visore-comandi d-flex">
					<button class="articolo-visore-bottone" type="button" data-passo="-1"><span aria-hidden="true">←</span> <?php esc_html_e( 'Precedente', 'moi' ); ?></button>
					<button class="articolo-visore-bottone" type="button" data-passo="1"><?php esc_html_e( 'Successiva', 'moi' ); ?> <span aria-hidden="true">→</span></button>
					<button class="articolo-visore-bottone articolo-visore-chiudi ms-auto" type="button"><?php esc_html_e( 'Chiudi', 'moi' ); ?></button>
				</div>
			</dialog>
		<?php endif; ?>

		<?php
		/*
		 * 3. SUGGERITI (Figma: "Sezione · Suggeriti"): tre workshop dello stesso tema
		 * (se il tema non c'è o è da solo, tre a caso).
		 * Stessa domanda di snippets/loop-workshop.php, con 3 workshop e senza quello aperto.
		 * Le card sono snippets/card-workshop.php (titolo, solo i docenti, simbolo del tema).
		 * Telefono: due card una sotto l'altra. Tablet: due affiancate. Desktop: tre affiancate.
		 */
		$domanda_vicini = array(
			'post_type'      => 'workshop',
			'posts_per_page' => 3,
			'orderby'        => 'rand',
			'post__not_in'   => array( get_the_ID() ),
			'no_found_rows'  => true, // niente paginazione: WordPress non conta tutti i workshop
		);
		if ( $tema ) {
			$domanda_vicini['tax_query'] = array(
				array(
					'taxonomy' => 'tema',
					'field'    => 'term_id',
					'terms'    => $tema->term_id,
				),
			);
		}
		$vicini = new WP_Query( $domanda_vicini );
		if ( ! $vicini->have_posts() && $tema ) {
			unset( $domanda_vicini['tax_query'] );
			$vicini = new WP_Query( $domanda_vicini );
		}
		?>
		<?php if ( $vicini->have_posts() ) : ?>
			<section class="articolo-suggeriti" aria-labelledby="articolo-suggeriti-titolo">
				<h2 class="articolo-suggeriti-titolo" id="articolo-suggeriti-titolo"><?php esc_html_e( 'Suggeriti', 'moi' ); ?></h2>
				<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 g-md-4">
					<?php while ( $vicini->have_posts() ) : ?>
						<?php $vicini->the_post(); ?>
						<?php // La terza card si vede solo sul desktop (tre colonne) ?>
						<div class="col<?php echo 2 === $vicini->current_post ? ' d-none d-xl-block' : ''; ?>">
							<?php get_template_part( 'snippets/card-workshop' ); ?>
						</div>
					<?php endwhile; ?>
					<?php // Fine del giro: si torna al workshop della pagina ?>
					<?php wp_reset_postdata(); ?>
				</div>
			</section>
		<?php endif; ?>

	<?php endwhile; ?>

</main>

<?php
get_footer();
