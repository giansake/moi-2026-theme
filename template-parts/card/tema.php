<?php
/**
 * TESSERA TEMA: uno dei 10 temi, con il suo simbolo. Tutta la tessera è un
 * link alla pagina di quel tema (moi_link_tema, inc/tag-template.php).
 *
 * Si usa così:
 *
 *   get_template_part( 'template-parts/card/tema', null, array( 'slug' => 'mondi-possibili' ) );
 *
 *   slug    il tema, come è scritto in inc/edizione.php, punto 3
 *   forma   'tessera' (di solito: nella Home) oppure 'riga' (nella pagina
 *           di un tema, "Gli altri 9 temi")
 *
 * Tessera. Telefono e tablet: il simbolo sopra, il nome sotto.
 * Desktop: il simbolo a sinistra, il nome accanto.
 * Riga: sempre il simbolo a sinistra, il nome accanto e una freccia in fondo.
 *
 * CSS: css/componenti.css, punto 7 "Tessera tema"
 */

defined( 'ABSPATH' ) || exit;

$slug  = ! empty( $args['slug'] ) ? $args['slug'] : '';
$riga  = isset( $args['forma'] ) && 'riga' === $args['forma'];
$temi  = moi_temi();
$class = $riga ? 'card-tema card-tema-riga' : 'card-tema';

// Un tema che negli elenchi non c'è: non si stampa nulla
if ( ! isset( $temi[ $slug ] ) ) {
	return;
}
?>
<a class="<?php echo esc_attr( $class ); ?>" href="<?php echo esc_url( moi_link_tema( $slug ) ); ?>">
	<?php
	get_template_part(
		'template-parts/componenti/simbolo-tema',
		null,
		array(
			'numero' => $temi[ $slug ]['numero'],
			'misura' => 'piccolo',
		)
	);
	?>
	<span class="card-tema-nome"><?php echo esc_html( $temi[ $slug ]['nome'] ); ?></span>
	<?php if ( $riga ) : ?>
		<?php moi_icona( 'freccia' ); ?>
	<?php endif; ?>
</a>
