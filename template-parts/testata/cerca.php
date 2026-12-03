<?php
/**
 * LA RICERCA: una barra alta quanto la barra in alto, che scende sopra di
 * lei, con il velo sulla pagina. Mentre si scrive, sotto il campo compare
 * l'elenco dei racconti suggeriti (idea e primo codice di Loveth Redaelli).
 *
 * La apre la lente nella barra (azioni.php).
 * È una "modal" di Bootstrap: il tasto Esc la chiude, il Tab resta dentro e
 * alla chiusura si torna sulla lente. Appena è aperta si scrive subito nel
 * campo (js/moi.js, punto 2).
 *
 * I suggerimenti: dopo due lettere js/moi.js li chiede a WordPress
 * (inc/suggerimenti.php) e li scrive nell'elenco qui sotto. Le frecce su e
 * giù scelgono un racconto, Invio lo apre, Esc chiude l'elenco.
 * Senza JS l'elenco non compare: "Cerca" porta all'elenco dei racconti.
 *
 * Il modulo porta all'elenco dei racconti: /workshop/?cerca=parola
 * Figma: 2 Molecole/Campo di ricerca
 * CSS: css/testata.css "La ricerca", css/componenti.css "Campo di ricerca"
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="modal fade cerca" id="cerca" tabindex="-1" aria-labelledby="cerca-etichetta" aria-hidden="true">
	<div class="modal-dialog">
		<form class="modal-content cerca-contenuto" role="search" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>">

			<div class="cerca-riga">
				<label class="visually-hidden" id="cerca-etichetta" for="cerca-campo"><?php esc_html_e( 'Cerca nei racconti', 'moi' ); ?></label>

				<div class="campo-ricerca">
					<?php moi_icona( 'lente' ); ?>
					<?php // role="combobox": un campo con un elenco di scelte sotto. aria-expanded e aria-activedescendant li aggiorna js/moi.js ?>
					<input class="campo-ricerca-testo" type="search" id="cerca-campo" name="cerca" value="<?php echo esc_attr( moi_cerca() ); ?>" placeholder="<?php esc_attr_e( 'Docente, tema, workshop', 'moi' ); ?>" autocomplete="off"
						role="combobox" aria-autocomplete="list" aria-controls="cerca-elenco" aria-expanded="false">
				</div>

				<button class="campo-ricerca-invia" type="submit"><?php esc_html_e( 'Cerca', 'moi' ); ?></button>

				<button class="bottone-chiudi cerca-chiudi" type="button" data-bs-dismiss="modal">
					<span class="d-none d-md-inline"><?php esc_html_e( 'Chiudi', 'moi' ); ?></span> <span aria-hidden="true">×</span>
					<span class="visually-hidden d-md-none"><?php esc_html_e( 'Chiudi', 'moi' ); ?></span>
				</button>
			</div>

			<?php // L'elenco dei suggerimenti: lo riempie js/moi.js. hidden finché non ci sono due lettere ?>
			<div class="cerca-suggerimenti" hidden>
				<p class="cerca-stato"></p>
				<ul class="cerca-elenco" id="cerca-elenco" role="listbox" aria-label="<?php esc_attr_e( 'Racconti suggeriti', 'moi' ); ?>"></ul>
				<a class="link-azione cerca-tutti" href="<?php echo esc_url( get_post_type_archive_link( 'workshop' ) ); ?>" hidden></a>
			</div>

			<?php // Quello che succede, letto dai lettori di schermo ("4 suggerimenti...") ?>
			<p class="visually-hidden cerca-annuncio" role="status" aria-live="polite"></p>

		</form>
	</div>
</div>
