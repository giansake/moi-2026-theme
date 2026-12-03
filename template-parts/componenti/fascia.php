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
 * L'immagine (lo sfondo, scelto dal CSS):
 *   img/pattern/fascia-moduli-mobile.svg   sul telefono
 *   img/pattern/fascia-moduli.svg          da tablet in su
 *
 * I moduli respirano: js/campo.js legge lo stesso SVG e lo ridisegna su una
 * tela, con ogni modulo che cresce e cala (data-campo="fascia"). Con
 * "Ferma movimento" resta l'immagine ferma.
 *
 * CSS: css/componenti.css, punti 13 "Fascia di moduli" e 16 "Campi che respirano"
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fascia-moduli" data-campo="fascia" aria-hidden="true"></div>
