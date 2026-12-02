<?php
/**
 * HOME · ESPLORA PER TEMA: le dieci tessere dei temi.
 *
 * La griglia è un pezzo comune, template-parts/componenti/griglia-temi.php:
 * la usa anche la pagina "Il progetto". Qui si scelgono solo i testi.
 * La sezione ha id="temi": la voce "Temi" del menu porta qui finché non c'è
 * la pagina "Temi" (setup/pagine-dei-temi.php).
 *
 * CSS: css/componenti.css, punto 15 "Griglia dei temi"
 */

defined( 'ABSPATH' ) || exit;

get_template_part(
	'template-parts/componenti/griglia-temi',
	null,
	array(
		'titolo' => __( 'Esplora per tema', 'moi' ),
		'testo'  => __( 'Dieci temi del workshop. Ogni tema ha il suo modulo dell’identità.', 'moi' ),
		'id'     => 'temi',
		'classe' => 'home-temi',
	)
);
