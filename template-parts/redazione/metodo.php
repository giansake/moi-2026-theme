<?php
/**
 * REDAZIONE · COME LAVORIAMO: tre passi, ognuno con il suo modulo
 * (img/redazione/passo-*.svg, disegnati da Loveth), un titolo e una frase.
 * Sul fondo dell'apertura: bordeaux (scuro: inchiostro).
 * Telefono: uno sotto l'altro. Da tablet: tre colonne.
 *
 * CSS: css/redazione.css, punto 4
 */

defined( 'ABSPATH' ) || exit;

$passi = array(
	'aula'       => array( __( 'In aula', 'moi' ), __( 'Osserviamo ciò che accade: una prova, un confronto, un dettaglio. Raccogliamo appunti, immagini e domande.', 'moi' ) ),
	'intervista' => array( __( 'Intervista e riprese', 'moi' ), __( 'Le interviste danno spazio alle voci dei workshop. Fotografie e riprese ne seguono i gesti, i passaggi e le persone.', 'moi' ) ),
	'revisione'  => array( __( 'Revisione e pubblicazione', 'moi' ), __( 'Testi e immagini vengono messi in relazione. La revisione serve a rendere il racconto chiaro e a curare attribuzioni e crediti.', 'moi' ) ),
);
$cartella = get_stylesheet_directory_uri() . '/img/redazione/';
?>
<section class="redazione-sezione redazione-metodo" id="metodo" aria-labelledby="metodo-titolo">

	<div class="redazione-intestazione">
		<h2 class="redazione-titolo" id="metodo-titolo"><?php esc_html_e( 'Come lavoriamo', 'moi' ); ?></h2>
		<p class="redazione-intro"><?php esc_html_e( 'Il racconto comincia in aula, tra una domanda e un gesto. Poi passa attraverso la scrittura, la scelta delle immagini e la revisione.', 'moi' ); ?></p>
	</div>

	<ol class="redazione-passi row row-cols-1 row-cols-md-3 list-unstyled">
		<?php foreach ( $passi as $file => $passo ) : ?>
			<li class="col">
				<img class="redazione-passo-modulo" src="<?php echo esc_url( $cartella . 'passo-' . $file . '.svg' ); ?>" alt="" width="96" height="96" loading="lazy" decoding="async">
				<h3 class="redazione-passo-titolo"><?php echo esc_html( $passo[0] ); ?></h3>
				<p class="redazione-passo-testo"><?php echo esc_html( $passo[1] ); ?></p>
			</li>
		<?php endforeach; ?>
	</ol>

</section>
