<?php
/**
 * REDAZIONE · I TEAM: sei card, una per team, con il nome, che cosa fa e
 * il suo modulo (img/redazione/team-*.svg, disegnati da Loveth).
 * Telefono: una colonna. Tablet: due. Desktop: tre.
 *
 * Una card porta alla pagina del team quando c'è: una pagina figlia di
 * "Redazione" con l'indirizzo team-copy, team-social... (in inglese la sua
 * traduzione in Polylang). Finché non c'è, la card non è un link.
 *
 * La card: template-parts/card/team.php
 * CSS: css/redazione.css, punti 1 e 2
 */

defined( 'ABSPATH' ) || exit;

// I sei team, nell'ordine del Figma: nome e che cosa fa. La chiave dà il
// file del modulo e l'indirizzo della pagina del team. Il team Video nel
// Figma si chiama Media: la sua pagina resta team-video
$team = array(
	'copy'        => array( __( 'Team Copy', 'moi' ), __( 'Interviste e racconti', 'moi' ) ),
	'social'      => array( __( 'Team Social', 'moi' ), __( 'Storie e contenuti social', 'moi' ) ),
	'video'       => array( __( 'Team Media', 'moi' ), __( 'Riprese e montaggio', 'moi' ) ),
	'motion'      => array( __( 'Team Motion', 'moi' ), __( 'Animazioni e identità in movimento', 'moi' ) ),
	'web'         => array( __( 'Team Web', 'moi' ), __( 'Progetto e sviluppo del sito', 'moi' ) ),
	'supervisori' => array( __( 'Team Supervisori', 'moi' ), __( 'Coordinamento e revisione', 'moi' ) ),
);

// Le pagine dei team stanno sotto la Redazione italiana
$madre = function_exists( 'pll_default_language' ) ? 'redazione' : get_post_field( 'post_name', get_the_ID() );
?>
<section class="redazione-sezione redazione-fascia" id="team" aria-labelledby="team-titolo">

	<div class="redazione-intestazione">
		<h2 class="redazione-titolo" id="team-titolo"><?php esc_html_e( 'I team', 'moi' ); ?></h2>
		<p class="redazione-intro"><?php esc_html_e( 'Sei team, modi diversi di raccontare la stessa settimana. Esplora i loro contributi e incontra le persone che lavorano a MOI.', 'moi' ); ?></p>
	</div>

	<ul class="redazione-team row row-cols-1 row-cols-md-2 row-cols-xl-3 list-unstyled">
		<?php foreach ( $team as $chiave => $gruppo ) : ?>
			<?php
			$pagina = get_page_by_path( $madre . '/team-' . $chiave );
			if ( $pagina && function_exists( 'pll_get_post' ) ) {
				$tradotta = pll_get_post( $pagina->ID );
				$pagina   = $tradotta ? get_post( $tradotta ) : null;
			}
			?>
			<li class="col">
				<?php
				get_template_part(
					'template-parts/card/team',
					null,
					array(
						'nome'      => $gruppo[0],
						'testo'     => $gruppo[1],
						'simbolo'   => 'team-' . $chiave,
						'indirizzo' => $pagina ? get_permalink( $pagina ) : '',
					)
				);
				?>
			</li>
		<?php endforeach; ?>
	</ul>

</section>
