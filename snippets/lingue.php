<?php
/**
 * SELETTORE DELLA LINGUA: IT, EN, ZH.
 * Funziona quando sul sito è attivo il plugin WPML.
 * Senza WPML non stampa nulla, quindi può restare nell'header fin da subito.
 * CSS: css/custom.css
 */

$lingue = apply_filters( 'wpml_active_languages', array(), array( 'skip_missing' => 0 ) );
?>
<?php if ( ! empty( $lingue ) ) : ?>
	<div class="lingue">
		<?php foreach ( $lingue as $lingua ) : ?>
			<a class="lingua<?php echo $lingua['active'] ? ' lingua-attiva' : ''; ?>" href="<?php echo esc_url( $lingua['url'] ); ?>"><?php echo esc_html( strtoupper( substr( $lingua['language_code'], 0, 2 ) ) ); ?></a>
		<?php endforeach; ?>
	</div>
<?php endif; ?>
