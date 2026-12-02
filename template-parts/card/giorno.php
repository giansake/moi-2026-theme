<?php
/**
 * CARD GIORNO: uno dei cinque giorni di workshop. Tutta la card è un link
 * all'elenco dei racconti di quel giorno.
 *
 * Si usa così:
 *
 *   get_template_part( 'template-parts/card/giorno', null, array( 'slug' => 'lunedi' ) );
 *
 *   slug   il giorno, come è scritto in inc/edizione.php: lunedi, martedi...
 *
 * Dentro la card: il nome del giorno, la data ("30 nov"), "Racconti del
 * giorno" e, dietro, il pattern di moduli del giorno. La data viene dalla
 * card dei giorni di Giada e Aldin (ramo branch_Aladin): finita la
 * settimana, "Lunedì" da solo non dice più quando. Ogni giorno ha il suo colore: è dentro il
 * file del pattern (img/pattern/giorno-1.svg ... giorno-5.svg).
 * Il pattern è una decorazione (alt vuoto); il nome del giorno invece si
 * legge, così ogni link dice dove porta: "Lunedì, Racconti del giorno".
 *
 * CSS: css/componenti.css, punto 6 "Card giorno"
 */

defined( 'ABSPATH' ) || exit;

$slug   = ! empty( $args['slug'] ) ? $args['slug'] : '';
$giorni = moi_giorni();

// Un giorno che negli elenchi non c'è: non si stampa nulla
if ( ! isset( $giorni[ $slug ] ) ) {
	return;
}

// Il posto del giorno nella settimana, da 1 a 5: dice quale pattern usare
$posto = array_search( $slug, array_keys( $giorni ), true ) + 1;

// La data, dal registro dei giorni: "30 nov" (in inglese "30 Nov")
$data = $giorni[ $slug ]['numero'] . ' ' . $giorni[ $slug ]['mese_breve'];
?>
<a class="card-giorno" href="<?php echo esc_url( moi_link_filtro( 'giorno', $slug ) ); ?>">
	<img class="card-giorno-pattern" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/img/pattern/giorno-' . $posto . '.svg' ); ?>" alt="" width="248" height="288" decoding="async">
	<span class="card-giorno-nome"><?php echo esc_html( $giorni[ $slug ]['nome'] ); ?></span>
	<span class="card-giorno-data"><?php echo esc_html( $data ); ?></span>
	<?php // Tra il testo e la freccia c'è uno spazio che non va a capo (&nbsp;) ?>
	<span class="card-giorno-link"><?php esc_html_e( 'Racconti del giorno', 'moi' ); ?>&nbsp;<span aria-hidden="true">→</span></span>
</a>
