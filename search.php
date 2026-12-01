<?php
/**
 * RISULTATI DELLA RICERCA. Indirizzo: /?s=moda&post_type=workshop
 * (il campo di ricerca dell'header e quello dell'archivio cercano nei racconti).
 *
 * La pagina è uguale all'archivio dei racconti: stessi filtri, stessa griglia di card,
 * con il titolo "Risultati per «…»", il numero di risultati e una frase chiara se non c'è niente.
 * Per non scrivere due volte lo stesso codice, qui si carica archive-workshop.php,
 * che capisce da solo di essere una ricerca (is_search).
 * CSS: css/custom.css, sezione "COPPIA 4".
 */

// La ricerca mostra solo i racconti: un indirizzo senza post_type=workshop (/?s=moda)
// torna qui con post_type=workshop, prima di scrivere qualsiasi cosa nella pagina
if ( 'workshop' !== get_query_var( 'post_type' ) ) {
	wp_safe_redirect( add_query_arg( 'post_type', 'workshop' ) );
	exit;
}

get_template_part( 'archive', 'workshop' );
