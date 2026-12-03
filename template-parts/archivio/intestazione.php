<?php
/**
 * ELENCO DEI RACCONTI · INTESTAZIONE: il titolo, quanti racconti ci sono e
 * in che ordine si leggono.
 *
 * Il numero dei racconti ha role="status": quando cambia (perché si è
 * scelto un filtro) i lettori di schermo lo dicono da soli.
 *
 * "Ordina" è un menu a tendina vero (<select>): fa parte del modulo dei
 * filtri anche se sta qui, grazie a form="filtri-modulo".
 *
 * Funzioni: inc/archivio.php
 * CSS: css/archivio.css, punto 2 "L'intestazione"
 */

defined( 'ABSPATH' ) || exit;

$ordine = moi_ordine();
?>
<header class="archivio-testa">

	<h1 class="archivio-titolo"><?php echo esc_html( moi_testo( 'sito', 'racconti_titolo' ) ); ?></h1>

	<?php // d-flex... (Bootstrap): il numero a sinistra, "Ordina" a destra, sulla stessa riga ?>
	<div class="archivio-sottotesta d-flex align-items-baseline justify-content-between">

		<p class="archivio-contatore" id="archivio-contatore" role="status" data-aggiorna><?php echo esc_html( moi_testo_quanti( moi_quanti_racconti() ) ); ?></p>

		<div class="ordina">
			<label class="ordina-etichetta" for="ordina"><?php esc_html_e( 'Ordina:', 'moi' ); ?></label>
			<select class="ordina-scelta" id="ordina" name="ordina" form="filtri-modulo">
				<?php foreach ( moi_ordini() as $nome => $testo ) : ?>
					<option value="<?php echo esc_attr( $nome ); ?>"<?php selected( $ordine, $nome ); ?>><?php echo esc_html( $testo ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

	</div>

</header>
