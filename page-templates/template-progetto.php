<?php
/**
 * Template Name: MOI Progetto
 * Template Post Type: page
 *
 * LA PAGINA DEL PROGETTO: il tema dell'edizione, Fantasia.
 * Indirizzi: /il-progetto/, in inglese /en/the-project/.
 * Design: Loveth, Figma "03 · Il progetto / Edizione · desktop".
 *
 * La pagina è fatta di pezzi, dall'alto in basso:
 *   apertura   occhiello, "FANTASIA", una frase, le pillole con i dati e MOI
 *              fatto di moduli (template-parts/componenti/apertura-pagina.php)
 *   indice     i link alle sezioni della pagina (template-parts/progetto/indice.php)
 *   idee       "Il tema in breve": tre idee in tre card (progetto/idee.php)
 *   intervista il video con il rettore (qui sotto, nel template; css/progetto.css, punto 6)
 *   testo      "Il testo": la frase scelta, gli autori, un riassunto e il
 *              testo completo, che si apre con "Leggi tutto il testo" (progetto/testo.php)
 *   temi       "Dieci temi": la griglia dei temi della Home (componenti/griglia-temi.php)
 *   racconti   "Leggi i racconti" e "Sfoglia l'archivio" (progetto/racconti.php)
 *
 * Da dove arrivano i testi: dai campi della pagina, in bacheca (gruppo
 * "Pagina del progetto: i testi", acf-json/group_progetto.json), una
 * scheda per sezione. Un campo vuoto mostra il testo di partenza
 * (inc/testi.php), già tradotto in inglese. Il testo completo dell'edizione
 * è il contenuto della pagina, nell'editor.
 *
 * CSS: css/progetto.css (la pagina), css/componenti.css (apertura, griglia, bottoni)
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<?php while ( have_posts() ) : ?>
	<?php
	the_post();

	// Quanti workshop: si contano quelli pubblicati in italiano (ogni
	// workshop ha la sua copia italiana, quella inglese può mancare)
	$base     = function_exists( 'pll_default_language' ) ? pll_default_language() : '';
	$conteggio = new WP_Query(
		array(
			'post_type'      => 'workshop',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'lang'           => $base,
			'no_found_rows'  => false,
		)
	);
	$quanti = (int) $conteggio->found_posts;

	$pillole = array(
		/* translators: %s: il periodo dei workshop, "30 nov – 4 dic" */
		sprintf( __( '%s 2026', 'moi' ), moi_periodo() ),
		moi_testo( 'progetto', 'luogo' ),
	);
	if ( $quanti ) {
		/* translators: %d: quanti workshop ci sono */
		$pillole[] = sprintf( _n( '%d workshop', '%d workshop', $quanti, 'moi' ), $quanti );
	}
	/* translators: %d: quanti temi ci sono */
	$pillole[] = sprintf( _n( '%d tema', '%d temi', count( moi_temi() ), 'moi' ), count( moi_temi() ) );

	$idee = array();
	foreach ( array( 1, 2, 3 ) as $numero ) {
		$idee[] = array(
			'titolo' => moi_testo( 'progetto', 'idea_' . $numero . '_titolo' ),
			'testo'  => moi_testo( 'progetto', 'idea_' . $numero . '_testo' ),
		);
	}
	?>

	<main class="progetto">

		<?php
		get_template_part(
			'template-parts/componenti/apertura-pagina',
			null,
			array(
				'occhiello' => moi_testo( 'progetto', 'occhiello' ),
				'titolo'    => moi_testo( 'progetto', 'titolo' ),
				'testo'     => moi_testo( 'progetto', 'introduzione' ),
				'pillole'   => $pillole,
				'lato'      => 'template-parts/componenti/moi-moduli',
			)
		);
		?>


		<?php get_template_part( 'template-parts/progetto/idee', null, array( 'idee' => $idee ) ); ?>

		<?php
		/*
		 * L'INTERVISTA: il video con il rettore, Guido Tattoni, subito dopo
		 * "Il tema in breve" e prima de "Il testo". Il percorso di chi arriva:
		 * capisce in tre idee di che si parla, poi ascolta per due minuti chi
		 * ha pensato l'edizione, e solo dopo, se vuole, legge il testo lungo. Il video è un file della libreria media, niente
		 * YouTube o Vimeo. Si sceglie in bacheca, scheda "Intervista" della
		 * pagina (acf-json/group_progetto.json), con la copertina e i
		 * sottotitoli (.vtt). La pagina inglese, se non ha un video suo, usa
		 * quello della pagina italiana.
		 *
		 * Senza video la sezione non si vede. Chi può modificare la pagina vede
		 * invece il riquadro vuoto, per sapere dove arriverà.
		 *
		 * CSS: css/progetto.css, punto 6 "Intervista"
		 */
		$intervista_da = get_the_ID();
		$intervista    = get_field( 'intervista_video', $intervista_da );
		if ( ! $intervista && function_exists( 'pll_get_post' ) ) {
			$italiana = pll_get_post( get_the_ID(), 'it' );
			if ( $italiana && (int) $italiana !== get_the_ID() ) {
				$intervista_da = (int) $italiana;
				$intervista    = get_field( 'intervista_video', $intervista_da );
			}
		}
		$intervista_url   = $intervista ? wp_get_attachment_url( (int) $intervista ) : '';
		$intervista_bozza = ! $intervista_url && current_user_can( 'edit_post', get_the_ID() );
		?>

		<?php if ( $intervista_url || $intervista_bozza ) : ?>
			<?php
			$intervista_poster = get_field( 'intervista_poster', $intervista_da );
			$intervista_vtt    = get_field( 'intervista_sottotitoli', $intervista_da );
			$intervista_meta   = $intervista ? wp_get_attachment_metadata( (int) $intervista ) : array();
			$intervista_durata = ! empty( $intervista_meta['length_formatted'] ) ? $intervista_meta['length_formatted'] : '';
			$intervista_trasc  = get_field( 'intervista_trascrizione' );

			// I testi: quelli della pagina, altrimenti quelli scritti qui
			$intervista_testi = array(
				'occhiello' => get_field( 'intervista_occhiello' ) ? get_field( 'intervista_occhiello' ) : __( 'L\'intervista', 'moi' ),
				'titolo'    => get_field( 'intervista_titolo' ) ? get_field( 'intervista_titolo' ) : __( 'Perché la fantasia, oggi', 'moi' ),
				'testo'     => get_field( 'intervista_testo' ),
				'persona'   => get_field( 'intervista_persona' ) ? get_field( 'intervista_persona' ) : 'Guido Tattoni',
				'ruolo'     => get_field( 'intervista_ruolo' ) ? get_field( 'intervista_ruolo' ) : __( 'Rettore di NABA', 'moi' ),
			);
			?>
			<section class="progetto-sezione progetto-intervista" id="intervista" aria-labelledby="intervista-titolo">
				<div class="progetto-intervista-griglia">

					<div class="progetto-intestazione progetto-intervista-testi">
						<p class="progetto-occhiello"><?php echo esc_html( $intervista_testi['occhiello'] ); ?></p>
						<h2 class="progetto-titolo" id="intervista-titolo"><?php echo esc_html( $intervista_testi['titolo'] ); ?></h2>
						<?php if ( $intervista_testi['testo'] ) : ?>
							<p class="progetto-intro"><?php echo esc_html( $intervista_testi['testo'] ); ?></p>
						<?php endif; ?>
						<p class="progetto-intervista-chi">
							<span class="progetto-intervista-nome"><?php echo esc_html( $intervista_testi['persona'] ); ?></span>
							<span class="progetto-intervista-ruolo"><?php echo esc_html( $intervista_testi['ruolo'] ); ?></span>
						</p>
					</div>

					<figure class="progetto-intervista-video">
						<?php if ( $intervista_url ) : ?>
							<?php // Parte solo quando lo si avvia: niente audio a sorpresa. preload="metadata" scarica solo durata e primo fotogramma ?>
							<video class="progetto-intervista-schermo" controls playsinline preload="metadata"
								<?php if ( $intervista_poster ) : ?>poster="<?php echo esc_url( wp_get_attachment_image_url( (int) $intervista_poster, 'large' ) ); ?>"<?php endif; ?>>
								<source src="<?php echo esc_url( $intervista_url ); ?>" type="<?php echo esc_attr( get_post_mime_type( (int) $intervista ) ); ?>">
								<?php if ( $intervista_vtt ) : ?>
									<track kind="captions" src="<?php echo esc_url( wp_get_attachment_url( (int) $intervista_vtt ) ); ?>" srclang="<?php echo esc_attr( function_exists( 'pll_current_language' ) ? pll_current_language() : 'it' ); ?>" label="<?php esc_attr_e( 'Sottotitoli', 'moi' ); ?>">
								<?php endif; ?>
							</video>
						<?php else : ?>
							<div class="progetto-intervista-schermo progetto-intervista-vuoto">
								<p><?php esc_html_e( 'Qui arriverà il video dell\'intervista. Lo vede solo chi modifica la pagina: si carica nella scheda «Intervista».', 'moi' ); ?></p>
							</div>
						<?php endif; ?>
						<?php
						// Sotto il video: quanto dura e se ha i sottotitoli (chi parla è già accanto)
						$intervista_nota = array();
						if ( $intervista_durata ) {
							/* translators: %s: durata del video, "4:12" */
							$intervista_nota[] = sprintf( __( 'Durata %s', 'moi' ), $intervista_durata );
						}
						if ( $intervista_vtt ) {
							$intervista_nota[] = __( 'Con sottotitoli', 'moi' );
						}
						?>
						<?php if ( $intervista_nota ) : ?>
							<figcaption class="progetto-intervista-didascalia"><?php echo esc_html( implode( ' · ', $intervista_nota ) ); ?></figcaption>
						<?php endif; ?>
					</figure>

					<?php if ( $intervista_trasc ) : ?>
						<?php // La trascrizione: per chi non può o non vuole ascoltare. Chiusa, si apre col bottone ?>
						<details class="progetto-completo progetto-intervista-trascrizione">
							<summary class="bottone bottone-vuoto">
								<span class="progetto-completo-apri"><?php esc_html_e( 'Leggi la trascrizione', 'moi' ); ?></span>
								<span class="progetto-completo-chiudi"><?php esc_html_e( 'Chiudi la trascrizione', 'moi' ); ?></span>
							</summary>
							<div class="progetto-completo-testo"><?php echo wp_kses_post( wpautop( $intervista_trasc ) ); ?></div>
						</details>
					<?php endif; ?>

				</div>
			</section>
		<?php endif; ?>

		<?php
		get_template_part(
			'template-parts/progetto/testo',
			null,
			array(
				'citazione' => moi_testo( 'progetto', 'citazione' ),
				'autori'    => moi_testo( 'progetto', 'autori' ),
				'riassunto' => moi_testo( 'progetto', 'riassunto' ),
			)
		);
		?>

		<?php
		get_template_part(
			'template-parts/componenti/griglia-temi',
			null,
			array(
				'occhiello' => moi_testo( 'progetto', 'temi_occhiello' ),
				'titolo'    => moi_testo( 'progetto', 'temi_titolo' ),
				'testo'     => '', // la frase sotto il titolo è stata tolta
				'id'        => 'temi',
				'classe'    => 'progetto-temi',
			)
		);
		?>

		<?php get_template_part( 'template-parts/progetto/racconti' ); ?>

	</main>

<?php endwhile; ?>

<?php get_template_part( 'template-parts/componenti/torna-su' ); ?>

<?php
get_footer();
