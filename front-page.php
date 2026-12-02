<?php
/**
 * HOME. Indirizzo: /  (in inglese /en/)
 *
 * WordPress usa questo file per la pagina scelta come "pagina iniziale" in
 * Impostazioni > Lettura, qualunque template abbia quella pagina.
 *
 * La pagina è fatta di quattro pezzi, uno sotto l'altro. Ognuno ha il suo
 * file in template-parts/home/:
 *   copertina   il titolo MOI 2026, "Intensive workshop", le date
 *   giorni      le cinque card dei giorni
 *   racconti    sei workshop presi a caso
 *   temi        le dieci tessere dei temi
 * In basso a destra, mentre si scorre, compare la casella "Torna su".
 *
 * Alla prima visita, sopra a tutto si apre la splash: una stanza di moduli
 * con il titolo del poster, che scorrendo lascia il posto alla Home
 * (template-parts/splash/splash.php; dalla seconda visita non compare più).
 *
 * CSS: css/home.css (la pagina) e css/componenti.css (card, tessere, "Torna su")
 * Design: Figma "MOI 2026", frame "Pagina · Home · desktop" e "Pagina · Home · mobile".
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<?php get_template_part( 'template-parts/splash/splash' ); ?>

<main class="home">

	<?php get_template_part( 'template-parts/home/copertina' ); ?>

	<?php get_template_part( 'template-parts/home/giorni' ); ?>

	<?php get_template_part( 'template-parts/home/racconti' ); ?>

	<?php get_template_part( 'template-parts/home/temi' ); ?>

</main>

<?php get_template_part( 'template-parts/componenti/torna-su' ); ?>

<?php
get_footer();
