<?php
/**
 * LE LINGUE: IT, EN.
 *
 * Un link per ogni lingua di Polylang: porta alla stessa pagina nell'altra lingua.
 * Si usa in tre punti, con una classe diversa:
 *   nella barra:    array( 'classe' => 'testata-lingue' )
 *   nel pannello:   array( 'classe' => 'menu-mobile-lingue' )
 *   nel footer:     array( 'classe' => 'piede-lingue' )
 * Senza Polylang non stampa nulla.
 */

defined( 'ABSPATH' ) || exit;

$lingue = moi_lingue();
$classe = isset( $args['classe'] ) ? $args['classe'] : 'testata-lingue';
?>
<?php if ( $lingue ) : ?>
	<ul class="<?php echo esc_attr( $classe ); ?>" aria-label="<?php esc_attr_e( 'Lingua', 'moi' ); ?>">
		<?php foreach ( $lingue as $lingua ) : ?>
			<li>
				<?php // Si vede la sigla, il lettore di schermo legge il nome intero ?>
				<a href="<?php echo esc_url( $lingua['indirizzo'] ); ?>" lang="<?php echo esc_attr( $lingua['codice'] ); ?>" hreflang="<?php echo esc_attr( $lingua['codice'] ); ?>"<?php echo $lingua['attuale'] ? ' aria-current="true"' : ''; ?>>
					<span aria-hidden="true"><?php echo esc_html( $lingua['sigla'] ); ?></span>
					<span class="visually-hidden"><?php echo esc_html( $lingua['nome'] ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
<?php endif; ?>
