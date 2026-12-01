<?php
/**
 * SINGOLO WORKSHOP. Indirizzo: /workshop/nome-del-workshop/
 * CSS: css/custom.css, sezione "Singolo workshop"
 *
 * Il workshop non ha il testo dell'editor: tutto arriva dai campi ACF
 * del gruppo "Workshop", letti con get_field() e the_field().
 */

get_header();
?>

<div class="wrapper workshop">

	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php $copertina = get_field( 'copertina' ); ?>
		<?php $video = get_field( 'video' ); ?>

		<?php if ( $copertina ) : ?>
			<div class="workshop-copertina">
				<img class="img-fluid w-100" src="<?php echo esc_url( $copertina['url'] ); ?>" alt="<?php echo esc_attr( $copertina['alt'] ); ?>">
			</div>
		<?php endif; ?>

		<div class="container py-5">
			<div class="row g-5">

				<?php // Colonna grande: titolo, descrizione, galleria, video ?>
				<div class="col-lg-8">
					<h1 class="workshop-titolo"><?php the_title(); ?></h1>
					<span class="workshop-sottotitolo d-block"><?php the_field( 'sottotitolo_en' ); ?></span>

					<div class="workshop-descrizione mt-4"><?php the_field( 'descrizione' ); ?></div>

					<?php // Galleria: fino a 6 immagini ?>
					<?php get_template_part( 'snippets/galleria-workshop' ); ?>

					<?php if ( $video ) : ?>
						<div class="workshop-video mt-4">
							<video class="w-100" src="<?php echo esc_url( $video ); ?>" controls playsinline preload="metadata"></video>
						</div>
					<?php endif; ?>
				</div>

				<?php // Colonna piccola: docente, luogo, date, città, crediti ?>
				<div class="col-lg-4">
					<div class="workshop-info">
						<span class="workshop-etichetta d-block"><?php esc_html_e( 'Docente', 'moi' ); ?></span>
						<span class="workshop-docente d-block"><?php the_field( 'docente' ); ?></span>
						<div class="workshop-bio mb-3"><?php the_field( 'bio_docente' ); ?></div>

						<span class="workshop-luogo d-block"><?php the_field( 'luogo' ); ?></span>
						<span class="workshop-date d-block mb-3"><?php the_field( 'date' ); ?></span>

						<?php // Città del workshop come etichette cliccabili ?>
						<?php get_template_part( 'snippets/tag-workshop' ); ?>

						<span class="workshop-etichetta d-block mt-3"><?php esc_html_e( 'Redazione', 'moi' ); ?></span>
						<span class="workshop-crediti d-block"><?php the_field( 'crediti' ); ?></span>
					</div>
				</div>

			</div>

			<a class="workshop-indietro btn btn-outline-dark mt-5" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>"><?php esc_html_e( 'Tutti i workshop', 'moi' ); ?></a>
		</div>

	<?php endwhile; ?>

</div>

<?php
get_footer();
