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
    <div class="wks-card-header">
        <div class="wks-card-text">
            <h2><?php the_title(); ?></h2>
            <?php while ( have_rows( 'docenti' ) ) : ?>
                <?php the_row(); ?>
                <span class="card-docente-nome"><?php the_sub_field( 'nome' ); ?></span>
            <?php endwhile; ?>
        </div>
 
        
        <?php
            $elenco_tipi = get_the_terms( get_the_ID(), 'tipo' );
 
            if ( $elenco_tipi && ! is_wp_error( $elenco_tipi ) ) {
                    $primo_tipo = $elenco_tipi[0];
                    $file       = '/img/tipi/' . $primo_tipo->slug . '.svg';
 
                    // Mostriamo l'icona solo se il file esiste davvero nel tema
                    if ( file_exists( get_stylesheet_directory() . $file ) ) {
                            ?>
                                <img
                                    class="tipo-icona"
                                    src="<?php echo esc_url( get_stylesheet_directory_uri() . $file ); ?>"
                                    alt="" aria-hidden="true"
                                >
                            <?php
                    }
            }
        ?>
    </div>
 
</a>