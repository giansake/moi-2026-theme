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

$passi = array();
foreach ( array( 1 => 'aula', 2 => 'intervista', 3 => 'revisione' ) as $numero => $chiave ) {
	$passi[ $chiave ] = array(
		moi_testo( 'redazione', 'passo_' . $numero . '_titolo' ),
		moi_testo( 'redazione', 'passo_' . $numero . '_testo' ),
	);
}
$cartella = get_stylesheet_directory_uri() . '/img/redazione/';
?>
<section class="redazione-sezione redazione-metodo" id="metodo" aria-labelledby="metodo-titolo">

	<div class="redazione-intestazione">
		<h2 class="redazione-titolo" id="metodo-titolo"><?php echo esc_html( moi_testo( 'redazione', 'metodo_titolo' ) ); ?></h2>
		<?php // La frase è facoltativa: campo vuoto in bacheca, niente paragrafo (inc/testi.php) ?>
		<?php $metodo_intro = moi_testo( 'redazione', 'metodo_intro' ); ?>
		<?php if ( $metodo_intro ) : ?>
			<p class="redazione-intro"><?php echo esc_html( $metodo_intro ); ?></p>
		<?php endif; ?>
	</div>

	<ol class="redazione-passi row row-cols-1 row-cols-md-3 list-unstyled">
		<?php foreach ( $passi as $file => $passo ) : ?>
			<li class="col">
				<img class="redazione-passo-modulo" src="<?php echo esc_url( $cartella . 'passo-' . $file . '.svg' ); ?>" alt="" width="96" height="96" loading="lazy" decoding="async">
				<h3 class="redazione-passo-titolo"><?php echo esc_html( $passo[0] ); ?></h3>
				<?php if ( $passo[1] ) : ?>
					<p class="redazione-passo-testo"><?php echo esc_html( $passo[1] ); ?></p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>

</section>
