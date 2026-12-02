<?php
/**
 * ELENCO DEI RACCONTI · GRIGLIA: una card per ogni workshop trovato.
 *
 * Qui WordPress ha già preparato l'elenco (già filtrato e ordinato):
 * basta fare il giro del Loop.
 * Quante card stanno in una riga lo decide il CSS, da solo, in base allo
 * spazio: una sul telefono, fino a quattro sul desktop.
 * Se non c'è nessun racconto, al posto della griglia c'è una frase.
 *
 * Card: template-parts/card/racconto.php, qui con le date accanto ai docenti
 * CSS: css/archivio.css, punto 4 "La griglia"
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="archivio-elenco" id="archivio-elenco" data-aggiorna>

	<?php if ( have_posts() ) : ?>

		<ul class="archivio-griglia list-unstyled">
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<li>
					<?php get_template_part( 'template-parts/card/racconto', null, array( 'date' => true ) ); ?>
				</li>
			<?php endwhile; ?>
		</ul>

	<?php else : ?>

		<div class="archivio-vuoto">
			<?php if ( moi_filtri_attivi() ) : ?>
				<p class="archivio-vuoto-testo"><?php esc_html_e( 'Nessun racconto con questi filtri.', 'moi' ); ?></p>
				<a class="link-azione" href="<?php echo esc_url( moi_link_azzera() ); ?>" data-archivio-link><?php esc_html_e( 'Azzera tutto', 'moi' ); ?></a>
			<?php else : ?>
				<p class="archivio-vuoto-testo"><?php esc_html_e( 'Qui non ci sono ancora racconti.', 'moi' ); ?></p>
			<?php endif; ?>
		</div>

	<?php endif; ?>

</div>
