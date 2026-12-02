<?php
/**
 * Template Name: MOI Redazione
 * Template Post Type: page
 *
 * COSA FA: la pagina "Redazione", dalle tavole Figma «04 · REDAZIONE» (mobile, tablet,
 * desktop, chiaro e DARK BORDEAUX). Dall'alto:
 *   1. Intestazione bordeaux: occhiello, titolo (H1), frase, campo di moduli decorativo
 *   2. Indice della pagina (sabbia): link alle sezioni
 *   3. I team (sabbia): sei card come la card dei workshop, ognuna porta alla pagina del team
 *   4. La redazione al lavoro (bianco): la foto di gruppo 16:9 con didascalia
 *   5. Come lavoriamo (bordeaux): tre passi con il numero nel modulo giallo
 *   6. Intelligenza artificiale (bianco): dove la usiamo e dove no
 *   7. Contatti (sabbia): il testo della pagina e i tre canali social
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * Contenuti dalla bacheca: la foto di gruppo è l'immagine in evidenza della pagina
 * (alt e didascalia dalla libreria media); i contatti sono il testo della pagina (the_content).
 * CSS: css/custom.css, sezione "PAGINE · Redazione e Il progetto".
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

// I sei team della redazione, nell'ordine di Figma (04 · REDAZIONE): nome, cosa fa, simbolo.
// La chiave dà la pagina del team, figlia di questa (redazione/team-copy ...,
// template page-templates/template-team.php). Il team Video in Figma si chiama Media:
// la pagina resta redazione/team-video. Il simbolo è il modulo dell'identità a destra
// della card (img/tema-02.svg ...), come nella card dei workshop.
$team = array(
	'copy'        => array( __( 'Team Copy', 'moi' ), __( 'Interviste e racconti', 'moi' ), '02' ),
	'social'      => array( __( 'Team Social', 'moi' ), __( 'Storie e contenuti social', 'moi' ), '04' ),
	'video'       => array( __( 'Team Media', 'moi' ), __( 'Riprese e montaggio', 'moi' ), '03' ),
	'motion'      => array( __( 'Team Motion', 'moi' ), __( 'Animazioni e identità in movimento', 'moi' ), '01' ),
	'web'         => array( __( 'Team Web', 'moi' ), __( 'Progetto e sviluppo del sito', 'moi' ), '10' ),
	'supervisori' => array( __( 'Team Supervisori', 'moi' ), __( 'Coordinamento e revisione', 'moi' ), '06' ),
);

// I tre passi del metodo: titolo e frase
$passi = array(
	array( __( 'In aula', 'moi' ), __( 'Seguiamo il workshop: appunti, foto, riprese, domande al docente.', 'moi' ) ),
	array( __( 'Intervista e riprese', 'moi' ), __( 'Il team Copy intervista, i team Media e Social raccolgono immagini e clip.', 'moi' ) ),
	array( __( 'Revisione e pubblicazione', 'moi' ), __( 'I supervisori rileggono; controlliamo testi alternativi, sottotitoli e crediti prima di pubblicare.', 'moi' ) ),
);
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus).
// <main>: il contenuto principale della pagina, per chi si muove tra le zone con il lettore di schermo
?>
<main class="wrapper template-redazione p-0" id="content" tabindex="-1">

	<?php
	/*
	 * 1. INTESTAZIONE: fondo bordeaux, occhiello, titolo (l'unico H1) e frase di apertura.
	 * Il campo di moduli è solo decorazione: striscia sotto il testo su telefono e tablet,
	 * campo a destra del testo su desktop (da 1200px).
	 */
	?>
	<section class="pagina-intestazione position-relative overflow-hidden" aria-labelledby="redazione-titolo">
		<div class="pagina-intestazione-testi">
			<p class="pagina-intestazione-occhiello"><?php esc_html_e( 'MOI 2026 · Chi racconta', 'moi' ); ?></p>
			<h1 class="pagina-intestazione-titolo" id="redazione-titolo"><?php esc_html_e( 'Redazione', 'moi' ); ?></h1>
			<p class="pagina-intestazione-intro"><?php esc_html_e( 'Studenti e studentesse NABA raccontano i workshop di MOI 2026 con testi, foto, video e motion. Qui trovi chi siamo e come lavoriamo.', 'moi' ); ?></p>
		</div>
		<?php // I moduli: solo decorazione (alt vuoto). Telefono e tablet: striscia 390 × 72; desktop: campo 480 × 320 ?>
		<picture class="pagina-intestazione-sfondo">
			<source media="(min-width: 1200px)" srcset="<?php echo esc_url( $cartella_img . '/intestazione-campo.png' ); ?>" width="480" height="320">
			<img class="pagina-intestazione-campo"
				src="<?php echo esc_url( $cartella_img . '/intestazione-campo-mobile.png' ); ?>"
				alt="" width="390" height="72">
		</picture>
	</section>

	<?php // 2. INDICE DELLA PAGINA: link alle sezioni con un id (ancore) ?>
	<nav class="pagina-indice pagina-indice-sabbia d-flex flex-wrap align-items-center" aria-labelledby="indice-titolo">
		<p class="pagina-indice-titolo" id="indice-titolo"><?php esc_html_e( 'In questa pagina', 'moi' ); ?></p>
		<ul class="pagina-indice-voci list-unstyled d-flex flex-wrap mb-0">
			<li><a href="#team"><?php esc_html_e( 'Team', 'moi' ); ?></a></li>
			<li><a href="#metodo"><?php esc_html_e( 'Metodo', 'moi' ); ?></a></li>
			<li><a href="#intelligenza-artificiale"><?php esc_html_e( 'Intelligenza artificiale', 'moi' ); ?></a></li>
			<li><a href="#contatti"><?php esc_html_e( 'Contatti', 'moi' ); ?></a></li>
		</ul>
	</nav>

	<?php
	/*
	 * 3. I TEAM: sei card come la card dei workshop (testi a sinistra, modulo 96 × 96 a destra).
	 * Tutta la card porta alla pagina del team; se la pagina non c'è ancora la card non è un link.
	 * Telefono: una colonna. Tablet: due. Desktop: tre.
	 */
	?>
	<section class="pagina-sezione pagina-sezione-sabbia" id="team" aria-labelledby="team-titolo">
		<h2 class="pagina-titolo" id="team-titolo"><?php esc_html_e( 'I team', 'moi' ); ?></h2>
		<p class="pagina-intro"><?php esc_html_e( 'Sei gruppi, un solo racconto. Seleziona un team per conoscere le persone che ne fanno parte.', 'moi' ); ?></p>

		<ul class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 g-md-4 list-unstyled mb-0">
			<?php foreach ( $team as $chiave => $gruppo ) : ?>
				<?php
				$pagina_team = get_page_by_path( 'redazione/team-' . $chiave );
				$tag         = $pagina_team ? 'a' : 'div';
				$link        = $pagina_team ? ' href="' . esc_url( get_permalink( $pagina_team ) ) . '"' : '';
				?>
				<li class="col">
					<<?php echo $tag . $link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag fisso e link già pulito ?> class="card-team d-flex align-items-center">
						<span class="card-team-testi flex-grow-1">
							<span class="card-team-nome d-block"><?php echo esc_html( $gruppo[0] ); ?></span>
							<span class="card-team-descrizione d-block"><?php echo esc_html( $gruppo[1] ); ?></span>
						</span>
						<?php // Il modulo del team: solo decorazione, il nome è scritto accanto ?>
						<img class="card-team-simbolo flex-shrink-0"
							src="<?php echo esc_url( $cartella_img . '/tema-' . $gruppo[2] . '.svg' ); ?>"
							alt="" width="96" height="96" loading="lazy">
					</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag fisso ?>>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<?php
	/*
	 * 4. LA REDAZIONE AL LAVORO: l'immagine in evidenza della pagina, in 16:9, con alt e didascalia
	 * dalla libreria media. Se manca, chi visita non vede la sezione;
	 * chi può modificare la pagina vede un riquadro che ricorda di aggiungerla.
	 */
	?>
	<?php if ( has_post_thumbnail() || current_user_can( 'edit_post', get_the_ID() ) ) : ?>
		<section class="pagina-sezione" aria-labelledby="foto-titolo">
			<h2 class="pagina-titolo mb-3" id="foto-titolo"><?php esc_html_e( 'La redazione al lavoro', 'moi' ); ?></h2>
			<?php if ( has_post_thumbnail() ) : ?>
				<?php
				$foto_id    = get_post_thumbnail_id();
				$foto_alt   = get_post_meta( $foto_id, '_wp_attachment_image_alt', true );
				$didascalia = wp_get_attachment_caption( $foto_id );
				?>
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
						<figcaption class="pagina-didascalia"><?php echo esc_html( $didascalia ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php else : ?>
				<?php // Promemoria solo per chi modifica: chi visita non lo vede ?>
				<p class="pagina-foto-vuota d-flex align-items-center justify-content-center mb-0">
					<?php esc_html_e( 'Aggiungi la foto di gruppo come immagine in evidenza della pagina, con testo alternativo e didascalia.', 'moi' ); ?>
				</p>
			<?php endif; ?>
		</section>
	<?php endif; ?>

	<?php
	/*
	 * 5. COME LAVORIAMO: fondo bordeaux, tre passi numerati.
	 * Il numero sta in un modulo giallo di 56px (si vede ma non si legge: l'elenco numerato lo dice già).
	 * Telefono: uno sotto l'altro. Tablet e desktop: tre colonne.
	 */
	?>
	<section class="pagina-sezione pagina-sezione-bordeaux" id="metodo" aria-labelledby="metodo-titolo">
		<h2 class="pagina-titolo" id="metodo-titolo"><?php esc_html_e( 'Come lavoriamo', 'moi' ); ?></h2>
		<p class="pagina-intro"><?php esc_html_e( 'Dal workshop al racconto pubblicato, in tre passi. Ogni pezzo è firmato e datato.', 'moi' ); ?></p>

		<ol class="row row-cols-1 row-cols-md-3 g-4 list-unstyled mb-0">
			<?php foreach ( $passi as $numero => $passo ) : ?>
				<li class="col">
					<span class="pagina-passo-numero d-flex align-items-center justify-content-center" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero + 1 ) ); ?></span>
					<h3 class="pagina-passo-titolo"><?php echo esc_html( $passo[0] ); ?></h3>
					<p class="pagina-passo-testo"><?php echo esc_html( $passo[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>

	<?php
	/*
	 * 6. INTELLIGENZA ARTIFICIALE: dove l'AI la usiamo e dove no, due riquadri sabbia
	 * (uno sotto l'altro sul telefono, affiancati da tablet), e una frase finale.
	 */
	?>
	<section class="pagina-sezione" id="intelligenza-artificiale" aria-labelledby="ai-titolo">
		<h2 class="pagina-titolo" id="ai-titolo"><?php esc_html_e( 'Intelligenza artificiale', 'moi' ); ?></h2>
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
	 * 7. CONTATTI: il testo della pagina, scritto in bacheca (cambia senza toccare il template),
	 * e i tre canali social di cui parla (Instagram, YouTube, TikTok). Niente email personali.
	 */
	?>
	<section class="pagina-sezione pagina-sezione-sabbia" id="contatti" aria-labelledby="contatti-titolo">
		<h2 class="pagina-titolo mb-3" id="contatti-titolo"><?php esc_html_e( 'Contatti', 'moi' ); ?></h2>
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
		<?php // I canali di cui parla il testo: gli stessi tre del footer, come bottoni con l'icona ?>
		<ul class="contatti-social list-unstyled d-flex flex-wrap mb-0" aria-label="<?php esc_attr_e( 'Canali social di MOI 2026', 'moi' ); ?>">
			<li><a class="pagina-bottone" href="https://www.instagram.com/matterofidentity/" rel="me noopener"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>Instagram</a></li>
			<li><a class="pagina-bottone" href="https://www.youtube.com/@MatterofIdentity" rel="me noopener"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 6 3-6 3Z" fill="currentColor" stroke="none"/></svg>YouTube</a></li>
			<li><a class="pagina-bottone" href="https://www.tiktok.com/@workshop_naba" rel="me noopener"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 3v12a5 5 0 1 1-5-5v3a2 2 0 1 0 2 2V3h3c.4 3 2 5 6 5v3c-2.5 0-4.5-1-6-2.5"/></svg>TikTok</a></li>
		</ul>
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
