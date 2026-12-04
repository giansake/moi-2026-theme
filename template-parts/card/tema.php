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

// Una frase per tema (copy della pagina "Temi"): si vede solo nella griglia
// della pagina Temi e dei singoli temi (css/componenti.css, punto 7)
$frasi = array(
	'mondi-possibili'          => __( 'Per chi ha sempre voluto aprire la porta sbagliata e trovarci dietro un bosco.', 'moi' ),
	'identita-in-movimento'    => __( 'Prova a essere qualcun altro per un giorno: potresti riconoscerti meglio.', 'moi' ),
	'la-materia-cambia-forma'  => __( 'Il piacere di sporcarsi le mani e sentire un’idea prendere peso.', 'moi' ),
	'oltre-limmagine'          => __( 'Avvicinati finché l’immagine si rompe in pixel: lì comincia la sorpresa.', 'moi' ),
	'storie-da-inventare'      => __( 'Hai una storia in tasca? Qui trova la carta giusta e qualcuno che la legga.', 'moi' ),
	'corpi-suoni-spazi'        => __( 'Chiudi gli occhi: basta un odore per cambiare la stanza in cui sei.', 'moi' ),
	'nuove-nature'             => __( 'Il pianeta che vorresti, disegnato a mano, una vignetta alla volta.', 'moi' ),
	'futuri-artificiali'       => __( 'L’intelligenza artificiale ha bisogno della tua immaginazione, non il contrario.', 'moi' ),
	'progettare-limpossibile'  => __( 'Quell’idea assurda che tieni da parte? Qui le si chiede di funzionare.', 'moi' ),
	'cambiare-prospettiva'     => __( 'Fai un passo di lato: lo stesso mondo, visto da dove non guarda nessuno.', 'moi' ),
);
// Sul sito inglese le stesse frasi in inglese (non sono ancora nel file delle traduzioni)
if ( function_exists( 'moi_lingua_dei_testi' ) && 'en' === moi_lingua_dei_testi() ) {
	$frasi = array(
		'mondi-possibili'         => 'For anyone who has always wanted to open the wrong door and find a forest behind it.',
		'identita-in-movimento'   => 'Try being someone else for a day: you might recognise yourself better.',
		'la-materia-cambia-forma' => 'The pleasure of getting your hands dirty and feeling an idea gain weight.',
		'oltre-limmagine'         => 'Get close until the image breaks into pixels: that is where the surprise begins.',
		'storie-da-inventare'     => 'Got a story in your pocket? Here it finds the right paper and someone to read it.',
		'corpi-suoni-spazi'       => 'Close your eyes: one smell is enough to change the room you are in.',
		'nuove-nature'            => 'The planet you would like, drawn by hand, one panel at a time.',
		'futuri-artificiali'      => 'Artificial intelligence needs your imagination, not the other way round.',
		'progettare-limpossibile' => 'That absurd idea you keep to yourself? Here it is asked to work.',
		'cambiare-prospettiva'    => 'Take one step to the side: the same world, seen from where nobody looks.',
	);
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
		<?php if ( ! empty( $frasi[ $slug ] ) ) : ?>
			<span class="card-tema-frase"><?php echo esc_html( $frasi[ $slug ] ); ?></span>
		<?php endif; ?>
	</span>
	<?php // La freccia a quadratini (come in Local): porta a un'altra pagina. Solo decorazione ?>
	<span class="card-tema-freccia" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><rect x="8.5" y="0.5" width="3" height="3" rx="0.5"/><rect x="12.5" y="4.5" width="3" height="3" rx="0.5"/><rect x="0.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="4.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="8.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="12.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="16.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="12.5" y="12.5" width="3" height="3" rx="0.5"/><rect x="8.5" y="16.5" width="3" height="3" rx="0.5"/></svg></span>
</a>
