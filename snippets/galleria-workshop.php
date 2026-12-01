<?php
/**
 * GALLERIA DEL WORKSHOP: i campi galleria_1 ... galleria_6
 * Si usa in single-workshop.php. Le immagini non caricate vengono saltate.
 * CSS: css/custom.css, sezione "Singolo workshop"
 */
?>
<div class="galleria row row-cols-2 g-3 mt-4">
	<?php for ( $numero = 1; $numero <= 6; $numero++ ) : ?>
		<?php $immagine = get_field( 'galleria_' . $numero ); ?>
		<?php if ( $immagine ) : ?>
			<div class="col galleria-immagine">
				<img class="img-fluid" src="<?php echo esc_url( $immagine['sizes']['large'] ); ?>" alt="<?php echo esc_attr( $immagine['alt'] ); ?>">
			</div>
		<?php endif; ?>
	<?php endfor; ?>
</div>
