<?php
/**
 * SELETTORE DELLA LINGUA: IT, EN.
 * Funziona con il plugin Polylang. Senza Polylang non stampa nulla.
 *
 * Di solito non serve: il selettore è già nel menu (Aspetto > Menu,
 * voce "Selettore di lingua"). Questo snippet è per metterlo altrove,
 * per esempio nel footer:  get_template_part( 'snippets/lingue' );
 * CSS: css/custom.css
 */

$lingue = function_exists( 'pll_the_languages' ) ? pll_the_languages( array( 'raw' => 1 ) ) : array();
?>
<?php if ( ! empty( $lingue ) ) : ?>
	<div class="lingue">
		<?php foreach ( $lingue as $lingua ) : ?>
			<a class="lingua<?php echo $lingua['current_lang'] ? ' lingua-attiva' : ''; ?>" href="<?php echo esc_url( $lingua['url'] ); ?>" hreflang="<?php echo esc_attr( $lingua['locale'] ); ?>"><?php echo esc_html( strtoupper( $lingua['slug'] ) ); ?></a>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
