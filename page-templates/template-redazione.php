<?php
/**
 * Template Name: MOI Redazione
 * Template Post Type: page
 *
 * COSA FA: la pagina "Chi siamo · Redazione", ricreata dal prototipo Figma
 * (Pagina · Redazione · mobile, tablet e desktop).
 * Blocchi: intestazione bordeaux, indice della pagina (ancore), i sei team,
 * foto di gruppo, come lavoriamo (tre passi), intelligenza artificiale, contatti.
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * Contenuti dalla bacheca: la foto di gruppo è l'immagine in evidenza della pagina
 * (alt e didascalia dalla libreria media); i contatti sono il testo della pagina (the_content).
 * CSS: css/custom.css, sezione "PAGINE" (classi pagina-..., card-team...)
 * e le classi della Home (home-sezione, home-sezione-sabbia, home-sezione-titolo, torna-su).
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

// I sei team della redazione, nell'ordine del prototipo.
// La chiave dà l'icona (img/team-copy.svg ...) e l'ancora (#team-copy);
// "workshop" è l'indirizzo del racconto del team (workshop ITA-31 ... ITA-35), se c'è.
$team = array(
	'copy'        => array(
		'nome'        => __( 'Team Copy', 'moi' ),
		'descrizione' => __( 'Scrive interviste, racconti e testi del sito in italiano e in inglese.', 'moi' ),
		'workshop'    => 'matter-of-identity-team-copy',
	),
	'social'      => array(
		'nome'        => __( 'Team Social', 'moi' ),
		'descrizione' => __( 'Porta i racconti su Instagram e TikTok e riporta le persone sul sito.', 'moi' ),
		'workshop'    => 'matter-of-identity-team-social',
	),
	'video'       => array(
		'nome'        => __( 'Team Video', 'moi' ),
		'descrizione' => __( 'Riprende, monta e sottotitola i video dei workshop.', 'moi' ),
		'workshop'    => 'matter-of-identity-team-video',
	),
	'motion'      => array(
		'nome'        => __( 'Team Motion', 'moi' ),
		'descrizione' => __( 'Anima il titolo, i moduli e le aperture dei video.', 'moi' ),
		'workshop'    => 'matter-of-identity-team-motion',
	),
	'web'         => array(
		'nome'        => __( 'Team Web', 'moi' ),
		'descrizione' => __( 'Progetta e sviluppa il sito in WordPress, accessibile e mobile first.', 'moi' ),
		'workshop'    => 'matter-of-identity-team-web',
	),
	'supervisori' => array(
		'nome'        => __( 'Team Supervisori', 'moi' ),
		'descrizione' => __( 'Docenti che seguono la redazione e approvano le pubblicazioni.', 'moi' ),
		'workshop'    => '',
	),
);
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus).
// <main>: il contenuto principale della pagina, per chi si muove tra le zone con il lettore di schermo
?>
<main class="wrapper template-redazione p-0" id="content" tabindex="-1">

	<?php
	/*
	 * INTESTAZIONE: fondo bordeaux, occhiello, titolo (l'unico H1) e frase di apertura.
	 * Il campo di moduli è solo decorazione: striscia in fondo su telefono e tablet,
	 * campo a destra del testo su desktop (da 1200px).
	 */
	?>
	<section class="pagina-intestazione position-relative overflow-hidden">
		<p class="pagina-intestazione-occhiello"><?php esc_html_e( 'MOI 2026 · Chi racconta', 'moi' ); ?></p>
		<h1 class="pagina-intestazione-titolo"><?php esc_html_e( 'Redazione', 'moi' ); ?></h1>
		<p class="pagina-intestazione-intro"><?php esc_html_e( 'Studenti e studentesse NABA raccontano i workshop di MOI 2026 con testi, foto, video e motion. Qui trovi chi siamo e come lavoriamo.', 'moi' ); ?></p>

		<?php // I moduli: solo decorazione (alt vuoto). Telefono e tablet: striscia 390 × 72; desktop: campo 480 × 320 ?>
		<picture class="pagina-intestazione-sfondo">
			<source media="(min-width: 1200px)" srcset="<?php echo esc_url( $cartella_img . '/intestazione-campo.png' ); ?>" width="480" height="320">
			<img class="pagina-intestazione-campo"
				src="<?php echo esc_url( $cartella_img . '/intestazione-campo-mobile.png' ); ?>"
				alt="" width="390" height="72">
		</picture>
	</section>

	<?php // INDICE DELLA PAGINA: link alle sezioni con un id (ancore) ?>
	<nav class="pagina-indice home-sezione-sabbia" aria-label="<?php esc_attr_e( 'In questa pagina', 'moi' ); ?>">
		<ul class="pagina-indice-voci list-unstyled d-flex flex-wrap mb-0">
			<li><a href="#team"><?php esc_html_e( 'Team', 'moi' ); ?></a></li>
			<li><a href="#metodo"><?php esc_html_e( 'Metodo', 'moi' ); ?></a></li>
			<li><a href="#intelligenza-artificiale"><?php esc_html_e( 'Intelligenza artificiale', 'moi' ); ?></a></li>
			<li><a href="#contatti"><?php esc_html_e( 'Contatti', 'moi' ); ?></a></li>
		</ul>
	</nav>

	<?php
	/*
	 * I TEAM: sei riquadri, ognuno con icona (decorativa), nome, cosa fa e link al racconto del team.
	 * Telefono: una colonna, icona accanto al testo. Tablet: due colonne.
	 * Desktop: tre colonne, icona sopra il nome.
	 */
	?>
	<section class="home-sezione home-sezione-sabbia pagina-sezione" id="team" aria-labelledby="team-titolo">
		<h2 class="home-sezione-titolo" id="team-titolo"><?php esc_html_e( 'I team', 'moi' ); ?></h2>
		<p class="pagina-intro"><?php esc_html_e( 'Sei gruppi, un solo racconto. Ogni team ha la sua icona, fatta di quadrati come i moduli dell’identità.', 'moi' ); ?></p>

		<ul class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 g-md-4 list-unstyled mb-0">
			<?php foreach ( $team as $chiave => $gruppo ) : ?>
				<?php
				// Il racconto del team (un workshop): se non c'è, il riquadro resta senza link
				$racconto_team = $gruppo['workshop'] ? get_page_by_path( $gruppo['workshop'], OBJECT, 'workshop' ) : null;
				?>
				<li class="col" id="team-<?php echo esc_attr( $chiave ); ?>">
					<article class="card-team d-flex h-100">
						<?php // L'icona del team: solo decorazione, il nome è sempre scritto accanto ?>
						<img class="card-team-icona flex-shrink-0"
							src="<?php echo esc_url( $cartella_img . '/team-' . $chiave . '.svg' ); ?>"
							alt="" width="56" height="56" loading="lazy">
						<div class="card-team-testi">
							<h3 class="card-team-nome"><?php echo esc_html( $gruppo['nome'] ); ?></h3>
							<p class="card-team-descrizione"><?php echo esc_html( $gruppo['descrizione'] ); ?></p>
							<?php if ( $racconto_team ) : ?>
								<a class="card-team-link" href="<?php echo esc_url( get_permalink( $racconto_team ) ); ?>">
									<?php esc_html_e( 'Il racconto del team', 'moi' ); ?><span class="visually-hidden">: <?php echo esc_html( $gruppo['nome'] ); ?></span>
									<span aria-hidden="true">→</span>
								</a>
							<?php endif; ?>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<?php
	/*
	 * FOTO DI GRUPPO: l'immagine in evidenza della pagina, in 16:9, con alt e didascalia
	 * dalla libreria media. Se manca, chi visita non vede la sezione;
	 * chi può modificare la pagina vede un riquadro che ricorda di aggiungerla.
	 */
	?>
	<?php if ( has_post_thumbnail() ) : ?>
		<?php
		$foto_id     = get_post_thumbnail_id();
		$foto_alt    = get_post_meta( $foto_id, '_wp_attachment_image_alt', true );
		$didascalia  = wp_get_attachment_caption( $foto_id );
		?>
		<section class="home-sezione home-sezione-sabbia pagina-sezione" aria-labelledby="foto-titolo">
			<h2 class="home-sezione-titolo mb-4" id="foto-titolo"><?php esc_html_e( 'La redazione al lavoro', 'moi' ); ?></h2>
			<figure class="pagina-foto mb-0">
				<?php
				// Alt dalla libreria media; se è vuoto, una descrizione di riserva
				the_post_thumbnail(
					'full',
					array(
						'class' => 'pagina-foto-immagine d-block w-100',
						'sizes' => '(min-width: 1200px) 1312px, 100vw',
						'alt'   => $foto_alt ? $foto_alt : __( 'La redazione di MOI 2026 al lavoro', 'moi' ),
					)
				);
				?>
				<?php if ( $didascalia ) : ?>
					<figcaption class="pagina-foto-didascalia"><?php echo esc_html( $didascalia ); ?></figcaption>
				<?php endif; ?>
			</figure>
		</section>
	<?php elseif ( current_user_can( 'edit_post', get_the_ID() ) ) : ?>
		<section class="home-sezione home-sezione-sabbia pagina-sezione" aria-labelledby="foto-titolo">
			<h2 class="home-sezione-titolo mb-4" id="foto-titolo"><?php esc_html_e( 'La redazione al lavoro', 'moi' ); ?></h2>
			<?php // Promemoria solo per chi modifica: chi visita non lo vede ?>
			<p class="pagina-foto-vuota d-flex align-items-center justify-content-center mb-0">
				<?php esc_html_e( 'Aggiungi la foto di gruppo come immagine in evidenza della pagina, con testo alternativo e didascalia.', 'moi' ); ?>
			</p>
		</section>
	<?php endif; ?>

	<?php
	/*
	 * COME LAVORIAMO: tre passi numerati, ognuno con una linea bordeaux sopra.
	 * Telefono e tablet: uno sotto l'altro, numero e titolo sulla stessa riga.
	 * Desktop: tre colonne, numero grande sopra il titolo.
	 */
	$passi = array(
		array( __( 'In aula', 'moi' ), __( 'Seguiamo il workshop: appunti, foto, riprese, domande al docente.', 'moi' ) ),
		array( __( 'Intervista e riprese', 'moi' ), __( 'Il team Copy intervista, i team Video e Social raccolgono immagini e clip.', 'moi' ) ),
		array( __( 'Revisione e pubblicazione', 'moi' ), __( 'I supervisori rileggono; controlliamo testi alternativi, sottotitoli e crediti prima di pubblicare.', 'moi' ) ),
	);
	?>
	<section class="home-sezione home-sezione-sabbia pagina-sezione" id="metodo" aria-labelledby="metodo-titolo">
		<h2 class="home-sezione-titolo" id="metodo-titolo"><?php esc_html_e( 'Come lavoriamo', 'moi' ); ?></h2>
		<p class="pagina-intro"><?php esc_html_e( 'Dal workshop al racconto pubblicato, in tre passi. Ogni pezzo è firmato e datato.', 'moi' ); ?></p>

		<ol class="row row-cols-1 row-cols-xl-3 g-3 g-xl-4 list-unstyled mb-0">
			<?php foreach ( $passi as $numero => $passo ) : ?>
				<li class="col">
					<div class="pagina-passo h-100">
						<h3 class="pagina-passo-titolo">
							<?php // Il numero si vede ma non si legge: l'elenco numerato lo dice già ?>
							<span class="pagina-passo-numero" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero + 1 ) ); ?><span class="pagina-passo-punto"> · </span></span>
							<?php echo esc_html( $passo[0] ); ?>
						</h3>
						<p class="pagina-passo-testo"><?php echo esc_html( $passo[1] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>

	<?php
	/*
	 * INTELLIGENZA ARTIFICIALE: dove usiamo l'AI e dove no, in due colonne (da tablet).
	 * Sezione bianca tra due sezioni sabbia: si stacca come una dichiarazione.
	 */
	?>
	<section class="home-sezione pagina-sezione" id="intelligenza-artificiale" aria-labelledby="ai-titolo">
		<h2 class="home-sezione-titolo" id="ai-titolo"><?php esc_html_e( 'Intelligenza artificiale', 'moi' ); ?></h2>
		<p class="pagina-intro"><?php esc_html_e( 'Usiamo l’intelligenza artificiale come strumento, non come autrice. Qui diciamo dove la usiamo e dove no.', 'moi' ); ?></p>

		<div class="row row-cols-1 row-cols-md-2 g-3 g-md-4">
			<div class="col">
				<div class="pagina-ai h-100">
					<h3 class="pagina-ai-titolo"><?php esc_html_e( 'Dove la usiamo', 'moi' ); ?></h3>
					<ul class="pagina-elenco list-unstyled mb-0">
						<li><?php esc_html_e( 'Per scrivere e controllare il codice del sito: ogni modifica la rilegge il team Web.', 'moi' ); ?></li>
						<li><?php esc_html_e( 'Per una prima bozza delle traduzioni in inglese, che il team Copy riscrive e rilegge.', 'moi' ); ?></li>
					</ul>
				</div>
			</div>
			<div class="col">
				<div class="pagina-ai h-100">
					<h3 class="pagina-ai-titolo"><?php esc_html_e( 'Dove non la usiamo', 'moi' ); ?></h3>
					<ul class="pagina-elenco list-unstyled mb-0">
						<li><?php esc_html_e( 'Non generiamo foto, video o illustrazioni dei workshop: le immagini sono riprese dal vero.', 'moi' ); ?></li>
						<li><?php esc_html_e( 'Non inventiamo citazioni: le parole di docenti e studenti sono registrate e verificate.', 'moi' ); ?></li>
					</ul>
				</div>
			</div>
		</div>

		<p class="pagina-nota"><?php esc_html_e( 'Prima di pubblicare, ogni contenuto è controllato da una persona del team e dai supervisori.', 'moi' ); ?></p>
	</section>

	<?php
	/*
	 * CONTATTI: il testo della pagina, scritto in bacheca (cambia senza toccare il template).
	 * Niente email personali: solo canali della redazione.
	 */
	?>
	<section class="home-sezione home-sezione-sabbia pagina-sezione" id="contatti" aria-labelledby="contatti-titolo">
		<h2 class="home-sezione-titolo mb-4" id="contatti-titolo"><?php esc_html_e( 'Contatti', 'moi' ); ?></h2>
		<div class="pagina-contenuto">
			<?php
			while ( have_posts() ) :
				the_post();
				if ( get_the_content() ) {
					the_content();
				} else {
					// Pagina senza testo: una frase fissa al posto dei contatti
					echo '<p>' . esc_html__( 'Per segnalare un errore o chiedere una correzione, parla con la redazione durante la settimana dei workshop.', 'moi' ) . '</p>';
				}
			endwhile;
			?>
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
