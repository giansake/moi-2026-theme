<?php
/**
 * ELENCO DEI RACCONTI · PANNELLO DEI FILTRI.
 *
 * È un solo pezzo di codice che si comporta in due modi, grazie alle classi
 * "offcanvas-xl offcanvas-bottom" di Bootstrap:
 *   sotto i 1200px   un foglio che sale dal basso, con il velo dietro. Lo
 *                    apre il bottone "Filtri" della barra. Il tasto Esc lo
 *                    chiude e il Tab resta dentro
 *   da 1200px        una colonna a sinistra dei racconti, che "Nascondi
 *                    filtri" fa sparire (il browser ricorda la scelta)
 *
 * Dentro c'è un modulo (<form>) vero: ogni filtro è una casella da spuntare,
 * quindi funziona anche senza JavaScript, premendo il bottone in fondo.
 * Con JavaScript l'elenco si aggiorna da solo a ogni scelta.
 *
 * Dall'alto in basso:
 *   la maniglia    il trattino in cima al foglio
 *   la testa       "Filtri" e il bottone per chiudere o nascondere
 *   i filtri attivi   solo nel foglio (sul desktop si vedono già spuntati)
 *   la ricerca     "Cerca nei racconti", il campo e il bottone "Cerca"
 *   i gruppi       Giorno, Tema, Area, Docente: template-parts/archivio/filtro-gruppo.php
 *
 * Aspetto e comportamento seguono il pannello di Loveth (ramo
 * loveth-redaelli): sul desktop la colonna resta ferma mentre scorrono le
 * card, e ogni gruppo è un riquadro sul grigio. L'ordine dei gruppi segue
 * chi visita durante la settimana: prima "che cosa c'è oggi?" (Giorno), poi
 * l'idea (Tema), il campo (Area) e infine il Docente, la lista più lunga,
 * che si trova anche scrivendo il nome nella ricerca.
 *   le azioni      "Azzera" e "Mostra N racconti", ferme in fondo al foglio
 *
 * Funzioni: inc/archivio.php
 * CSS: css/archivio.css, punti 5, 6 e 7
 * JS: js/archivio.js
 */

defined( 'ABSPATH' ) || exit;

$quanti_filtri   = count( moi_filtri_attivi() );
$quanti_racconti = moi_quanti_racconti();
?>
<aside class="archivio-pannello">
	<div class="filtri offcanvas-xl offcanvas-bottom" id="filtri" tabindex="-1" aria-labelledby="filtri-titolo">
		<form class="filtri-modulo" id="filtri-modulo" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>">

			<?php // La maniglia in cima al foglio: solo un segno, non si trascina ?>
			<span class="filtri-maniglia" aria-hidden="true"></span>

			<div class="filtri-testa">

				<?php // tabindex="-1": JavaScript può portare qui il lettore di schermo ?>
				<h2 class="filtri-titolo" id="filtri-titolo" tabindex="-1">
					<?php esc_html_e( 'Filtri', 'moi' ); ?>
					<?php // Quanti filtri sono attivi, tra parentesi: solo nel foglio, e solo se ce ne sono ?>
					<span class="filtri-quanti" id="filtri-quanti" data-aggiorna<?php echo $quanti_filtri ? '' : ' hidden'; ?>>(<?php echo esc_html( $quanti_filtri ); ?>)</span>
				</h2>

				<?php // Nel foglio: "Chiudi" ?>
				<button class="link-azione filtri-chiudi" type="button" data-bs-dismiss="offcanvas" data-bs-target="#filtri"><?php esc_html_e( 'Chiudi', 'moi' ); ?></button>

				<?php // Nella colonna: "Nascondi filtri" ?>
				<button class="interruttore filtri-nascondi" type="button" aria-expanded="true" aria-controls="filtri">
					<?php moi_icona( 'filtri' ); ?>
					<?php esc_html_e( 'Nascondi filtri', 'moi' ); ?>
					<span aria-hidden="true">←</span>
				</button>

			</div>

			<div class="filtri-corpo">

				<?php get_template_part( 'template-parts/archivio/filtri-attivi', null, array( 'id' => 'attivi-foglio' ) ); ?>

				<?php // Il campo di ricerca e il bottone sono quelli della finestra "Cerca" (css/componenti.css, punto 4). L'elenco si aggiorna già mentre si scrive: "Cerca" serve senza JavaScript e a chi preferisce premere ?>
				<div class="filtri-cerca">
					<label class="filtri-cerca-etichetta" for="filtri-cerca"><?php esc_html_e( 'Cerca nei racconti', 'moi' ); ?></label>
					<div class="filtri-cerca-riga">
						<div class="campo-ricerca">
							<?php moi_icona( 'lente' ); ?>
							<input class="campo-ricerca-testo" type="search" id="filtri-cerca" name="cerca" value="<?php echo esc_attr( moi_cerca() ); ?>" placeholder="<?php esc_attr_e( 'Docente, tema, workshop', 'moi' ); ?>" autocomplete="off">
						</div>
						<button class="campo-ricerca-invia" type="submit"><?php esc_html_e( 'Cerca', 'moi' ); ?></button>
					</div>
				</div>

				<?php
				// I gruppi nell'ordine del pannello (vedi sopra). Partono aperti quelli con una voce
				// scelta; se non ce n'è nessuna, solo il primo, così si capisce subito che cosa sono i chip
				$ordine_gruppi = array_intersect( array( 'giorni', 'temi', 'aree', 'docenti' ), array_keys( moi_filtri() ) );
				$con_scelte    = array_filter( $ordine_gruppi, 'moi_filtro_scelto' );
				$primo         = true;
				?>
				<?php foreach ( $ordine_gruppi as $filtro ) : ?>
					<?php
					// Il primo gruppo che si stampa davvero (uno senza voci non c'è)
					$aperto = $con_scelte ? in_array( $filtro, $con_scelte, true ) : ( $primo && moi_voci_filtro( $filtro ) );
					if ( moi_voci_filtro( $filtro ) ) {
						$primo = false;
					}
					get_template_part(
						'template-parts/archivio/filtro-gruppo',
						null,
						array(
							'filtro' => $filtro,
							'aperto' => $aperto,
						)
					);
					?>
				<?php endforeach; ?>

			</div>

			<div class="filtri-azioni" id="filtri-azioni" data-aggiorna>
				<a class="bottone bottone-vuoto" href="<?php echo esc_url( moi_link_azzera() ); ?>" data-archivio-link><?php esc_html_e( 'Azzera', 'moi' ); ?></a>
				<button class="bottone bottone-pieno" type="submit">
					<?php
					/* translators: %s: quanti racconti */
					echo esc_html( sprintf( _n( 'Mostra %s racconto', 'Mostra %s racconti', $quanti_racconti, 'moi' ), number_format_i18n( $quanti_racconti ) ) );
					?>
				</button>
			</div>

		</form>
	</div>
</aside>
