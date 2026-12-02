<?php
/**
 * Template Name: MOI Redazione
 * Template Post Type: page
 *
 * COSA FA: la pagina "Redazione", dal prototipo F7 (Figma 03b «Redazione · Mobile · Light»,
 * Light e Dark affiancati). Dall'alto:
 *   1. Apertura (bianco): occhiello, "La redazione" in grande (H1), una frase, campo di moduli
 *   2. Dietro ogni racconto, un lavoro collettivo (fascia tenue): sei riquadri, uno per team
 *   3. Come lavoriamo (fascia sole): tre passi numerati
 *   4. Parliamone (bianco): il testo della pagina (contatti) e il bottone "Tutti i team"
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * Contenuti dalla bacheca: i contatti sono il testo della pagina (the_content);
 * la foto di gruppo è l'immagine in evidenza (si vede solo se c'è, sotto i team).
 * CSS: css/custom.css, sezione "PAGINE F7" (fasce, apertura, campo di moduli, riquadri, bottoni).
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

// I sei team della redazione, nell'ordine del prototipo F7.
// La chiave dà l'icona (img/team-web.svg ...) e la pagina del team, figlia di questa
// (redazione/team-web, template page-templates/template-team.php).
// In F7 il team Video si chiama Media: la pagina resta redazione/team-video.
$team = array(
	'web'         => array( __( 'Team Web', 'moi' ), __( 'Progettiamo e sviluppiamo il sito.', 'moi' ) ),
	'motion'      => array( __( 'Team Motion', 'moi' ), __( 'Animazioni e ledwall.', 'moi' ) ),
	'video'       => array( __( 'Team Media', 'moi' ), __( 'Riprese e montaggio.', 'moi' ) ),
	'copy'        => array( __( 'Team Copy', 'moi' ), __( 'I testi e le interviste.', 'moi' ) ),
	'social'      => array( __( 'Team Social', 'moi' ), __( 'Portiamo i racconti sui social.', 'moi' ) ),
	'supervisori' => array( __( 'Team Supervisori', 'moi' ), __( 'Coordinano i team.', 'moi' ) ),
);

// I tre passi del metodo: numero, verbo, frase, dove succede
$passi = array(
	array( __( 'Osservare', 'moi' ), __( 'Raccogliere i momenti e le voci dei workshop.', 'moi' ), __( 'Sul campo', 'moi' ) ),
	array( __( 'Comporre', 'moi' ), __( 'Dare forma a testi, immagini e video.', 'moi' ), __( 'In redazione', 'moi' ) ),
	array( __( 'Pubblicare', 'moi' ), __( 'Rivedere i materiali e portarli sul sito.', 'moi' ), __( 'Online', 'moi' ) ),
);

// I moduli del campo dell'apertura: i dieci simboli dei temi, a giro; uno su cinque "premuto" (tema-NN-premuto.svg)
$simboli = array( 'tema-01', 'tema-05', 'tema-09', 'tema-03', 'tema-07', 'tema-02', 'tema-10', 'tema-04', 'tema-08', 'tema-06' );
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus).
// <main>: il contenuto principale della pagina, per chi si muove tra le zone con il lettore di schermo
?>
<main class="wrapper template-redazione p-0" id="content" tabindex="-1">

	<?php // 1. APERTURA: occhiello, titolo, frase e campo di moduli (decorativo) ?>
	<section class="fascia-apertura" aria-labelledby="redazione-titolo">
		<p class="fascia-occhiello"><?php esc_html_e( 'Chi racconta MOI 2026', 'moi' ); ?></p>
		<h1 class="fascia-apertura-titolo" id="redazione-titolo"><?php esc_html_e( 'La redazione', 'moi' ); ?></h1>
		<p class="fascia-sommario"><?php esc_html_e( 'Sei team di studenti raccontano l’edizione mentre succede.', 'moi' ); ?></p>
		<div class="campo-moduli" aria-hidden="true">
			<?php for ( $cella = 0; $cella < 26; $cella++ ) : ?>
				<?php $simbolo = $simboli[ $cella % 10 ] . ( 2 === $cella % 5 ? '-premuto' : '' ); ?>
				<span class="campo-moduli-cella" style="--i:<?php echo (int) $cella; ?>">
					<img src="<?php echo esc_url( $cartella_img . '/' . $simbolo . '.svg' ); ?>" alt="" width="48" height="48" loading="lazy">
				</span>
			<?php endfor; ?>
		</div>
	</section>

	<?php
	/*
	 * 2. I SEI TEAM: un riquadro bianco per team con icona (decorativa), nome, una frase
	 * e il link "Scopri il team". Telefono una colonna, tablet due, desktop tre.
	 * Se la pagina del team non c'è ancora, il riquadro resta senza link.
	 */
	?>
	<section class="fascia fascia-tenue" id="team" aria-labelledby="team-titolo">
		<h2 class="fascia-titolo" id="team-titolo"><?php esc_html_e( 'Dietro ogni racconto, un lavoro collettivo.', 'moi' ); ?></h2>
		<ul class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 list-unstyled mb-0">
			<?php foreach ( $team as $chiave => $voce ) : ?>
				<?php $pagina_team = get_page_by_path( 'redazione/team-' . $chiave ); ?>
				<li class="col">
					<div class="riquadro h-100 d-flex flex-column">
						<img class="riquadro-icona" src="<?php echo esc_url( $cartella_img . '/team-' . $chiave . '.svg' ); ?>" alt="" width="32" height="32" loading="lazy">
						<h3 class="riquadro-titolo"><?php echo esc_html( $voce[0] ); ?></h3>
						<p class="riquadro-testo"><?php echo esc_html( $voce[1] ); ?></p>
						<?php if ( $pagina_team ) : ?>
							<?php // Il nome del team è nel link per chi lo legge fuori contesto (elenco dei link del lettore di schermo) ?>
							<a class="riquadro-link mt-auto" href="<?php echo esc_url( get_permalink( $pagina_team ) ); ?>">
								<?php esc_html_e( 'Scopri il team', 'moi' ); ?><span class="visually-hidden"> <?php echo esc_html( $voce[0] ); ?></span> <span aria-hidden="true">→</span>
							</a>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>

		<?php // La foto di gruppo: l'immagine in evidenza della pagina, solo se c'è ?>
		<?php if ( has_post_thumbnail() ) : ?>
			<?php $didascalia = wp_get_attachment_caption( get_post_thumbnail_id() ); ?>
			<figure class="fascia-foto mb-0">
				<?php the_post_thumbnail( 'large', array( 'class' => 'pagina-foto-immagine d-block w-100 h-auto', 'loading' => 'lazy' ) ); ?>
				<?php if ( $didascalia ) : ?>
					<figcaption class="team-didascalia"><span class="team-didascalia-titolo"><?php echo esc_html( $didascalia ); ?></span></figcaption>
				<?php endif; ?>
			</figure>
		<?php endif; ?>
	</section>

	<?php
	/*
	 * 3. COME LAVORIAMO (fascia sole): tre passi. Il numero si vede ma non si legge
	 * (l'elenco <ol> lo dice già). Telefono una colonna, da 768px tre.
	 */
	?>
	<section class="fascia fascia-sole" aria-labelledby="metodo-titolo">
		<h2 class="fascia-titolo" id="metodo-titolo"><?php esc_html_e( 'Come lavoriamo', 'moi' ); ?></h2>
		<p class="fascia-intro"><?php esc_html_e( 'Dal workshop al racconto pubblicato. Ogni pezzo è firmato e datato.', 'moi' ); ?></p>
		<ol class="row row-cols-1 row-cols-md-3 g-4 list-unstyled mb-0">
			<?php foreach ( $passi as $numero => $passo ) : ?>
				<li class="col">
					<span class="riquadro-numero" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero + 1 ) ); ?></span>
					<h3 class="passo-titolo"><?php echo esc_html( $passo[0] ); ?></h3>
					<p class="riquadro-testo"><?php echo esc_html( $passo[1] ); ?></p>
					<p class="fascia-occhiello mb-0"><?php echo esc_html( sprintf( '%02d · %s', $numero + 1, $passo[2] ) ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>

	<?php // 4. PARLIAMONE: il testo della pagina (contatti), scritto in bacheca, e il bottone ai team ?>
	<section class="fascia" aria-labelledby="contatti-titolo">
		<h2 class="fascia-titolo" id="contatti-titolo"><?php esc_html_e( 'Parliamone.', 'moi' ); ?></h2>
		<div class="pagina-contenuto fascia-intro">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
		<a class="bottone-pieno" href="#team"><?php esc_html_e( 'Tutti i team', 'moi' ); ?></a>
	</section>

	<?php
	/*
	 * TORNA SU: lo stesso della Home (CSS sezione HOME, JS sezione HOME).
	 * La casella la fa comparire JS dopo uno schermo di scorrimento.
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
