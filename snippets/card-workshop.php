<?php
/**
 * CARD WORKSHOP: un workshop in breve, con link alla sua pagina.
 * Si usa dentro il Loop (vedi archive-workshop.php e loop-workshop.php).
 *
 * La card vera sta in template-parts/card/racconto.php: è la stessa della
 * Home e dei "Suggeriti", così in tutto il sito ce n'è una sola.
 * Questo file la chiama e basta: per cambiare la card si lavora lì.
 *
 * In cima c'è la copertina (un riquadro grigio se manca), sotto la barra
 * con il titolo, i docenti e il simbolo del tema.
 * CSS: css/componenti.css, punto 1 "Card racconto"
 */

get_template_part( 'template-parts/card/racconto' );
