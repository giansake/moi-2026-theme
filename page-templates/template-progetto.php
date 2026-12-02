<?php
/**
 * Template Name: MOI Il progetto
 * Template Post Type: page
 *
 * COSA FA: la pagina "Il progetto", dal prototipo F7 (Figma 03b «Il progetto · Mobile · Light»,
 * Light e Dark affiancati). Dall'alto:
 *   1. Apertura (fascia rosa): "L'edizione 2026", il tema dell'edizione in grande (H1), date, campo di moduli
 *   2. Cos'è MOI (bianco): il testo della pagina, scritto in bacheca (the_content)
 *   3. Da dove vuoi cominciare? (fascia tenue): due bottoni, Per giorno e Per tema (ancore)
 *   4. Una settimana, molte strade (fascia sole): i cinque giorni
 *   5. Dieci modi di esplorare (bianco): i dieci temi numerati, ognuno porta alla sua pagina
 *   6. Perché la fantasia (fascia rosa): il senso dell'edizione e chi l'ha scritto
 * Differenze dal prototipo: i giorni non sono link uno per uno (i racconti non sono divisi
 * per giorno), sotto c'è un solo "Vedi i workshop"; la sezione "Cos'è MOI" tiene il testo della pagina.
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * CSS: css/custom.css, sezione "PAGINE F7" (fasce, apertura, campo di moduli, riquadri, bottoni).
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

// I 10 temi ufficiali di MOI 2026: stessa lista e stesso ordine della Home e dell'archivio.
// La posizione dà il numero (01 ... 10) e il simbolo (img/tema-01.svg ... img/tema-10.svg).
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

// I cinque giorni del workshop (30 nov – 4 dic 2026): nome e data
$giorni = array(
	array( __( 'Lunedì', 'moi' ), __( '30 nov', 'moi' ) ),
	array( __( 'Martedì', 'moi' ), __( '01 dic', 'moi' ) ),
	array( __( 'Mercoledì', 'moi' ), __( '02 dic', 'moi' ) ),
	array( __( 'Giovedì', 'moi' ), __( '03 dic', 'moi' ) ),
	array( __( 'Venerdì', 'moi' ), __( '04 dic', 'moi' ) ),
);
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus).
// <main>: il contenuto principale della pagina, per chi si muove tra le zone con il lettore di schermo
?>
<main class="wrapper template-progetto p-0" id="content" tabindex="-1">

	<?php // 1. APERTURA (fascia rosa): occhiello, il tema dell'edizione (H1), frase e date, campo di moduli ?>
	<section class="fascia-apertura fascia-rosa" aria-labelledby="progetto-titolo">
		<p class="fascia-occhiello"><?php esc_html_e( 'L’edizione 2026 · NABA Milano', 'moi' ); ?></p>
		<h1 class="fascia-apertura-titolo" id="progetto-titolo"><?php esc_html_e( 'Fantasia', 'moi' ); ?></h1>
		<p class="fascia-sommario">
			<?php esc_html_e( 'Cinque giorni per immaginare il possibile.', 'moi' ); ?><br>
			<?php esc_html_e( '30 novembre – 4 dicembre 2026', 'moi' ); ?>
		</p>
		<div class="campo-moduli" aria-hidden="true">
			<?php for ( $cella = 0; $cella < 26; $cella++ ) : ?>
				<?php $simbolo = sprintf( 'tema-%02d', $cella % 10 + 1 ) . ( 1 === $cella % 5 ? '-premuto' : '' ); ?>
				<span class="campo-moduli-cella" style="--i:<?php echo (int) $cella; ?>">
					<img src="<?php echo esc_url( $cartella_img . '/' . $simbolo . '.svg' ); ?>" alt="" width="48" height="48" loading="lazy">
				</span>
			<?php endfor; ?>
		</div>
	</section>

	<?php // 2. COS'È MOI: il testo della pagina, scritto in bacheca, in una colonna comoda da leggere ?>
	<section class="fascia" aria-labelledby="cose-moi-titolo">
		<h2 class="fascia-titolo" id="cose-moi-titolo"><?php esc_html_e( 'Cos’è MOI', 'moi' ); ?></h2>
		<div class="pagina-contenuto fascia-intro">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</section>

	<?php // 3. DA DOVE VUOI COMINCIARE: due bottoni che portano alle sezioni dei giorni e dei temi ?>
	<nav class="fascia fascia-tenue" aria-labelledby="comincia-titolo">
		<h2 class="fascia-titolo" id="comincia-titolo"><?php esc_html_e( 'Da dove vuoi cominciare?', 'moi' ); ?></h2>
		<p class="d-flex flex-wrap gap-3 mb-0">
			<a class="bottone-chiaro" href="#giorni"><?php esc_html_e( 'Per giorno', 'moi' ); ?></a>
			<a class="bottone-chiaro" href="#temi"><?php esc_html_e( 'Per tema', 'moi' ); ?></a>
		</p>
	</nav>

	<?php
	/*
	 * 4. LA SETTIMANA (fascia sole): un riquadro rosa per giorno, con il nome e la data.
	 * Telefono una colonna, tablet due, desktop cinque affiancati. Sotto, il link a tutti i workshop.
	 */
	?>
	<section class="fascia fascia-sole" id="giorni" aria-labelledby="giorni-titolo">
		<h2 class="fascia-titolo" id="giorni-titolo"><?php esc_html_e( 'Una settimana, molte strade.', 'moi' ); ?></h2>
		<p class="fascia-intro"><?php esc_html_e( 'Tutti i workshop durano l’intera settimana: dal lunedì al venerdì.', 'moi' ); ?></p>
		<ul class="row row-cols-1 row-cols-md-2 row-cols-xl-5 g-3 list-unstyled">
			<?php foreach ( $giorni as $giorno ) : ?>
				<li class="col">
					<div class="riquadro riquadro-rosa h-100">
						<p class="fascia-occhiello mb-1"><?php echo esc_html( $giorno[0] ); ?></p>
						<p class="riquadro-data mb-0"><?php echo esc_html( $giorno[1] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<a class="bottone-pieno" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>"><?php esc_html_e( 'Vedi i workshop', 'moi' ); ?></a>
	</section>

	<?php
	/*
	 * 5. I DIECI TEMI (bianco): tessere sole con numero e nome; ogni tessera porta alla pagina
	 * del tema (/tema/slug/). Se il tema non c'è ancora, porta all'archivio di tutti i workshop.
	 */
	?>
	<section class="fascia" id="temi" aria-labelledby="temi-titolo">
		<h2 class="fascia-titolo" id="temi-titolo"><?php esc_html_e( 'Dieci modi di esplorare.', 'moi' ); ?></h2>
		<ol class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-2 list-unstyled mb-0">
			<?php $numero = 0; ?>
			<?php foreach ( $temi as $slug => $tema ) : ?>
				<?php
				$numero++;
				$link_tema = get_term_link( $slug, 'tema' );
				if ( is_wp_error( $link_tema ) ) {
					$link_tema = get_post_type_archive_link( 'workshop' );
				}
				?>
				<li class="col">
					<a class="tessera-tema tessera-tema-sole d-flex align-items-center h-100" href="<?php echo esc_url( $link_tema ); ?>">
						<span class="tessera-tema-numero" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero ) ); ?></span>
						<span class="tessera-tema-nome"><?php echo esc_html( $tema ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>

	<?php // 6. PERCHÉ LA FANTASIA (fascia rosa): il senso dell'edizione e chi l'ha scritto ?>
	<section class="fascia fascia-rosa" id="senso" aria-labelledby="senso-titolo">
		<h2 class="fascia-titolo" id="senso-titolo"><?php esc_html_e( 'Perché la fantasia', 'moi' ); ?></h2>
		<p class="fascia-intro"><?php esc_html_e( 'Il testo parte dalle lezioni di Husserl sulla percezione e arriva alla fantasia come capacità di immaginare il possibile: un’illusione consapevole che l’arte e il progetto usano per generare cose nuove.', 'moi' ); ?></p>
		<p class="fascia-firma mb-0">
			<?php esc_html_e( 'Guido Tattoni, Dean', 'moi' ); ?><br>
			<?php esc_html_e( 'Simone Domenico Liscio, Short Programs Course Leader', 'moi' ); ?>
		</p>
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
