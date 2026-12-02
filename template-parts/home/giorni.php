<?php
/**
 * HOME · GIORNO PER GIORNO: le cinque card dei giorni di workshop.
 *
 * Telefono e tablet: le card stanno in fila e si scorrono in orizzontale.
 * Desktop: stanno tutte e cinque affiancate.
 * I giorni arrivano da inc/edizione.php, punto 2: qui si fa solo il giro.
 *
 * La sezione non ha un titolo che si vede: quello nascosto serve a chi usa
 * un lettore di schermo per sapere che cosa sta per sentire.
 *
 * Card: template-parts/card/giorno.php
 * CSS: css/home.css, punto 3 "Giorno per giorno"
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="home-sezione home-giorni" aria-labelledby="home-giorni-titolo">

	<h2 class="visually-hidden" id="home-giorni-titolo"><?php esc_html_e( 'Giorno per giorno', 'moi' ); ?></h2>

	<ul class="home-giorni-lista">
		<?php foreach ( array_keys( moi_giorni() ) as $slug ) : ?>
			<li class="home-giorni-voce">
				<?php get_template_part( 'template-parts/card/giorno', null, array( 'slug' => $slug ) ); ?>
			</li>
		<?php endforeach; ?>
	</ul>

</section>
