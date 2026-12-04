<?php
/**
 * REDAZIONE · CONTATTI: il testo della pagina, scritto in bacheca (cambia
 * senza toccare il template), e i canali social come bottoni con l'icona.
 *
 * I social sono le voci del menu "Footer · Seguici" (Aspetto > Menu), le
 * stesse della colonna "Seguici" del footer: un indirizzo si cambia in un
 * posto solo. L'icona si sceglie dall'indirizzo (instagram, youtube, tiktok).
 * Senza menu la fila dei bottoni non c'è.
 *
 * CSS: css/redazione.css, punto 5
 */

defined( 'ABSPATH' ) || exit;

$voci   = array();
$posti  = get_nav_menu_locations();
if ( ! empty( $posti['footer-seguici'] ) ) {
	$voci = (array) wp_get_nav_menu_items( $posti['footer-seguici'] );
}
?>
<section class="redazione-sezione redazione-fascia" id="contatti" aria-labelledby="contatti-titolo">

	<h2 class="redazione-titolo" id="contatti-titolo"><?php echo esc_html( moi_testo( 'redazione', 'contatti_titolo' ) ); ?></h2>

	<div class="redazione-contenuto">
		<?php if ( '' !== trim( get_the_content() ) ) : ?>
			<?php the_content(); ?>
		<?php else : ?>
			<?php // Pagina senza testo: le due frasi del local, con il link a naba.it ?>
			<p><?php esc_html_e( 'Hai visto un errore in un racconto o vuoi chiedere una correzione? Parla con la redazione durante la settimana dei workshop, dal 30 novembre al 4 dicembre 2026 a NABA Milano, oppure scrivici sui canali social di MOI 2026.', 'moi' ); ?></p>
			<p><?php esc_html_e( 'Per informazioni su NABA e sui suoi corsi:', 'moi' ); ?> <a href="https://www.naba.it/">naba.it</a>.</p>
		<?php endif; ?>
	</div>

	<?php if ( $voci ) : ?>
		<ul class="redazione-social list-unstyled" aria-label="<?php esc_attr_e( 'Canali social di MOI 2026', 'moi' ); ?>">
			<?php foreach ( $voci as $voce ) : ?>
				<?php preg_match( '/instagram|youtube|tiktok/', strtolower( (string) $voce->url ), $rete ); ?>
				<li>
					<a class="bottone bottone-pieno redazione-social-bottone" href="<?php echo esc_url( $voce->url ); ?>" rel="me noopener">
						<?php if ( $rete ) : ?>
							<?php moi_icona( $rete[0] ); ?>
						<?php endif; ?>
						<?php echo esc_html( $voce->title ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

</section>
