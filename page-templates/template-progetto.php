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
 * "Pagina del progetto", acf-json/group_progetto.json). Un campo vuoto
 * mostra il testo scritto qui sotto, che ha già la sua traduzione inglese
 * (languages/en_US.po). Il testo completo dell'edizione è il contenuto
 * della pagina, nell'editor.
 *
 * CSS: css/progetto.css (la pagina), css/componenti.css (apertura, griglia, bottoni)
 */

defined( 'ABSPATH' ) || exit;

// Il valore di un campo della pagina, oppure il testo di partenza se il campo è vuoto
$campo = function ( $nome, $predefinito ) {
	$valore = function_exists( 'get_field' ) ? get_field( $nome ) : '';

	return ( is_string( $valore ) && '' !== trim( $valore ) ) ? trim( $valore ) : $predefinito;
};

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
		__( 'NABA Milano', 'moi' ),
	);
	if ( $quanti ) {
		/* translators: %d: quanti workshop ci sono */
		$pillole[] = sprintf( _n( '%d workshop', '%d workshop', $quanti, 'moi' ), $quanti );
	}
	/* translators: %d: quanti temi ci sono */
	$pillole[] = sprintf( _n( '%d tema', '%d temi', count( moi_temi() ), 'moi' ), count( moi_temi() ) );

	$idee = array();
	$predefinite = array(
		1 => array( __( 'Percezione', 'moi' ), __( 'Guardare non è registrare: quando vediamo, completiamo sempre quello che manca.', 'moi' ) ),
		2 => array( __( 'Come se', 'moi' ), __( 'La fantasia ci fa agire come se una cosa fosse vera: prove del mondo senza conseguenze.', 'moi' ) ),
		3 => array( __( 'Dispositivo', 'moi' ), __( 'Nei workshop la fantasia diventa uno strumento di progetto: genera forme, storie, oggetti.', 'moi' ) ),
	);
	foreach ( $predefinite as $numero => $idea ) {
		$idee[] = array(
			'titolo' => $campo( 'idea_' . $numero . '_titolo', $idea[0] ),
			'testo'  => $campo( 'idea_' . $numero . '_testo', $idea[1] ),
		);
	}
	?>

	<main class="progetto">

		<?php
		get_template_part(
			'template-parts/componenti/apertura-pagina',
			null,
			array(
				'occhiello' => $campo( 'occhiello', __( 'Matter of Identity · Edizione 2026', 'moi' ) ),
				'titolo'    => $campo( 'titolo', __( 'Fantasia', 'moi' ) ),
				'testo'     => $campo( 'introduzione', __( 'Che cosa succede quando immaginiamo? Per cinque giorni ottanta workshop provano a rispondere progettando il «come se».', 'moi' ) ),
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
				'citazione' => $campo( 'citazione', __( 'Tutto possiede il carattere del come-se.', 'moi' ) ),
				'autori'    => $campo( 'autori', 'Guido Tattoni, Dean · Simone Domenico Liscio, Short Programs Course Leader' ),
				'riassunto' => $campo( 'riassunto', __( 'Il testo parte dalle lezioni di Husserl sulla percezione e arriva alla fantasia come capacità di immaginare il possibile: un’illusione consapevole che l’arte e il progetto usano per generare cose nuove.', 'moi' ) ),
			)
		);
		?>

		<?php
		get_template_part(
			'template-parts/componenti/griglia-temi',
			null,
			array(
				'occhiello' => __( 'Dieci temi', 'moi' ),
				'titolo'    => __( 'Ogni workshop sta in un tema', 'moi' ),
				'testo'     => __( 'Tocca un tema per vedere i suoi racconti.', 'moi' ),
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
