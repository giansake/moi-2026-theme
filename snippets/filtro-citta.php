<?php
/**
 * FILTRO PER CITTÀ: un link a "tutti" e un link per ogni città.
 * Si usa nell'archivio workshop. Usa i "nav pills" di Bootstrap:
 * la classe active segna la pagina in cui ci si trova.
 */

$tutte_le_citta = get_terms(
	array(
		'taxonomy'   => 'citta',
		'hide_empty' => true,
	)
);
?>
<div class="filtro nav nav-pills mt-3">
	<a class="nav-link<?php echo is_post_type_archive( 'workshop' ) ? ' active' : ''; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>"><?php esc_html_e( 'Tutti', 'moi' ); ?></a>
	<?php if ( ! is_wp_error( $tutte_le_citta ) ) : ?>
		<?php foreach ( $tutte_le_citta as $citta ) : ?>
			<a class="nav-link<?php echo is_tax( 'citta', $citta->term_id ) ? ' active' : ''; ?>" href="<?php echo esc_url( get_term_link( $citta ) ); ?>"><?php echo esc_html( $citta->name ); ?></a>
		<?php endforeach; ?>
	<?php endif; ?>
</div>
