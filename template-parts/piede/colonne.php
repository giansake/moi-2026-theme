<?php
/**
 * LE COLONNE DEL FOOTER: MOI 2026 · Esplora · Seguici · Accessibilità · Lingua.
 *
 * I link si gestiscono dalla bacheca, in Aspetto > Menu: posizioni
 * "Footer · Esplora", "Footer · Seguici", "Footer · Accessibilità".
 * Che cosa esce se una posizione è vuota: inc/menu.php.
 *
 * CSS: css/piede.css, punti 3-7   JS: js/moi.js ("Ferma movimento")
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="piede-colonne">

	<?php // MOI 2026: il marchio, il nome per esteso, quando e dove ?>
	<div class="piede-moi">
		<p class="piede-marchio">MOI 2026</p>
		<p class="piede-nome">Matter of Identity</p>
		<p class="piede-info"><?php echo esc_html( moi_testo( 'sito', 'piede_info' ) ); ?></p>
	</div>

	<?php // Esplora: le pagine del sito ?>
	<nav class="piede-colonna piede-esplora" aria-labelledby="piede-titolo-esplora">
		<h2 class="piede-titolo" id="piede-titolo-esplora"><?php esc_html_e( 'Esplora', 'moi' ); ?></h2>
		<?php moi_menu_esplora( 'piede-elenco' ); ?>
	</nav>

	<?php // Seguici: i social. La colonna c'è solo se il menu "Footer · Seguici" esiste ?>
	<?php if ( has_nav_menu( 'footer-seguici' ) ) : ?>
		<nav class="piede-colonna piede-seguici" aria-labelledby="piede-titolo-seguici">
			<h2 class="piede-titolo" id="piede-titolo-seguici"><?php esc_html_e( 'Seguici', 'moi' ); ?></h2>
			<?php moi_menu( 'footer-seguici', 'piede-elenco' ); ?>
		</nav>
	<?php endif; ?>

	<?php // Accessibilità: la dichiarazione e il bottone che ferma le animazioni del sito ?>
	<div class="piede-colonna piede-accessibilita">
		<h2 class="piede-titolo"><?php esc_html_e( 'Accessibilità', 'moi' ); ?></h2>
		<?php moi_menu_accessibilita( 'piede-elenco' ); ?>

		<?php // Parte nascosto (hidden): senza JS non farebbe nulla. Lo mostra js/moi.js, che cambia anche aria-pressed ?>
		<button class="piede-ferma" type="button" aria-pressed="false" hidden><?php esc_html_e( 'Ferma movimento', 'moi' ); ?></button>

		<?php // Rivedi l'apertura: la Home con ?splash=1 mostra di nuovo la splash (inc/splash.php) ?>
		<a class="piede-rivedi" href="<?php echo esc_url( add_query_arg( 'splash', '1', function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Rivedi l’apertura', 'moi' ); ?></a>
	</div>

	<?php // Lingua: gli stessi link della barra in alto. Senza Polylang la colonna non c'è ?>
	<?php if ( moi_lingue() ) : ?>
		<div class="piede-colonna piede-lingua">
			<h2 class="piede-titolo"><?php esc_html_e( 'Lingua', 'moi' ); ?></h2>
			<?php get_template_part( 'template-parts/testata/lingue', null, array( 'classe' => 'piede-lingue' ) ); ?>
		</div>
	<?php endif; ?>

</div>
