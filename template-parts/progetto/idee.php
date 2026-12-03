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
?>
<section class="progetto-sezione progetto-idee" id="tema" aria-labelledby="tema-titolo">

	<div class="progetto-intestazione">
		<p class="progetto-occhiello"><?php echo esc_html( moi_testo( 'progetto', 'idee_occhiello' ) ); ?></p>
		<h2 class="progetto-titolo" id="tema-titolo"><?php echo esc_html( moi_testo( 'progetto', 'idee_titolo' ) ); ?></h2>
		<p class="progetto-intro"><?php echo esc_html( moi_testo( 'progetto', 'idee_intro' ) ); ?></p>
	</div>

	<ol class="progetto-idee-lista row row-cols-1 row-cols-md-3 list-unstyled">
		<?php foreach ( $idee as $numero => $idea ) : ?>
			<li class="col">
				<div class="card-idea">
					<span class="card-idea-numero" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $numero + 1 ) ); ?></span>
					<h3 class="card-idea-titolo"><?php echo esc_html( $idea['titolo'] ); ?></h3>
					<p class="card-idea-testo"><?php echo esc_html( $idea['testo'] ); ?></p>
				</div>
			</li>
		<?php endforeach; ?>
	</ol>

</section>
