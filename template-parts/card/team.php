<?php
/**
 * CARD TEAM: un team della redazione. Come la card dei workshop: bianca,
 * il nome e che cosa fa a sinistra, il modulo del team a destra.
 * Design di Loveth (Figma "04 · Redazione").
 *
 * Si usa così (template-parts/redazione/team.php):
 *
 *   get_template_part( 'template-parts/card/team', null, array(
 *       'nome'      => 'Team Copy',
 *       'testo'     => 'Interviste e racconti',
 *       'simbolo'   => 'team-copy',            il file img/redazione/team-copy.svg
 *       'indirizzo' => 'https://...',          facoltativo: la card è un link
 *       'finestra'  => 'team-copy-persone',    facoltativo: l'id della finestra del team
 *   ) );
 *
 * Con una finestra tutta la card è un bottone che la apre (la "modal" di
 * Bootstrap in template-parts/redazione/team-persone.php); altrimenti, con
 * un indirizzo, è un link; senza nessuno dei due è solo una card.
 * Bottone o link: col mouse e con la tastiera il nome si sottolinea e il
 * modulo fa il movimento dei simboli dei temi (di Giada e Aldin); mentre si
 * preme la card diventa gialla.
 *
 * CSS: css/redazione.css, punto 2 "Card team"
 */

defined( 'ABSPATH' ) || exit;

$nome      = isset( $args['nome'] ) ? $args['nome'] : '';
$testo     = isset( $args['testo'] ) ? $args['testo'] : '';
$simbolo   = isset( $args['simbolo'] ) ? $args['simbolo'] : '';
$indirizzo = isset( $args['indirizzo'] ) ? $args['indirizzo'] : '';
$finestra  = isset( $args['finestra'] ) ? $args['finestra'] : '';
$file      = '/img/redazione/' . $simbolo . '.svg';
?>
<?php if ( $finestra ) : ?>
	<?php // aria-haspopup: il lettore di schermo dice che il bottone apre una finestra ?>
	<button class="card-team card-team-attiva" type="button" aria-controls="<?php echo esc_attr( $finestra ); ?>" aria-haspopup="dialog">
<?php elseif ( $indirizzo ) : ?>
	<a class="card-team card-team-attiva" href="<?php echo esc_url( $indirizzo ); ?>">
<?php else : ?>
	<div class="card-team">
<?php endif; ?>

	<span class="card-team-testi">
		<span class="card-team-nome"><?php echo esc_html( $nome ); ?></span>
		<?php if ( $testo ) : ?>
			<span class="card-team-testo"><?php echo esc_html( $testo ); ?></span>
		<?php endif; ?>
	</span>

	<?php // Il modulo: solo decorazione, il nome è scritto accanto ?>
	<?php if ( $simbolo && file_exists( get_stylesheet_directory() . $file ) ) : ?>
		<?php // Il simbolo è fermo; al passaggio del mouse parte l'animazione (il file animato è in --animato, vedi css/redazione.css) ?>
		<?php
		/*
		 * Fermo: un disegno che si vede subito. Copy ha la sua stella (un PNG
		 * nella libreria media); gli altri team il loro modulo del tema,
		 * img/redazione/team-*.svg (prima erano quadrati pieni, neri o grigi:
		 * il primo fotogramma dell'animazione). Al passaggio del mouse:
		 * l'animazione intera del .mov, in loop (--animato, css/redazione.css)
		 */
		$simbolo_file = content_url( 'uploads/2026/12/' . ( 'team-video' === $simbolo ? 'team-media' : $simbolo ) );
		$simbolo_fermo = 'team-copy' === $simbolo ? $simbolo_file . '-stella-fermo.png' : get_stylesheet_directory_uri() . $file;
		?>
		<img class="card-team-simbolo card-team-simbolo-<?php echo esc_attr( $simbolo ); ?>" src="<?php echo esc_url( $simbolo_fermo ); ?>" style="--animato: url('<?php echo esc_url( $simbolo_file . '-nitido.png' ); ?>')" alt="" width="112" height="112" loading="lazy" decoding="async">
	<?php endif; ?>

<?php if ( $finestra ) : ?>
	</button>
<?php elseif ( $indirizzo ) : ?>
	</a>
<?php else : ?>
	</div>
<?php endif; ?>
