<?php
/**
 * Template Name: MOI Team
 * Template Post Type: page
 *
 * COSA FA: la pagina di un team della redazione (figlia della pagina "Redazione"):
 * Team Copy, Social, Media (pagina team-video), Motion, Web e Supervisori. Il team si riconosce dallo slug
 * della pagina: team-copy, team-social, team-video, team-motion, team-web, team-supervisori.
 *
 * LA PAGINA (prototipo F7, Figma 03b «Team Web · Mobile · Light»), dall'alto:
 *   1. Apertura (bordeaux): "Redazione · Team Web", il nome in grande (H1), una frase, campo di moduli
 *   2. Come prende forma il racconto (bianco): link alla Redazione; Team Web tre riquadri con un link,
 *      gli altri team cosa realizzano, il video del ledwall (Motion) e il mosaico dei lavori
 *   3. Persone, strumenti, cura (fascia sole): docente, persone, una frase, strumenti
 *   4. Il lavoro, da vicino (fascia rosa): il testo della pagina scritto dal team
 *   5. Incontra gli altri team (bianco): bottone "Tutti i team"
 * Il team Video in F7 si chiama Media: la pagina resta team-video, cambia solo il nome mostrato.
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 *
 * COSA SCRIVE IL TEAM IN BACHECA (Pagine > Redazione > Team ...), senza toccare il codice
 * e senza nuovi plugin o campi:
 * - IL TESTO della pagina = "Il lavoro, da vicino": paragrafi e titoli H3;
 * - LA PRIMA GALLERIA del testo (blocco Galleria) = il mosaico in "Come prende forma il racconto": la prima
 *   immagine è quella grande, le due dopo quelle piccole, le altre vanno in una fila sotto.
 *   Alt e didascalia di ogni immagine (nella didascalia anche il credito: "Foto: Nome Cognome").
 *   Nel testo la galleria non si ripete. Finché manca, il mosaico non si vede;
 * - UN ELENCO puntato con la classe CSS "persone" (pannello Avanzate > Classi CSS aggiuntive)
 *   = le persone in "Persone, strumenti, cura": una riga per persona, "Nome Cognome · ruolo".
 *   Nel testo l'elenco non si ripete;
 * - L'IMMAGINE IN EVIDENZA = la foto del team, accanto alle persone (alt e didascalia
 *   dalla libreria media). Se manca, nessun riquadro vuoto.
 * Perché così: il plugin Secure Custom Fields nasconde i "Campi personalizzati" di WordPress
 * e non possiamo aggiungere campi o toccare functions.php; galleria ed elenco sono blocchi
 * che ogni studente sa già usare, e ogni lingua (Polylang) ha la sua copia della pagina.
 *
 * LA REGIA (colore, moduli, frasi fisse) sta nell'elenco $team qui sotto:
 * resta uguale per tutti e i testi fissi si traducono con il file .po.
 * Media del team Motion: img/team-motion/ (versioni web dei file del team, WebP, MP4 e WebM).
 *
 * CSS: css/custom.css, sezione "PAGINE F7" (fasce, apertura, campo di moduli, riquadri, bottoni),
 * sezione "TEAM · Sottopagine dei team" (video, mosaico, didascalie), torna-su della Home.
 * JS: js/custom.js, sezione "TEAM" (video del ledwall: parte solo se il movimento è libero).
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

/*
 * I SEI TEAM. La chiave è lo slug della pagina senza "team-": dà
 * il colore (classe team-tinta-copy in custom.css) e i moduli dell'apertura.
 * - nome, missione (la frase dell'apertura), strumenti, uscite (cosa realizza il team);
 * - docente, cura (una frase sul lavoro), persone (nomi, se la pagina non ha l'elenco "persone");
 * - link: solo Team Web, tre riquadri (titolo, frase, testo del link, indirizzo);
 * - moduli: tre simboli dei temi (img/tema-NN.svg) per il campo di moduli dell'apertura;
 * - lavori: materiale già pronto nel tema (solo Motion), usato se la pagina non ha una galleria.
 */
