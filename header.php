<?php
/**
 * L'INIZIO DI OGNI PAGINA (prende il posto di header.php del tema base).
 *
 * Qui c'è solo l'ossatura: <head>, <body> e il link per saltare al contenuto.
 * La barra in alto, la ricerca e il menu del telefono stanno in
 * template-parts/testata/. La pagina si chiude in footer.php, dopo il footer.
 *
 * CSS: css/testata.css   JS: js/moi.js
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?> <?php understrap_body_attributes(); ?>>
<?php wp_body_open(); ?>

<?php // Il primo link della pagina: porta dritti al contenuto. Si vede solo usando il tasto Tab ?>
<a class="skip-link" href="#contenuto"><?php esc_html_e( 'Vai al contenuto', 'moi' ); ?></a>

<div class="site" id="page">

	<?php get_template_part( 'template-parts/testata/testata' ); ?>

	<?php // Qui arriva il link "Vai al contenuto": subito dopo la barra comincia la pagina ?>
	<div class="inizio-contenuto" id="contenuto" tabindex="-1"></div>
