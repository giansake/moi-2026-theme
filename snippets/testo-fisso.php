<?php
/**
 * TESTO FISSO: come scrivere una parola o una frase direttamente nel template.
 *
 * Il sito avrà tre lingue (italiano, inglese, cinese). Un testo scritto
 * "nudo" nel template resterebbe in italiano in tutte e tre.
 * Scritto così, invece, può essere tradotto:
 *
 *   esc_html_e( 'Testo in italiano', 'moi' )
 *
 * Il testo si scrive sempre in italiano. 'moi' è il nome del tema e non cambia mai.
 */
?>

<?php // SBAGLIATO: resta in italiano in tutte le lingue ?>
<span class="etichetta">Tutti i workshop</span>

<?php // GIUSTO: può essere tradotto ?>
<span class="etichetta"><?php esc_html_e( 'Tutti i workshop', 'moi' ); ?></span>
