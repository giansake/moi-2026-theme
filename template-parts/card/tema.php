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

// La frase sotto il nome: il campo "Frase nella card" della pagina del tema,
// nella lingua della pagina (bacheca: Pagine > il tema, acf-json/group_tema.json).
// Campo vuoto: niente frase, la card ha solo il simbolo e il nome. Prima le
// frasi erano scritte qui nel tema e non si potevano togliere (4 dicembre 2026).
$frase       = '';
$pagina_tema = function_exists( 'moi_pagina_del_tema' ) ? moi_pagina_del_tema( $slug ) : 0;
if ( $pagina_tema && function_exists( 'get_field' ) ) {
	$frase = trim( (string) get_field( 'frase_card', $pagina_tema ) );
}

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
	<span class="card-tema-testi">
		<span class="card-tema-nome"><?php echo esc_html( $temi[ $slug ]['nome'] ); ?></span>
		<?php if ( $frase ) : ?>
			<span class="card-tema-frase"><?php echo esc_html( $frase ); ?></span>
		<?php endif; ?>
	</span>
	<?php // La freccia a quadratini (come in Local): porta a un'altra pagina. Solo decorazione ?>
	<span class="card-tema-freccia" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><rect x="8.5" y="0.5" width="3" height="3" rx="0.5"/><rect x="12.5" y="4.5" width="3" height="3" rx="0.5"/><rect x="0.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="4.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="8.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="12.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="16.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="12.5" y="12.5" width="3" height="3" rx="0.5"/><rect x="8.5" y="16.5" width="3" height="3" rx="0.5"/></svg></span>
</a>
