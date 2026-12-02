<?php
/**
 * LA FINE DI OGNI PAGINA (prende il posto di footer.php del tema base).
 *
 * Qui c'è solo l'ossatura: il footer, poi si chiude quello che header.php
 * ha aperto (<div id="page">, <body>, <html>).
 * Il footer vero e proprio sta in template-parts/piede/.
 *
 * CSS: css/piede.css   JS: js/moi.js
 */

defined( 'ABSPATH' ) || exit;
?>

	<?php get_template_part( 'template-parts/piede/piede' ); ?>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