$team = array(
	'copy'        => array(
		'nome'      => __( 'Team Copy', 'moi' ),
		'missione'  => __( 'Ascoltare i workshop, trovare le parole per raccontarli.', 'moi' ),
		'strumenti' => __( 'Registratore, taccuino, Google Docs, WordPress', 'moi' ),
		'uscite'    => __( 'Racconti · Interviste · Revisione dei testi', 'moi' ),
		'docente'   => 'Sassone',
		'cura'      => __( 'Diamo parole ai workshop: interviste, racconti e testi del sito, in italiano e in inglese.', 'moi' ),
		// Le autrici dei racconti (firme dei testi importati il 2 dicembre 2026)
		'persone'   => array( 'Greta Carrera', 'Elena Modelli', 'Elide Alessia Panzeri', 'Asia Scalone', 'Aurora Soragna' ),
		'link'      => array(),
		'moduli'    => array( 'tema-05', 'tema-02', 'tema-09' ),
		'lavori'    => array(),
	),
	'social'      => array(
		'nome'      => __( 'Team Social', 'moi' ),
		'missione'  => __( 'Le esperienze dei workshop, anche fuori dall’aula.', 'moi' ),
		'strumenti' => __( 'Telefono, app di montaggio, Figma, Instagram, TikTok', 'moi' ),
		'uscite'    => __( 'Storie · Caroselli · Video verticali', 'moi' ),
		'docente'   => 'Senelli',
		'cura'      => __( 'Portiamo i racconti su Instagram e TikTok e riportiamo le persone sul sito.', 'moi' ),
		'persone'   => array(),
		'link'      => array(),
		'moduli'    => array( 'tema-08', 'tema-03', 'tema-10' ),
		'lavori'    => array(),
	),
	'video'       => array(
		'nome'      => __( 'Team Media', 'moi' ),
		'missione'  => __( 'Seguire i gesti, raccogliere le voci, raccontare per immagini.', 'moi' ),
		'strumenti' => __( 'Camere leggere, microfoni, software di montaggio', 'moi' ),
		'uscite'    => __( 'Video · Interviste · Montaggio', 'moi' ),
		'docente'   => 'Marco Cassini',
		'cura'      => __( 'Riprendiamo, montiamo e sottotitoliamo i video dei workshop.', 'moi' ),
		'persone'   => array(),
		'link'      => array(),
		'moduli'    => array( 'tema-04', 'tema-06', 'tema-02' ),
		'lavori'    => array(),
	),
	'motion'      => array(
		'nome'      => __( 'Team Motion', 'moi' ),
		'missione'  => __( 'L’identità di MOI prende movimento.', 'moi' ),
		'strumenti' => __( 'Illustrator, After Effects', 'moi' ),
		'uscite'    => __( 'Animazioni · Ledwall · Composizioni in movimento', 'moi' ),
		'docente'   => 'Samantha Sanfelice',
		'cura'      => __( 'Animiamo il titolo, i moduli e il ledwall di MOI 2026.', 'moi' ),
		'persone'   => array(),
		'link'      => array(),
		'moduli'    => array( 'tema-01', 'tema-07', 'tema-03' ),
		// Materiale pronto: tipo (trittico, immagine, serie), file in img/, misure, alt, didascalia
		'lavori'    => array(
			array(
				'tipo'       => 'trittico',
				'didascalia' => __( 'Il trittico per i social, tre tavole 1080 × 1350', 'moi' ),
			),
			array(
				'tipo'       => 'immagine',
				'file'       => 'team-motion/profilo.webp',
				'misure'     => array( 800, 800 ),
				'alt'        => __( 'Moduli rosa, arancio e verde acqua su fondo bordeaux, ritagliati in un quadrato', 'moi' ),
				'didascalia' => __( 'L’immagine del profilo social', 'moi' ),
			),
			array(
				'tipo'       => 'immagine',
				'file'       => 'team-motion/prova-ledwall.webp',
				'misure'     => array( 1200, 400 ),
				'alt'        => __( 'Il titolo Matter of Identity 2026 su un campo bordeaux di moduli colorati, in formato panoramico', 'moi' ),
				'didascalia' => __( 'Prova di impaginazione del ledwall', 'moi' ),
				'contieni'   => true,
			),
			array(
				'tipo'       => 'serie',
				'didascalia' => __( 'La serie dei numeri, da 1 a 5, per i post quadrati', 'moi' ),
				'immagini'   => array(
					array( 'team-motion/numero-1.webp', __( 'Il numero 1 in bordeaux su un campo chiaro di piccoli moduli colorati', 'moi' ) ),
					array( 'team-motion/numero-2.webp', __( 'Il numero 2 in rosso lampone su un campo chiaro di moduli', 'moi' ) ),
					array( 'team-motion/numero-3.webp', __( 'Il numero 3 in corallo su un campo chiaro di moduli', 'moi' ) ),
					array( 'team-motion/numero-4.webp', __( 'Il numero 4 in arancio su un campo chiaro di moduli', 'moi' ) ),
					array( 'team-motion/numero-5.webp', __( 'Il numero 5 in giallo su un campo chiaro di moduli', 'moi' ) ),
				),
			),
		),
	),
	'web'         => array(
		'nome'      => __( 'Team Web', 'moi' ),
		'missione'  => __( 'Uno spazio per ritrovare le storie, le immagini e le persone di MOI.', 'moi' ),
		'strumenti' => __( 'WordPress · Figma · Bootstrap · GitHub · Polylang · VS Code', 'moi' ),
		'uscite'    => __( 'Il sito · Il design system · I template delle pagine', 'moi' ),
		'docente'   => 'Giammarco Gaudenzi',
		'cura'      => __( 'Progettiamo il sito in WordPress, curiamo il design system e l’accessibilità e pubblichiamo i racconti degli altri team.', 'moi' ),
		'persone'   => array( 'Esmeralda Balliu', 'Nicolò Carimati', 'Alaa Eddine Chkih', 'Giorgia De Salvo', 'Loveth Redaelli', 'Giada Trezzi' ),
		'link'      => array(
			array( __( 'Il progetto', 'moi' ), __( 'Le domande sulla fantasia da cui nasce questa edizione.', 'moi' ), __( 'Esplora l’edizione', 'moi' ), moi_pagina( 'il-progetto' ) ),
			array( __( 'La redazione', 'moi' ), __( 'Chi raccoglie e racconta le esperienze dei workshop.', 'moi' ), __( 'Incontra i team', 'moi' ), moi_pagina( 'redazione' ) ),
			array( __( 'I racconti', 'moi' ), __( 'Voci, gesti e progetti dai workshop di MOI 2026.', 'moi' ), __( 'Apri l’archivio', 'moi' ), get_post_type_archive_link( 'workshop' ) ),
		),
		'moduli'    => array( 'tema-03', 'tema-09', 'tema-06' ),
		'lavori'    => array(),
	),
	'supervisori' => array(
		'nome'      => __( 'Team Supervisori', 'moi' ),
		'missione'  => __( 'Tenere insieme i contributi, accompagnare il racconto.', 'moi' ),
		'strumenti' => __( 'Riunioni, revisioni, una lista di controllo', 'moi' ),
		'uscite'    => __( 'Coordinamento · Revisione · Pubblicazione', 'moi' ),
		'docente'   => '',
		'cura'      => __( 'Seguiamo la redazione e approviamo ogni pubblicazione.', 'moi' ),
		'persone'   => array(),
		'link'      => array(),
		'moduli'    => array( 'tema-05', 'tema-09', 'tema-01' ),
		'lavori'    => array(),
	),
);

