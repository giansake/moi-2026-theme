<?php
/**
 * ARCHIVIO WORKSHOP. Indirizzi: /workshop/  /citta/milano/  /tipo/nome-del-tipo/
 * (functions.php manda qui anche le pagine di una città o di un tipo)
 * CSS: css/custom.css, sezione "Archivio workshop" e "Card workshop"
 *
 * Qui WordPress ha già preparato l'elenco dei workshop:
 * basta fare il giro del Loop e stampare una card per ognuno.
 */

get_header();
?>

<div class="wrapper archivio-workshop">
	<div class="container py-5">

		<div class="archivio-intestazione mb-4">
			<?php if ( is_tax() ) : ?>
				<?php // Pagina di una città o di un tipo: il titolo è il nome (Milano, Roma...) ?>
				<h1 class="archivio-titolo"><?php single_term_title(); ?></h1>
			<?php else : ?>
				<h1 class="archivio-titolo"><?php esc_html_e( 'Workshop', 'moi' ); ?></h1>
			<?php endif; ?>

			<?php // Link per filtrare per città: vedi snippets/filtro-citta.php ?>
			<?php get_template_part( 'snippets/filtro-citta' ); ?>
		</div>

		<?php
		// row-cols-1 = una card per riga sul telefono
		// row-cols-md-2 = due dal tablet, row-cols-lg-3 = tre dal computer
		// g-4 = spazio tra le card
		?>
		<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<div class="col">
					<?php get_template_part( 'snippets/card-workshop' ); ?>
				</div>
			<?php endwhile; ?>
		</div>

	</div>
</div>

<?php
get_footer();
