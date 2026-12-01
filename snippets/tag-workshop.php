<?php
/**
 * TIPO DEL WORKSHOP come etichette cliccabili (i "badge" di Bootstrap).
 * Si usa dentro un workshop (singolo o card).
 * Finché al workshop non è assegnato un tipo, non compare nulla.
 */

$elenco_tipi = get_the_terms( get_the_ID(), 'tipo' );
?>
<?php if ( $elenco_tipi && ! is_wp_error( $elenco_tipi ) ) : ?>
	<div class="tag-workshop">
		<?php foreach ( $elenco_tipi as $tipo ) : ?>
			<a class="badge text-bg-dark text-decoration-none" href="<?php echo esc_url( get_term_link( $tipo ) ); ?>"><?php echo esc_html( $tipo->name ); ?></a>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
