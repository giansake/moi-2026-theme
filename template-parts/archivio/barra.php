<?php
/**
 * ELENCO DEI RACCONTI · BARRA DEI FILTRI: il bottone "Filtri" e, accanto,
 * i filtri scelti.
 *
 * Telefono e tablet: c'è sempre, resta in alto mentre si scorre, e il
 * bottone apre il foglio dei filtri.
 * Desktop: si vede solo quando la colonna dei filtri è nascosta, e il
 * bottone la fa tornare.
 *
 * Il numero nel bottone dice quanti filtri sono attivi. Se è zero non si vede.
 *
 * Filtri scelti: template-parts/archivio/filtri-attivi.php
 * CSS: css/archivio.css, punto 3 "La barra dei filtri"
 * JS: js/archivio.js, punto 1 "Aprire e chiudere i filtri"
 */

defined( 'ABSPATH' ) || exit;

$quanti = count( moi_filtri_attivi() );
?>
<div class="archivio-barra">

	<button class="interruttore archivio-apri" type="button" aria-expanded="false" aria-controls="filtri">
		<?php moi_icona( 'filtri' ); ?>
		<?php esc_html_e( 'Filtri', 'moi' ); ?>
		<span class="interruttore-numero" id="filtri-numero" data-aggiorna<?php echo $quanti ? '' : ' hidden'; ?>><?php echo esc_html( $quanti ); ?><span class="visually-hidden"> <?php echo esc_html( _n( 'attivo', 'attivi', $quanti, 'moi' ) ); ?></span></span>
		<span aria-hidden="true">→</span>
	</button>

	<?php get_template_part( 'template-parts/archivio/filtri-attivi', null, array( 'id' => 'attivi-barra' ) ); ?>

</div>
