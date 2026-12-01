<?php
/**
 * Template Name: MOI Team
 * Template Post Type: page
 *
 * COSA FA: la pagina di un team della redazione (figlia della pagina "Redazione"):
 * Team Copy, Social, Video, Motion, Web e Supervisori. Il team si sceglie dallo slug
 * della pagina: team-copy, team-social, team-video, team-motion, team-web, team-supervisori.
 * Blocchi: intestazione bordeaux, 3 o 4 "composizioni" (media grande e testo accanto,
 * a lati alterni), il nostro lavoro (testo della pagina), galleria, racconti del team, gli altri team.
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1024px le composizioni affiancate).
 *
 * CONTENUTI DALLA BACHECA (Pagine > Redazione > Team ...), senza toccare il codice:
 * - il testo della pagina (the_content) è la sezione "Il nostro lavoro": paragrafi, titoli H3,
 *   immagini e un blocco Galleria (con didascalie: il credito va nella didascalia);
 * - l'immagine in evidenza è la foto della composizione "Il team al lavoro"
 *   (alt e didascalia dalla libreria media). Finché manca, al suo posto c'è "Foto in arrivo".
 * Le composizioni (titoli, testi brevi, media) sono scritte qui sotto, nell'elenco $team:
 * sono impaginate con cura e restano uguali per tutti; i testi fissi si traducono con il file .po.
 * Media del team Motion: img/team-motion/ (versioni web dei file del team, WebP, MP4 e WebM).
 *
 * CSS: css/custom.css, sezione "TEAM · Sottopagine dei team" (classi team-...)
 * e le classi delle pagine e della Home (pagina-intestazione, home-sezione, home-sezione-titolo,
 * pagina-contenuto, pagina-team-link, card-racconto, torna-su).
 * JS: js/custom.js, sezione "TEAM" (video del ledwall: parte solo se il movimento è libero).
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

/*
 * I SEI TEAM. La chiave è lo slug della pagina senza "team-" e dà l'icona (img/team-copy.svg ...).
 * "workshop" = slug del racconto del team (un workshop), se c'è.
 * "composizioni" = i blocchi media + testo, nell'ordine in cui si vedono:
 *   titolo, testo, nota (riga piccola, facoltativa), lato del media (sinistra, destra, larga),
 *   media: video (ledwall), trittico, foto (immagine in evidenza), oppure una composizione
 *   animata di moduli: griglia, nastro-verticale, nastro-orizzontale, righe, spunta;
 *   fondo del riquadro animato: sabbia, giallo, arancio, bordeaux;
 *   moduli: i file SVG di img/ (senza .svg) che compongono griglia e nastri.
 * "galleria" = immagini del tema (file in img/, misure, alt, didascalia): se è vuota
 *   la galleria mostra tre riquadri "Foto in arrivo", finché il team non aggiunge
 *   un blocco Galleria nel testo della pagina.
 */
$foto_team = array(
	'titolo' => __( 'Il team al lavoro', 'moi' ),
	'testo'  => __( 'Le persone dietro il racconto, durante la settimana dei workshop.', 'moi' ),
	'nota'   => '',
	'lato'   => 'sinistra',
	'media'  => 'foto',
);