// Quale team mostra questa pagina: lo slug senza "team-" (team-motion → motion)
$chiave = preg_replace( '/^team-/', '', get_post_field( 'post_name', get_the_ID() ) );
$gruppo = isset( $team[ $chiave ] ) ? $team[ $chiave ] : null;

// La pagina "Redazione" (la madre): per il link in alto e per il bottone "Tutti i team"
$redazione      = get_page_by_path( 'redazione' );
$link_redazione = $redazione ? get_permalink( $redazione ) : home_url( '/' );

/*
 * DAL TESTO DELLA PAGINA: la prima Galleria (mosaico "Il lavoro") e l'elenco con la classe
 * "persone" (sezione "Le persone"). parse_blocks legge i blocchi del testo, senza nuove query.
 */
$immagini_galleria = array(); // id delle immagini e didascalie scritte nella galleria
$persone           = array(); // array( nome, ruolo )
foreach ( parse_blocks( get_post_field( 'post_content', get_the_ID() ) ) as $blocco ) {
	if ( 'core/gallery' === $blocco['blockName'] && ! $immagini_galleria ) {
		foreach ( $blocco['innerBlocks'] as $interno ) {
			if ( ! empty( $interno['attrs']['id'] ) ) {
				// La didascalia scritta nella galleria vince su quella della libreria media
				$didascalia_blocco = preg_match( '/<figcaption[^>]*>(.*?)<\/figcaption>/s', $interno['innerHTML'], $trovata ) ? wp_strip_all_tags( $trovata[1] ) : '';
				$immagini_galleria[] = array( (int) $interno['attrs']['id'], $didascalia_blocco );
			}
		}
	}
	$classi_blocco = isset( $blocco['attrs']['className'] ) ? $blocco['attrs']['className'] : '';
	if ( 'core/list' === $blocco['blockName'] && preg_match( '/(^|\s)persone(\s|$)/', $classi_blocco ) && ! $persone ) {
		// Una riga per persona: "Nome Cognome · ruolo" (va bene anche il trattino al posto del punto)
		preg_match_all( '/<li[^>]*>(.*?)<\/li>/s', render_block( $blocco ), $voci );
		foreach ( $voci[1] as $voce ) {
			$parti = preg_split( '/\s+[·–—-]\s+/u', trim( wp_strip_all_tags( $voce ) ), 2 );
			if ( '' !== $parti[0] ) {
				$persone[] = array( $parti[0], isset( $parti[1] ) ? $parti[1] : '' );
			}
		}
	}
}

