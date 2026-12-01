<?php
/**
 * Template Name: MOI Due colonne
 * Template Post Type: post, page
 *
 * COSA FA: a sinistra titolo e testo, a destra immagine in evidenza
 * e qualche informazione (data, autore). Sul telefono le colonne
 * vanno una sotto l'altra.
 * CSS: css/custom.css, sezione "Template Due colonne"
 *
 * Per partire da qui con un template nuovo: copia questo file,
 * cambia nome al file e cambia la riga "Template Name".
 */

get_header();
?>

<div class="wrapper template-due-colonne">
	<div class="container py-5">

		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>

			<?php
			// row = una riga di Bootstrap, divisa in 12 colonne.
			// col-md-8 + col-md-4 = 8 + 4 = 12: due colonne dal tablet in su.
			// Sotto il tablet (md) ogni colonna prende tutta la larghezza.
			?>
			<div class="row g-5">

				<div class="col-md-8">
					<h1 class="due-colonne-titolo"><?php the_title(); ?></h1>
					<div class="due-colonne-testo">
						<?php the_content(); ?>
					</div>
				</div>

				<div class="col-md-4">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="due-colonne-immagine mb-3">
							<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid' ) ); ?>
						</div>
					<?php endif; ?>

					<div class="due-colonne-info">
						<?php // Data di pubblicazione, nel formato scelto in Impostazioni > Generali ?>
						<span class="d-block"><?php echo esc_html( get_the_date() ); ?></span>
						<?php // Chi l'ha scritto ?>
						<span class="d-block"><?php the_author(); ?></span>
					</div>
				</div>

			</div>

		<?php endwhile; ?>

	</div>
</div>

<?php
get_footer();