$team = array(
	'copy'        => array(
		'nome'         => __( 'Team Copy', 'moi' ),
		'intro'        => __( 'Scriviamo interviste, racconti e testi del sito, in italiano e in inglese.', 'moi' ),
		'workshop'     => 'matter-of-identity-team-copy',
		'composizioni' => array(
			array(
				'titolo' => __( 'Dalla voce alla pagina', 'moi' ),
				'testo'  => __( 'In aula prendiamo appunti, poi intervistiamo docenti e studenti. Ogni citazione è registrata e verificata prima di diventare testo.', 'moi' ),
				'nota'   => '',
				'lato'   => 'sinistra',
				'media'  => 'righe',
				'fondo'  => 'giallo',
			),
			array(
				'titolo' => __( 'Due lingue, un solo racconto', 'moi' ),
				'testo'  => __( 'Scriviamo in italiano e riscriviamo in inglese: non parola per parola, ma lo stesso racconto per chi legge in un’altra lingua.', 'moi' ),
				'nota'   => '',
				'lato'   => 'destra',
				'media'  => 'griglia',
				'fondo'  => 'sabbia',
				'moduli' => array( 'tema-05', 'team-copy', 'tema-02', 'tema-09', 'tema-04', 'tema-07', 'tema-02', 'team-copy', 'tema-05' ),
			),
			$foto_team,
		),
		'galleria'     => array(),
	),
	'social'      => array(
		'nome'         => __( 'Team Social', 'moi' ),
		'intro'        => __( 'Portiamo i racconti su Instagram e TikTok e riportiamo le persone sul sito.', 'moi' ),
		'workshop'     => 'matter-of-identity-team-social',
		'composizioni' => array(
			array(
				'titolo' => __( 'Dal workshop al feed', 'moi' ),
				'testo'  => __( 'Ogni giorno scegliamo i momenti da portare sui social: storie verticali, caroselli e video brevi, sempre con un link al racconto completo.', 'moi' ),
				'nota'   => '',
				'lato'   => 'sinistra',
				'media'  => 'nastro-verticale',
				'fondo'  => 'bordeaux',
				'moduli' => array( 'team-social', 'tema-03', 'tema-08', 'tema-10' ),
			),
			array(
				'titolo' => __( 'Un ritmo riconoscibile', 'moi' ),
				'testo'  => __( 'I moduli dell’identità diventano la griglia dei post: chi scorre riconosce MOI prima ancora di leggere.', 'moi' ),
				'nota'   => '',
				'lato'   => 'destra',
				'media'  => 'griglia',
				'fondo'  => 'sabbia',
				'moduli' => array( 'tema-08', 'tema-03', 'tema-01', 'tema-06', 'team-social', 'tema-09', 'tema-10', 'tema-07', 'tema-08' ),
			),
			$foto_team,
		),
		'galleria'     => array(),
	),
	'video'       => array(
		'nome'         => __( 'Team Video', 'moi' ),
		'intro'        => __( 'Riprendiamo, montiamo e sottotitoliamo i video dei workshop.', 'moi' ),
		'workshop'     => 'matter-of-identity-team-video',
		'composizioni' => array(
			array(
				'titolo' => __( 'Riprendere senza disturbare', 'moi' ),
				'testo'  => __( 'Seguiamo i workshop con camere leggere e microfoni discreti: il lavoro in aula viene prima della ripresa.', 'moi' ),
				'nota'   => '',
				'lato'   => 'sinistra',
				'media'  => 'nastro-orizzontale',
				'fondo'  => 'bordeaux',
				'moduli' => array( 'team-video', 'tema-04', 'tema-02', 'tema-06' ),
			),
			array(
				'titolo' => __( 'Sottotitoli, sempre', 'moi' ),
				'testo'  => __( 'Ogni video ha i sottotitoli in italiano e in inglese e una trascrizione: si guarda anche senza audio e nessuno resta fuori.', 'moi' ),
				'nota'   => '',
				'lato'   => 'destra',
				'media'  => 'righe',
				'fondo'  => 'sabbia',
			),
			$foto_team,
		),
		'galleria'     => array(),
	),
	'motion'      => array(
		'nome'         => __( 'Team Motion', 'moi' ),
		'intro'        => __( 'Animiamo il titolo, i moduli e il ledwall di MOI 2026.', 'moi' ),
		'workshop'     => 'matter-of-identity-team-motion',
		'composizioni' => array(
			array(
				'titolo' => __( 'Il ledwall', 'moi' ),
				'testo'  => __( 'Tredici moduli disegnati in Illustrator, animati in After Effects e ripetuti su una griglia: quadrati, croci e diamanti si accendono a ondate intorno al titolo di MOI.', 'moi' ),
				'nota'   => __( 'Ledwall 1536 × 512 pixel, 25 fotogrammi al secondo. Qui un estratto di 6 secondi, senza audio.', 'moi' ),
				'lato'   => 'larga',
				'media'  => 'video',
			),
			array(
				'titolo' => __( 'Il trittico', 'moi' ),
				'testo'  => __( 'Tre poster verticali che, uno accanto all’altro, diventano un’immagine sola: lo stesso campo di moduli del ledwall, con il titolo e le date.', 'moi' ),
				'nota'   => __( 'Tre tavole 1080 × 1350 pixel.', 'moi' ),
				'lato'   => 'sinistra',
				'media'  => 'trittico',
			),
			array(
				'titolo' => __( 'La curva del movimento', 'moi' ),
				'testo'  => __( 'Tutte le animazioni del sito usano la nostra curva: parte piano, accelera e si posa con calma. Questi moduli si muovono con lei.', 'moi' ),
				'nota'   => __( 'Curva cubic-bezier(0.66, 0, 0.34, 1).', 'moi' ),
				'lato'   => 'destra',
				'media'  => 'griglia',
				'fondo'  => 'bordeaux',
				'moduli' => array( 'tema-01', 'tema-04', 'tema-10', 'tema-07', 'team-motion', 'tema-03', 'tema-02', 'tema-09', 'tema-05' ),
			),
			$foto_team,
		),
		// Le versioni web dei file del team (img/team-motion/), con alt e didascalia
		'galleria'     => array(
			array( 'team-motion/numero-1.webp', 1200, 1200, __( 'Il numero 1 in bordeaux su un campo chiaro di piccoli moduli colorati', 'moi' ), __( 'Numero 1', 'moi' ) ),
			array( 'team-motion/numero-2.webp', 1200, 1200, __( 'Il numero 2 in rosso lampone su un campo chiaro di moduli', 'moi' ), __( 'Numero 2', 'moi' ) ),
			array( 'team-motion/numero-3.webp', 1200, 1200, __( 'Il numero 3 in corallo su un campo chiaro di moduli', 'moi' ), __( 'Numero 3', 'moi' ) ),
			array( 'team-motion/numero-4.webp', 1200, 1200, __( 'Il numero 4 in arancio su un campo chiaro di moduli', 'moi' ), __( 'Numero 4', 'moi' ) ),
			array( 'team-motion/numero-5.webp', 1200, 1200, __( 'Il numero 5 in giallo su un campo chiaro di moduli', 'moi' ), __( 'Numero 5', 'moi' ) ),
			array( 'team-motion/profilo.webp', 800, 800, __( 'Moduli rosa, arancio e verde acqua su fondo bordeaux, ritagliati in un quadrato', 'moi' ), __( 'Immagine del profilo social', 'moi' ) ),
			array( 'team-motion/prova-ledwall.webp', 1200, 400, __( 'Il titolo Matter of Identity 2026 su un campo bordeaux di moduli colorati, in formato panoramico', 'moi' ), __( 'Prova di impaginazione del ledwall', 'moi' ) ),
		),
	),
	'web'         => array(
		'nome'         => __( 'Team Web', 'moi' ),
		'intro'        => __( 'Progettiamo e sviluppiamo il sito in WordPress, accessibile e mobile first.', 'moi' ),
		'workshop'     => 'matter-of-identity-team-web',
		'composizioni' => array(
			array(
				'titolo' => __( 'Un sito fatto di moduli', 'moi' ),
				'testo'  => __( 'Il sito è un tema WordPress costruito su Bootstrap: ogni pagina è una griglia di moduli, come il poster di MOI.', 'moi' ),
				'nota'   => '',
				'lato'   => 'sinistra',
				'media'  => 'griglia',
				'fondo'  => 'arancio',
				'moduli' => array( 'tema-03', 'tema-09', 'tema-06', 'tema-01', 'team-web', 'tema-08', 'tema-06', 'tema-04', 'tema-03' ),
			),
			array(
				'titolo' => __( 'Accessibile da subito', 'moi' ),
				'testo'  => __( 'Contrasti, focus visibile, bersagli di 44 pixel, movimento che si ferma: le regole di accessibilità le scriviamo prima del codice, non dopo.', 'moi' ),
				'nota'   => '',
				'lato'   => 'destra',
				'media'  => 'righe',
				'fondo'  => 'bordeaux',
			),
			$foto_team,
		),
		'galleria'     => array(),
	),
	'supervisori' => array(
		'nome'         => __( 'Team Supervisori', 'moi' ),
		'intro'        => __( 'Seguiamo la redazione e approviamo ogni pubblicazione.', 'moi' ),
		'workshop'     => '',
		'composizioni' => array(
			array(
				'titolo' => __( 'Rileggere prima di pubblicare', 'moi' ),
				'testo'  => __( 'Ogni racconto passa da noi prima di andare online: controlliamo fatti, nomi, crediti, testi alternativi e sottotitoli.', 'moi' ),
				'nota'   => '',
				'lato'   => 'sinistra',
				'media'  => 'spunta',
				'fondo'  => 'sabbia',
			),
			array(
				'titolo' => __( 'Accompagnare la redazione', 'moi' ),
				'testo'  => __( 'Seguiamo i cinque team per tutta la settimana: aiutiamo a scegliere, a tagliare e a tenere insieme un racconto solo.', 'moi' ),
				'nota'   => '',
				'lato'   => 'destra',
				'media'  => 'griglia',
				'fondo'  => 'giallo',
				'moduli' => array( 'team-copy', 'tema-05', 'team-social', 'tema-09', 'team-supervisori', 'tema-09', 'team-video', 'tema-05', 'team-web' ),
			),
			$foto_team,
		),
		'galleria'     => array(),
	),
);

