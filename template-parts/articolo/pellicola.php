<?php
/**
 * ARTICOLO · PELLICOLA: le foto della galleria in una fila da scorrere.
 * Idea, disegno e codice di Loveth Redaelli (ramo loveth-redaelli).
 *
 * Tutte le foto hanno la stessa altezza e ognuna la sua larghezza (le sue
 * proporzioni): niente bande ai lati e niente ritagli, orizzontali e
 * verticali stanno insieme come i fotogrammi di una pellicola. La foto
 * attuale sta sul bordo sinistro del testo, la prossima si vede a destra
 * (dice che si può scorrere). Sotto: le frecce, il contatore "03 / 12" e una fila di moduli,
 * uno per foto (quello della foto attuale è giallo). Non parte da sola.
 *
 * Ogni foto è un link all'immagine originale: con JavaScript si apre nel
 * visore, una finestra a schermo intero (<dialog>, in fondo a questo file).
 *
 * Senza JavaScript la fila scorre lo stesso, col dito o col trackpad, e i
 * comandi restano nascosti (attributo hidden).
 *
 * Si stampa da template-parts/articolo/corpo.php:
 *   get_template_part( 'template-parts/articolo/pellicola', null, array( 'immagini' => $foto ) );
 *
 * Accessibilità: una regione "carosello" con il suo nome, ogni foto è un
 * gruppo "3 di 12", il contatore si legge a ogni cambio (aria-live), le
 * frecce della tastiera scorrono quando il focus è dentro.
 *
 * CSS: css/articolo.css, punti 3b "Pellicola" e 3c "Visore"
 * JS:  js/articolo.js
 */

defined( 'ABSPATH' ) || exit;

$immagini = isset( $args['immagini'] ) ? array_values( (array) $args['immagini'] ) : array();
if ( ! $immagini ) {
	return;
}

$quante = count( $immagini );

/*
 * LE PROPORZIONI: larghezza diviso altezza di ogni foto (1.5 = orizzontale
 * 3:2, 0.67 = verticale 2:3). Il CSS le usa per l'altezza comune e per la
 * larghezza di ogni foto:
 *   --rapporto-max   la foto più larga del gruppo
 *   --ultimo         l'ultima, per portare anche lei sul bordo sinistro
 *   --rapporto       su ogni foto
 */
