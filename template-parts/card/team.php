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
 *       'indirizzo' => 'https://...',          facoltativo: senza, non è un link
 *   ) );
 *
 * Con un indirizzo tutta la card è un link: col mouse e con la tastiera il
 * nome si sottolinea e il modulo fa il movimento dei simboli dei temi (di
 * Giada e Aldin); mentre si preme la card diventa gialla.
 *
 * CSS: css/redazione.css, punto 2 "Card team"
 */

defined( 'ABSPATH' ) || exit;

$nome      = isset( $args['nome'] ) ? $args['nome'] : '';
$testo     = isset( $args['testo'] ) ? $args['testo'] : '';
$simbolo   = isset( $args['simbolo'] ) ? $args['simbolo'] : '';
$indirizzo = isset( $args['indirizzo'] ) ? $args['indirizzo'] : '';
$file      = '/img/redazione/' . $simbolo . '.svg';
?>
<?php if ( $indirizzo ) : ?>
	<a class="card-team" href="<?php echo esc_url( $indirizzo ); ?>">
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
		<img class="card-team-simbolo" src="<?php echo esc_url( get_stylesheet_directory_uri() . $file ); ?>" alt="" width="112" height="112" loading="lazy" decoding="async">
	<?php endif; ?>

<?php if ( $indirizzo ) : ?>
	</a>
<?php else : ?>
	</div>
<?php endif; ?>
