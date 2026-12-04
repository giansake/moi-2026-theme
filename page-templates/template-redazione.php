<?php
/**
 * Template Name: MOI Redazione
 * Template Post Type: page
 *
 * LA PAGINA DELLA REDAZIONE: chi racconta i workshop.
 * Indirizzi: /redazione/, in inglese /en/editorial-team/.
 * Design e primo codice: Loveth, Figma "04 · Redazione" (ramo loveth-redaelli).
 *
 * La pagina è fatta di pezzi, dall'alto in basso:
 *   apertura   occhiello, "REDAZIONE", una frase e il campo di moduli
 *              (template-parts/componenti/apertura-pagina.php e campo-moduli.php)
 *   team       "I team": sei card, una per team (template-parts/redazione/team.php)
 *   foto       "La redazione al lavoro": la foto di gruppo (redazione/foto.php),
 *              solo se la pagina ha l'immagine in evidenza
 *   metodo     "Come lavoriamo": tre passi (redazione/metodo.php)
 *   contatti   "Contatti": il testo della pagina e i social (redazione/contatti.php)
 *
 * Da dove arrivano i contenuti, in bacheca:
 *   la foto di gruppo   l'immagine in evidenza della pagina (alt e didascalia
 *                       dalla libreria media)
 *   i contatti          il testo della pagina, nell'editor; vuoto, si vede una
 *                       frase di riserva
 *   i social            il menu "Footer · Seguici" (Aspetto > Menu), lo stesso del footer
 *   i nomi dei team     i campi "Persone" e "Supervisione" di ogni team, in fondo
 *                       alla pagina italiana (un nome per riga): cliccando la card
 *                       del team si aprono in una finestra. La pagina inglese li
 *                       prende da quella italiana
 *   i testi             occhiello, frase d'apertura, titoli e frasi delle
 *                       sezioni, nome e descrizione dei team, i tre passi:
 *                       i campi della pagina, una scheda per sezione
 *                       (acf-json/group_redazione.json); vuoti, si vede il
 *                       testo di partenza (inc/testi.php)
 * Le etichette ("Chiudi", "Supervisione"...) sono nei pezzi, tradotte in
 * languages/en_US.po.
 *
 * CSS: css/redazione.css (la pagina), css/componenti.css (apertura, campo di
 * moduli, bottoni, torna su)
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<?php while ( have_posts() ) : ?>
	<?php the_post(); ?>

	<main class="redazione">

		<?php
		get_template_part(
			'template-parts/componenti/apertura-pagina',
			null,
			array(
				'occhiello'      => moi_testo( 'redazione', 'occhiello' ),
				'titolo'         => get_the_title(),
				'testo'          => moi_testo( 'redazione', 'introduzione' ),
				'lato'           => 'template-parts/componenti/campo-moduli',
				'lato_argomenti' => array( 'seme' => 3 ),
			)
		);
		?>

		<?php get_template_part( 'template-parts/redazione/team' ); ?>

		<?php get_template_part( 'template-parts/redazione/foto' ); ?>

		<?php get_template_part( 'template-parts/redazione/metodo' ); ?>

		<?php
		/*
		 * LE ALTRE FOTO: le immagini del campo "galleria immagini aggiuntive"
		 * (scheda "La foto" della pagina), due affiancate sotto la foto di gruppo.
		 * La pagina inglese, se non ha foto sue, usa quelle della pagina italiana.
		 */
		$altre = get_field( 'galleria_immagini_aggiuntive' );
		if ( ! $altre && function_exists( 'pll_get_post' ) ) {
			$italiana = pll_get_post( get_the_ID(), 'it' );
			if ( $italiana && (int) $italiana !== get_the_ID() ) {
				$altre = get_field( 'galleria_immagini_aggiuntive', (int) $italiana );
			}
		}
		?>
		<?php if ( $altre ) : ?>
			<section class="redazione-sezione redazione-altre" aria-label="<?php esc_attr_e( 'Altre foto della redazione', 'moi' ); ?>">
			<div class="redazione-altre-foto">
				<?php foreach ( $altre as $altra ) : ?>
					<?php $altra_id = is_array( $altra ) ? (int) $altra['ID'] : (int) $altra; ?>
					<figure class="redazione-altra-foto">
						<?php
						echo wp_get_attachment_image(
							$altra_id,
							'large',
							false,
							array(
								'class' => 'redazione-altra-foto-immagine',
								'sizes' => '(min-width: 768px) 50vw, 100vw',
							)
						);
						?>
						<?php if ( wp_get_attachment_caption( $altra_id ) ) : ?>
							<figcaption class="redazione-foto-didascalia"><?php echo esc_html( wp_get_attachment_caption( $altra_id ) ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endforeach; ?>
			</div>
			</section>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/redazione/contatti' ); ?>

	</main>

<?php endwhile; ?>

<?php get_template_part( 'template-parts/componenti/torna-su' ); ?>

<?php
get_footer();
