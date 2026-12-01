<?php
/**
 * GALLERIA DEL WORKSHOP: il campo "galleria" (tipo Galleria di SCF).
 * Si usa in single-workshop.php.
 * get_field( 'galleria' ) restituisce un elenco di immagini, nell'ordine
 * scelto in bacheca trascinandole. Ogni immagine ha url, alt e sizes.
 * CSS: css/custom.css, sezione "Singolo workshop"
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
