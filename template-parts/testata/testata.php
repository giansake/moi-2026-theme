<?php
/**
 * LA BARRA IN ALTO (in tutte le pagine).
 *
 * A sinistra il logo, in mezzo il menu (dal desktop), a destra i bottoni.
 * Sotto la barra, nascosti finché non servono: la finestra di ricerca
 * e il menu del telefono.
 * Figma: 3 Organismi/Header/Desktop e /Mobile
 * CSS: css/testata.css   JS: js/moi.js
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="testata" id="wrapper-navbar">
	<div class="testata-barra">

		<a class="testata-logo" href="<?php echo esc_url( moi_home() ); ?>" rel="home">MOI 2026</a>

		<?php get_template_part( 'template-parts/testata/menu' ); ?>

		<?php get_template_part( 'template-parts/testata/azioni' ); ?>

	</div>
</header>

<?php get_template_part( 'template-parts/testata/cerca' ); ?>

<?php get_template_part( 'template-parts/testata/menu-mobile' ); ?>
