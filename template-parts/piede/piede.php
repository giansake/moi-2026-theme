<?php
/**
 * IL FOOTER: bordeaux con il testo bianco, uguale nel modo chiaro e nel modo scuro.
 *
 * Tre pezzi, dall'alto in basso:
 *   fascia.php    la fascia di moduli
 *   colonne.php   MOI 2026 · Esplora · Seguici · Accessibilità · Lingua
 *   legale.php    logo NABA, diritti, Privacy · Cookie · Crediti, "Torna su"
 *
 * CSS: css/piede.css
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="piede" id="colophon">

	<?php get_template_part( 'template-parts/piede/fascia' ); ?>

	<?php get_template_part( 'template-parts/piede/colonne' ); ?>

	<?php get_template_part( 'template-parts/piede/legale' ); ?>

</footer>
