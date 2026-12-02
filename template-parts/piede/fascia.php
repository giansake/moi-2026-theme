<?php
/**
 * LA FASCIA DI MODULI in cima al footer.
 *
 * È la stessa fascia che sta in cima all'elenco dei racconti: il pezzo vero
 * è template-parts/componenti/fascia.php, qui lo si chiama e basta.
 *
 * CSS: css/componenti.css, punto 13 "Fascia di moduli"
 */

defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/componenti/fascia' );
