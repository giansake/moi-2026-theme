<?php
/**
 * CITTÀ DEL WORKSHOP come etichette cliccabili (i "badge" di Bootstrap).
 * Si usa dentro un workshop (singolo o card).
 * Per il tipo al posto della città, cambia 'citta' con 'tipo'.
 */

$elenco_citta = get_the_terms( get_the_ID(), 'citta' );
?>
<div class="tag-workshop">
	<?php if ( $elenco_citta && ! is_wp_error( $elenco_citta ) ) : ?>
		<?php foreach ( $elenco_citta as $citta ) : ?>
			<a class="badge text-bg-dark text-decoration-none" href="<?php echo esc_url( get_term_link( $citta ) ); ?>"><?php echo esc_html( $citta->name ); ?></a>
		<?php endforeach; ?>
	<?php endif; ?>
</div>
