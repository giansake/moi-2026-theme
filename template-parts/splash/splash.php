<?php
/**
 * LA SPLASH: l'apertura animata della Home, solo alla prima visita.
 *
 * Una stanza di quadratini (i moduli di MOI 2026) con il titolo del poster
 * sulla parete di fondo. Scorrendo, la camera attraversa la parete e si
 * arriva alla Home. È il prototipo approvato del Team Web.
 *
 * Qui c'è solo il "livello": un riquadro che copre tutta la finestra. È già
 * nella pagina, ma nascosto (attributo hidden). Lo accende js/splash.js, che
 * arriva solo alla prima visita: lo decide inc/splash.php. Senza JS, o dalla
 * seconda visita, resta nascosto e la Home si vede subito.
 *
 * Dentro il livello:
 *   la tela           <canvas>: qui three.js disegna la stanza
 *   la sfumatura      i bordi che sfumano nel colore di fondo
 *   il caricamento    si vede solo se la rete è lenta
 *   la descrizione    per chi usa un lettore di schermo: che cos'è e come si entra
 *   l'annuncio        "Movimento in pausa" e "Movimento ripreso" (aria-live)
 *   "Entra nel sito"  un bottone vero: un invito piccolo in basso, che compare quando la stanza è pronta
 *
 * Per rivedere la splash: aggiungere ?splash=1 all'indirizzo della Home.
 *
 * Si usa in front-page.php. CSS: css/splash.css   JS: js/splash.js
 */

defined( 'ABSPATH' ) || exit;

$cartella = get_stylesheet_directory_uri();

/*
 * role="dialog" e aria-modal="true": per un lettore di schermo è una finestra
 * sopra la pagina. tabindex="-1": JS può darle il focus.
 * Gli attributi data-... servono a js/splash.js: l'indirizzo del disegno del
 * titolo e i testi che cambiano mentre la splash è aperta, già tradotti.
 */
?>
<div
	class="splash"
	hidden
	tabindex="-1"
	role="dialog"
	aria-modal="true"
	aria-label="<?php esc_attr_e( 'Apertura di MOI 2026', 'moi' ); ?>"
	aria-describedby="splash-descrizione"
	data-lockup="<?php echo esc_url( $cartella . '/img/lockup-poster.svg?ver=' . moi_versione( '/img/lockup-poster.svg' ) ); ?>"
	data-testo-caricamento="<?php esc_attr_e( 'Caricamento', 'moi' ); ?>"
	data-testo-pausa="<?php esc_attr_e( 'Movimento in pausa', 'moi' ); ?>"
	data-testo-ripresa="<?php esc_attr_e( 'Movimento ripreso', 'moi' ); ?>"
>

	<canvas class="splash-tela" aria-hidden="true"></canvas>
	<div class="splash-sfumatura" aria-hidden="true"></div>

	<?php // Il caricamento: la griglia la riempie JS; con il movimento fermo si vede la barra ?>
	<div class="splash-caricamento" role="progressbar" aria-label="<?php esc_attr_e( 'Caricamento', 'moi' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
		<div class="splash-griglia" aria-hidden="true"></div>
		<div class="splash-barra" aria-hidden="true"><span></span></div>
		<p class="splash-percentuale" aria-hidden="true"></p>
	</div>

	<p class="visually-hidden" id="splash-descrizione">
		Matter of Identity 2026.
		<?php echo esc_html( moi_testo( 'sito', 'sottotitolo' ) ); ?>, <?php echo esc_html( moi_periodo() ); ?>.
		<?php esc_html_e( 'Scorri, premi Invio o fai clic per entrare. Spazio ferma il movimento.', 'moi' ); ?>
	</p>
	<p class="visually-hidden splash-annuncio" aria-live="polite"></p>

	<?php
	// L'invito a entrare: si vede in basso, piccolo, quando la stanza è pronta (css/splash.css, punto 4).
	// Il nome del bottone per i lettori di schermo è "Entra nel sito": il "come" è solo per gli occhi
	?>
	<button class="splash-entra" type="button">
		<span class="splash-entra-testo"><?php esc_html_e( 'Entra nel sito', 'moi' ); ?></span>
		<span class="splash-entra-come" aria-hidden="true">
			<span class="splash-entra-mouse"><?php esc_html_e( 'scorri o fai clic', 'moi' ); ?></span>
			<span class="splash-entra-tocco"><?php esc_html_e( 'scorri o tocca', 'moi' ); ?></span>
		</span>
		<span class="splash-entra-freccia" aria-hidden="true">↓</span>
	</button>

</div>
