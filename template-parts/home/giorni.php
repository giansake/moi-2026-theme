<?php
/**
 * HOME · GIORNO PER GIORNO: le cinque card dei giorni di workshop.
 *
 * Telefono e tablet: le card stanno in fila e si scorrono in orizzontale.
 * Desktop: stanno tutte e cinque affiancate.
 * I giorni arrivano da inc/edizione.php, punto 2: qui si fa solo il giro.
 *
 * Il titolo "Giorno per giorno" si vede, come nel design di Loveth: è la
 * prima domanda di chi arriva durante la settimana, "che cosa c'è oggi?".
 *
 * Card: template-parts/card/giorno.php
 * CSS: css/home.css, punto 3 "Giorno per giorno"
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="home-sezione home-giorni" aria-labelledby="home-giorni-titolo">

	<h2 class="home-sezione-titolo" id="home-giorni-titolo"><?php echo esc_html( moi_testo( 'sito', 'home_giorni_titolo' ) ); ?></h2>

	<ul class="home-giorni-lista">
		<?php foreach ( array_keys( moi_giorni() ) as $slug ) : ?>
			<li class="home-giorni-voce">
				<?php get_template_part( 'template-parts/card/giorno', null, array( 'slug' => $slug ) ); ?>
			</li>
		<?php endforeach; ?>
	</ul>

</section>
