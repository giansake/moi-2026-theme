<?php
/**
 * REDAZIONE · LA FINESTRA DI UN TEAM: si apre cliccando la sua card.
 * Dall'alto: chi è il team (modulo, nome, che cosa fa, «×»), quante persone,
 * poi le persone come piccole schede (icona a modulo, nome, Instagram sotto).
 *
 * Si usa così (template-parts/redazione/team.php, una volta per team):
 *
 *   get_template_part( 'template-parts/redazione/team-persone', null, array(
 *       'id'      => 'finestra-team-copy',   lo stesso aria-controls della card
 *       'nome'    => 'Team Copy',
 *       'testo'   => 'Interviste e racconti',
 *       'simbolo' => 'team-copy',            il file img/redazione/team-copy.svg
 *       'persone' => array( array( 'Nome Cognome', 'instagram' ), ... ),
 *   ) );
 *
 * È un <dialog> nativo: tiene il focus dentro, si chiude con Esc, «×» o un
 * clic sul fondo, con l'uscita animata (js/custom.js, «Finestre dei team»).
 * L'icona di ogni persona è uno dei 13 moduli dell'identità (i simboli
 * #campo-m0 ... #campo-m12 già nella pagina) con una coppia di colori:
 * viene dal nome, quindi è sempre la stessa, e non si ripete in redazione.
 *
 * CSS: css/redazione.css, punto 2b "La finestra di un team"
 */

defined( 'ABSPATH' ) || exit;

$id      = isset( $args['id'] ) ? $args['id'] : '';
$nome    = isset( $args['nome'] ) ? $args['nome'] : '';
$testo   = isset( $args['testo'] ) ? $args['testo'] : '';
$simbolo = isset( $args['simbolo'] ) ? $args['simbolo'] : '';
$persone = isset( $args['persone'] ) ? (array) $args['persone'] : array();
$file    = '/img/redazione/' . $simbolo . '.svg';

if ( ! $id || ! $persone ) {
	return;
}

// Le coppie di colori del sistema (fondo, segno) per le icone delle persone
$coppie_icone = array(
	array( '#fab516', '#e43a5c' ),
	array( '#f15f65', '#fab516' ),
	array( '#f38023', '#fab516' ),
	array( '#1ebaab', '#f182b3' ),
	array( '#f182b3', '#1ebaab' ),
	array( '#eca3c8', '#e42d27' ),
	array( '#fab516', '#f38023' ),
	array( '#1ebaab', '#fab516' ),
);
// Le combinazioni modulo + colori già date in tutta la redazione (tra una finestra e l'altra)
if ( ! isset( $GLOBALS['moi_icone_date'] ) ) {
	$GLOBALS['moi_icone_date'] = array();
}
$moduli_usati = array(); // i moduli già dati in questo team

// L'icona della freccia obliqua (link esterno), la stessa dell'Archivio
$icona_esterna = file_exists( get_stylesheet_directory() . '/img/icona-link-esterno.svg' ) ? file_get_contents( get_stylesheet_directory() . '/img/icona-link-esterno.svg' ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
?>
<dialog class="team-finestra" id="<?php echo esc_attr( $id ); ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>-titolo" tabindex="-1">

	<?php // 1. Chi è: il modulo del team, il nome, che cosa fa e «×» ?>
	<div class="team-finestra-testa d-flex align-items-center">
		<?php if ( $simbolo && file_exists( get_stylesheet_directory() . $file ) ) : ?>
			<?php $simbolo_file = content_url( 'uploads/2026/12/' . ( 'team-video' === $simbolo ? 'team-media' : $simbolo ) ); ?>
<img class="team-finestra-simbolo card-team-simbolo-<?php echo esc_attr( $simbolo ); ?>" src="<?php echo esc_url( $simbolo_file . ( 'team-copy' === $simbolo ? '-stella-fermo.png' : '-nitido-fermo.png' ) ); ?>" alt="" width="64" height="64" loading="lazy" decoding="async">
		<?php endif; ?>
		<div class="flex-grow-1">
			<h3 class="team-finestra-titolo" id="<?php echo esc_attr( $id ); ?>-titolo"><?php echo esc_html( $nome ); ?></h3>
			<?php if ( $testo ) : ?>
				<p class="team-finestra-descrizione mb-0"><?php echo esc_html( $testo ); ?></p>
			<?php endif; ?>
		</div>
		<button class="team-finestra-chiudi d-inline-flex align-items-center justify-content-center flex-shrink-0" type="button" aria-label="<?php esc_attr_e( 'Chiudi', 'moi' ); ?>">
			<span aria-hidden="true">×</span>
		</button>
	</div>

	<?php // 2. Quante persone ?>
	<p class="team-finestra-occhiello">
		<?php
		/* translators: %s: quante persone ci sono nel team */
		echo esc_html( sprintf( _n( '%s persona', '%s persone', count( $persone ), 'moi' ), number_format_i18n( count( $persone ) ) ) );
		?>
	</p>

	<?php // 3. Le persone ?>
	<ul class="team-finestra-persone list-unstyled mb-0">
		<?php foreach ( $persone as $indice => $persona ) : ?>
			<?php
			// L'icona: si parte dal nome (crc32) e si va avanti finché la combinazione
			// è libera in redazione e il modulo è libero nel team (13 moduli × 8 coppie)
			$codice = crc32( $persona[0] );
			$totale = 13 * count( $coppie_icone );
			for ( $passo = 0; $passo < $totale; $passo++ ) {
				$numero = ( $codice + $passo * 5 ) % $totale;
				$modulo = $numero % 13;
				if ( ! isset( $GLOBALS['moi_icone_date'][ $numero ] ) && ( ! in_array( $modulo, $moduli_usati, true ) || count( $moduli_usati ) >= 13 ) ) {
					break;
				}
			}
			$GLOBALS['moi_icone_date'][ $numero ] = true;
			$moduli_usati[]                     = $modulo;
			$colori                             = $coppie_icone[ intdiv( $numero, 13 ) ];
			?>
			<li class="team-finestra-persona d-flex align-items-center" style="--i: <?php echo (int) $indice; ?>;">
				<?php // L'icona della persona: solo decorazione, il nome è scritto accanto ?>
				<svg class="team-finestra-icona flex-shrink-0" viewBox="0 0 96 96" aria-hidden="true" focusable="false" style="<?php echo esc_attr( '--s:' . $colori[0] . ';--g:' . $colori[1] ); ?>">
					<rect width="96" height="96" fill="<?php echo esc_attr( $colori[0] ); ?>"/>
					<use href="#campo-m<?php echo (int) $modulo; ?>"/>
				</svg>
				<span class="team-finestra-chi d-flex flex-column">
					<span class="team-finestra-nome"><?php echo esc_html( $persona[0] ); ?></span>
					<?php if ( ! empty( $persona[1] ) ) : ?>
						<?php // Il profilo Instagram: si apre in un'altra scheda ?>
						<a class="team-finestra-instagram d-inline-flex align-items-center align-self-start" href="<?php echo esc_url( 'https://www.instagram.com/' . $persona[1] . '/' ); ?>" target="_blank" rel="noopener">
							@<?php echo esc_html( $persona[1] ); ?>
							<span class="visually-hidden">
								<?php
								/* translators: %s: nome della persona */
								echo esc_html( sprintf( __( '(Instagram di %s, si apre in una nuova scheda)', 'moi' ), $persona[0] ) );
								?>
							</span>
							<?php echo $icona_esterna; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?>
						</a>
					<?php endif; ?>
				</span>
			</li>
		<?php endforeach; ?>
	</ul>
</dialog>
