<?php
/**
 * REDAZIONE · LA FINESTRA DI UN TEAM: si apre cliccando la sua card e dice
 * chi lo segue (Supervisione) e chi ne fa parte (Il team).
 *
 * Si usa così (template-parts/redazione/team.php, una volta per ogni team
 * che ha dei nomi):
 *
 *   get_template_part( 'template-parts/redazione/team-persone', null, array(
 *       'id'          => 'team-copy-persone',      lo stesso della card che la apre
 *       'nome'        => 'Team Copy',
 *       'testo'       => 'Interviste e racconti',
 *       'simbolo'     => 'team-copy',              il file img/redazione/team-copy.svg
 *       'persone'     => array( 'Nome Cognome', ... ),
 *       'supervisori' => array( 'Nome Cognome' ),
 *   ) );
 *
 * È una "modal" di Bootstrap: si apre sopra la pagina con il velo, il tasto
 * Esc e "Chiudi" la chiudono, il Tab resta dentro e alla chiusura si torna
 * sulla card. Se i nomi sono tanti, scorre la finestra e non la pagina.
 * I nomi si scrivono in bacheca, nella pagina "Redazione" (un nome per riga).
 *
 * CSS: css/redazione.css, punto 2b "La finestra di un team"
 */

defined( 'ABSPATH' ) || exit;

$id          = isset( $args['id'] ) ? $args['id'] : '';
$nome        = isset( $args['nome'] ) ? $args['nome'] : '';
$testo       = isset( $args['testo'] ) ? $args['testo'] : '';
$simbolo     = isset( $args['simbolo'] ) ? $args['simbolo'] : '';
$persone     = isset( $args['persone'] ) ? (array) $args['persone'] : array();
$supervisori = isset( $args['supervisori'] ) ? (array) $args['supervisori'] : array();
$file        = '/img/redazione/' . $simbolo . '.svg';

if ( ! $id || ( ! $persone && ! $supervisori ) ) {
	return;
}
?>
<div class="modal fade team-finestra" id="<?php echo esc_attr( $id ); ?>" tabindex="-1" aria-labelledby="<?php echo esc_attr( $id ); ?>-titolo" aria-hidden="true">
	<?php // modal-dialog-centered: in mezzo allo schermo; modal-dialog-scrollable: con tanti nomi scorre il corpo, la testa resta ferma ?>
	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
		<div class="modal-content team-finestra-contenuto">

			<?php // La testa: il modulo del team, il nome, che cosa fa e "Chiudi" ?>
			<div class="team-finestra-testa">
				<?php if ( $simbolo && file_exists( get_stylesheet_directory() . $file ) ) : ?>
					<img class="team-finestra-simbolo" src="<?php echo esc_url( get_stylesheet_directory_uri() . $file ); ?>" alt="" width="64" height="64" loading="lazy" decoding="async">
				<?php endif; ?>
				<div class="team-finestra-testi">
					<h2 class="team-finestra-titolo" id="<?php echo esc_attr( $id ); ?>-titolo"><?php echo esc_html( $nome ); ?></h2>
					<?php if ( $testo ) : ?>
						<p class="team-finestra-testo"><?php echo esc_html( $testo ); ?></p>
					<?php endif; ?>
				</div>
				<button class="bottone-chiudi team-finestra-chiudi" type="button" data-bs-dismiss="modal">
					<span class="d-none d-md-inline"><?php esc_html_e( 'Chiudi', 'moi' ); ?></span> <span aria-hidden="true">×</span>
					<span class="visually-hidden d-md-none"><?php esc_html_e( 'Chiudi', 'moi' ); ?></span>
				</button>
			</div>

			<div class="modal-body team-finestra-corpo">

				<?php if ( $supervisori ) : ?>
					<section class="team-finestra-gruppo" aria-labelledby="<?php echo esc_attr( $id ); ?>-supervisione">
						<h3 class="team-finestra-etichetta" id="<?php echo esc_attr( $id ); ?>-supervisione"><?php esc_html_e( 'Supervisione', 'moi' ); ?></h3>
						<ul class="team-finestra-nomi team-finestra-supervisori">
							<?php foreach ( $supervisori as $persona ) : ?>
								<li><?php echo esc_html( $persona ); ?></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>

				<?php if ( $persone ) : ?>
					<section class="team-finestra-gruppo" aria-labelledby="<?php echo esc_attr( $id ); ?>-team">
						<h3 class="team-finestra-etichetta" id="<?php echo esc_attr( $id ); ?>-team">
							<?php
							/* translators: %s: quante persone */
							echo esc_html( sprintf( _n( 'Il team · %s persona', 'Il team · %s persone', count( $persone ), 'moi' ), number_format_i18n( count( $persone ) ) ) );
							?>
						</h3>
						<?php // Su due colonne da tablet in su, se i nomi sono più di cinque (css/redazione.css) ?>
						<ul class="team-finestra-nomi<?php echo count( $persone ) > 5 ? ' team-finestra-nomi-tanti' : ''; ?>">
							<?php foreach ( $persone as $persona ) : ?>
								<li><?php echo esc_html( $persona ); ?></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>

			</div>

		</div>
	</div>
</div>
