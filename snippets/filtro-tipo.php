<?php
/**
 * FILTRO PER TIPO: un link a "tutti" e un link per ogni tipo di workshop.
 * Si usa nell'archivio workshop. Usa i "nav pills" di Bootstrap:
 * la classe active segna la pagina in cui ci si trova.
 *
 * I tipi si decidono con il tema dell'anno (bacheca: Workshop > Tipi).
 * Finché non ce n'è nessuno, il filtro non compare.
 */

$tutti_i_tipi = get_terms(
	array(
		'taxonomy'   => 'tipo',
		'hide_empty' => true,
	)
);
?>
<?php if ( $tutti_i_tipi && ! is_wp_error( $tutti_i_tipi ) ) : ?>
	<div class="filtro nav nav-pills mt-3">
		<a class="nav-link<?php echo is_post_type_archive( 'workshop' ) ? ' active' : ''; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>"><?php esc_html_e( 'Tutti', 'moi' ); ?></a>
		<?php foreach ( $tutti_i_tipi as $tipo ) : ?>
			<a class="nav-link<?php echo is_tax( 'tipo', $tipo->term_id ) ? ' active' : ''; ?>" href="<?php echo esc_url( get_term_link( $tipo ) ); ?>"><?php echo esc_html( $tipo->name ); ?></a>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
