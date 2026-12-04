<?php
/**
 * REDAZIONE · LA REDAZIONE AL LAVORO: la foto di gruppo, in 16:9, con la
 * sua didascalia. È l'immagine in evidenza della pagina; testo alternativo
 * e didascalia si scrivono nella libreria media.
 *
 * Senza foto chi visita non vede la sezione. Chi può modificare la pagina
 * vede invece un riquadro tratteggiato che ricorda di aggiungerla
 * (idea di Loveth).
 *
 * CSS: css/redazione.css, punto 3
 */

defined( 'ABSPATH' ) || exit;

$foto       = get_post_thumbnail_id();
$puo_curare = current_user_can( 'edit_post', get_the_ID() );

if ( ! $foto && ! $puo_curare ) {
	return;
}
?>
<section class="redazione-sezione redazione-foto" aria-labelledby="foto-titolo">

	<?php // Il titolo non si vede (4 dic): la foto viene subito dopo i team. Lo leggono i lettori di schermo ?>
	<h2 class="redazione-titolo visually-hidden" id="foto-titolo"><?php echo esc_html( moi_testo( 'redazione', 'foto_titolo' ) ); ?></h2>

	<?php if ( $foto ) : ?>
		<?php
		$alt        = get_post_meta( $foto, '_wp_attachment_image_alt', true );
		$didascalia = wp_get_attachment_caption( $foto );
		?>
		<figure class="redazione-foto-figura">
			<?php
			// Senza testo alternativo in libreria, una descrizione di riserva
			echo wp_get_attachment_image(
				$foto,
				'full',
				false,
				array(
					'class' => 'redazione-foto-immagine',
					'sizes' => '100vw',
					'alt'   => $alt ? $alt : __( 'La redazione di MOI 2026 al lavoro', 'moi' ),
				)
			);
			?>
			<?php if ( $didascalia ) : ?>
				<figcaption class="redazione-foto-didascalia"><?php echo esc_html( $didascalia ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php else : ?>
		<p class="redazione-foto-vuota">
			<span class="redazione-foto-vuota-etichetta"><?php esc_html_e( 'Solo per chi modifica', 'moi' ); ?></span>
			<?php esc_html_e( 'Aggiungi la foto di gruppo come immagine in evidenza della pagina, con testo alternativo e didascalia.', 'moi' ); ?>
		</p>
	<?php endif; ?>


</section>
