<?php
/**
 * Template Name: MOI Temi
 * Template Post Type: page
 *
 * COSA FA: la pagina "Temi" (/temi/), dove porta la voce «Temi» del menu.
 * Prima la voce portava alla sezione della homepage e la pagina sembrava la home:
 * qui c'è solo la funzione, scegliere un tema. Stessa apertura della pagina Redazione. Dall'alto:
 *   1. Intestazione bordeaux: occhiello, titolo (H1), frase, campo di moduli decorativo
 *   2. Come funziona: due passi numerati (scegli un tema, leggi i racconti)
 *   3. I dieci temi: riquadri grandi con simbolo, nome, due workshop del tema e "Vedi i N racconti"
 * Mobile first: telefono una colonna, da 768px due colonne.
 * CSS: intestazione in "PAGINE · Redazione e Il progetto" (pagina-intestazione-...),
 * il resto in "PAGINE · Temi" (temi-..., card-tema-grande-...).
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

// I 10 temi ufficiali, nell'ordine ufficiale (come in template-home.php).
// La chiave è lo slug del termine "tema"; il simbolo è img/tema-01.svg ... img/tema-10.svg, nello stesso ordine.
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

?>

<?php // id="content": qui arriva il link "Vai al contenuto" (tabindex -1 per ricevere il focus) ?>
<main class="wrapper template-temi p-0" id="content" tabindex="-1">

	<?php
	/*
	 * 1. INTESTAZIONE: come la Redazione. Fondo bordeaux, occhiello, titolo (l'unico H1), frase.
	 * Il campo di moduli è solo decorazione: striscia sotto il testo su telefono e tablet,
	 * campo a destra del testo su desktop (da 1200px).
	 */
	?>
	<section class="pagina-intestazione position-relative overflow-hidden" aria-labelledby="temi-titolo">
		<div class="pagina-intestazione-testi">
			<p class="pagina-intestazione-occhiello"><?php esc_html_e( 'MOI 2026 · Dieci strade', 'moi' ); ?></p>
			<h1 class="pagina-intestazione-titolo" id="temi-titolo"><?php esc_html_e( 'Temi', 'moi' ); ?></h1>
			<p class="pagina-intestazione-intro"><?php esc_html_e( 'Ottanta workshop, dieci temi. Ogni tema è una strada dentro la fantasia: scegline una e leggi che cosa è successo nelle aule.', 'moi' ); ?></p>
		</div>
		<?php // L'illustrazione a moduli (solo decorazione, animata): inc/intestazione-moduli.php ?>
		<div class="pagina-intestazione-illustrazione">
			<?php get_template_part( 'inc/intestazione-moduli', null, array( 'variante' => 'campo', 'seme' => 7 ) ); ?>
		</div>
	</section>

	<?php
	/*
	 * 2. COME FUNZIONA: due passi numerati, così si capisce subito cosa fare e cosa succede dopo il clic
	 * (la pagina non è una home: serve a scegliere). Fascia sabbia, la stessa dei riquadri sotto.
	 */
	?>
	<section class="temi-pagina home-sezione home-sezione-sabbia" aria-labelledby="temi-elenco-titolo">
		<h2 class="home-sezione-titolo" id="temi-elenco-titolo"><?php esc_html_e( 'Scegli un tema', 'moi' ); ?></h2>
		<ol class="temi-passi list-unstyled d-flex flex-column flex-md-row">
			<li class="temi-passo d-flex align-items-center">
				<span class="temi-passo-numero flex-shrink-0" aria-hidden="true">1</span>
				<?php esc_html_e( 'Scegli il tema che ti incuriosisce', 'moi' ); ?>
			</li>
			<li class="temi-passo d-flex align-items-center">
				<span class="temi-passo-numero flex-shrink-0" aria-hidden="true">2</span>
				<?php esc_html_e( 'Leggi i racconti dei suoi workshop', 'moi' ); ?>
			</li>
		</ol>

		<?php
		/*
		 * 3. I DIECI TEMI: un riquadro grande per tema. Telefono una colonna, da 768px due.
		 * Dentro: simbolo 48px, nome, due workshop veri del tema (cosa troverai: "profumo" dell'informazione),
		 * in fondo "Vedi i N racconti" con la freccia. Tutto il riquadro è un solo link (niente link annidati).
		 */
		?>
		<ul class="row row-cols-1 row-cols-md-2 g-3 list-unstyled mb-0">
			<?php foreach ( $temi as $slug => $tema ) : ?>
				<?php
				// Simbolo del tema (01 ... 10, a riposo e premuto), pagina del tema e numero di racconti;
				// se il tema non c'è ancora, l'archivio di tutti i workshop
				$numero_tema = sprintf( '%02d', array_search( $slug, array_keys( $temi ), true ) + 1 );
				$termine     = get_term_by( 'slug', $slug, 'tema' );
				$racconti    = $termine ? (int) $termine->count : 0;
				$link_tema   = $termine ? get_term_link( $termine ) : get_post_type_archive_link( 'workshop' );

				// Due workshop del tema, in ordine alfabetico: solo i titoli, senza ripetere lo stesso titolo
				// (lo stesso workshop può esistere due volte, per esempio in due lingue)
				$candidati = $termine ? get_posts(
					array(
						'post_type'      => 'workshop',
						'posts_per_page' => 6,
						'orderby'        => 'title',
						'order'          => 'ASC',
						'tax_query'      => array(
							array(
								'taxonomy' => 'tema',
								'field'    => 'term_id',
								'terms'    => $termine->term_id,
							),
						),
					)
				) : array();
				$esempi = array_slice( array_unique( array_map( 'get_the_title', $candidati ) ), 0, 2 );
				?>
				<li class="col">
					<a class="card-tema-grande d-flex flex-column h-100" href="<?php echo esc_url( $link_tema ); ?>">
						<span class="card-tema-grande-testa d-flex align-items-center">
							<?php // Il simbolo del tema (solo decorazione): a riposo e premuto (si scambiano in custom.css) ?>
							<img class="card-tema-simbolo simbolo-riposo flex-shrink-0"
								src="<?php echo esc_url( $cartella_img . '/tema-' . $numero_tema . '.svg' ); ?>"
								alt="" width="48" height="48" loading="lazy">
							<img class="card-tema-simbolo simbolo-premuto flex-shrink-0"
								src="<?php echo esc_url( $cartella_img . '/tema-' . $numero_tema . '-premuto.svg' ); ?>"
								alt="" width="48" height="48">
							<?php // Numero del tema (01 ... 10) sopra il nome: aiuta a orientarsi tra dieci riquadri ?>
							<span class="d-flex flex-column">
								<span class="card-tema-grande-numero"><?php echo esc_html( $numero_tema ); ?></span>
								<span class="card-tema-grande-nome"><?php echo esc_html( $tema ); ?></span>
							</span>
						</span>

						<?php if ( $esempi ) : ?>
							<span class="card-tema-grande-esempi">
								<span class="card-tema-grande-etichetta"><?php esc_html_e( 'Tra i workshop', 'moi' ); ?></span>
								<?php foreach ( $esempi as $esempio ) : ?>
									<?php // Ogni titolo ha davanti un quadratino, come un modulo: si legge come un elenco ?>
									<span class="card-tema-grande-esempio"><?php echo esc_html( $esempio ); ?></span>
								<?php endforeach; ?>
							</span>
						<?php endif; ?>

						<span class="card-tema-grande-vai d-flex align-items-center justify-content-between mt-auto">
							<?php
							/* translators: %s: numero di racconti del tema */
							echo esc_html( sprintf( _n( 'Vedi %s racconto', 'Vedi i %s racconti', $racconti, 'moi' ), number_format_i18n( $racconti ) ) );
							?>
							<?php // La freccia a pixel dell'identità, la stessa delle card dei temi in Home e in Il progetto ?>
							<span class="card-tema-grande-freccia d-inline-flex align-items-center justify-content-center flex-shrink-0" aria-hidden="true"><?php echo file_get_contents( get_stylesheet_directory() . '/img/icona-link-interno.svg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- SVG del tema ?></span>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

</main>

<?php
get_footer();
