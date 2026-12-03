<?php
/**
 * ARTICOLO · COPPIA DI FOTO: due foto della galleria affiancate, dentro il
 * racconto. Anche sul telefono stanno una accanto all'altra.
 * Idea e disegno di Loveth Redaelli (ramo loveth-redaelli).
 *
 * Quando c'è la decide moi_impaginazione_racconto() (inc/tag-template.php,
 * punto 8); la stampa template-parts/articolo/corpo.php così:
 *   get_template_part( 'template-parts/articolo/coppia', null, array( 'immagini' => $due_foto ) );
 *
 * Ogni foto è un'immagine del campo "galleria" (un array di SCF con ID,
 * alt, caption). wp_get_attachment_image() scrive l'<img> con srcset:
 * il browser sceglie da solo la misura giusta per lo schermo.
 *
 * CSS: css/articolo.css, punto 3a "Coppia di foto"
 */

defined( 'ABSPATH' ) || exit;

$immagini = isset( $args['immagini'] ) ? (array) $args['immagini'] : array();
if ( ! $immagini ) {
	return;
}
?>
<div class="articolo-coppia">
	<?php foreach ( $immagini as $immagine ) : ?>
		<figure class="articolo-coppia-foto">
			<?php
			echo wp_get_attachment_image(
				$immagine['ID'],
				'large',
				false,
				array(
					'class'   => 'articolo-coppia-immagine',
					'sizes'   => '(min-width: 768px) 320px, 50vw',
					'loading' => 'lazy',
				)
			);
			?>
			<?php if ( ! empty( $immagine['caption'] ) ) : ?>
				<figcaption><?php echo esc_html( $immagine['caption'] ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endforeach; ?>
</div>
