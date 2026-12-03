<?php
/**
 * Template Name: MOI Home
 * Template Post Type: page
 *
 * COSA FA: la homepage del sito, ricreata dal prototipo Figma
 * (pagine "03b · Prototipo mobile", "03c · Prototipo tablet", "03a · Prototipo desktop").
 * Quattro blocchi nell'ordine del percorso di chi arriva: copertina (cos'è) → giorno per giorno
 * (cosa c'è oggi) → esplora per tema (scegli cosa leggere) → ultimi racconti (cosa c'è di nuovo).
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * Eccezione: la copertina usa la tavola desktop già da 1024px (poster in scala).
 * CSS: css/custom.css, sezione "HOME" (classi home-... e card-...)
 */

get_header();

// Cartella del tema: da qui prendiamo le immagini in img/
$cartella_img = get_stylesheet_directory_uri() . '/img';

// I 10 temi ufficiali di MOI 2026, nell'ordine ufficiale (setup/workshop-ufficiali.json).
// La chiave è lo slug del termine "tema"; il nome si traduce con il file .po.
// Il simbolo di ogni tema è img/tema-01.svg ... img/tema-10.svg, nello stesso ordine.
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

// Tablet: dove va a capo il nome di ogni tema (dopo quante parole), così tutti i riquadri
// hanno il nome su due righe e lo stesso ritmo: "Mondi / possibili", "La materia / cambia forma"
$a_capo_tema = array(
	'mondi-possibili'         => 1,
	'identita-in-movimento'   => 2,
	'la-materia-cambia-forma' => 2,
	'oltre-limmagine'         => 1,
	'storie-da-inventare'     => 2,
	'corpi-suoni-spazi'       => 2,
	'nuove-nature'            => 1,
	'futuri-artificiali'      => 1,
	'progettare-limpossibile' => 1,
	'cambiare-prospettiva'    => 1,
);

