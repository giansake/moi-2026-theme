<?php
/**
 * ELENCO DEI RACCONTI (archivio dei workshop). Indirizzi: /workshop/
 * e le pagine di un tema, di un'area o di un giorno (/tipo/..., /area/...,
 * /giorno/...), che functions.php manda qui.
 *
 * Qui WordPress ha già preparato l'elenco dei workshop, già filtrato: quali
 * escono lo decide l'indirizzo della pagina (inc/archivio.php).
 *
 * La pagina è fatta di pezzi, ognuno con il suo file in template-parts/archivio/:
 *   filtri         il pannello dei filtri: una colonna sul desktop, un foglio
 *                  che sale dal basso su telefono e tablet
 *   intestazione   il titolo, quanti racconti ci sono, l'ordine
 *   barra          il bottone "Filtri" e i filtri scelti
 *   griglia        le card dei racconti
 * La pagina comincia subito sotto la barra in alto: niente fascia di moduli.
 *
 * CSS: css/archivio.css (la pagina), css/componenti.css (card, chip, bottoni)
 * JS: js/archivio.js (aggiorna l'elenco senza ricaricare la pagina)
 * Design: Figma "MOI 2026", frame "Pagina · Ricerca", desktop e mobile.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="archivio">

	<div class="archivio-corpo">

		<?php get_template_part( 'template-parts/archivio/filtri' ); ?>

		<div class="archivio-risultati">
			<?php get_template_part( 'template-parts/archivio/intestazione' ); ?>
			<?php get_template_part( 'template-parts/archivio/barra' ); ?>
			<?php get_template_part( 'template-parts/archivio/griglia' ); ?>
			</div>

	</div>

</main>

<?php
get_footer();
