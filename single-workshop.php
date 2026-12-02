<?php
/**
 * SINGOLO WORKSHOP (l'articolo). Indirizzo: /workshop/nome-del-workshop/
 *
 * Il workshop non ha il testo dell'editor: tutto arriva dai campi del gruppo
 * "Workshop" e dalle sue tassonomie (tema, aree, giorni).
 *
 * La pagina è fatta di pezzi, ognuno con il suo file in template-parts/articolo/:
 *   apertura    il filetto e la fascia del tema, occhiello, titolo, sottotitolo, metadati
 *   corpo       il racconto, nella colonna di lettura
 *   scheda      sotto il racconto: copertina, galleria, video, docenti, luogo, tema e aree
 *   suggeriti   altri due workshop: a destra sul desktop, in fondo su telefono e tablet
 *
 * La classe "tema-05" su <main> dice al CSS di che tema è il workshop: da lì
 * arriva il colore del filetto (css/articolo.css, punto 1).
 *
 * CSS: css/articolo.css (la pagina), css/componenti.css (card, chip, simbolo, immagine)
 * Design: Figma "MOI 2026", frame "Pagina · Articolo", desktop e mobile.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<?php while ( have_posts() ) : ?>
	<?php
	the_post();

	// Il numero del tema, sempre con due cifre: 5 diventa "tema-05". Senza tema, nessuna classe
	$numero      = moi_numero_tema( moi_tema() );
	$classe_tema = $numero ? ' tema-' . sprintf( '%02d', $numero ) : '';
	?>

	<main class="articolo<?php echo esc_attr( $classe_tema ); ?>">

		<?php get_template_part( 'template-parts/articolo/apertura' ); ?>

		<div class="articolo-corpo articolo-contenitore">
			<?php // La griglia di Bootstrap, solo sul desktop (xl): su 12 colonne, il racconto sta sulle colonne 2-7 e i suggeriti sulle 9-12 ?>
			<div class="row">

				<div class="col-xl-6 offset-xl-1">
					<?php // "articolo-colonna" tiene le righe del racconto corte, anche dove la griglia non c'è (telefono e tablet) ?>
					<div class="articolo-colonna">
						<?php get_template_part( 'template-parts/articolo/corpo' ); ?>
						<?php get_template_part( 'template-parts/articolo/scheda' ); ?>
					</div>
				</div>

				<div class="col-xl-4 offset-xl-1">
					<?php get_template_part( 'template-parts/articolo/suggeriti' ); ?>
				</div>

			</div>
		</div>

	</main>

<?php endwhile; ?>

<?php
get_footer();
