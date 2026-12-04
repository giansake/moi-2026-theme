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
 *   (idee      "Il tema in breve", le tre card: tolta il 4 dicembre 2026. Il pezzo
 *              è ancora in progetto/idee.php, per rimetterla basta richiamarlo)
 *   intervista il video con il rettore, da YouTube (qui sotto, nel template; css/progetto.css, punto 6)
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



		<?php
		/*
		 * L'INTERVISTA: il video con il rettore, Guido Tattoni, subito dopo
		 * l'apertura e prima de "Il testo". Il percorso di chi arriva: ascolta
		 * per due minuti chi ha pensato l'edizione, e solo dopo, se vuole,
		 * legge il testo lungo. Il video è su YouTube (dal 4 dicembre; prima era
		 * un MP4 della libreria media): il link si incolla in bacheca, scheda
		 * "Intervista" della pagina (acf-json/group_progetto.json). Copertina e
		 * sottotitoli si mettono su YouTube. La pagina inglese, se non ha un
		 * link suo, usa quello della pagina italiana.
		 *
		 * Senza link (o con un link che non è di YouTube) la sezione non si vede. Chi può modificare la pagina vede
		 * invece il riquadro vuoto, per sapere dove arriverà.
		 *
		 * CSS: css/progetto.css, punto 6 "Intervista"
		 */
		$intervista_da = get_the_ID();
		$intervista    = moi_id_youtube( get_field( 'intervista_youtube', $intervista_da ) );
		if ( ! $intervista && function_exists( 'pll_get_post' ) ) {
			$italiana = pll_get_post( get_the_ID(), 'it' );
			if ( $italiana && (int) $italiana !== get_the_ID() ) {
				$intervista_da = (int) $italiana;
				$intervista    = moi_id_youtube( get_field( 'intervista_youtube', $intervista_da ) );
			}
		}
		$intervista_bozza = ! $intervista && current_user_can( 'edit_post', get_the_ID() );
		?>

		<?php if ( $intervista || $intervista_bozza ) : ?>
			<?php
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
						<?php if ( $intervista ) : ?>
							<?php
							// Il lettore di YouTube, dal dominio senza cookie: si carica solo
							// quando la sezione si avvicina (loading="lazy") e parte solo se lo si avvia.
							// Interfaccia e sottotitoli nella lingua della pagina, a fine video niente
							// suggerimenti di altri canali (rel=0)
							$intervista_lingua = function_exists( 'pll_current_language' ) && pll_current_language() ? pll_current_language() : 'it';
							$intervista_src    = add_query_arg(
								array(
									'rel'           => 0,
									'hl'            => $intervista_lingua,
									'cc_lang_pref'  => $intervista_lingua,
								),
								'https://www.youtube-nocookie.com/embed/' . rawurlencode( $intervista )
							);
							?>
							<iframe class="progetto-intervista-schermo" src="<?php echo esc_url( $intervista_src ); ?>" title="<?php echo esc_attr( sprintf( /* translators: %s: chi parla nel video */ __( 'Video: l\'intervista a %s', 'moi' ), $intervista_testi['persona'] ) ); ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
						<?php else : ?>
							<div class="progetto-intervista-schermo progetto-intervista-vuoto">
								<p><?php esc_html_e( 'Qui arriverà il video dell\'intervista. Lo vede solo chi modifica la pagina: incolla il link YouTube nella scheda «Intervista».', 'moi' ); ?></p>
							</div>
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
