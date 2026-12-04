<?php
/**
 * IL PROGETTO · IL TEMA IN BREVE: tre idee per entrare nella fantasia, in
 * tre card verde acqua. Sul telefono una sotto l'altra, da tablet in su
 * tre in fila.
 *
 * Riceve da page-templates/template-progetto.php:
 *   idee   le tre idee: array( 'titolo' => ..., 'testo' => ... )
 *
 * CSS: css/progetto.css, punto 3 "Il tema in breve"
 */

defined( 'ABSPATH' ) || exit;

$idee = ! empty( $args['idee'] ) ? $args['idee'] : array();

// Le icone delle tre idee (come in Local): osservare, immaginare, dare forma.
// Disegni a moduli scritti qui, così prendono posto nella pagina senza file in più
$icone = array_values(
	array(
		'osservare' => <<<'SVG'
<svg class="card-idea-icona" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96"><rect width="96" height="96" fill="#1EBAAB"/><rect x="12" y="12" width="12" height="12" fill="#561317"/><rect x="24" y="12" width="12" height="12" fill="#561317"/><rect x="36" y="12" width="12" height="12" fill="#561317"/><rect x="48" y="12" width="12" height="12" fill="#561317"/><rect x="0" y="24" width="12" height="12" fill="#561317"/><rect x="60" y="24" width="12" height="12" fill="#561317"/><rect x="0" y="36" width="12" height="12" fill="#561317"/><rect x="24" y="36" width="12" height="12" fill="#FAB516"/><rect x="36" y="36" width="12" height="12" fill="#FAB516"/><rect x="60" y="36" width="12" height="12" fill="#561317"/><rect x="0" y="48" width="12" height="12" fill="#561317"/><rect x="24" y="48" width="12" height="12" fill="#FAB516"/><rect x="36" y="48" width="12" height="12" fill="#FAB516"/><rect x="60" y="48" width="12" height="12" fill="#561317"/><rect x="12" y="60" width="12" height="12" fill="#561317"/><rect x="24" y="60" width="12" height="12" fill="#561317"/><rect x="36" y="60" width="12" height="12" fill="#561317"/><rect x="48" y="60" width="12" height="12" fill="#561317"/><rect x="60" y="60" width="12" height="12" fill="#561317"/><rect x="60" y="72" width="12" height="12" fill="#561317"/><rect x="72" y="72" width="12" height="12" fill="#561317"/><rect x="72" y="84" width="12" height="12" fill="#561317"/><rect x="84" y="84" width="12" height="12" fill="#561317"/></svg>
SVG
,
		'immaginare' => <<<'SVG'
<svg class="card-idea-icona" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96"><rect width="96" height="96" fill="#ECA3C8"/><rect x="24" y="12" width="12" height="12" fill="#561317"/><rect x="36" y="12" width="12" height="12" fill="#561317"/><rect x="48" y="12" width="12" height="12" fill="#561317"/><rect x="60" y="12" width="12" height="12" fill="#561317"/><rect x="12" y="24" width="12" height="12" fill="#561317"/><rect x="72" y="24" width="12" height="12" fill="#561317"/><rect x="0" y="36" width="12" height="12" fill="#561317"/><rect x="36" y="36" width="12" height="12" fill="#EB0F8D"/><rect x="48" y="36" width="12" height="12" fill="#EB0F8D"/><rect x="84" y="36" width="12" height="12" fill="#561317"/><rect x="0" y="48" width="12" height="12" fill="#561317"/><rect x="24" y="48" width="12" height="12" fill="#EB0F8D"/><rect x="36" y="48" width="12" height="12" fill="#EB0F8D"/><rect x="48" y="48" width="12" height="12" fill="#EB0F8D"/><rect x="60" y="48" width="12" height="12" fill="#EB0F8D"/><rect x="84" y="48" width="12" height="12" fill="#561317"/><rect x="12" y="60" width="12" height="12" fill="#561317"/><rect x="36" y="60" width="12" height="12" fill="#EB0F8D"/><rect x="48" y="60" width="12" height="12" fill="#EB0F8D"/><rect x="72" y="60" width="12" height="12" fill="#561317"/><rect x="24" y="72" width="12" height="12" fill="#561317"/><rect x="36" y="72" width="12" height="12" fill="#561317"/><rect x="48" y="72" width="12" height="12" fill="#561317"/><rect x="60" y="72" width="12" height="12" fill="#561317"/></svg>
SVG
,
		'forma' => <<<'SVG'
<svg class="card-idea-icona" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="96" height="96" viewBox="0 0 96 96"><rect width="96" height="96" fill="#EF5457"/><rect x="12" y="12" width="12" height="12" fill="#FAB516"/><rect x="24" y="12" width="12" height="12" fill="#FAB516"/><rect x="36" y="12" width="12" height="12" fill="#FAB516"/><rect x="60" y="12" width="12" height="12" fill="#561317"/><rect x="72" y="12" width="12" height="12" fill="#561317"/><rect x="12" y="24" width="12" height="12" fill="#FAB516"/><rect x="24" y="24" width="12" height="12" fill="#FAB516"/><rect x="36" y="24" width="12" height="12" fill="#FAB516"/><rect x="60" y="24" width="12" height="12" fill="#561317"/><rect x="72" y="24" width="12" height="12" fill="#561317"/><rect x="12" y="36" width="12" height="12" fill="#FAB516"/><rect x="24" y="36" width="12" height="12" fill="#FAB516"/><rect x="36" y="36" width="12" height="12" fill="#FAB516"/><rect x="48" y="36" width="12" height="12" fill="#561317"/><rect x="60" y="36" width="12" height="12" fill="#561317"/><rect x="72" y="36" width="12" height="12" fill="#561317"/><rect x="12" y="48" width="12" height="12" fill="#F38023"/><rect x="24" y="48" width="12" height="12" fill="#F38023"/><rect x="36" y="48" width="12" height="12" fill="#F38023"/><rect x="48" y="48" width="12" height="12" fill="#561317"/><rect x="60" y="48" width="12" height="12" fill="#561317"/><rect x="72" y="48" width="12" height="12" fill="#561317"/><rect x="12" y="60" width="12" height="12" fill="#F38023"/><rect x="24" y="60" width="12" height="12" fill="#F38023"/><rect x="36" y="60" width="12" height="12" fill="#F38023"/><rect x="12" y="72" width="12" height="12" fill="#F38023"/><rect x="24" y="72" width="12" height="12" fill="#F38023"/><rect x="36" y="72" width="12" height="12" fill="#F38023"/><rect x="48" y="72" width="12" height="12" fill="#1EBAAB"/><rect x="60" y="72" width="12" height="12" fill="#1EBAAB"/><rect x="72" y="72" width="12" height="12" fill="#1EBAAB"/><rect x="48" y="84" width="12" height="12" fill="#1EBAAB"/><rect x="60" y="84" width="12" height="12" fill="#1EBAAB"/><rect x="72" y="84" width="12" height="12" fill="#1EBAAB"/></svg>
SVG
,
	)
);
?>
<section class="progetto-sezione progetto-idee" id="tema" aria-labelledby="tema-titolo">

	<div class="progetto-intestazione">
		<p class="progetto-occhiello"><?php echo esc_html( moi_testo( 'progetto', 'idee_occhiello' ) ); ?></p>
		<h2 class="progetto-titolo" id="tema-titolo"><?php echo esc_html( moi_testo( 'progetto', 'idee_titolo' ) ); ?></h2>
		<?php // La frase è facoltativa: campo vuoto in bacheca, niente paragrafo (inc/testi.php) ?>
		<?php $idee_intro = moi_testo( 'progetto', 'idee_intro' ); ?>
		<?php if ( $idee_intro ) : ?>
			<p class="progetto-intro"><?php echo esc_html( $idee_intro ); ?></p>
		<?php endif; ?>
	</div>

	<ol class="progetto-idee-lista row row-cols-1 row-cols-md-3 list-unstyled">
		<?php foreach ( $idee as $numero => $idea ) : ?>
			<li class="col">
				<div class="card-idea">
					<?php if ( isset( $icone[ $numero ] ) ) : ?>
						<?php echo $icone[ $numero ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?>
					<?php else : ?>
						<span class="card-idea-numero" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero + 1 ) ); ?></span>
					<?php endif; ?>
					<h3 class="card-idea-titolo"><?php echo esc_html( $idea['titolo'] ); ?></h3>
					<?php if ( $idea['testo'] ) : ?>
						<p class="card-idea-testo"><?php echo esc_html( $idea['testo'] ); ?></p>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ol>

</section>
