<?php
/**
 * GALLERIA DEL WORKSHOP: il campo "galleria" (tipo Galleria di SCF).
 * get_field( 'galleria' ) restituisce un elenco di immagini, nell'ordine
 * scelto in bacheca trascinandole. Ogni immagine ha url, alt e sizes.
 * Le immagini stanno su due colonne (classi di Bootstrap).
 *
 * È l'esempio più semplice di come si legge una galleria. La pagina di un
 * workshop ora usa la pellicola di Loveth (template-parts/articolo/pellicola.php):
 * questo file non lo stampa più nessuno, resta per esercitarsi.
 * CSS: css/articolo.css, punto 4 "Scheda"
 */

$galleria = get_field( 'galleria' );
?>
<?php if ( $galleria ) : ?>
	<div class="galleria row row-cols-2 g-3 mt-4">
		<?php foreach ( $galleria as $immagine ) : ?>
			<div class="col galleria-immagine">
				<img class="img-fluid" src="<?php echo esc_url( $immagine['sizes']['large'] ); ?>" alt="<?php echo esc_attr( $immagine['alt'] ); ?>">
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
