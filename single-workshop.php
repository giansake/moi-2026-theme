<?php
/**
 * SINGOLO WORKSHOP (pagina articolo). Indirizzo: /workshop/nome-del-workshop/
 *
 * COSA FA: la pagina di un racconto, ricreata dal prototipo Figma (sezione F4 · Articolo).
 * Dall'alto: occhiello (tema · tipo · codice) → titolo H1 → sottotitolo → firma
 * (docenti, luogo, date, crediti, tempo di lettura) → foto di apertura →
 * "Come vuoi leggerlo?" (schede) → corpo in colonna 680px → racconti vicini (stesso tema).
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 *
 * Il workshop non ha il testo dell'editor: tutto arriva dai campi SCF del gruppo
 * "Workshop", letti con get_field() e have_rows(). Molti workshop hanno solo il titolo:
 * ogni blocco compare solo se il suo campo è pieno.
 *
 * CSS: css/custom.css, sezione "COPPIA 5 · Singolo workshop" (classi articolo-...)
 * JS:  js/custom.js, sezione "COPPIA 5 · Singolo workshop" (schede e visore della galleria)
 */

get_header();

// Cartella del tema: da qui prendiamo i simboli dei temi in img/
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
		$parole  = $descrizione ? count( preg_split( '/\s+/u', trim( wp_strip_all_tags( $descrizione ) ), -1, PREG_SPLIT_NO_EMPTY ) ) : 0;
		$minuti  = max( 1, (int) round( $parole / 200 ) );

		// "In 1 minuto" = il primo paragrafo della descrizione. Ha senso solo se i paragrafi sono almeno due
		// (con un paragrafo solo sarebbe uguale al racconto completo).
		// Contano solo i paragrafi del testo: prima si tolgono le citazioni (<blockquote>),
		// e la ricerca dei paragrafi non scambia per paragrafi altri tag che iniziano per p (come pre)
		$paragrafi = array();
		if ( $descrizione ) {
			$senza_citazioni = preg_replace( '/<blockquote\b.*?<\/blockquote>/is', '', $descrizione );
			preg_match_all( '/<p(?:\s[^>]*)?>.*?<\/p>/is', $senza_citazioni, $trovati );
			$paragrafi = $trovati[0];
		}

		// Le schede del selettore: compaiono solo quelle che hanno un contenuto.
		// "Ascolta" non c'è: il workshop non ha un campo audio.
		$schede = array();
		if ( count( $paragrafi ) > 1 ) {
			$schede['minuto'] = __( 'In 1 minuto', 'moi' );
		}
		$schede['completo'] = __( 'Racconto completo', 'moi' );
		if ( $galleria ) {
			$schede['immagini'] = __( 'Solo immagini', 'moi' );
		}
		// Il selettore serve solo se c'è una scelta vera: almeno due schede e un racconto da leggere
		$con_selettore = count( $schede ) > 1 && ( $descrizione || $video );
		$scheda_aperta = 'completo';
		?>

		<article class="articolo-pagina">

			<?php // INTESTAZIONE: occhiello, titolo, sottotitolo, firma ?>
			<header class="articolo-intestazione articolo-larga">

				<?php if ( $tema || $tipo || $codice ) : ?>
					<p class="articolo-occhiello d-flex flex-wrap align-items-center">
						<?php if ( $tema ) : ?>
							<a class="articolo-occhiello-tema d-inline-flex align-items-center" href="<?php echo esc_url( get_term_link( $tema ) ); ?>">
								<?php if ( false !== $numero_tema ) : ?>
									<?php // Il simbolo del tema: solo decorazione, il nome è scritto accanto ?>
									<img class="articolo-occhiello-simbolo flex-shrink-0"
										src="<?php echo esc_url( $cartella_img . '/tema-' . sprintf( '%02d', $numero_tema + 1 ) . '.svg' ); ?>"
										alt="" width="16" height="16">
								<?php endif; ?>
								<?php echo esc_html( $tema->name ); ?>
							</a>
						<?php endif; ?>
						<?php if ( $tipo ) : ?>
							<span class="articolo-occhiello-voce"><?php echo esc_html( $tipo->name ); ?></span>
						<?php endif; ?>
						<?php if ( $codice ) : ?>
							<span class="articolo-occhiello-voce"><?php echo esc_html( sprintf( __( 'Codice %s', 'moi' ), $codice ) ); ?></span>
						<?php endif; ?>
					</p>
				<?php endif; ?>

				<h1 class="articolo-titolo"><?php the_title(); ?></h1>

				<?php if ( $sottotitolo ) : ?>
					<?php // Il sottotitolo è sempre in inglese: lang="en" per i lettori di schermo ?>
					<p class="articolo-sottotitolo" lang="en"><?php echo esc_html( $sottotitolo ); ?></p>
				<?php endif; ?>

				<?php if ( $nomi_docenti || $luogo || $date || $voci_crediti || $descrizione ) : ?>
					<?php // La firma: le voci sono separate da " · " (lo aggiunge custom.css) ?>
					<p class="articolo-firma">
						<?php if ( $nomi_docenti ) : ?>
							<span class="articolo-firma-voce"><?php esc_html_e( 'Con', 'moi' ); ?> <strong><?php echo esc_html( implode( ', ', $nomi_docenti ) ); ?></strong></span>
						<?php endif; ?>
						<?php if ( $luogo ) : ?>
							<span class="articolo-firma-voce"><?php echo esc_html( $luogo ); ?></span>
						<?php endif; ?>
						<?php if ( $date ) : ?>
							<span class="articolo-firma-voce"><?php echo esc_html( $date ); ?></span>
						<?php endif; ?>
						<?php foreach ( $voci_crediti as $voce ) : ?>
							<span class="articolo-firma-voce"><?php echo esc_html( $voce ); ?></span>
						<?php endforeach; ?>
						<?php if ( $descrizione ) : ?>
							<span class="articolo-firma-voce">
								<?php
								/* translators: %d: minuti di lettura */
								echo esc_html( sprintf( __( 'lettura %d min', 'moi' ), $minuti ) );
								?>
							</span>
						<?php endif; ?>
					</p>
				<?php endif; ?>

			</header>

			<?php // FOTO DI APERTURA: la copertina in 16:9, con didascalia e credito dalla libreria media ?>
			<?php if ( $copertina ) : ?>
				<figure class="articolo-apertura articolo-larga">
					<?php echo wp_get_attachment_image( $copertina['ID'], 'large', false, array( 'class' => 'articolo-apertura-immagine d-block w-100', 'sizes' => '(min-width: 1200px) 880px, 100vw' ) ); ?>
					<?php if ( $copertina['caption'] ) : ?>
						<figcaption class="articolo-didascalia"><?php echo esc_html( $copertina['caption'] ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<?php
			/*
			 * COME VUOI LEGGERLO? Schede (role="tablist"): ogni scheda mostra un pannello.
			 * Senza JavaScript il selettore resta nascosto (hidden) e si legge il racconto completo.
			 * js/custom.js toglie hidden, dà ai pannelli role="tabpanel", cambia aria-selected e fa muovere con le frecce.
			 */
			?>
			<?php if ( $con_selettore ) : ?>
				<div class="articolo-selettore articolo-colonna" hidden>
					<p class="articolo-selettore-domanda" id="articolo-selettore-domanda"><?php esc_html_e( 'Come vuoi leggerlo?', 'moi' ); ?></p>
					<div class="articolo-schede d-flex d-md-inline-flex flex-wrap" role="tablist" aria-labelledby="articolo-selettore-domanda">
						<?php foreach ( $schede as $chiave => $nome ) : ?>
							<?php $aperta = ( $chiave === $scheda_aperta ); ?>
							<button class="articolo-scheda" type="button" role="tab"
								id="articolo-scheda-<?php echo esc_attr( $chiave ); ?>"
								aria-controls="articolo-pannello-<?php echo esc_attr( $chiave ); ?>"
								aria-selected="<?php echo $aperta ? 'true' : 'false'; ?>"
								tabindex="<?php echo $aperta ? '0' : '-1'; ?>"><?php echo esc_html( $nome ); ?></button>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php // IN 1 MINUTO: solo il primo paragrafo, poi un bottone per passare al racconto completo ?>
			<?php if ( $con_selettore && isset( $schede['minuto'] ) ) : ?>
				<?php // role="tabpanel", aria-labelledby e (se serve) tabindex li aggiunge js/custom.js insieme alle schede ?>
				<div class="articolo-pannello articolo-colonna" id="articolo-pannello-minuto" hidden>
					<div class="articolo-testo"><?php echo wp_kses_post( $paragrafi[0] ); ?></div>
					<button class="articolo-leggi-tutto" type="button" data-scheda="completo">
						<?php esc_html_e( 'Leggi il racconto completo', 'moi' ); ?> <span aria-hidden="true">→</span>
					</button>
				</div>
			<?php endif; ?>

			<?php // RACCONTO COMPLETO: descrizione, galleria, video, docenti (se il workshop ha solo il titolo, niente) ?>
			<?php if ( $descrizione || $galleria || $video || $ci_sono_bio ) : ?>
			<?php // Con il selettore, role="tabpanel" e il resto li aggiunge js/custom.js ?>
			<div class="articolo-pannello" id="articolo-pannello-completo">

				<?php
				// La descrizione (editor di SCF): paragrafi, grassetti, elenchi e citazioni (<blockquote>).
				// Per un'intervista: domanda come titolo H3, risposta nel paragrafo sotto (vedi custom.css).
				// Il titolo H2 "Il racconto" si sente ma non si vede: così i titoli vanno in ordine H1 → H2 → H3
				?>
				<?php if ( $descrizione ) : ?>
					<h2 class="visually-hidden"><?php esc_html_e( 'Il racconto', 'moi' ); ?></h2>
					<div class="articolo-testo articolo-colonna"><?php echo wp_kses_post( $descrizione ); ?></div>
				<?php endif; ?>

				<?php
				// GALLERIA: griglia di foto quadrate (2 colonne telefono, 3 da tablet).
				// Ogni foto è un link all'immagine grande: con JavaScript si apre nel visore
				// (frecce per scorrere, Esc per chiudere), senza si apre il file.
				?>
				<?php if ( $galleria ) : ?>
					<figure class="articolo-galleria articolo-larga">
						<ul class="articolo-galleria-griglia list-unstyled row row-cols-2 row-cols-md-3 g-2 mb-0">
							<?php foreach ( $galleria as $numero => $immagine ) : ?>
								<li class="col">
									<?php
									// Il nome del link è l'alt della foto; se in libreria media manca, almeno "Foto 2 di 6"
									/* translators: 1: numero della foto, 2: numero di foto */
									$nome_foto = $immagine['alt'] ? '' : sprintf( __( 'Foto %1$d di %2$d', 'moi' ), $numero + 1, count( $galleria ) );
									?>
									<?php // href: il file originale (senza JS); data-grande: la misura "large" per il visore ?>
									<a class="articolo-galleria-foto d-block" href="<?php echo esc_url( $immagine['url'] ); ?>"
										data-grande="<?php echo esc_url( $immagine['sizes']['large'] ); ?>"
										data-didascalia="<?php echo esc_attr( $immagine['caption'] ); ?>"
										<?php echo $nome_foto ? 'aria-label="' . esc_attr( $nome_foto ) . '"' : ''; ?>>
										<?php echo wp_get_attachment_image( $immagine['ID'], 'medium_large', false, array( 'class' => 'd-block w-100 h-100', 'sizes' => '(min-width: 1200px) 288px, (min-width: 768px) 33vw, 50vw', 'loading' => 'lazy' ) ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
						<figcaption class="articolo-didascalia">
							<?php
							/* translators: %d: numero di immagini nella galleria */
							echo esc_html( sprintf( _n( 'Galleria: %d immagine', 'Galleria: %d immagini', count( $galleria ), 'moi' ), count( $galleria ) ) );
							?>
							· <?php esc_html_e( 'seleziona una foto per ingrandirla', 'moi' ); ?>
						</figcaption>
					</figure>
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

			</div>
			<?php endif; ?>

			<?php // SOLO IMMAGINI: le foto della galleria grandi, una sotto l'altra, con la loro didascalia ?>
			<?php if ( $con_selettore && isset( $schede['immagini'] ) ) : ?>
				<?php // role="tabpanel", aria-labelledby e tabindex li aggiunge js/custom.js insieme alle schede ?>
				<div class="articolo-pannello articolo-larga" id="articolo-pannello-immagini" hidden>
					<?php foreach ( $galleria as $immagine ) : ?>
						<figure class="articolo-immagine-grande">
							<?php echo wp_get_attachment_image( $immagine['ID'], 'large', false, array( 'class' => 'd-block w-100 h-auto', 'sizes' => '(min-width: 1200px) 880px, 100vw', 'loading' => 'lazy' ) ); ?>
							<?php if ( $immagine['caption'] ) : ?>
								<figcaption class="articolo-didascalia"><?php echo esc_html( $immagine['caption'] ); ?></figcaption>
							<?php endif; ?>
						</figure>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

		</article>

		<?php
		/*
		 * VISORE DELLA GALLERIA: finestra a schermo intero (<dialog>) che js/custom.js riempie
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
		 * RACCONTI VICINI: tre workshop dello stesso tema (se il tema non c'è o è da solo, tre a caso).
		 * Stessa domanda di snippets/loop-workshop.php, con 3 workshop e senza quello aperto.
		 * Le card sono snippets/card-workshop.php (titolo, solo i docenti, simbolo del tema).
		 * Telefono: tre card una sotto l'altra. Tablet: due. Desktop: tre affiancate.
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
			<section class="articolo-vicini" aria-labelledby="articolo-vicini-titolo">
				<h2 class="home-sezione-titolo articolo-vicini-titolo mb-4" id="articolo-vicini-titolo"><?php esc_html_e( 'Racconti vicini', 'moi' ); ?></h2>
				<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 g-md-4">
					<?php while ( $vicini->have_posts() ) : ?>
						<?php $vicini->the_post(); ?>
						<?php // La terza card non si vede sul tablet (due colonne: resterebbe da sola) ?>
						<div class="col<?php echo 2 === $vicini->current_post ? ' d-md-none d-xl-block' : ''; ?>">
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
