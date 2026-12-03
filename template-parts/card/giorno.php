<?php
/**
 * CARD GIORNO: uno dei cinque giorni di workshop. Design di Loveth (ramo
 * loveth-redaelli, Home "Giorno per giorno").
 *
 * Si usa così:
 *
 *   get_template_part( 'template-parts/card/giorno', null, array( 'slug' => 'lunedi' ) );
 *
 *   slug   il giorno, come è scritto in inc/edizione.php: lunedi, martedi...
 *
 * Dentro la card, dall'alto, in ordine di importanza:
 *   1. "Oggi", solo il giorno in corso: un'etichetta con un pallino che
 *      pulsa, e la card si inverte (bordeaux; nel modo scuro corallo).
 *      Per il lettore di schermo aria-current="date"
 *   2. il titolo: il nome del giorno grande e la data per esteso sotto, in
 *      un solo H3 ("Lunedì 30 novembre")
 *   3. in fondo l'azione "32 racconti →", sempre nello stesso punto
 *   4. dietro, il pattern di moduli del giorno (solo decorazione)
 * Tutta la card porta all'elenco dei racconti di quel giorno. Un giorno
 * ancora senza racconti non è un link e non ha l'azione.
 *
 * Il pattern è stampato dentro la pagina (img/pattern/giorno-1.svg ...
 * giorno-5.svg) invece che come immagine: così i suoi moduli prendono il
 * colore del giorno dal CSS, e cambiano nel modo scuro.
 *
 * CSS: css/componenti.css, punto 6 "Card giorno"; colori in css/token.css
 */

defined( 'ABSPATH' ) || exit;

$slug   = ! empty( $args['slug'] ) ? $args['slug'] : '';
$giorni = moi_giorni();

// Un giorno che negli elenchi non c'è: non si stampa nulla
if ( ! isset( $giorni[ $slug ] ) ) {
	return;
}

$giorno = $giorni[ $slug ];

// Il posto del giorno nella settimana, da 1 a 5: dice quale pattern e quale colore
$posto = array_search( $slug, array_keys( $giorni ), true ) + 1;

// Quanti racconti ha il giorno, nella lingua della pagina: gli stessi che
// mostra l'elenco con il filtro "Giorno" (inc/archivio.php, l'indice)
$quanti = 0;
foreach ( moi_indice_racconti() as $riga ) {
	if ( in_array( $slug, $riga['giorni'], true ) ) {
		++$quanti;
	}
}

// Oggi è questo giorno? La data del sito (Impostazioni > Generali, il fuso orario)
$oggi = ! empty( $giorno['data'] ) && current_time( 'Y-m-d' ) === $giorno['data'];

// Il pattern, dentro la pagina. Gli id dei moduli prendono il numero del
// giorno (g1m0, g2m0...): in una pagina ogni id deve essere unico. Il colore
// scritto nel file lascia il posto a una classe, che lo prende dal CSS
$file    = get_stylesheet_directory() . '/img/pattern/giorno-' . $posto . '.svg';
$pattern = file_exists( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
if ( $pattern ) {
	$pattern = str_replace( array( 'id="m', 'href="#m' ), array( 'id="g' . $posto . 'm', 'href="#g' . $posto . 'm' ), $pattern );
	$pattern = preg_replace( '/<g fill="[^"]*" opacity="[^"]*">/', '<g class="card-giorno-moduli">', $pattern );
	$pattern = preg_replace( '/<svg /', '<svg class="card-giorno-pattern" aria-hidden="true" focusable="false" preserveAspectRatio="xMinYMax slice" ', $pattern, 1 );
}

$classi = 'card-giorno card-giorno-' . $posto . ( $oggi ? ' card-giorno-oggi' : '' );
?>
<?php if ( $quanti ) : ?>
	<a class="<?php echo esc_attr( $classi ); ?>" href="<?php echo esc_url( moi_link_filtro( 'giorno', $slug ) ); ?>"<?php echo $oggi ? ' aria-current="date"' : ''; ?>>
<?php else : ?>
	<div class="<?php echo esc_attr( $classi ); ?>"<?php echo $oggi ? ' aria-current="date"' : ''; ?>>
<?php endif; ?>

	<?php echo $pattern; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?>

	<?php if ( $oggi ) : ?>
		<span class="card-giorno-etichetta"><?php esc_html_e( 'Oggi', 'moi' ); ?></span>
	<?php endif; ?>

	<h3 class="card-giorno-titolo">
		<span class="card-giorno-nome"><?php echo esc_html( $giorno['nome'] ); ?></span>
		<span class="card-giorno-data"><?php echo esc_html( $giorno['numero'] . ' ' . $giorno['mese'] ); ?></span>
	</h3>

	<?php if ( $quanti ) : ?>
		<?php // Tra il numero e la freccia c'è uno spazio che non va a capo (&nbsp;) ?>
		<span class="card-giorno-vai">
			<?php
			/* translators: %s: quanti racconti ha il giorno */
			echo esc_html( sprintf( _n( '%s racconto', '%s racconti', $quanti, 'moi' ), number_format_i18n( $quanti ) ) );
			?>&nbsp;<span class="card-giorno-freccia" aria-hidden="true">→</span>
		</span>
	<?php endif; ?>

<?php if ( $quanti ) : ?>
	</a>
<?php else : ?>
	</div>
<?php endif; ?>
