<?php
/**
 * Template Name: MOI Archivio
 * Template Post Type: page
 *
 * L'ARCHIVIO: tutte le edizioni di Matter of Identity, una tessera per
 * edizione. Indirizzi: /archivio/, in inglese /en/archive/.
 * Design: "Archivio · proposta 2", approvato in classe il 2 dicembre 2026.
 *
 * La prima tessera è l'edizione di quest'anno (bordeaux, "In corso" finché
 * dura la settimana) e porta alla pagina "Il progetto". Le altre aprono il
 * sito di ogni edizione su workshop.naba.it.
 * Le edizioni passate sono scritte in inc/edizione.php, punto 7 (moi_edizioni).
 *
 * Quante tessere per riga (classi di Bootstrap): 1 sul telefono, 2 sul
 * tablet, 3 sul desktop.
 *
 * Tessera: template-parts/edizioni/tessera.php
 * CSS: css/edizioni.css, css/componenti.css (apertura)
 */

defined( 'ABSPATH' ) || exit;

get_header();

$edizioni = moi_lista_edizioni(); // dalla pagina Archivio italiana, o dal tema (inc/testi.php, punto 5)
$quante   = count( $edizioni ) + 1; // più quella di quest'anno
?>

<?php while ( have_posts() ) : ?>
	<?php the_post(); ?>
	<?php
	// La frase d'apertura: quella del campo, oppure una che conta le edizioni
	$introduzione = moi_testo( 'archivio', 'introduzione' );
	if ( '' === $introduzione ) {
		/* translators: %s: quante edizioni, in lettere ("Nove") */
		$introduzione = sprintf( __( '%s edizioni. Scegline una per aprire il suo sito.', 'moi' ), ucfirst( moi_numero_in_lettere( $quante ) ) );
	}
	?>

	<main class="edizioni">

		<?php
		get_template_part(
			'template-parts/componenti/apertura-pagina',
			null,
			array(
				'occhiello' => moi_testo( 'archivio', 'occhiello' ),
				'titolo'    => get_the_title(),
				'testo'     => $introduzione,
			)
		);
		?>

		<section class="edizioni-sezione" aria-label="<?php esc_attr_e( 'Le edizioni', 'moi' ); ?>">
			<ol class="edizioni-lista row row-cols-1 row-cols-md-2 row-cols-xl-3 list-unstyled" reversed>

				<li class="col">
					<?php get_template_part( 'template-parts/edizioni/tessera', null, array( 'attuale' => true ) ); ?>
				</li>

				<?php foreach ( $edizioni as $edizione ) : ?>
					<li class="col">
						<?php get_template_part( 'template-parts/edizioni/tessera', null, array( 'edizione' => $edizione ) ); ?>
					</li>
				<?php endforeach; ?>

			</ol>
		</section>

	</main>

<?php endwhile; ?>

<?php
get_footer();
