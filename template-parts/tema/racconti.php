<?php
/**
 * PAGINA DI UN TEMA · I WORKSHOP DEL TEMA: il titolo ("I 4 workshop del
 * tema"), i chip delle lingue e le card.
 *
 * I chip delle lingue: "Tutti · 4", "In italiano · 3", "In inglese · 1".
 * La lingua di un workshop è quella in cui si tiene: la dice il suo codice
 * (ITA-10 italiano, ENG-10 inglese: moi_lingua_workshop() in inc/tag-template.php).
 * Un chip senza workshop non c'è; se i workshop sono tutti di una lingua
 * i chip non servono e non escono.
 * Accanto al nome, un quadratino per ogni workshop (solo una decorazione).
 *
 * Funziona anche senza JavaScript: i chip sono link veri (?lingua=it) e qui
 * le card dell'altra lingua escono nascoste (hidden). Con JavaScript,
 * js/tema.js fa lo stesso senza ricaricare la pagina.
 *
 * Riceve da page-templates/template-tema.php:
 *   tema       il tema della pagina
 *   workshop   i suoi workshop (nella lingua della pagina)
 *
 * Card: template-parts/card/racconto.php, senza docenti
 * CSS: css/tema.css, punto 3 "I workshop del tema"
 */

defined( 'ABSPATH' ) || exit;

$workshop = isset( $args['workshop'] ) ? $args['workshop'] : array();
$quanti   = count( $workshop );

// La lingua di ogni workshop, e quanti per lingua
$lingue     = array();
$per_lingua = array(
	'it' => 0,
	'en' => 0,
);
foreach ( $workshop as $uno ) {
	$lingua             = moi_lingua_workshop( $uno->ID );
	$lingue[ $uno->ID ] = $lingua;
	if ( isset( $per_lingua[ $lingua ] ) ) {
		++$per_lingua[ $lingua ];
	}
}

// I chip servono solo se ci sono workshop di tutte e due le lingue
$con_chip = $per_lingua['it'] && $per_lingua['en'];

// La lingua scelta nell'indirizzo (?lingua=en). Vuota = tutti
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$scelta = isset( $_GET['lingua'] ) && is_string( $_GET['lingua'] ) ? sanitize_key( wp_unslash( $_GET['lingua'] ) ) : '';
if ( ! $con_chip || ! isset( $per_lingua[ $scelta ] ) ) {
	$scelta = '';
}

// I tre chip: la lingua (vuota = tutti), il nome, quanti workshop e la frase
// che sente chi usa un lettore di schermo dopo averlo scelto (js/tema.js)
$chip = array(
	''   => array(
		__( 'Tutti', 'moi' ),
		$quanti,
		/* translators: %d: quanti workshop */
		sprintf( _n( '%d workshop', '%d workshop', $quanti, 'moi' ), $quanti ),
	),
	'it' => array(
		__( 'In italiano', 'moi' ),
		$per_lingua['it'],
		/* translators: %d: quanti workshop */
		sprintf( _n( '%d workshop in italiano', '%d workshop in italiano', $per_lingua['it'], 'moi' ), $per_lingua['it'] ),
	),
	'en' => array(
		__( 'In inglese', 'moi' ),
		$per_lingua['en'],
		/* translators: %d: quanti workshop */
		sprintf( _n( '%d workshop in inglese', '%d workshop in inglese', $per_lingua['en'], 'moi' ), $per_lingua['en'] ),
	),
);
?>
<section class="tema-sezione tema-racconti" id="tema-racconti" aria-labelledby="tema-racconti-titolo">
	<div class="tema-contenitore">

		<h2 class="tema-sezione-titolo" id="tema-racconti-titolo">
			<?php
			if ( 0 === $quanti ) {
				esc_html_e( 'I workshop del tema', 'moi' );
			} elseif ( 1 === $quanti ) {
				esc_html_e( 'Il workshop del tema', 'moi' );
			} else {
				/* translators: %d: quanti workshop ha il tema */
				echo esc_html( sprintf( _n( 'I %d workshop del tema', 'I %d workshop del tema', $quanti, 'moi' ), $quanti ) );
			}
			?>
		</h2>

		<?php if ( ! $workshop ) : ?>

			<p class="tema-sezione-intro"><?php esc_html_e( 'I racconti di questo tema non sono ancora pubblicati.', 'moi' ); ?></p>

		<?php else : ?>

			<p class="tema-sezione-intro">
				<?php echo esc_html( moi_testo( 'sito', 'temi_racconti_testo' ) ); ?>
				<?php if ( $con_chip ) : ?>
					<?php esc_html_e( 'Scegli la lingua per vedere solo quelli.', 'moi' ); ?>
				<?php endif; ?>
			</p>

			<?php if ( $con_chip ) : ?>
				<ul class="tema-lingue list-unstyled" aria-label="<?php esc_attr_e( 'Lingua dei workshop', 'moi' ); ?>">
					<?php foreach ( $chip as $lingua => $dati ) : ?>
						<?php
						$indirizzo = $lingua ? add_query_arg( 'lingua', $lingua, get_permalink() ) : get_permalink();
						$scelto    = $lingua === $scelta;
						?>
						<li>
							<a
								class="chip<?php echo $scelto ? ' chip-scelto' : ''; ?>"
								href="<?php echo esc_url( $indirizzo . '#tema-racconti' ); ?>"
								data-lingua-chip="<?php echo esc_attr( $lingua ); ?>"
								data-stato="<?php echo esc_attr( $dati[2] ); ?>"
								<?php echo $scelto ? 'aria-current="true"' : ''; ?>
							>
								<span class="lingua-quadratini lingua-quadratini-<?php echo esc_attr( $lingua ? $lingua : 'tutti' ); ?>" aria-hidden="true"><?php echo str_repeat( '<span></span>', (int) $dati[1] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup fisso ?></span>
								<span class="chip-nome"><?php echo esc_html( $dati[0] ); ?> · <?php echo esc_html( $dati[1] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php // Quanti workshop si vedono dopo un clic su un chip: lo legge chi usa un lettore di schermo (js/tema.js) ?>
				<p class="visually-hidden" role="status" id="tema-stato"></p>
			<?php endif; ?>

			<ul class="tema-griglia row row-cols-1 row-cols-md-2 row-cols-xl-4 list-unstyled">
				<?php
				global $post;
				foreach ( $workshop as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- il Loop dentro la pagina
					setup_postdata( $post );
					$lingua   = $lingue[ $post->ID ];
					$nascosta = $scelta && $lingua !== $scelta;
					?>
					<li class="col" data-lingua="<?php echo esc_attr( $lingua ); ?>"<?php echo $nascosta ? ' hidden' : ''; ?>>
						<?php
						get_template_part(
							'template-parts/card/racconto',
							null,
							array(
								'docenti' => false,
								'titolo'  => 'h3',
							)
						);
						?>
					</li>
				<?php endforeach; ?>
				<?php wp_reset_postdata(); ?>
			</ul>

		<?php endif; ?>

	</div>
</section>