/*
 * I RIQUADRI DEL MOSAICO, nell'ordine: prima le immagini della galleria della pagina,
 * altrimenti il materiale già pronto nel tema (Motion). Tre posti nel mosaico;
 * le immagini in più vanno nella fila sotto ("serie"). Senza materiale il mosaico non si vede.
 */
$riquadri = array();
$serie    = null;
if ( $gruppo && $immagini_galleria ) {
	foreach ( $immagini_galleria as $indice => $immagine ) {
		list( $id_immagine, $didascalia_blocco ) = $immagine;
		$riquadro = array(
			'tipo'       => 'allegato',
			'id'         => $id_immagine,
			'didascalia' => $didascalia_blocco ? $didascalia_blocco : wp_get_attachment_caption( $id_immagine ),
		);
		if ( $indice < 3 ) {
			$riquadri[] = $riquadro;
		} else {
			$serie = $serie ? $serie : array( 'tipo' => 'serie-allegati', 'immagini' => array() );
			$serie['immagini'][] = $riquadro;
		}
	}
} elseif ( $gruppo ) {
	foreach ( $gruppo['lavori'] as $lavoro ) {
		if ( 'serie' === $lavoro['tipo'] ) {
			$serie = $lavoro;
		} else {
			$riquadri[] = $lavoro;
		}
	}
}

// Le persone da mostrare: l'elenco "persone" della pagina, altrimenti quelle scritte nell'elenco $team
if ( $gruppo && ! $persone ) {
	foreach ( $gruppo['persone'] as $nome_persona ) {
		$persone[] = array( $nome_persona, '' );
	}
}

