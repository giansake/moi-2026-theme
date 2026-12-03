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

		<?php get_template_part( 'template-parts/progetto/indice' ); ?>

		<?php get_template_part( 'template-parts/progetto/idee', null, array( 'idee' => $idee ) ); ?>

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
				'testo'     => moi_testo( 'progetto', 'temi_testo' ),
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
