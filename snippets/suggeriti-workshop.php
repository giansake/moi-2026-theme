<?php
/**
 * SUGGERITI: altri due workshop, con link alla loro pagina.
 * Si usa dentro un workshop (vedi single-workshop.php).
 *
 * I suggeriti veri stanno in template-parts/articolo/suggeriti.php: sceglie
 * prima i workshop dello stesso tema e li mostra con la card dei racconti.
 * Questo file li chiama e basta: per cambiarli si lavora lì.
 * CSS: css/articolo.css, punto 5 "Suggeriti"
 */

get_template_part( 'template-parts/articolo/suggeriti' );