$rapporti = array();
foreach ( $immagini as $immagine ) {
	$rapporti[] = ( ! empty( $immagine['width'] ) && ! empty( $immagine['height'] ) ) ? round( $immagine['width'] / $immagine['height'], 4 ) : 1.5;
}
$proporzioni = sprintf( '--rapporto-max: %s; --ultimo: %s;', max( $rapporti ), end( $rapporti ) );
?>
<section class="pellicola" style="<?php echo esc_attr( $proporzioni ); ?>"
	aria-roledescription="<?php esc_attr_e( 'carosello', 'moi' ); ?>"
	aria-label="<?php echo esc_attr( sprintf( /* translators: %d: numero di foto */ _n( 'Foto del workshop, %d immagine', 'Foto del workshop, %d immagini', $quante, 'moi' ), $quante ) ); ?>">

	<?php // La testa: un modulo giallo e quante foto ci sono. La regione ha già il suo nome, i lettori di schermo la saltano ?>
	<p class="pellicola-testa" aria-hidden="true">
		<?php echo esc_html( sprintf( /* translators: %d: numero di foto */ _n( 'Dal workshop · %d foto', 'Dal workshop · %d foto', $quante, 'moi' ), $quante ) ); ?>
	</p>

	<ul class="pellicola-pista list-unstyled">
		<?php foreach ( $immagini as $numero => $immagine ) : ?>
			<?php
			/* translators: 1: numero della foto, 2: numero di foto */
			$posizione = sprintf( __( '%1$d di %2$d', 'moi' ), $numero + 1, $quante );
			?>
			<li class="pellicola-voce" style="--rapporto: <?php echo esc_attr( $rapporti[ $numero ] ); ?>;"
				role="group" aria-roledescription="<?php esc_attr_e( 'foto', 'moi' ); ?>" aria-label="<?php echo esc_attr( $posizione ); ?>">
				<?php // href: il file originale (senza JS); data-grande: la misura "large" per il visore, più leggera ?>
				<a class="pellicola-foto" href="<?php echo esc_url( $immagine['url'] ); ?>"
					data-grande="<?php echo esc_url( $immagine['sizes']['large'] ?? $immagine['url'] ); ?>"
					data-didascalia="<?php echo esc_attr( $immagine['caption'] ?? '' ); ?>"
					<?php if ( empty( $immagine['alt'] ) ) : ?>
						aria-label="<?php echo esc_attr( sprintf( /* translators: %s: "3 di 12" */ __( 'Foto %s, ingrandisci', 'moi' ), $posizione ) ); ?>"
					<?php endif; ?>>
					<?php
					echo wp_get_attachment_image(
						$immagine['ID'],
						'large',
						false,
						array(
							'class'   => 'pellicola-immagine',
							'sizes'   => '(min-width: 768px) 640px, 100vw',
							'loading' => $numero ? 'lazy' : 'eager',
						)
					);
					?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>

	<?php if ( $quante > 1 ) : ?>
		<?php // I comandi: li mostra js/articolo.js. Senza JS restano nascosti ?>
		<div class="pellicola-comandi" hidden>
			<button class="pellicola-passo" type="button" data-passo="-1">
				<span aria-hidden="true">←</span><span class="visually-hidden"><?php esc_html_e( 'Foto precedente', 'moi' ); ?></span>
			</button>
			<p class="pellicola-conta" aria-live="polite" aria-atomic="true">
				<span class="pellicola-adesso">01</span> / <?php echo esc_html( sprintf( '%02d', $quante ) ); ?>
			</p>
			<button class="pellicola-passo" type="button" data-passo="1">
				<span aria-hidden="true">→</span><span class="visually-hidden"><?php esc_html_e( 'Foto successiva', 'moi' ); ?></span>
			</button>
			<ul class="pellicola-moduli list-unstyled">
				<?php for ( $i = 1; $i <= $quante; $i++ ) : ?>
					<li>
						<button class="pellicola-modulo" type="button" data-foto="<?php echo (int) ( $i - 1 ); ?>"<?php echo 1 === $i ? ' aria-current="true"' : ''; ?>>
							<span class="visually-hidden"><?php echo esc_html( sprintf( /* translators: %d: numero della foto */ __( 'Vai alla foto %d', 'moi' ), $i ) ); ?></span>
						</button>
					</li>
				<?php endfor; ?>
			</ul>
		</div>
	<?php endif; ?>

	<p class="pellicola-nota"><?php esc_html_e( 'Scorri le foto · seleziona una foto per ingrandirla', 'moi' ); ?></p>
</section>

<?php
/*
 * IL VISORE: la finestra a schermo intero che js/articolo.js riempie con la
 * foto scelta (l'<img> la crea JS). Esc chiude, le frecce scorrono, alla
 * chiusura il focus torna alla foto di partenza.
 */
?>
<dialog class="visore" aria-label="<?php esc_attr_e( 'Foto della galleria', 'moi' ); ?>">
	<figure class="visore-figura">
		<figcaption class="visore-didascalia" aria-live="polite"></figcaption>
	</figure>
	<div class="visore-comandi">
		<?php if ( $quante > 1 ) : ?>
			<button class="visore-bottone" type="button" data-passo="-1"><span aria-hidden="true">←</span> <?php esc_html_e( 'Precedente', 'moi' ); ?></button>
			<button class="visore-bottone" type="button" data-passo="1"><?php esc_html_e( 'Successiva', 'moi' ); ?> <span aria-hidden="true">→</span></button>
		<?php endif; ?>
		<button class="visore-bottone visore-chiudi" type="button"><?php esc_html_e( 'Chiudi', 'moi' ); ?></button>
	</div>
</dialog>
