<?php
/**
 * ARTICOLO · CORPO: il racconto del workshop, nella colonna di lettura.
 *
 * Il workshop non ha il testo dell'editor: il racconto è il campo
 * "descrizione" del gruppo "Workshop" (un editor WYSIWYG).
 * Sopra il testo c'è quanto ci vuole a leggerlo: "Lettura 6 min · 1300 battute".
 * Se il racconto non è ancora stato scritto, al suo posto c'è una frase.
 *
 * Dall'editor la redazione può usare:
 *   Citazione (blockquote)    diventa la citazione grande
 *   Linea orizzontale (hr)    diventa la "pausa", una fascia di moduli
 *   Immagine con didascalia   diventa la foto larga quanto il testo
 *
 * Si usa dentro il Loop. CSS: css/articolo.css, punto 3 "Corpo"
 */

defined( 'ABSPATH' ) || exit;

$descrizione = get_field( 'descrizione' );

/*
 * TEMPO DI LETTURA: contiamo le parole e le battute (i caratteri)
 * del testo senza i tag HTML. Si leggono circa 200 parole al minuto.
 */
$testo_pulito = trim( wp_strip_all_tags( (string) $descrizione ) );
$parole       = count( preg_split( '/\s+/u', $testo_pulito, -1, PREG_SPLIT_NO_EMPTY ) );
$minuti       = max( 1, (int) round( $parole / 200 ) );
$battute      = mb_strlen( $testo_pulito );
?>
<?php if ( $testo_pulito ) : ?>

	<?php // Le battute si leggono da tablet in su (d-none d-md-inline): sul telefono c'è poco posto ?>
	<p class="articolo-lettura">
		<?php
		/* translators: %d: minuti di lettura */
		printf( esc_html__( 'Lettura %d min', 'moi' ), (int) $minuti );
		?>
		<span class="d-none d-md-inline">
			·
			<?php
			/* translators: %d: numero di battute (caratteri) del testo */
			printf( esc_html__( '%d battute', 'moi' ), (int) $battute );
			?>
		</span>
	</p>

	<div class="articolo-testo"><?php the_field( 'descrizione' ); ?></div>

<?php else : ?>

	<p class="articolo-vuoto"><?php esc_html_e( 'Il racconto di questo workshop non è ancora stato scritto.', 'moi' ); ?></p>

<?php endif; ?>
