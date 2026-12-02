<?php
/**
 * FASCIA DI MODULI: una striscia di caselle del poster MOI, alta 72px.
 * Sta in cima al footer e sotto la barra nell'elenco dei racconti.
 *
 * Si usa così:
 *
 *   get_template_part( 'template-parts/componenti/fascia' );
 *
 * È una decorazione, quindi i lettori di schermo la saltano (aria-hidden).
 * Per ora è un'immagine ferma:
 *   img/pattern/fascia-moduli-mobile.svg   sul telefono
 *   img/pattern/fascia-moduli.svg          da tablet in su
 *
 * CSS: css/componenti.css, punto 13 "Fascia di moduli"
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fascia-moduli" aria-hidden="true"></div>
