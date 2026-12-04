<?php
/**
 * ARTICOLO · CORPO: il racconto del workshop, nella colonna di lettura.
 *
 * Il workshop non ha il testo dell'editor: il racconto è il campo
 * "descrizione" del gruppo "Workshop" (un editor WYSIWYG).
 * Sopra il testo c'è quanto ci vuole a leggerlo: "Lettura 6 min".
 * Se il racconto non è ancora stato scritto, al suo posto c'è una frase.
 *
 * Dall'editor la redazione può usare:
 *   Citazione (blockquote)    diventa la citazione grande
 *   Linea orizzontale (hr)    diventa la "pausa", una fascia di moduli
 *   Immagine con didascalia   diventa la foto larga quanto il testo
 *
 * LE FOTO DELLA GALLERIA entrano nel racconto (idea di Loveth Redaelli):
 * moi_impaginazione_racconto() (inc/tag-template.php, punto 8) divide il
 * testo in blocchi e la galleria in due, e qui si stampano in quest'ordine:
 *   prima      i primi blocchi del racconto
 *   coppia     due foto affiancate (template-parts/articolo/coppia.php),
 *              solo con una galleria e un racconto abbastanza lunghi
 *   mezzo      i blocchi di mezzo
 *   pellicola  le altre foto, da scorrere (template-parts/articolo/pellicola.php)
 *   ultimo     l'ultimo blocco chiude il racconto
 *
 * Si usa dentro il Loop. CSS: css/articolo.css, punti 3 "Corpo",
 * 3a "Coppia di foto", 3b "Pellicola" e 3c "Visore"
 */

defined( 'ABSPATH' ) || exit;

$descrizione = get_field( 'descrizione' );
$pezzi       = moi_impaginazione_racconto();

/*
 * TEMPO DI LETTURA: contiamo le parole
 * del testo senza i tag HTML. Si leggono circa 200 parole al minuto.
 */
$testo_pulito = trim( wp_strip_all_tags( (string) $descrizione ) );
$parole       = count( preg_split( '/\s+/u', $testo_pulito, -1, PREG_SPLIT_NO_EMPTY ) );
$minuti       = max( 1, (int) round( $parole / 200 ) );
?>
<?php if ( $testo_pulito ) : ?>

	<?php
	/*
	 * IL CRITTOGRAMMA: solo nei racconti con il campo "Crittogramma" acceso
	 * (gruppo "Workshop", acf-json/group_workshop.json). Il bottone cifra il
	 * titolo e il racconto; la nota sotto spiega come si decifra, scritta
	 * dal JS (mouse o dito). JS: js/articolo.js, punto 3. CSS: css/articolo.css, punto 6
	 */
	?>
	<?php if ( function_exists( 'get_field' ) && get_field( 'crittogramma' ) ) : ?>
		<div class="critto-comandi">
			<button type="button" class="bottone bottone-vuoto critto-bottone" aria-pressed="false" data-spento="<?php esc_attr_e( 'Leggi in crittogramma', 'moi' ); ?>" data-acceso="<?php esc_attr_e( 'Torna al testo leggibile', 'moi' ); ?>"><?php esc_html_e( 'Leggi in crittogramma', 'moi' ); ?></button>
			<p class="critto-nota" aria-live="polite" hidden data-mouse="<?php esc_attr_e( 'Scorri: si legge la riga segnata a sinistra. Col mouse decifri anche il resto, titolo compreso.', 'moi' ); ?>" data-dito="<?php esc_attr_e( 'Scorri: si legge la riga segnata a sinistra. Tocca il titolo per leggerlo.', 'moi' ); ?>"></p>
		</div>
	<?php endif; ?>

	<?php // I blocchi sono l'HTML dell'editor: wp_kses_post() lascia passare solo i tag di un articolo ?>
	<div class="articolo-testo"><?php echo wp_kses_post( implode( "\n", $pezzi['prima'] ) ); ?></div>

	<?php if ( $pezzi['coppia'] ) : ?>
		<?php get_template_part( 'template-parts/articolo/coppia', null, array( 'immagini' => $pezzi['coppia'] ) ); ?>
	<?php endif; ?>

	<?php if ( $pezzi['mezzo'] ) : ?>
		<div class="articolo-testo"><?php echo wp_kses_post( implode( "\n", $pezzi['mezzo'] ) ); ?></div>
	<?php endif; ?>

<?php else : ?>

	<p class="articolo-vuoto"><?php esc_html_e( 'Il racconto di questo workshop non è ancora stato scritto.', 'moi' ); ?></p>

<?php endif; ?>

<?php // La pellicola c'è anche se il racconto non è ancora scritto: le foto arrivano prima del testo ?>
<?php if ( $pezzi['pellicola'] ) : ?>
	<?php get_template_part( 'template-parts/articolo/pellicola', null, array( 'immagini' => $pezzi['pellicola'] ) ); ?>
<?php endif; ?>

<?php if ( $pezzi['ultimo'] ) : ?>
	<div class="articolo-testo"><?php echo wp_kses_post( implode( "\n", $pezzi['ultimo'] ) ); ?></div>
<?php endif; ?>
