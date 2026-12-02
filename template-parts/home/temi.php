<?php
/**
 * HOME · ESPLORA PER TEMA: le dieci tessere dei temi, sulla sezione in
 * evidenza (sabbia nel modo chiaro, inchiostro nel modo scuro).
 *
 * Ogni tessera porta alla pagina del suo tema (/temi/nuove-nature/). La
 * sezione ha id="temi": la voce "Temi" del menu porta qui finché non c'è
 * la pagina "Temi" (setup/pagine-dei-temi.php).
 * I temi arrivano da inc/edizione.php, punto 3: qui si fa solo il giro.
 *
 * Quante tessere per riga (classi di Bootstrap): 2 sul telefono, 5 da tablet in su.
 *
 * Tessera: template-parts/card/tema.php
 * CSS: css/home.css, punto 5 "Esplora per tema"
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="home-sezione home-sezione-evidenza home-temi" id="temi" aria-labelledby="home-temi-titolo">

	<h2 class="home-sezione-titolo" id="home-temi-titolo"><?php esc_html_e( 'Esplora per tema', 'moi' ); ?></h2>

	<p class="home-temi-intro"><?php esc_html_e( 'Dieci temi del workshop. Ogni tema ha il suo modulo dell’identità.', 'moi' ); ?></p>

	<ul class="home-temi-lista row row-cols-2 row-cols-md-5 g-3 list-unstyled mb-0">
		<?php foreach ( array_keys( moi_temi() ) as $slug ) : ?>
			<li class="col">
				<?php get_template_part( 'template-parts/card/tema', null, array( 'slug' => $slug ) ); ?>
			</li>
		<?php endforeach; ?>
	</ul>

</section>
