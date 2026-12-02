<?php
/**
 * ELENCO DEI RACCONTI · FILTRI ATTIVI: un'etichetta per ogni filtro scelto
 * ("Area: Moda e abito ✕") e, in fondo, "Azzera tutto".
 *
 * Ogni etichetta è un link all'elenco SENZA quel filtro: così toglierlo
 * funziona anche senza JavaScript.
 *
 * Si usa due volte nella pagina (nella barra e in cima al foglio dei
 * filtri), quindi ogni volta gli si dà un id diverso:
 *
 *   get_template_part( 'template-parts/archivio/filtri-attivi', null, array( 'id' => 'attivi-barra' ) );
 *
 * Se non c'è nessun filtro attivo, il riquadro resta vuoto.
 *
 * Funzioni: inc/archivio.php, punto 4
 * CSS: css/archivio.css, punto 3; l'etichetta è il "chip" di css/componenti.css, punto 10
 */

defined( 'ABSPATH' ) || exit;

$id     = ! empty( $args['id'] ) ? $args['id'] : 'attivi';
$attivi = moi_filtri_attivi();

// Il riquadro si apre e si chiude sulla stessa riga del codice: così, quando
// non c'è nessun filtro, è vuoto davvero e il CSS lo può togliere (:empty)
?>
<div class="filtri-attivi" id="<?php echo esc_attr( $id ); ?>" data-aggiorna><?php if ( $attivi ) : ?>
	<ul class="filtri-attivi-lista list-unstyled">
		<?php foreach ( $attivi as $attivo ) : ?>
			<li>
				<a class="chip chip-scelto" href="<?php echo esc_url( $attivo['link'] ); ?>" data-archivio-link>
					<span class="visually-hidden"><?php esc_html_e( 'Togli il filtro', 'moi' ); ?></span>
					<span class="chip-nome"><?php echo esc_html( $attivo['testo'] ); ?></span>
					<?php moi_icona( 'chiudi' ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<a class="link-azione filtri-attivi-azzera" href="<?php echo esc_url( moi_link_azzera() ); ?>" data-archivio-link><?php esc_html_e( 'Azzera tutto', 'moi' ); ?></a>
<?php endif; ?></div>
