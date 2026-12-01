<?php
/**
 * Template Name: MOI Copertina
 * Template Post Type: post, page
 *
 * ^ Queste due righe qui sopra sono la "carta d'identità" del template.
 *   Template Name:      il nome che compare nell'editor, nel pannello a destra, sotto "Template".
 *   Template Post Type: dove si può scegliere (post = articoli, page = pagine).
 *
 * COSA FA: immagine in evidenza grande, a tutta larghezza, poi titolo
 * e testo in una colonna stretta al centro.
 * CSS: css/custom.css, sezione "Template Copertina"
 */

// Parte alta del sito: <head>, logo, menu. Arriva da Understrap (header.php del tema padre).
get_header();
?>

<div class="wrapper template-copertina">

	<?php
	/*
	 * IL LOOP
	 * have_posts()  "c'è un contenuto da mostrare?"
	 * the_post()    "prepara il prossimo": da qui the_title(), the_content()... parlano di lui
	 * Su una pagina o un articolo il giro si fa una volta sola.
	 */
	?>
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>

		<?php // Immagine in evidenza, solo se è stata scelta nell'editor ?>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="copertina-immagine">
				<?php the_post_thumbnail( 'full', array( 'class' => 'img-fluid w-100' ) ); ?>
			</div>
		<?php endif; ?>

		<?php
		// container = colonna centrata con margini ai lati (Bootstrap)
		// row + col-lg-8 offset-lg-2 = 8 colonne su 12, spostata di 2: il testo sta al centro
		?>
		<div class="container py-5">
			<div class="row">
				<div class="col-lg-8 offset-lg-2">

					<h1 class="copertina-titolo"><?php the_title(); ?></h1>

					<div class="copertina-testo">
						<?php // Il testo scritto nell'editor di WordPress ?>
						<?php the_content(); ?>
					</div>

				</div>
			</div>
		</div>

	<?php endwhile; ?>

</div>

<?php
// Parte bassa del sito: footer e script. Arriva da Understrap (footer.php del tema padre).
get_footer();
