<?php
/**
 * MOI FATTO DI MODULI: le tre lettere composte con i moduli dell'identità
 * (Cornice, Stella concava, Piastrelle), uno dopo l'altro, come nel Figma
 * di Loveth ("2 Molecole/Illustrazione/MOI in moduli", 640 x 220).
 * Si usa nell'apertura della pagina "Il progetto".
 *
 * È un solo SVG: ogni modulo è un'immagine da 20px messa nella sua casella
 * della griglia di 26px. Le immagini sono quelle di img/moduli/, intere,
 * mai ridisegnate. È una decorazione: i lettori di schermo la saltano.
 *
 * Il movimento (le lettere che si compongono modulo per modulo) arriverà
 * con il punto 10 del piano: per ora il disegno è fermo.
 *
 * CSS: css/componenti.css, punto 14 ".moi-moduli"
 */

defined( 'ABSPATH' ) || exit;

$cartella = get_stylesheet_directory_uri() . '/img/moduli/';
$file     = array(
	'06' => 'modulo-06-cornice.svg',
	'02' => 'modulo-02-stella-concava.svg',
	'10' => 'modulo-10-piastrelle.svg',
);

// Ogni modulo: x e y dell'angolo in alto a sinistra, e quale modulo
$moduli = array(
	array( 113, 23, '06' ),
	array( 113, 49, '02' ),
	array( 113, 75, '10' ),
	array( 113, 101, '06' ),
	array( 113, 127, '02' ),
	array( 113, 153, '10' ),
	array( 113, 179, '06' ),
	array( 139, 49, '02' ),
	array( 165, 75, '10' ),
	array( 191, 49, '06' ),
	array( 217, 23, '02' ),
	array( 217, 49, '10' ),
	array( 217, 75, '06' ),
	array( 217, 101, '02' ),
	array( 217, 127, '10' ),
	array( 217, 153, '06' ),
	array( 217, 179, '02' ),
	array( 273, 49, '10' ),
	array( 273, 75, '06' ),
	array( 273, 101, '02' ),
	array( 273, 127, '10' ),
	array( 273, 153, '06' ),
	array( 299, 23, '02' ),
	array( 299, 179, '10' ),
	array( 325, 23, '06' ),
	array( 325, 179, '02' ),
	array( 351, 23, '10' ),
	array( 351, 179, '06' ),
	array( 377, 49, '02' ),
	array( 377, 75, '10' ),
	array( 377, 101, '06' ),
	array( 377, 127, '02' ),
	array( 377, 153, '10' ),
	array( 433, 23, '06' ),
	array( 433, 179, '02' ),
	array( 459, 23, '10' ),
	array( 459, 49, '06' ),
	array( 459, 75, '02' ),
	array( 459, 101, '10' ),
	array( 459, 127, '06' ),
	array( 459, 153, '02' ),
	array( 459, 179, '10' ),
	array( 485, 23, '06' ),
	array( 485, 179, '02' ),
);
?>
<svg class="moi-moduli" viewBox="0 0 640 220" width="640" height="220" aria-hidden="true" focusable="false">
	<?php foreach ( $moduli as $modulo ) : ?>
		<image href="<?php echo esc_url( $cartella . $file[ $modulo[2] ] ); ?>" x="<?php echo (int) $modulo[0]; ?>" y="<?php echo (int) $modulo[1]; ?>" width="20" height="20" />
	<?php endforeach; ?>
</svg>
