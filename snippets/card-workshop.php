<?php
/**
 * CARD WORKSHOP: un workshop in breve, con link alla sua pagina.
 * Si usa dentro il Loop (vedi archive-workshop.php e loop-workshop.php).
 * Usa la "card" di Bootstrap: https://getbootstrap.com/docs/5.2/components/card/
 * CSS: css/custom.css, sezione "Card workshop"
 */

$copertina = get_field( 'copertina' );
?>
<a class="card card-workshop h-100 text-reset text-decoration-none" href="<?php the_permalink(); ?>">
	<?php if ( $copertina ) : ?>
		<img class="card-img-top" src="<?php echo esc_url( $copertina['sizes']['card'] ); ?>" alt="<?php echo esc_attr( $copertina['alt'] ); ?>">
	<?php endif; ?>
	<div class="card-body">
		<span class="card-etichetta d-block"><?php esc_html_e( 'Workshop', 'moi' ); ?></span>
		<span class="card-title h5 d-block"><?php the_title(); ?></span>
		<span class="card-sottotitolo d-block"><?php the_field( 'sottotitolo_en' ); ?></span>
		<?php // I docenti: un giro del ripetitore per ogni nome ?>
		<span class="card-docente d-block">
			<?php while ( have_rows( 'docenti' ) ) : ?>
				<?php the_row(); ?>
				<span class="card-docente-nome"><?php the_sub_field( 'nome' ); ?></span>
			<?php endwhile; ?>
		</span>
	</div>
</a>
