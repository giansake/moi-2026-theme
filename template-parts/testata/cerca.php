<?php
/**
 * LA RICERCA: una finestra che scende dall'alto, sopra la pagina, con il velo dietro.
 *
 * La apre la lente nella barra (azioni.php).
 * È una "modal" di Bootstrap: il tasto Esc la chiude, il Tab resta dentro e
 * alla chiusura si torna sulla lente. Appena è aperta si scrive subito nel
 * campo (js/moi.js).
 * Il modulo porta all'elenco dei racconti: /workshop/?cerca=parola
 * Figma: 2 Molecole/Campo di ricerca
 * CSS: css/testata.css "La ricerca", css/componenti.css "Campo di ricerca"
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="modal fade cerca" id="cerca" tabindex="-1" aria-labelledby="cerca-etichetta" aria-hidden="true">
	<div class="modal-dialog">
		<form class="modal-content cerca-contenuto" role="search" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>">
			<div class="cerca-colonna">

				<label class="cerca-etichetta" id="cerca-etichetta" for="cerca-campo"><?php esc_html_e( 'Cerca nei racconti', 'moi' ); ?></label>

				<div class="cerca-riga">
					<div class="campo-ricerca">
						<?php moi_icona( 'lente' ); ?>
						<input class="campo-ricerca-testo" type="search" id="cerca-campo" name="cerca" value="<?php echo esc_attr( moi_cerca() ); ?>" placeholder="<?php esc_attr_e( 'Docente, tema, workshop', 'moi' ); ?>" autocomplete="off">
					</div>
					<button class="campo-ricerca-invia" type="submit"><?php esc_html_e( 'Cerca', 'moi' ); ?></button>
				</div>

				<?php // Nel codice "Chiudi" viene dopo il campo, così il Tab parte dal campo. Il CSS lo mette in alto a destra ?>
				<button class="bottone-chiudi cerca-chiudi" type="button" data-bs-dismiss="modal">
					<?php esc_html_e( 'Chiudi', 'moi' ); ?> <span aria-hidden="true">×</span>
				</button>

			</div>
		</form>
	</div>
</div>