// Quale team mostra questa pagina: lo slug senza "team-" (team-motion → motion)
$chiave = preg_replace( '/^team-/', '', get_post_field( 'post_name', get_the_ID() ) );
$gruppo = isset( $team[ $chiave ] ) ? $team[ $chiave ] : null;

// La pagina "Redazione" (la madre): per il link "Tutta la redazione" e per gli altri team
$redazione       = get_page_by_path( 'redazione' );
$link_redazione  = $redazione ? get_permalink( $redazione ) : home_url( '/' );
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus).
// <main>: il contenuto principale della pagina, per chi si muove tra le zone con il lettore di schermo
?>
<main class="wrapper template-team p-0" id="content" tabindex="-1">

	<?php
	/*
	 * INTESTAZIONE: la stessa della Redazione (fondo bordeaux, CSS sezione PAGINE).
	 * Occhiello, nome del team con la sua icona (l'unico H1), una frase, il link per tornare alla Redazione.
	 */
	?>
	<section class="pagina-intestazione position-relative overflow-hidden">
		<p class="pagina-intestazione-occhiello"><?php esc_html_e( 'Redazione · Team', 'moi' ); ?></p>
		<h1 class="pagina-intestazione-titolo team-titolo d-flex align-items-center">
			<?php if ( $gruppo ) : ?>
				<?php // L'icona del team: solo decorazione, il nome è scritto accanto ?>
				<img class="team-titolo-icona flex-shrink-0"
					src="<?php echo esc_url( $cartella_img . '/team-' . $chiave . '.svg' ); ?>"
					alt="" width="56" height="56">
				<span><?php echo esc_html( $gruppo['nome'] ); ?></span>
			<?php else : ?>
				<span><?php the_title(); ?></span>
			<?php endif; ?>
		</h1>
		<?php if ( $gruppo ) : ?>
			<p class="pagina-intestazione-intro"><?php echo esc_html( $gruppo['intro'] ); ?></p>
		<?php endif; ?>
		<p class="mb-0">
			<a class="team-torna" href="<?php echo esc_url( $link_redazione ); ?>">
				<span aria-hidden="true">←</span> <?php esc_html_e( 'Tutta la redazione', 'moi' ); ?>
			</a>
		</p>

		<?php // I moduli: solo decorazione (alt vuoto), come nella Redazione ?>
		<picture class="pagina-intestazione-sfondo">
			<source media="(min-width: 1200px)" srcset="<?php echo esc_url( $cartella_img . '/intestazione-campo.png' ); ?>" width="480" height="320">
			<img class="pagina-intestazione-campo"
				src="<?php echo esc_url( $cartella_img . '/intestazione-campo-mobile.png' ); ?>"
				alt="" width="390" height="72">
		</picture>
	</section>

	<?php
	/*
	 * LE COMPOSIZIONI: media grande e testo accanto.
	 * Telefono e tablet: il media da bordo a bordo, il testo sotto.
	 * Da 1024px: media 7 colonne e testo 5 (circa 60/40), a lati alterni ("sinistra" e "destra");
	 * "larga": il media occupa tutta la larghezza e il testo va sotto, in due colonne.
	 */
	?>
	<?php if ( $gruppo ) : ?>
		<?php foreach ( $gruppo['composizioni'] as $numero => $composizione ) : ?>
			<?php
			$id_titolo  = 'composizione-' . ( $numero + 1 );
			$larga      = 'larga' === $composizione['lato'];
			$media      = $composizione['media'];
			$animata    = in_array( $media, array( 'griglia', 'nastro-verticale', 'nastro-orizzontale', 'righe', 'spunta' ), true );
			$fondo      = isset( $composizione['fondo'] ) ? $composizione['fondo'] : 'sabbia';
			$moduli     = isset( $composizione['moduli'] ) ? $composizione['moduli'] : array();
			?>
			<section class="team-composizione<?php echo $larga ? ' team-composizione-larga' : ''; ?>" aria-labelledby="<?php echo esc_attr( $id_titolo ); ?>">
				<div class="row g-0 align-items-center">

					<?php // IL MEDIA: a destra da 1024px se il lato è "destra" (order-lg-2) ?>
					<div class="team-composizione-media <?php echo $larga ? 'col-12' : 'col-lg-7'; ?><?php echo 'destra' === $composizione['lato'] ? ' order-lg-2' : ''; ?>">

						<?php if ( 'video' === $media ) : ?>
							<?php
							/*
							 * VIDEO DEL LEDWALL: muto e in loop. Niente "autoplay" scritto qui: lo fa partire
							 * js/custom.js (sezione TEAM) solo se il movimento è libero, toglie i controlli del browser,
							 * mostra il bottone Pausa/Riproduci e nasconde il video ai lettori di schermo
							 * (aria-hidden: è decorativo, il testo accanto lo racconta).
							 * Senza JavaScript restano i controlli del browser, il poster e il nome del video.
							 */
							?>
							<div class="team-video position-relative">
								<video class="team-video-file d-block w-100" muted loop playsinline controls preload="metadata"
									poster="<?php echo esc_url( $cartella_img . '/team-motion/ledwall-poster.webp' ); ?>"
									width="1280" height="426" aria-label="<?php esc_attr_e( 'Animazione del ledwall di MOI 2026, senza audio', 'moi' ); ?>">
									<source src="<?php echo esc_url( $cartella_img . '/team-motion/ledwall.webm' ); ?>" type="video/webm">
									<source src="<?php echo esc_url( $cartella_img . '/team-motion/ledwall.mp4' ); ?>" type="video/mp4">
								</video>
								<?php // Pausa e riproduci (WCAG 2.2.2): il bottone lo mostra JS, insieme alle sue due scritte ?>
								<button class="team-video-bottone" type="button" hidden
									data-testo-pausa="<?php esc_attr_e( 'Pausa', 'moi' ); ?>"
									data-testo-riproduci="<?php esc_attr_e( 'Riproduci', 'moi' ); ?>"
									data-etichetta-pausa="<?php esc_attr_e( 'Pausa: animazione del ledwall', 'moi' ); ?>"
									data-etichetta-riproduci="<?php esc_attr_e( 'Riproduci: animazione del ledwall', 'moi' ); ?>">
									<?php esc_html_e( 'Riproduci', 'moi' ); ?>
								</button>
							</div>

						<?php elseif ( 'trittico' === $media ) : ?>
							<?php // IL TRITTICO: tre poster affiancati, un po' sfalsati come appesi a un muro ?>
							<figure class="team-trittico mb-0">
								<div class="team-trittico-tavole d-flex">
									<img src="<?php echo esc_url( $cartella_img . '/team-motion/trittico-1.webp' ); ?>" width="960" height="1200" loading="lazy"
										alt="<?php esc_attr_e( 'Prima tavola: le scritte Intensive Workshop su un campo bordeaux di moduli colorati', 'moi' ); ?>">
									<img src="<?php echo esc_url( $cartella_img . '/team-motion/trittico-2.webp' ); ?>" width="960" height="1200" loading="lazy"
										alt="<?php esc_attr_e( 'Seconda tavola: le date 30 novembre – 4 dicembre 2026 tra i moduli', 'moi' ); ?>">
									<img src="<?php echo esc_url( $cartella_img . '/team-motion/trittico-3.webp' ); ?>" width="960" height="1200" loading="lazy"
										alt="<?php esc_attr_e( 'Terza tavola: il titolo Matter of Identity e il logo NABA tra i moduli', 'moi' ); ?>">
								</div>
								<figcaption class="team-didascalia"><?php esc_html_e( 'Il trittico per i social · Team Motion', 'moi' ); ?></figcaption>
							</figure>

						<?php elseif ( 'foto' === $media ) : ?>
							<?php
							// LA FOTO DEL TEAM: l'immagine in evidenza della pagina (alt e didascalia dalla libreria media)
							if ( has_post_thumbnail() ) :
								$foto_id    = get_post_thumbnail_id();
								$foto_alt   = get_post_meta( $foto_id, '_wp_attachment_image_alt', true );
								$didascalia = wp_get_attachment_caption( $foto_id );
								?>
								<figure class="team-foto mb-0">
									<?php
									the_post_thumbnail(
										'large',
										array(
											'class'   => 'team-foto-immagine d-block w-100',
											'sizes'   => '(min-width: 1024px) 58vw, 100vw',
											'alt'     => $foto_alt ? $foto_alt : __( 'Il team al lavoro durante la settimana dei workshop', 'moi' ),
											'loading' => 'lazy',
										)
									);
									?>
									<?php if ( $didascalia ) : ?>
										<figcaption class="team-didascalia"><?php echo esc_html( $didascalia ); ?></figcaption>
									<?php endif; ?>
								</figure>
							<?php else : ?>
								<?php // Segnaposto scritto (niente testo dentro un'immagine): lo vede chi visita ?>
								<div class="team-segnaposto d-flex flex-column align-items-center justify-content-center text-center">
									<p class="team-segnaposto-titolo"><?php esc_html_e( 'Foto in arrivo', 'moi' ); ?></p>
									<?php if ( current_user_can( 'edit_post', get_the_ID() ) ) : ?>
										<?php // Promemoria solo per chi modifica la pagina ?>
										<p class="team-segnaposto-nota"><?php esc_html_e( 'Aggiungi la foto come immagine in evidenza della pagina, con testo alternativo e didascalia.', 'moi' ); ?></p>
									<?php endif; ?>
								</div>
							<?php endif; ?>

						<?php elseif ( $animata ) : ?>
							<?php
							/*
							 * COMPOSIZIONE ANIMATA di moduli (solo decorazione: aria-hidden e alt vuoti).
							 * Si muove solo con transform e opacity, con la curva var(--moi-curva);
							 * con "Ferma movimento" o "riduci movimento" resta ferma nella sua posa finale.
							 * --i = ordine per far partire i moduli uno dopo l'altro.
							 */
							?>
							<div class="team-moduli team-moduli-<?php echo esc_attr( $media ); ?> team-fondo-<?php echo esc_attr( $fondo ); ?>" aria-hidden="true">
								<?php if ( 'griglia' === $media ) : ?>
									<?php foreach ( $moduli as $i => $file ) : ?>
										<img class="team-modulo" src="<?php echo esc_url( $cartella_img . '/' . $file . '.svg' ); ?>" alt="" width="96" height="96" loading="lazy" style="--i:<?php echo (int) $i; ?>">
									<?php endforeach; ?>

								<?php elseif ( 0 === strpos( $media, 'nastro' ) ) : ?>
									<?php // Il nastro: i moduli tre volte di fila, così riempie sempre il riquadro e il giro ricomincia senza salti ?>
									<div class="team-nastro d-flex">
										<?php foreach ( array_merge( $moduli, $moduli, $moduli ) as $file ) : ?>
											<img class="team-modulo" src="<?php echo esc_url( $cartella_img . '/' . $file . '.svg' ); ?>" alt="" width="96" height="96" loading="lazy">
										<?php endforeach; ?>
									</div>

								<?php elseif ( 'righe' === $media ) : ?>
									<?php // Righe di testo astratte (come l'icona del team Copy) che si scrivono una dopo l'altra ?>
									<?php foreach ( array( 100, 84, 92, 56, 100, 72 ) as $i => $lunghezza ) : ?>
										<span class="team-riga" style="--i:<?php echo (int) $i; ?>; --lunghezza:<?php echo (int) $lunghezza; ?>%"></span>
									<?php endforeach; ?>

								<?php elseif ( 'spunta' === $media ) : ?>
									<?php // Una spunta fatta di cinque quadrati (come l'icona dei Supervisori), che saltano uno dopo l'altro ?>
									<?php for ( $i = 0; $i < 5; $i++ ) : ?>
										<span class="team-quadrato" style="--i:<?php echo (int) $i; ?>"></span>
									<?php endfor; ?>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>

					<?php
					// IL TESTO: numero (solo decorazione), titolo H2, frase e nota piccola.
					// Composizione "larga": da 1024px titolo a sinistra e frase a destra (griglia in custom.css)
					?>
					<div class="team-composizione-testo <?php echo $larga ? 'col-12' : 'col-lg-5'; ?>">
						<div class="team-composizione-capo">
							<p class="team-composizione-numero" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero + 1 ) ); ?></p>
							<h2 class="home-sezione-titolo" id="<?php echo esc_attr( $id_titolo ); ?>"><?php echo esc_html( $composizione['titolo'] ); ?></h2>
						</div>
						<div class="team-composizione-corpo">
							<p class="team-composizione-frase"><?php echo esc_html( $composizione['testo'] ); ?></p>
							<?php if ( $composizione['nota'] ) : ?>
								<p class="team-composizione-nota"><?php echo esc_html( $composizione['nota'] ); ?></p>
							<?php endif; ?>
						</div>
					</div>

				</div>
			</section>
		<?php endforeach; ?>
	<?php endif; ?>

	<?php
	/*
	 * IL NOSTRO LAVORO: il testo della pagina, scritto dal team in bacheca.
	 * Titoli dentro il testo: H3 (l'H2 è "Il nostro lavoro"). Se c'è un blocco Galleria, si vede qui.
	 * Pagina senza testo: chi visita non vede la sezione, chi modifica vede un promemoria.
	 */
	?>
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php if ( get_the_content() ) : ?>
			<section class="home-sezione home-sezione-sabbia pagina-sezione team-lavoro" aria-labelledby="lavoro-titolo">
				<h2 class="home-sezione-titolo mb-4" id="lavoro-titolo"><?php esc_html_e( 'Il nostro lavoro', 'moi' ); ?></h2>
				<div class="pagina-contenuto team-contenuto">
					<?php the_content(); ?>
				</div>
			</section>
		<?php elseif ( current_user_can( 'edit_post', get_the_ID() ) ) : ?>
			<section class="home-sezione home-sezione-sabbia pagina-sezione team-lavoro" aria-labelledby="lavoro-titolo">
				<h2 class="home-sezione-titolo mb-4" id="lavoro-titolo"><?php esc_html_e( 'Il nostro lavoro', 'moi' ); ?></h2>
				<p class="mb-0"><?php esc_html_e( 'Scrivi qui il racconto del team: modifica il testo della pagina in bacheca.', 'moi' ); ?></p>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>

	<?php
	/*
	 * GALLERIA: i lavori del team con alt e didascalia (credito: il team).
	 * Telefono: due colonne; da 768px tre. Le immagini panoramiche occupano tutta la riga.
	 * Team senza materiale: tre riquadri "Foto in arrivo", finché nel testo della pagina
	 * non c'è un blocco Galleria (allora la galleria è quella del team, nella sezione sopra).
	 */
	$galleria_tema = $gruppo ? $gruppo['galleria'] : array();
	?>
	<?php if ( $gruppo && ( $galleria_tema || ! has_block( 'gallery' ) ) ) : ?>
		<section class="home-sezione pagina-sezione team-galleria-sezione" aria-labelledby="galleria-titolo">
			<h2 class="home-sezione-titolo" id="galleria-titolo"><?php esc_html_e( 'Dal nostro lavoro', 'moi' ); ?></h2>
			<p class="pagina-intro"><?php echo $galleria_tema ? esc_html__( 'Le immagini preparate dal team per MOI 2026.', 'moi' ) : esc_html__( 'Le immagini del team arriveranno durante la settimana dei workshop.', 'moi' ); ?></p>

			<ul class="team-galleria list-unstyled mb-0">
				<?php if ( $galleria_tema ) : ?>
					<?php foreach ( $galleria_tema as $immagine ) : ?>
						<?php list( $file, $larghezza, $altezza, $alt, $didascalia ) = $immagine; ?>
						<?php // Immagine più larga che alta (panoramica): occupa tutta la riga ?>
						<li class="<?php echo $larghezza > $altezza ? 'team-galleria-larga' : ''; ?>">
							<figure class="mb-0">
								<img class="team-galleria-immagine d-block w-100" src="<?php echo esc_url( $cartella_img . '/' . $file ); ?>"
									width="<?php echo (int) $larghezza; ?>" height="<?php echo (int) $altezza; ?>"
									alt="<?php echo esc_attr( $alt ); ?>" loading="lazy">
								<figcaption class="team-didascalia"><?php echo esc_html( $didascalia ); ?> · <?php echo esc_html( $gruppo['nome'] ); ?></figcaption>
							</figure>
						</li>
					<?php endforeach; ?>
				<?php else : ?>
					<?php for ( $i = 0; $i < 3; $i++ ) : ?>
						<li>
							<div class="team-segnaposto team-segnaposto-galleria d-flex align-items-center justify-content-center text-center">
								<p class="team-segnaposto-titolo"><?php esc_html_e( 'Foto in arrivo', 'moi' ); ?></p>
							</div>
						</li>
					<?php endfor; ?>
				<?php endif; ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php
	/*
	 * RACCONTI DEL TEAM: la card del racconto del team (un workshop, snippets/card-workshop.php,
	 * la stessa della Home) e il link a tutti i racconti. Se il team non ha un racconto, una frase.
	 */
	$racconto_team = ( $gruppo && $gruppo['workshop'] ) ? get_page_by_path( $gruppo['workshop'], OBJECT, 'workshop' ) : null;
	?>
	<section class="home-sezione pagina-sezione team-racconti" aria-labelledby="racconti-titolo">
		<div class="home-racconti-testa d-flex flex-column flex-md-row justify-content-md-between align-items-md-center">
			<h2 class="home-sezione-titolo" id="racconti-titolo"><?php esc_html_e( 'Racconti del team', 'moi' ); ?></h2>
			<a class="home-racconti-tutti" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>">
				<?php esc_html_e( 'Tutti i racconti', 'moi' ); ?> <span aria-hidden="true">→</span>
			</a>
		</div>
		<?php if ( $racconto_team ) : ?>
			<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 g-md-4">
				<div class="col">
					<?php
					// La card legge il racconto come se fosse nel Loop, poi si torna alla pagina
					global $post;
					$post = $racconto_team; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					setup_postdata( $post );
					get_template_part( 'snippets/card-workshop' );
					wp_reset_postdata();
					?>
				</div>
			</div>
		<?php else : ?>
			<p class="pagina-intro mb-0"><?php esc_html_e( 'Il racconto di questo team arriverà dopo la settimana dei workshop.', 'moi' ); ?></p>
		<?php endif; ?>
	</section>

	<?php // GLI ALTRI TEAM: i link alle altre cinque pagine (stessi riquadri di "Chi racconta" nel Progetto) ?>
	<nav class="home-sezione home-sezione-sabbia pagina-sezione" aria-labelledby="altri-team-titolo">
		<h2 class="home-sezione-titolo mb-4" id="altri-team-titolo"><?php esc_html_e( 'Gli altri team', 'moi' ); ?></h2>
		<ul class="row row-cols-1 row-cols-md-3 row-cols-xl-5 g-3 list-unstyled mb-0">
			<?php foreach ( $team as $altra_chiave => $altro ) : ?>
				<?php
				if ( $altra_chiave === $chiave ) {
					continue;
				}
				// La pagina dell'altro team (redazione/team-...); se non c'è ancora, la Redazione con l'ancora del team
				$pagina_altro = get_page_by_path( 'redazione/team-' . $altra_chiave );
				$link_altro   = $pagina_altro ? get_permalink( $pagina_altro ) : $link_redazione . '#team-' . $altra_chiave;
				?>
				<li class="col">
					<a class="pagina-team-link d-flex align-items-center h-100" href="<?php echo esc_url( $link_altro ); ?>">
						<?php // L'icona del team: solo decorazione, il nome è scritto accanto ?>
						<img class="pagina-team-icona flex-shrink-0"
							src="<?php echo esc_url( $cartella_img . '/team-' . $altra_chiave . '.svg' ); ?>"
							alt="" width="24" height="24" loading="lazy">
						<span><?php echo esc_html( $altro['nome'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>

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
