<?php
/**
 * FOOTER del sito MOI 2026 (prende il posto di quello di Understrap; il tema base non si tocca).
 *
 * COSA FA: fascia di moduli, colonne (MOI 2026, Esplora, Seguici, Accessibilità, Lingua)
 * e riga legale (logo NABA, ©, crediti, Torna su).
 * Dal prototipo Figma: 3 Organismi/Footer (sfondo Bordeaux, Desktop e Mobile).
 * I link si gestiscono dalla bacheca, Aspetto > Menu (posizioni "Footer · ...", registrate in functions.php).
 * Se un menu non è assegnato si vedono solo i link che esistono già nel sito.
 * CSS: css/custom.css, sezione "COPPIA 1" (classi piede-...). JS: js/custom.js, "Ferma movimento".
 */

defined( 'ABSPATH' ) || exit;

$cartella_img = get_stylesheet_directory_uri() . '/img';

// Il menu della bacheca in quella posizione, oppure i link di riserva (solo quelli che esistono).
// moi_elenco_link, moi_solo_esistenti e moi_pagina stanno in functions.php.
$menu_o_riserva = function ( $posizione, $riserva ) {
	if ( has_nav_menu( $posizione ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $posizione,
				'container'      => false,
				'menu_class'     => 'piede-elenco',
				'depth'          => 1,
			)
		);
	} else {
		moi_elenco_link( moi_solo_esistenti( $riserva ), 'piede-elenco' );
	}
};
?>

<footer class="piede" id="colophon">

	<?php // La fascia di moduli colorati: solo decorazione ?>
	<div class="piede-fascia" aria-hidden="true"></div>

	<div class="piede-colonne">

		<?php // MOI 2026: nome del progetto e informazioni ?>
		<div class="piede-moi">
			<p class="piede-marchio">MOI 2026</p>
			<p class="piede-nome">Matter of Identity</p>
			<?php // Una riga per voce: la frase tradotta si divide dove c'è " · " ?>
			<p class="piede-info"><?php echo implode( '<br>', array_map( 'esc_html', explode( ' · ', __( 'Intensive workshop · 30 nov – 4 dic 2026 · NABA Milano', 'moi' ) ) ) ); ?></p>
		</div>

		<?php // Esplora: le pagine principali del sito ?>
		<nav class="piede-esplora" aria-labelledby="piede-titolo-esplora">
			<h2 class="piede-titolo" id="piede-titolo-esplora"><?php esc_html_e( 'Esplora', 'moi' ); ?></h2>
			<?php
			$menu_o_riserva( 'footer-esplora', moi_voci_principali() );
			?>
		</nav>

		<?php // Seguici: i social (gli indirizzi si mettono nel menu "Footer · Seguici") ?>
		<?php if ( has_nav_menu( 'footer-seguici' ) ) : ?>
			<nav class="piede-seguici" aria-labelledby="piede-titolo-seguici">
				<h2 class="piede-titolo" id="piede-titolo-seguici"><?php esc_html_e( 'Seguici', 'moi' ); ?></h2>
				<?php $menu_o_riserva( 'footer-seguici', array() ); ?>
			</nav>
        <?php else : ?>
            <div class="piede-seguici">
                <h2 class="piede-titolo"><?php esc_html_e( 'Social', 'moi' ); ?></h2>
                <ul class="piede-social-statici">
                    <li><a href="https://www.instagram.com/matterofidentity/" rel="me noopener"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg><span>Instagram</span></a></li>
                    <li><a href="https://www.youtube.com/@MatterofIdentity" rel="me noopener"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 6 3-6 3Z" fill="currentColor" stroke="none"/></svg><span>YouTube</span></a></li>
                    <li><a href="https://www.tiktok.com/@workshop_naba" rel="me noopener"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 3v12a5 5 0 1 1-5-5v3a2 2 0 1 0 2 2V3h3c.4 3 2 5 6 5v3c-2.5 0-4.5-1-6-2.5"/></svg><span>TikTok</span></a></li>
                </ul>
            </div>
        <?php endif; ?>

        <?php // Accessibilità: dichiarazione e pulsante per fermare le animazioni del sito ?>
		<div class="piede-accessibilita">
			<h2 class="piede-titolo"><?php esc_html_e( 'Accessibilità', 'moi' ); ?></h2>
			<?php
			$menu_o_riserva(
				'footer-accessibilita',
				array(
					array( __( 'Dichiarazione di accessibilità', 'moi' ), moi_pagina( 'accessibilita' ) ),
				)
			);
			?>
			<button class="piede-ferma" type="button" aria-pressed="false"
				data-testo-ferma="<?php esc_attr_e( 'Ferma movimento', 'moi' ); ?>"
				data-testo-riattiva="<?php esc_attr_e( 'Riattiva movimento', 'moi' ); ?>">
				<?php esc_html_e( 'Ferma movimento', 'moi' ); ?>
			</button>
			<?php // Rivedi l'apertura: la Home con ?apertura=1 mostra di nuovo la splash (js/custom.js, sezione APERTURA) ?>
			<a class="piede-rivedi" href="<?php echo esc_url( add_query_arg( 'apertura', '1', function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Rivedi l’apertura', 'moi' ); ?></a>
		</div>

		<?php // Lingua: con Polylang i link alle altre lingue, senza Polylang solo la lingua attuale ?>
		<div class="piede-lingua">
			<h2 class="piede-titolo"><?php esc_html_e( 'Lingua', 'moi' ); ?></h2>
			<?php if ( function_exists( 'pll_the_languages' ) ) : ?>
				<ul class="piede-lingue">
					<?php
					pll_the_languages(
						array(
							'show_names'    => 1,
							'display_names_as' => 'slug',
							'hide_if_empty' => 0,
						)
					);
					?>
				</ul>
			<?php else : ?>
				<p class="piede-lingue">IT</p>
			<?php endif; ?>
		</div>

	</div>

	<?php // Riga legale: logo, diritti, link legali, torna su ?>
	<div class="piede-legale">
		<img class="piede-logo" src="<?php echo esc_url( $cartella_img . '/logo-naba-bianco.png' ); ?>"
			alt="<?php esc_attr_e( 'NABA – Nuova Accademia di Belle Arti', 'moi' ); ?>" width="172" height="48" loading="lazy">
		<p class="piede-diritti"><?php esc_html_e( '© 2026 NABA – Nuova Accademia di Belle Arti', 'moi' ); ?></p>
		<?php
		// Il sito non usa cookie né raccoglie dati: niente Privacy e Cookie, solo Crediti (se la pagina esiste)
		$menu_o_riserva(
			'footer-legale',
			array(
				array( __( 'Crediti', 'moi' ), moi_pagina( 'crediti' ) ),
			)
		);
		?>
		<a class="piede-su" href="#page"><?php esc_html_e( 'Torna su', 'moi' ); ?> <span aria-hidden="true">↑</span></a>
	</div>

</footer>

<?php // Chiude div#page aperto in header.php (Understrap) ?>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>