// Il nome del team senza "Team " (Team Web → Web): è il grande titolo dell'apertura
$nome_breve = preg_replace( '/^Team\s+/u', '', $gruppo ? $gruppo['nome'] : get_the_title() );
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus).
// <main>: il contenuto principale. team-tinta-...: il colore del team (variabili --team-... in custom.css)
?>
<main class="wrapper template-team p-0<?php echo $gruppo ? ' team-tinta-' . esc_attr( $chiave ) : ''; ?>" id="content" tabindex="-1">

	<?php
	/*
	 * 1. APERTURA (F7, fondo bordeaux, testo bianco 14:1): occhiello "Redazione · Team Web",
	 * il nome del team in grande (l'unico H1), la frase del team. Sotto, il campo di moduli
	 * con i tre simboli del team (decorativo). Stesso schema delle aperture di Il progetto e Redazione.
	 */
	?>
	<section class="fascia-apertura fascia-bordeaux" aria-labelledby="team-titolo">
		<p class="fascia-occhiello">
			<?php esc_html_e( 'Redazione', 'moi' ); ?><span aria-hidden="true"> · </span><?php echo esc_html( $gruppo ? $gruppo['nome'] : get_the_title() ); ?>
		</p>
		<h1 class="fascia-apertura-titolo" id="team-titolo"><?php echo esc_html( $nome_breve ); ?></h1>
		<?php if ( $gruppo ) : ?>
			<p class="fascia-sommario"><?php echo esc_html( $gruppo['missione'] ); ?></p>
			<?php // Il campo di moduli: i tre simboli del team ripetuti, uno su cinque "premuto" (fondo giallo). Solo decorazione ?>
			<div class="campo-moduli" aria-hidden="true">
				<?php for ( $cella = 0; $cella < 26; $cella++ ) : ?>
					<?php $simbolo = $gruppo['moduli'][ $cella % 3 ] . ( 0 === $cella % 5 ? '-premuto' : '' ); ?>
					<span class="campo-moduli-cella" style="--i:<?php echo (int) $cella; ?>">
						<img src="<?php echo esc_url( $cartella_img . '/' . $simbolo . '.svg' ); ?>" alt="" width="48" height="48" loading="lazy">
					</span>
				<?php endfor; ?>
			</div>
		<?php endif; ?>
	</section>

	<?php if ( $gruppo ) : ?>

		<?php
		/*
		 * 2. IL LAVORO DEL TEAM (bianco). In alto il link per tornare alla Redazione.
		 * Team Web: tre riquadri numerati con un link ciascuno (il lavoro del team è il sito stesso).
		 * Gli altri team: cosa realizza il team e una frase; poi il video del ledwall (Motion)
		 * e il mosaico dei lavori, se ci sono immagini (galleria della pagina o materiale nel tema).
		 */
		$nome_team = $gruppo['nome'];
		?>
		<section class="fascia" aria-labelledby="lavoro-titolo">
			<p>
				<a class="bottone-chiaro" href="<?php echo esc_url( $link_redazione ); ?>">
					<span aria-hidden="true">←</span> <?php esc_html_e( 'Redazione', 'moi' ); ?>
				</a>
			</p>

			<?php if ( $gruppo['link'] ) : ?>
				<h2 class="fascia-titolo" id="lavoro-titolo"><?php esc_html_e( 'Il racconto continua, pagina dopo pagina.', 'moi' ); ?></h2>
				<ol class="row row-cols-1 row-cols-md-3 g-3 list-unstyled mb-0">
					<?php foreach ( $gruppo['link'] as $numero => $voce ) : ?>
						<li class="col">
							<div class="riquadro h-100 d-flex flex-column">
								<span class="riquadro-numero" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero + 1 ) ); ?></span>
								<h3 class="riquadro-titolo"><?php echo esc_html( $voce[0] ); ?></h3>
								<p class="riquadro-testo"><?php echo esc_html( $voce[1] ); ?></p>
								<a class="riquadro-link mt-auto" href="<?php echo esc_url( $voce[3] ); ?>"><?php echo esc_html( $voce[2] ); ?> <span aria-hidden="true">→</span></a>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php else : ?>
				<h2 class="fascia-titolo" id="lavoro-titolo"><?php esc_html_e( 'Come prende forma il racconto', 'moi' ); ?></h2>
				<p class="fascia-occhiello"><?php echo esc_html( $gruppo['uscite'] ); ?></p>
				<p class="fascia-intro">
					<?php
					/* translators: %s: nome del team, per esempio Team Copy */
					echo esc_html( sprintf( __( 'Testi, immagini e progetti: scopri il contributo del %s alla settimana di MOI.', 'moi' ), $nome_team ) );
					?>
				</p>
			<?php endif; ?>

			<?php if ( 'motion' === $chiave ) : ?>
				<?php
				/*
				 * VIDEO DEL LEDWALL: muto e in loop. Niente "autoplay" scritto qui: lo fa partire
				 * js/custom.js (sezione TEAM) solo se il movimento è libero, toglie i controlli del browser,
				 * mostra il bottone Pausa/Riproduci e nasconde il video ai lettori di schermo
				 * (aria-hidden: è decorativo, la didascalia lo racconta).
				 * Senza JavaScript restano i controlli del browser, il poster e il nome del video.
				 */
				?>
				<figure class="team-video mb-0">
					<video class="team-video-file d-block w-100" muted loop playsinline controls preload="metadata"
						poster="<?php echo esc_url( $cartella_img . '/team-motion/ledwall-poster.webp' ); ?>"
						width="1280" height="426" aria-label="<?php esc_attr_e( 'Animazione del ledwall di MOI 2026, senza audio', 'moi' ); ?>">
						<source src="<?php echo esc_url( $cartella_img . '/team-motion/ledwall.webm' ); ?>" type="video/webm">
						<source src="<?php echo esc_url( $cartella_img . '/team-motion/ledwall.mp4' ); ?>" type="video/mp4">
					</video>
					<figcaption class="team-video-barra d-flex align-items-center justify-content-between">
						<span class="team-video-didascalia"><?php esc_html_e( 'Il ledwall: 1536 × 512 pixel, 25 fotogrammi al secondo. Estratto di 6 secondi, senza audio · Team Motion', 'moi' ); ?></span>
						<?php // Pausa e riproduci (WCAG 2.2.2): il bottone lo mostra JS, insieme alle sue due scritte ?>
						<button class="team-video-bottone flex-shrink-0" type="button" hidden
							data-testo-pausa="<?php esc_attr_e( 'Pausa', 'moi' ); ?>"
							data-testo-riproduci="<?php esc_attr_e( 'Riproduci', 'moi' ); ?>"
							data-etichetta-pausa="<?php esc_attr_e( 'Pausa: animazione del ledwall', 'moi' ); ?>"
							data-etichetta-riproduci="<?php esc_attr_e( 'Riproduci: animazione del ledwall', 'moi' ); ?>">
							<?php esc_html_e( 'Riproduci', 'moi' ); ?>
						</button>
					</figcaption>
				</figure>
			<?php endif; ?>

			<?php if ( $riquadri ) : ?>
				<?php // IL MOSAICO: tre riquadri, il primo grande; ognuno con didascalia (titolo e credito) ?>
				<ul class="team-mosaico list-unstyled mb-0">
					<?php foreach ( $riquadri as $posto => $riquadro ) : ?>
						<li class="team-mosaico-voce<?php echo 0 === $posto ? ' team-mosaico-grande' : ''; ?>">
							<?php if ( 'trittico' === $riquadro['tipo'] ) : ?>
								<?php // IL TRITTICO: tre poster affiancati su un muro sabbia, un po' sfalsati come appesi ?>
								<figure class="mb-0">
									<div class="team-trittico d-flex">
										<img src="<?php echo esc_url( $cartella_img . '/team-motion/trittico-1.webp' ); ?>" width="960" height="1200" loading="lazy"
											alt="<?php esc_attr_e( 'Prima tavola: le scritte Intensive Workshop su un campo bordeaux di moduli colorati', 'moi' ); ?>">
										<img src="<?php echo esc_url( $cartella_img . '/team-motion/trittico-2.webp' ); ?>" width="960" height="1200" loading="lazy"
											alt="<?php esc_attr_e( 'Seconda tavola: le date 30 novembre – 4 dicembre 2026 tra i moduli', 'moi' ); ?>">
										<img src="<?php echo esc_url( $cartella_img . '/team-motion/trittico-3.webp' ); ?>" width="960" height="1200" loading="lazy"
											alt="<?php esc_attr_e( 'Terza tavola: il titolo Matter of Identity e il logo NABA tra i moduli', 'moi' ); ?>">
									</div>
									<figcaption class="team-didascalia">
										<span class="team-didascalia-titolo"><?php echo esc_html( $riquadro['didascalia'] ); ?></span>
										<span class="team-didascalia-credito"><?php echo esc_html( $nome_team ); ?></span>
									</figcaption>
								</figure>

							<?php elseif ( 'immagine' === $riquadro['tipo'] ) : ?>
								<?php // Immagine del tema; "contieni": si vede tutta, sul fondo bordeaux (le panoramiche) ?>
								<figure class="mb-0">
									<img class="team-mosaico-immagine d-block w-100<?php echo ! empty( $riquadro['contieni'] ) ? ' team-mosaico-contieni' : ''; ?>"
										src="<?php echo esc_url( $cartella_img . '/' . $riquadro['file'] ); ?>"
										width="<?php echo (int) $riquadro['misure'][0]; ?>" height="<?php echo (int) $riquadro['misure'][1]; ?>"
										alt="<?php echo esc_attr( $riquadro['alt'] ); ?>" loading="lazy">
									<figcaption class="team-didascalia">
										<span class="team-didascalia-titolo"><?php echo esc_html( $riquadro['didascalia'] ); ?></span>
										<span class="team-didascalia-credito"><?php echo esc_html( $nome_team ); ?></span>
									</figcaption>
								</figure>

							<?php else : ?>
								<?php // Immagine della galleria della pagina: alt dalla libreria media, didascalia con il credito ?>
								<figure class="mb-0">
									<?php
									echo wp_get_attachment_image(
										$riquadro['id'],
										0 === $posto ? 'large' : 'medium_large',
										false,
										array(
											'class'   => 'team-mosaico-immagine d-block w-100',
											'sizes'   => 0 === $posto ? '(min-width: 1024px) 66vw, 100vw' : '(min-width: 1024px) 33vw, 50vw',
											'loading' => 'lazy',
										)
									);
									?>
									<?php if ( $riquadro['didascalia'] ) : ?>
										<figcaption class="team-didascalia">
											<span class="team-didascalia-titolo"><?php echo esc_html( $riquadro['didascalia'] ); ?></span>
										</figcaption>
									<?php endif; ?>
								</figure>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php if ( $serie ) : ?>
					<?php // LA FILA SOTTO IL MOSAICO: le immagini in più (5 colonne, quadrate) con una didascalia sola ?>
					<figure class="team-serie mb-0">
						<ul class="team-serie-voci list-unstyled mb-0">
							<?php foreach ( $serie['immagini'] as $immagine ) : ?>
								<li>
									<?php if ( 'serie' === $serie['tipo'] ) : ?>
										<img class="d-block w-100 h-auto" src="<?php echo esc_url( $cartella_img . '/' . $immagine[0] ); ?>"
											width="1200" height="1200" alt="<?php echo esc_attr( $immagine[1] ); ?>" loading="lazy">
									<?php else : ?>
										<?php echo wp_get_attachment_image( $immagine['id'], 'medium', false, array( 'class' => 'd-block w-100 h-auto', 'loading' => 'lazy' ) ); ?>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
						<?php if ( ! empty( $serie['didascalia'] ) ) : ?>
							<figcaption class="team-didascalia">
								<span class="team-didascalia-titolo"><?php echo esc_html( $serie['didascalia'] ); ?></span>
								<span class="team-didascalia-credito"><?php echo esc_html( $nome_team ); ?></span>
							</figcaption>
						<?php endif; ?>
					</figure>
				<?php endif; ?>

			<?php elseif ( ! $gruppo['link'] && current_user_can( 'edit_post', get_the_ID() ) ) : ?>
				<?php // Promemoria solo per chi modifica la pagina ?>
				<p class="team-promemoria"><?php esc_html_e( 'Per mostrare i lavori aggiungi un blocco Galleria nel testo della pagina: la prima immagine diventa quella grande. Ogni immagine con testo alternativo e didascalia con il credito.', 'moi' ); ?></p>
			<?php endif; ?>
		</section>

		<?php
		/*
		 * 3. PERSONE, STRUMENTI, CURA (fascia sole): docente, persone del team, una frase
		 * sul lavoro e gli strumenti. Le persone vengono dall'elenco "persone" della pagina
		 * (una riga per persona) o, finché manca, dall'elenco $team; senza nomi, una riga di attesa.
		 * Con l'immagine in evidenza, la foto del team accanto (da 1024px).
		 */
		$con_foto = has_post_thumbnail();
		?>
		<section class="fascia fascia-sole" aria-labelledby="persone-titolo">
			<h2 class="fascia-titolo" id="persone-titolo"><?php esc_html_e( 'Le persone e il loro lavoro', 'moi' ); ?></h2>
			<div class="row g-4">
				<div class="<?php echo $con_foto ? 'col-lg-5' : 'col-lg-8'; ?>">
					<p class="fascia-occhiello">
						<?php if ( $gruppo['docente'] ) : ?>
							<?php esc_html_e( 'Docente', 'moi' ); ?><span aria-hidden="true"> · </span><?php echo esc_html( $gruppo['docente'] ); ?>
						<?php else : ?>
							<?php esc_html_e( 'Coordinamento', 'moi' ); ?>
						<?php endif; ?>
					</p>

					<?php if ( $persone ) : ?>
						<ul class="team-squadra list-unstyled">
							<?php foreach ( $persone as $persona ) : ?>
								<li><?php echo esc_html( $persona[0] ); ?><?php echo $persona[1] ? '<span class="team-squadra-ruolo"> · ' . esc_html( $persona[1] ) . '</span>' : ''; ?></li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<p class="fascia-intro">
							<?php
							/* translators: %s: nome del team */
							echo esc_html( sprintf( __( 'Le persone del %s', 'moi' ), $gruppo['nome'] ) );
							?>
						</p>
						<?php if ( current_user_can( 'edit_post', get_the_ID() ) ) : ?>
							<?php // Promemoria solo per chi modifica la pagina ?>
							<p class="team-promemoria"><?php esc_html_e( 'Per i nomi aggiungi nel testo della pagina un elenco puntato con la classe CSS “persone” (Avanzate > Classi CSS aggiuntive): una riga per persona, “Nome Cognome · ruolo”.', 'moi' ); ?></p>
						<?php endif; ?>
					<?php endif; ?>

					<p class="fascia-intro"><?php echo esc_html( $gruppo['cura'] ); ?></p>

					<dl class="team-strumenti mb-0">
						<dt class="fascia-occhiello"><?php echo $gruppo['link'] ? esc_html__( 'Strumenti', 'moi' ) : esc_html__( 'Cosa realizziamo', 'moi' ); ?></dt>
						<dd class="mb-0"><?php echo esc_html( $gruppo['link'] ? $gruppo['strumenti'] : $gruppo['uscite'] ); ?></dd>
					</dl>
				</div>

				<?php if ( $con_foto ) : ?>
					<?php
					$foto_id    = get_post_thumbnail_id();
					$foto_alt   = get_post_meta( $foto_id, '_wp_attachment_image_alt', true );
					$didascalia = wp_get_attachment_caption( $foto_id );
					?>
					<div class="col-lg-7">
						<figure class="mb-0">
							<?php
							the_post_thumbnail(
								'large',
								array(
									'class'   => 'team-foto d-block w-100',
									'sizes'   => '(min-width: 1024px) 58vw, 100vw',
									'alt'     => $foto_alt ? $foto_alt : sprintf( /* translators: %s: nome del team */ __( '%s al lavoro durante la settimana dei workshop', 'moi' ), $gruppo['nome'] ),
									'loading' => 'lazy',
								)
							);
							?>
							<?php if ( $didascalia ) : ?>
								<figcaption class="team-didascalia"><span class="team-didascalia-titolo"><?php echo esc_html( $didascalia ); ?></span></figcaption>
							<?php endif; ?>
						</figure>
					</div>
				<?php endif; ?>
			</div>
		</section>

	<?php endif; ?>

	<?php
	/*
	 * 4. IN PAROLE NOSTRE (fascia rosa): il testo della pagina, scritto dal team in bacheca.
	 * Titoli dentro il testo: H3. La prima galleria e l'elenco "persone" sono già usati sopra:
	 * qui un filtro li toglie (solo durante questa stampa), così non si ripetono.
	 * Pagina senza testo: una frase che dice cosa arriverà.
	 */
	$nascondi_blocchi = function ( $html, $blocco ) use ( &$galleria_saltata ) {
		$classi = isset( $blocco['attrs']['className'] ) ? $blocco['attrs']['className'] : '';
		if ( 'core/gallery' === $blocco['blockName'] && ! $galleria_saltata ) {
			$galleria_saltata = true;
			return '';
		}
		if ( 'core/list' === $blocco['blockName'] && preg_match( '/(^|\s)persone(\s|$)/', $classi ) ) {
			return '';
		}
		return $html;
	};
	$galleria_saltata = false;
	?>
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php
		add_filter( 'render_block', $nascondi_blocchi, 10, 2 );
		$testo_pagina     = trim( wp_strip_all_tags( apply_filters( 'the_content', get_the_content() ) ) );
		$galleria_saltata = false;
		?>
		<section class="fascia fascia-rosa" aria-labelledby="parole-titolo">
			<h2 class="fascia-titolo" id="parole-titolo"><?php esc_html_e( 'Il lavoro, da vicino', 'moi' ); ?></h2>
			<?php if ( $testo_pagina ) : ?>
				<div class="pagina-contenuto team-contenuto">
					<?php the_content(); ?>
				</div>
			<?php else : ?>
				<p class="fascia-intro mb-0"><?php esc_html_e( 'Le esperienze dei workshop si ritrovano nei racconti, nelle immagini e nei materiali raccolti dalla redazione.', 'moi' ); ?></p>
			<?php endif; ?>
		</section>
		<?php remove_filter( 'render_block', $nascondi_blocchi, 10 ); ?>
	<?php endwhile; ?>

	<?php // 5. CONTINUA IN REDAZIONE (bianco): il bottone per tornare a tutti i team ?>
	<section class="fascia" aria-labelledby="continua-titolo">
		<h2 class="fascia-titolo" id="continua-titolo"><?php esc_html_e( 'Incontra gli altri team', 'moi' ); ?></h2>
		<a class="bottone-pieno" href="<?php echo esc_url( $link_redazione . '#team' ); ?>"><?php esc_html_e( 'Tutti i team', 'moi' ); ?></a>
	</section>

	<?php // TORNA SU: lo stesso della Home (CSS e JS sezione HOME) ?>
	<a class="torna-su" href="#page" aria-label="<?php esc_attr_e( 'Torna all’inizio della pagina', 'moi' ); ?>">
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