// Il file del simbolo di un tema: 'oltre-limmagine' => .../img/tema-04.svg
// Con $stato = 'premuto' la versione bordeaux e rosa per il fondo giallo: .../img/tema-04-premuto.svg
$simbolo_tema = function ( $slug, $stato = '' ) use ( $temi, $cartella_img ) {
	$numero = array_search( $slug, array_keys( $temi ), true ) + 1;
	return $cartella_img . '/tema-' . sprintf( '%02d', $numero ) . ( $stato ? '-' . $stato : '' ) . '.svg';
};
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus).
// <main>: il contenuto principale della pagina, per chi si muove tra le zone con il lettore di schermo
// APERTURA (splash): data-apertura = indirizzo di js/splash.js, data-apertura-testi = i suoi testi tradotti.
// Li legge js/custom.js (sezione APERTURA), che scarica splash.js solo alla prima visita.
$testi_apertura = array(
	'etichetta'   => __( 'Apertura di MOI 2026', 'moi' ),
	'entra'       => __( 'Entra nel sito', 'moi' ),
	'descrizione' => __( 'Matter of Identity 2026. Intensive workshop, 30 nov – 4 dic 2026, NABA Milano. Scorri, premi Invio o fai clic per entrare. Spazio mette in pausa.', 'moi' ),
	'caricamento' => __( 'Caricamento', 'moi' ),
	'pausa'       => __( 'Movimento in pausa', 'moi' ),
	'ripresa'     => __( 'Movimento ripreso', 'moi' ),
);
?>
<main class="wrapper template-home p-0" id="content" tabindex="-1"
	data-apertura="<?php echo esc_url( get_stylesheet_directory_uri() . '/js/splash.js?ver=' . moi_versione( '/js/splash.js' ) ); ?>"
	data-apertura-testi="<?php echo esc_attr( wp_json_encode( $testi_apertura ) ); ?>">

	<?php
	/*
	 * COPERTINA, mobile first.
	 * Telefono: titolo, "Intensive workshop" e date uno sotto l'altro, fascia di moduli in fondo.
	 * Tablet (da 768px) e desktop (da 1024px): poster in scala come le tavole Figma,
	 * moduli su tutto lo sfondo, titolo in alto a sinistra, date in basso a destra.
	 */
	?>
	<section class="home-copertina position-relative overflow-hidden d-flex flex-column">

		<?php // I testi: titolo e date ?>
		<div class="home-copertina-contenuto">

			<h1 class="home-copertina-titolo">
				<img class="d-block w-100 h-auto"
					src="<?php echo esc_url( $cartella_img . '/titolo-moi-2026.svg' ); ?>"
					alt="<?php esc_attr_e( 'Matter of Identity 2026', 'moi' ); ?>"
					width="440" height="220">
			</h1>

			<div class="home-copertina-date">
				<p class="home-copertina-workshop"><?php esc_html_e( 'Intensive workshop', 'moi' ); ?></p>
				<p class="home-copertina-periodo"><?php esc_html_e( '30 nov – 4 dic', 'moi' ); ?></p>
			</div>

		</div>

		<?php
		// I moduli: solo decorazione (alt vuoto, i lettori di schermo li saltano).
		// <picture>: ogni schermo scarica solo il suo campo, con le zone vuote sotto titolo e date
		// telefono: fascia SVG (22 KB) · tablet 768–1023: campo 834 px (13 KB) · desktop da 1024: campo 1440 px (47 KB)
		?>
		<picture class="home-copertina-sfondo">
			<source media="(min-width: 1024px)" srcset="<?php echo esc_url( $cartella_img . '/copertina-campo.png' ); ?>" width="1440" height="480">
			<source media="(min-width: 768px)" srcset="<?php echo esc_url( $cartella_img . '/copertina-campo-tablet.png' ); ?>" width="834" height="480">
			<img class="home-copertina-campo"
				src="<?php echo esc_url( $cartella_img . '/copertina-campo-mobile.svg' ); ?>"
				alt="" width="390" height="90">
		</picture>

	</section>

	<?php
	/*
	 * GIORNO PER GIORNO (subito dopo la copertina: durante la settimana la prima domanda è «cosa c'è oggi?»).
	 * Cinque card, una per giorno. Dentro ogni card, dall'alto, in ordine di importanza:
	 *   1. «Oggi» (solo il giorno in corso: etichetta gialla e aria-current="date")
	 *   2. il titolo: giorno grande e data sotto, in un solo H3 («Lunedì 30 novembre» per il lettore di schermo)
	 *   3. in fondo l'azione «32 racconti →» (sempre nello stesso punto: si trova senza cercarla)
	 *   4. dietro, il pattern di moduli del giorno (solo decorazione)
	 * Ogni card porta all'archivio filtrato su quel giorno (?giorno=2026-11-30), lo stesso filtro «Giorno» dei racconti.
	 * Il pattern è stampato dentro la pagina (img/giorno-1.svg ... giorno-5.svg) così il suo colore
	 * cambia con il tema chiaro e scuro (custom.css, classe card-giorno-moduli).
	 * Telefono e tablet: le card scorrono in orizzontale con il dito. Desktop (da 1200px): cinque card affiancate.
	 */
	$giorni = array(
		'2026-11-30' => array( __( 'Lunedì', 'moi' ), __( '30 novembre', 'moi' ) ),
		'2026-12-01' => array( __( 'Martedì', 'moi' ), __( '1 dicembre', 'moi' ) ),
		'2026-12-02' => array( __( 'Mercoledì', 'moi' ), __( '2 dicembre', 'moi' ) ),
		'2026-12-03' => array( __( 'Giovedì', 'moi' ), __( '3 dicembre', 'moi' ) ),
		'2026-12-04' => array( __( 'Venerdì', 'moi' ), __( '4 dicembre', 'moi' ) ),
	);
	// Il giorno di oggi, con il fuso orario del sito (Impostazioni → Generali)
	$oggi = current_time( 'Y-m-d' );
	?>
	<section class="home-sezione home-giorni" aria-labelledby="home-giorni-titolo">
		<h2 class="home-sezione-titolo" id="home-giorni-titolo"><?php esc_html_e( 'Giorno per giorno', 'moi' ); ?></h2>

		<ul class="home-giorni-lista list-unstyled d-flex">
			<?php $numero = 0; ?>
			<?php foreach ( $giorni as $slug_giorno => $giorno ) : ?>
				<?php
				++$numero;
				// Quanti racconti ha il giorno: se ancora nessuno, la card resta senza link
				$termine_giorno = get_term_by( 'slug', $slug_giorno, 'giorno' );
				$quanti         = $termine_giorno ? (int) $termine_giorno->count : 0;
				$e_oggi         = ( $oggi === $slug_giorno );
				$tag_card       = $quanti ? 'a' : 'div';
				$attributi      = $quanti ? ' href="' . esc_url( add_query_arg( 'giorno', $slug_giorno, get_post_type_archive_link( 'workshop' ) ) . '#archivio' ) . '"' : '';
				$attributi     .= $e_oggi ? ' aria-current="date"' : '';

				// Il pattern del giorno, stampato nella pagina: i nomi dei moduli prendono il numero del giorno
				// (g1m0, g2m0...) perché in una pagina ogni id deve essere unico
				$pattern = file_get_contents( get_stylesheet_directory() . '/img/giorno-' . $numero . '.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				$pattern = str_replace( array( 'id="m', 'href="#m' ), array( 'id="g' . $numero . 'm', 'href="#g' . $numero . 'm' ), $pattern );
				$pattern = preg_replace( '/<g fill="[^"]*" opacity="[^"]*">/', '<g class="card-giorno-moduli">', $pattern );
				$pattern = preg_replace( '/<svg /', '<svg class="card-giorno-pattern position-absolute bottom-0 start-0" aria-hidden="true" focusable="false" preserveAspectRatio="xMinYMax slice" ', $pattern, 1 );
				?>
				<li class="home-giorni-voce flex-shrink-0">
					<<?php echo $tag_card . $attributi; // phpcs:ignore WordPress.Security.EscapeOutput -- link già passato da esc_url ?> class="card-giorno card-giorno-<?php echo (int) $numero; ?> d-flex flex-column position-relative overflow-hidden<?php echo $e_oggi ? ' card-giorno-oggi' : ''; ?>">

						<?php echo $pattern; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?>

						<?php if ( $e_oggi ) : ?>
							<span class="card-giorno-etichetta position-absolute"><?php esc_html_e( 'Oggi', 'moi' ); ?></span>
						<?php endif; ?>

						<h3 class="card-giorno-titolo position-relative m-0">
							<span class="card-giorno-nome d-block"><?php echo esc_html( $giorno[0] ); ?></span>
							<span class="card-giorno-data d-block"><?php echo esc_html( $giorno[1] ); ?></span>
						</h3>

						<?php if ( $quanti ) : ?>
							<span class="card-giorno-vai position-relative">
								<?php
								/* translators: %d: numero di racconti del giorno */
								echo esc_html( sprintf( _n( '%d racconto', '%d racconti', $quanti, 'moi' ), $quanti ) );
								?>
								<span class="card-giorno-freccia" aria-hidden="true">→</span>
							</span>
						<?php endif; ?>

					</<?php echo $tag_card; // phpcs:ignore WordPress.Security.EscapeOutput -- solo 'a' o 'div' ?>>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>


	<?php
	/*
	 * ESPLORA PER TEMA (dopo i giorni: è la strada principale per scegliere cosa leggere,
	 * e la voce «Temi» del menu porta qui, #temi): i dieci temi ufficiali ($temi, in cima al file), ognuno con il suo simbolo.
	 * Telefono: una colonna, nome accanto al simbolo. Tablet (da 768px): cinque colonne,
	 * simbolo sopra il nome, nome sempre su due righe. Desktop (da 1200px): simbolo accanto al nome.
	 * Ogni riquadro porta alla pagina del tema (/tema/mondi-possibili/) con i suoi workshop.
	 */
	?>
	<section class="home-sezione home-sezione-sabbia home-temi" id="temi">
		<h2 class="home-sezione-titolo"><?php esc_html_e( 'Esplora per tema', 'moi' ); ?></h2>
		<p class="home-temi-intro"><?php esc_html_e( 'Dieci temi del workshop. Ogni tema ha il suo modulo dell’identità.', 'moi' ); ?></p>

		<ul class="row row-cols-1 row-cols-md-5 g-3 list-unstyled mb-0">
			<?php foreach ( $temi as $slug => $tema ) : ?>
				<?php
				// La pagina del tema; se il tema non c'è ancora (script non lanciato), l'archivio di tutti i workshop
				$link_tema = get_term_link( $slug, 'tema' );
				if ( is_wp_error( $link_tema ) ) {
					$link_tema = get_post_type_archive_link( 'workshop' );
				}
				?>
				<li class="col">
					<a class="card-tema d-flex h-100" href="<?php echo esc_url( $link_tema ); ?>">
						<?php // Il simbolo del tema (solo decorazione): a riposo e premuto (si scambiano in custom.css) ?>
						<img class="card-tema-simbolo simbolo-riposo flex-shrink-0"
							src="<?php echo esc_url( $simbolo_tema( $slug ) ); ?>"
							alt="" width="32" height="32" loading="lazy">
						<img class="card-tema-simbolo simbolo-premuto flex-shrink-0"
							src="<?php echo esc_url( $simbolo_tema( $slug, 'premuto' ) ); ?>"
							alt="" width="32" height="32">
						<?php
						// Il nome in due righe (si vedono separate solo sul tablet, vedi $a_capo_tema)
						$parole = explode( ' ', $tema );
						$prima  = implode( ' ', array_slice( $parole, 0, $a_capo_tema[ $slug ] ) );
						$resto  = implode( ' ', array_slice( $parole, $a_capo_tema[ $slug ] ) );
						?>
						<span class="card-tema-nome">
							<span class="card-tema-riga"><?php echo esc_html( $prima ); ?></span>
							<?php if ( $resto ) : ?>
								<span class="card-tema-riga"><?php echo esc_html( $resto ); ?></span>
							<?php endif; ?>
						</span>
						<?php // La freccia a quadratini dell'identità: dice "porta a un'altra pagina" (solo decorazione) ?>
						<span class="card-tema-freccia flex-shrink-0" aria-hidden="true"><?php echo file_get_contents( get_stylesheet_directory() . '/img/icona-link-interno.svg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- SVG del tema ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<?php
	/*
	 * ULTIMI RACCONTI: sei workshop presi a caso a ogni visita, solo tra quelli già raccontati:
	 * con il testo (campo "descrizione") e la foto (campo "copertina").
	 * Stessa domanda di snippets/loop-workshop.php, ma 6 workshop in ordine casuale.
	 * Telefono: una colonna, i primi 3. Tablet (da 768px): due colonne, i primi 4.
	 * Desktop (da 1200px): tre colonne, tutti e 6.
	 */
	$racconti = new WP_Query(
		array(
			'post_type'      => 'workshop',
			'posts_per_page' => 6,
			'orderby'        => 'rand',
			'meta_query'     => array(
				array(
					'key'     => 'descrizione',
					'value'   => '',
					'compare' => '!=',
				),
				array(
					'key'     => 'copertina',
					'value'   => '',
					'compare' => '!=',
				),
			),
		)
	);
	?>
	<?php if ( $racconti->have_posts() ) : ?>
		<section class="home-sezione home-racconti">

			<?php // Titolo della sezione e link a tutti i workshop ?>
			<div class="home-racconti-testa d-flex flex-column flex-md-row justify-content-md-between align-items-md-center">
				<h2 class="home-sezione-titolo"><?php esc_html_e( 'Ultimi racconti', 'moi' ); ?></h2>
				<a class="home-racconti-tutti" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>">
					<?php esc_html_e( 'Tutti i racconti', 'moi' ); ?> <span aria-hidden="true">→</span>
				</a>
			</div>

			<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 g-md-4">
				<?php while ( $racconti->have_posts() ) : ?>
					<?php
					$racconti->the_post();
					$copertina   = get_field( 'copertina' );

					// Il tema del workshop (uno dei 10): serve per il simbolo e per le informazioni
					$elenco_temi = get_the_terms( get_the_ID(), 'tema' );
					$slug_tema   = ( $elenco_temi && ! is_wp_error( $elenco_temi ) ) ? $elenco_temi[0]->slug : '';
					$ha_tema     = isset( $temi[ $slug_tema ] );

					// Posizione della card: 0, 1, 2...
					// La 4ª si vede da tablet in su, la 5ª e la 6ª solo su desktop.
					$posizione  = $racconti->current_post;
					$visibilita = '';
					if ( 3 === $posizione ) {
						$visibilita = ' d-none d-md-block';
					} elseif ( $posizione >= 4 ) {
						$visibilita = ' d-none d-xl-block';
					}
					?>
					<div class="col<?php echo esc_attr( $visibilita ); ?>">
						<a class="card-racconto d-flex flex-column h-100" href="<?php the_permalink(); ?>">

							<?php // Immagine di copertina: WordPress sceglie la misura giusta per lo schermo (srcset) ?>
							<div class="card-racconto-immagine">
								<?php if ( $copertina ) : ?>
									<?php echo wp_get_attachment_image( $copertina['ID'], 'card', false, array( 'class' => 'w-100 h-100', 'sizes' => '(min-width: 1200px) 421px, (min-width: 768px) 50vw, 100vw', 'alt' => '' ) ); ?>
								<?php endif; ?>
							</div>

							<?php // Barra in basso: titolo e informazioni a sinistra, simbolo del tema a destra ?>
							<div class="card-racconto-barra d-flex align-items-center">
								<div class="card-racconto-testi flex-grow-1">
									<h3 class="card-racconto-titolo"><?php the_title(); ?></h3>
									<?php // Il tema si vede dal simbolo; chi usa il lettore di schermo lo sente scritto ?>
									<?php if ( $ha_tema ) : ?>
										<span class="visually-hidden"><?php echo esc_html( sprintf( __( 'Tema: %s', 'moi' ), $temi[ $slug_tema ] ) ); ?></span>
									<?php endif; ?>
									<?php // Sotto il titolo solo i docenti (più di uno: separati dalla virgola, vedi custom.css) ?>
									<?php if ( have_rows( 'docenti' ) ) : ?>
										<p class="card-racconto-docenti"><?php while ( have_rows( 'docenti' ) ) : the_row(); ?><span class="card-docente-nome"><?php the_sub_field( 'nome' ); ?></span><?php endwhile; ?></p>
									<?php endif; ?>
								</div>
								<?php if ( $ha_tema ) : ?>
									<?php // Il simbolo del tema (solo decorazione): a riposo e premuto (si scambiano in custom.css) ?>
									<img class="card-racconto-simbolo simbolo-riposo flex-shrink-0"
										src="<?php echo esc_url( $simbolo_tema( $slug_tema ) ); ?>"
										alt="" width="96" height="96" loading="lazy">
									<img class="card-racconto-simbolo simbolo-premuto flex-shrink-0"
										src="<?php echo esc_url( $simbolo_tema( $slug_tema, 'premuto' ) ); ?>"
										alt="" width="96" height="96" fetchpriority="low">
								<?php endif; ?>
							</div>

						</a>
					</div>
				<?php endwhile; ?>
				<?php // Fine del giro: si torna al contenuto della pagina ?>
				<?php wp_reset_postdata(); ?>
			</div>

		</section>
	<?php endif; ?>


	<?php
	/*
	 * TORNA SU: casella fissa in basso a destra, freccia di quadratini. Compare dopo uno schermo di scorrimento
	 * (lo fa js/custom.js, sezione HOME): senza JavaScript resta nascosta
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
