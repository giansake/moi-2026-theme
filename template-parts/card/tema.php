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
 *
 * Telefono e tablet: il simbolo sopra, il nome sotto.
 * Desktop: il simbolo a sinistra, il nome accanto.
 * Le tessere sono tutte alte uguali, anche con un nome su due righe.
 * Le mette in fila template-parts/componenti/griglia-temi.php.
 *
 * CSS: css/componenti.css, punto 7 "Tessera tema"
 */

defined( 'ABSPATH' ) || exit;

$slug  = ! empty( $args['slug'] ) ? $args['slug'] : '';
$temi  = moi_temi();

// Un tema che negli elenchi non c'è: non si stampa nulla
if ( ! isset( $temi[ $slug ] ) ) {
	return;
}
?>
<a class="card-tema" href="<?php echo esc_url( moi_link_tema( $slug ) ); ?>">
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
</a>
