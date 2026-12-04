<?php
/**
 * Template Name: MOI Archivio
 * Template Post Type: page
 *
 * COSA FA: la pagina "Archivio" delle edizioni di Matter of Identity, dalle tavole Figma
 * «05 · ARCHIVIO · desktop» e «06 · Archivio delle edizioni» (chiaro e DARK BORDEAUX). Dall'alto:
 *   1. Apertura bordeaux: occhiello, titolo H1 "Archivio", frase e il campo di moduli animato (inc/intestazione-moduli.php)
 *   2. Edizione in corso (riquadro bianco): anno, tema, date e "Vai all'edizione" (pagina Il progetto)
 *   3. Le edizioni passate, dalla più recente: anno, tema e il link al sito di quell'anno
 *      (il 2025 ha due siti, Milano e Roma)
 *   4. Fascia rosa: "I racconti di quest'anno sono nella pagina Racconti" con il bottone
 * Ogni edizione è una casella con un contorno, sul fondo della pagina (niente pannello bianco dietro):
 * icona dell'identità di quell'anno, anno, tema, siti. Tema scuro: caselle bordeaux, niente bianco.
 * Solo link, niente filtri: la pagina si capisce senza leggere (anno grande, freccia dritta = questo sito,
 * freccia obliqua = sito esterno, quadrato giallo = in corso).
 *
 * I siti delle edizioni passate sono quelli elencati su https://workshop.naba.it/.
 * Il tema viene dai siti stessi: 2025 «Between what is and what could be» (sito di Milano),
 * 2024 «Le intelligenze multiple» (pagina Chi siamo). Dal 2018 al 2023 i siti non dichiarano
 * un tema dell'edizione: 'tema' resta vuoto e la riga non si scrive.
 * Roma compare solo nel 2025: nel 2026 MOI è solo a Milano (vedi CLAUDE.md).
 *
 * Mobile first: telefono, poi tablet (da 768px), poi desktop (da 1200px).
 * CSS: css/edizioni.css (si carica solo in questa pagina). JS: js/custom.js, "ARCHIVIO · LA SCIA".
 * Il campo di moduli dell'apertura: inc/intestazione-moduli.php.
 */

// LE FIGURE DELL'ARCHIVIO stanno qui dentro, non in img/: così la pagina funziona
// con il solo file del template (caricato dall'editor di WordPress)
if ( ! function_exists( 'moi_archivio_svg' ) ) {
	function moi_archivio_svg( $nome ) {
		static $figure = null;
		if ( null === $figure ) {
			$figure = array(
				'anno-2018' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96"><rect class="anno-fondo" width="96" height="96" rx="16" fill="#FFFFFF"/><g class="anno-segno" fill="#1D1D1B"><rect x="22" y="22" width="8" height="24" rx="2"/><rect x="38" y="30" width="8" height="16" rx="2"/><rect x="54" y="18" width="8" height="28" rx="2"/><rect x="70" y="34" width="8" height="12" rx="2"/></g><path d="M0 62c16-10 32 10 48 0s32-10 48 0v18a16 16 0 0 1-16 16H16A16 16 0 0 1 0 80Z" class="anno-onda" fill="#5B47B5"/></svg>
SVG
,
				'anno-2019' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96"><defs><linearGradient id="anno-2019-sfumatura" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#7B3FA0"/><stop offset="1" stop-color="#E66FB0"/></linearGradient></defs><rect width="96" height="96" rx="16" fill="#5FB4A9"/><path d="M20 72V44c0-10 6-16 14-16s14 6 14 16v28M48 44c0-10 6-16 14-16s14 6 14 16v28" fill="none" stroke="url(#anno-2019-sfumatura)" stroke-width="9" stroke-linecap="round"/></svg>
SVG
,
				'anno-2020' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96"><rect width="96" height="96" rx="16" fill="#1E2030"/><g fill="none" stroke="#E78FC2" stroke-width="5" stroke-linecap="round"><path d="M14 32c10-10 20 10 30 0s20 10 30 0 10-4 10-4"/><path d="M14 50c10-10 20 10 30 0s20 10 30 0 10-4 10-4"/><path d="M14 68c10-10 20 10 30 0s20 10 30 0 10-4 10-4"/></g></svg>
SVG
,
				'anno-2021' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96"><rect width="96" height="96" rx="16" fill="#E4E4E4"/><path d="M48 18L78 72H18Z" fill="none" stroke="#1D1D1B" stroke-width="6" stroke-linejoin="round"/><circle cx="48" cy="56" r="8" fill="#1D1D1B"/></svg>
SVG
,
				'anno-2022' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96"><rect class="anno-fondo" width="96" height="96" rx="16" fill="#FFFFFF"/><g class="anno-segno" fill="#A3166F"><rect x="12" y="18" width="22" height="10" rx="5" transform="rotate(-25 23 23)"/><rect x="18" y="50" width="20" height="10" rx="5" transform="rotate(30 28 55)"/><rect x="36" y="72" width="22" height="10" rx="5" transform="rotate(-10 47 77)"/></g><g fill="#6CC04A"><rect x="56" y="14" width="22" height="10" rx="5" transform="rotate(20 67 19)"/><rect x="60" y="44" width="20" height="10" rx="5" transform="rotate(-35 70 49)"/><rect x="40" y="32" width="18" height="10" rx="5" transform="rotate(60 49 37)"/></g></svg>
SVG
,
				'anno-2023' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96"><rect width="96" height="96" rx="16" fill="#EFE3CF"/><g fill="#D8432B"><path d="M14 82L90 14V30Z"/><path d="M14 82L80 8H62Z"/><path d="M14 82L90 50V62Z"/><path d="M14 82L38 8H26Z"/></g><circle cx="14" cy="82" r="16" fill="#F2B33D"/><g fill="#1D1D1B"><circle cx="66" cy="78" r="3"/><circle cx="78" cy="78" r="3"/><circle cx="72" cy="86" r="3"/><circle cx="84" cy="86" r="3"/></g></svg>
SVG
,
				'anno-2024' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96"><rect class="anno-fondo" width="96" height="96" rx="16" fill="#FFFFFF"/><circle cx="30" cy="30" r="14" class="anno-segno" fill="#1D1D1B"/><path d="M66 15L81 44H51Z" class="anno-segno" fill="#1D1D1B"/><path d="M25 52h10v10h10v10H35v10H25V72H15V62h10Z" class="anno-segno" fill="#1D1D1B"/><path d="M66 52L81 67L66 82L51 67Z" class="anno-segno" fill="#1D1D1B"/></svg>
SVG
,
				'anno-2025' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96"><rect class="anno-fondo" width="96" height="96" rx="16" fill="#FFFFFF"/><rect x="18" y="22" width="60" height="12" rx="2" class="anno-segno" fill="#2F55D4"/><rect x="18" y="42" width="44" height="12" rx="2" class="anno-segno" fill="#2F55D4" opacity=".6"/><rect x="18" y="62" width="26" height="12" rx="2" class="anno-segno" fill="#2F55D4" opacity=".3"/></svg>
SVG
,
				'anno-2026' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96"><rect width="96" height="96" rx="16" fill="#FAB516"/><path d="M79.2685 80.3385C55.098 56.168 40.9019 56.168 16.7314 80.3385C40.9019 56.168 40.9019 41.972 16.7314 17.8015C40.9019 41.972 55.098 41.972 79.2685 17.8015C55.098 41.972 55.098 56.168 79.2685 80.3385Z" fill="#E43A5C"/></svg>
SVG
,
				'icona-link-esterno' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><rect x="8.5" y="0.5" width="3" height="3" rx="0.5"/><rect x="12.5" y="0.5" width="3" height="3" rx="0.5"/><rect x="16.5" y="0.5" width="3" height="3" rx="0.5"/><rect x="12.5" y="4.5" width="3" height="3" rx="0.5"/><rect x="16.5" y="4.5" width="3" height="3" rx="0.5"/><rect x="8.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="16.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="4.5" y="12.5" width="3" height="3" rx="0.5"/><rect x="0.5" y="16.5" width="3" height="3" rx="0.5"/></svg>
SVG
,
				'icona-link-interno' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" focusable="false"><rect x="8.5" y="0.5" width="3" height="3" rx="0.5"/><rect x="12.5" y="4.5" width="3" height="3" rx="0.5"/><rect x="0.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="4.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="8.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="12.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="16.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="12.5" y="12.5" width="3" height="3" rx="0.5"/><rect x="8.5" y="16.5" width="3" height="3" rx="0.5"/></svg>
SVG
,
				'icona-in-corso' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="#fab516" aria-hidden="true" focusable="false"><rect x="0.5" y="0.5" width="3" height="3" rx="0.5"/><rect x="4.5" y="0.5" width="3" height="3" rx="0.5"/><rect x="8.5" y="0.5" width="3" height="3" rx="0.5"/><rect x="0.5" y="4.5" width="3" height="3" rx="0.5"/><rect x="4.5" y="4.5" width="3" height="3" rx="0.5"/><rect x="8.5" y="4.5" width="3" height="3" rx="0.5"/><rect x="0.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="4.5" y="8.5" width="3" height="3" rx="0.5"/><rect x="8.5" y="8.5" width="3" height="3" rx="0.5"/></svg>
SVG
,
				'bollino-citta' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="36" height="46" viewBox="0 0 36 46" fill="none" aria-hidden="true" focusable="false"><rect width="36" height="45.6" rx="6" fill="currentColor"/><g fill="#561317"><rect x="11.4" y="6.6" width="3.6" height="3.6" rx="0.6"/><rect x="16.2" y="6.6" width="3.6" height="3.6" rx="0.6"/><rect x="21" y="6.6" width="3.6" height="3.6" rx="0.6"/><rect x="6.6" y="11.4" width="3.6" height="3.6" rx="0.6"/><rect x="11.4" y="11.4" width="3.6" height="3.6" rx="0.6"/><rect x="16.2" y="11.4" width="3.6" height="3.6" rx="0.6"/><rect x="21" y="11.4" width="3.6" height="3.6" rx="0.6"/><rect x="25.8" y="11.4" width="3.6" height="3.6" rx="0.6"/><rect x="6.6" y="16.2" width="3.6" height="3.6" rx="0.6"/><rect x="11.4" y="16.2" width="3.6" height="3.6" rx="0.6"/><rect x="21" y="16.2" width="3.6" height="3.6" rx="0.6"/><rect x="25.8" y="16.2" width="3.6" height="3.6" rx="0.6"/><rect x="6.6" y="21" width="3.6" height="3.6" rx="0.6"/><rect x="11.4" y="21" width="3.6" height="3.6" rx="0.6"/><rect x="16.2" y="21" width="3.6" height="3.6" rx="0.6"/><rect x="21" y="21" width="3.6" height="3.6" rx="0.6"/><rect x="25.8" y="21" width="3.6" height="3.6" rx="0.6"/><rect x="11.4" y="25.8" width="3.6" height="3.6" rx="0.6"/><rect x="16.2" y="25.8" width="3.6" height="3.6" rx="0.6"/><rect x="21" y="25.8" width="3.6" height="3.6" rx="0.6"/><rect x="16.2" y="30.6" width="3.6" height="3.6" rx="0.6"/><rect x="16.2" y="35.4" width="3.6" height="3.6" rx="0.6"/></g></svg>
SVG
,
				'giorno-1' => <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="248" height="288" viewBox="0 0 248 288"><defs><symbol id="m0" viewBox="0 0 96 96"><path d="M96 0H0V96H96V0Z"/><path d="M47.9991 93.8598L2.13843 47.9991L47.9991 2.14014L93.8598 47.9991L47.9991 93.8598Z"/><path d="M47.9992 73.5336L22.4648 47.9992L47.9992 22.4648L73.5336 47.9992L47.9992 73.5336Z"/></symbol><symbol id="m1" viewBox="0 0 96 96"><path d="M41.9828 54.1401H1.20007V94.9228H41.9828V54.1401Z"/><path d="M41.9828 1.0791H1.20007V41.8636H41.9828V1.0791Z"/><path d="M94.7999 54.1401H54.0172V94.9228H94.7999V54.1401Z"/><path d="M94.7999 1.0791H54.0172V41.8636H94.7999V1.0791Z"/><path d="M65.312 30.688H30.6881V65.3119H65.312V30.688Z"/></symbol><symbol id="m2" viewBox="0 0 96 96"><path d="M23.0007 73.0261H1.08435V94.9158H23.0007V73.0261Z"/><path d="M23.0024 1.08252H1.08606V22.9722H23.0024V1.08252Z"/><path d="M94.9174 1.08252H73.0011V22.9722H94.9174V1.08252Z"/><path d="M55.9455 40.0544H94.9156V55.9472H55.9455V94.9173H40.0526V55.9472H1.08252V40.0544H40.0526V1.08423H55.9455V40.0544Z"/><path d="M94.9156 73.0261H72.9993V94.9158H94.9156V73.0261Z"/></symbol><symbol id="m3" viewBox="0 0 96 96"><path d="M96 0.00170898H0V96.0017H96V0.00170898Z"/><path d="M48.0009 23.9996L23.9996 47.9991L0 23.9996L23.9996 0L48.0009 23.9996Z"/><path d="M72.0005 47.9992L48.001 23.9996L72.0005 -0.00170898L96.0001 23.9996L72.0005 47.9992Z"/><path d="M48.001 72.0005L71.9988 48.001L96.0001 72.0005L71.9988 96.0001L48.001 72.0005Z"/><path d="M23.9996 47.999L47.9991 71.9986L23.9996 95.9999L0 71.9986L23.9996 47.999Z"/></symbol><symbol id="m4" viewBox="0 0 96 96"><path d="M41.9882 65.3145V94.9156H1.19482V54.1489H30.3792V65.3145H41.9882Z"/><path d="M94.8053 54.1489V94.9156H54.012V65.3145H65.012V54.1489H94.8053Z"/><path d="M41.9882 1.08423V30.6853H30.3792V41.8776H1.19482V1.08423H41.9882Z"/><path d="M94.8053 1.08423V41.8776H65.012V30.6853H54.012V1.08423H94.8053Z"/></symbol><symbol id="m5" viewBox="0 0 96 96"><path d="M96 0H0V96H96V0Z"/><path d="M79.2685 80.3385C55.098 56.168 40.9019 56.168 16.7314 80.3385C40.9019 56.168 40.9019 41.972 16.7314 17.8015C40.9019 41.972 55.098 41.972 79.2685 17.8015C55.098 41.972 55.098 56.168 79.2685 80.3385Z"/></symbol><symbol id="m6" viewBox="0 0 96 96"><path d="M96 0H0V96H96V0Z"/><path d="M9.64685 33.7924V8.83667H41.6284V33.7924C41.6284 37.6721 38.4823 40.8183 34.6025 40.8183H16.6728C12.793 40.8183 9.64685 37.6721 9.64685 33.7924Z"/><path d="M54.3699 33.7924V8.83667H86.3515V33.7924C86.3515 37.6721 83.2053 40.8183 79.3256 40.8183H61.3958C57.516 40.8183 54.3699 37.6721 54.3699 33.7924Z"/><path d="M86.3515 62.2058V87.1615H54.3699V62.2058C54.3699 58.3261 57.516 55.1799 61.3958 55.1799H79.3256C83.2053 55.1799 86.3515 58.3261 86.3515 62.2058Z"/><path d="M41.6284 62.2058V87.1615H9.64685V62.2058C9.64685 58.3261 12.793 55.1799 16.6728 55.1799H34.6025C38.4823 55.1799 41.6284 58.3261 41.6284 62.2058Z"/></symbol><symbol id="m7" viewBox="0 0 96 96"><path d="M40.9216 48.0134L1.05591 87.8524V8.14771L40.9216 48.0134Z"/><path d="M47.999 55.0642L87.8647 94.9299H8.1333L47.999 55.0642Z"/><path d="M47.999 40.9358L8.1333 1.07007H87.8647L47.999 40.9358Z"/><path d="M94.9441 8.14771V87.8524L55.0784 48.0134L94.9441 8.14771Z"/></symbol><symbol id="m8" viewBox="0 0 96 96"><path d="M60.2846 48.0133L94.9156 82.6443L82.671 94.9156L48.0133 60.2579L13.3538 94.9156L1.08252 82.6443L35.742 48.0133L1.08252 13.3556L13.3538 1.08252L48.0133 35.742L82.671 1.08252L94.9156 13.3556L60.2846 48.0133Z"/><path d="M17.2817 39.9031H1.08618V56.0986H17.2817V39.9031Z"/><path d="M94.9175 39.9031H78.7219V56.0986H94.9175V39.9031Z"/><path d="M56.0986 1.08618H39.9031V17.2817H56.0986V1.08618Z"/><path d="M56.0986 78.7219H39.9031V94.9175H56.0986V78.7219Z"/></symbol><symbol id="m9" viewBox="0 0 96 96"><path d="M19.6426 19.6408H76.3573V76.3556H19.6426V19.6408ZM1.07007 1.07007H94.9299V94.9299H1.07007V1.07007Z" fill-rule="evenodd"/></symbol><symbol id="m10" viewBox="0 0 96 96"><path d="M96 0H0V96H96V0Z"/><path d="M27.8668 44.415H7.44434V7.98926H43.8701V28.4118C43.8701 37.2502 36.7053 44.415 27.8668 44.415Z"/><path d="M68.1331 44.415H88.5556V7.98926H52.1299V28.4118C52.1299 37.2502 59.2947 44.415 68.1331 44.415Z"/><path d="M68.1331 51.585H88.5556V88.0107H52.1299V67.5882C52.1299 58.7497 59.2947 51.585 68.1331 51.585Z"/><path d="M27.8668 51.585H7.44434V88.0107H43.8701V67.5882C43.8701 58.7497 36.7053 51.585 27.8668 51.585Z"/></symbol><symbol id="m11" viewBox="0 0 96 96"><path d="M31.9994 64.0005H0V95.9999H31.9994V64.0005Z"/><path d="M31.9994 31.9995H0V63.9989H31.9994V31.9995Z"/><path d="M64.0006 31.9995H32.0012V63.9989H64.0006V31.9995Z"/><path d="M64.0006 64.0005H32.0012V95.9999H64.0006V64.0005Z"/><path d="M95.9999 31.9995H64.0005V63.9989H95.9999V31.9995Z"/><path d="M31.9994 0H0V31.9994H31.9994V0Z"/><path d="M64.0006 0H32.0012V31.9994H64.0006V0Z"/><path d="M95.9999 0H64.0005V31.9994H95.9999V0Z"/><path d="M95.9999 64.0005H64.0005V95.9999H95.9999V64.0005Z"/></symbol><symbol id="m12" viewBox="0 0 96 96"><path d="M96 0H0V96H96V0Z"/><path d="M48.0686 95.9999L25.8513 73.7827L48.0686 51.5654L70.2858 73.7827L48.0686 95.9999Z"/><path d="M47.9314 44.4345L25.7141 22.2173L47.9314 0L70.1486 22.2173L47.9314 44.4345Z"/><path d="M73.7827 70.2858L51.5654 48.0686L73.7827 25.8513L95.9999 48.0686L73.7827 70.2858Z"/></symbol></defs><g fill="#561317" opacity=".45"><use href="#m0" x="11" y="143.5" width="2" height="2"/><use href="#m1" x="27" y="143.5" width="2" height="2"/><use href="#m2" x="42" y="142.5" width="4" height="4"/><use href="#m3" x="59" y="143.5" width="2" height="2"/><use href="#m4" x="75" y="143.5" width="2" height="2"/><use href="#m5" x="91" y="143.5" width="2" height="2"/><use href="#m2" x="107" y="143.5" width="2" height="2"/><use href="#m0" x="122" y="142.5" width="4" height="4"/><use href="#m6" x="139" y="143.5" width="2" height="2"/><use href="#m5" x="187" y="143.5" width="2" height="2"/><use href="#m7" x="202" y="142.5" width="4" height="4"/><use href="#m5" x="219" y="143.5" width="2" height="2"/><use href="#m8" x="235" y="143.5" width="2" height="2"/><use href="#m1" x="10" y="158.5" width="4" height="4"/><use href="#m9" x="27" y="159.5" width="2" height="2"/><use href="#m9" x="42" y="158.5" width="4" height="4"/><use href="#m3" x="58" y="158.5" width="4" height="4"/><use href="#m8" x="74" y="158.5" width="4" height="4"/><use href="#m0" x="90" y="158.5" width="4" height="4"/><use href="#m5" x="107" y="159.5" width="2" height="2"/><use href="#m5" x="122" y="158.5" width="4" height="4"/><use href="#m3" x="139" y="159.5" width="2" height="2"/><use href="#m2" x="171" y="159.5" width="2" height="2"/><use href="#m8" x="187" y="159.5" width="2" height="2"/><use href="#m10" x="202" y="158.5" width="4" height="4"/><use href="#m3" x="218" y="158.5" width="4" height="4"/><use href="#m9" x="234" y="158.5" width="4" height="4"/><use href="#m6" x="10" y="174.5" width="4" height="4"/><use href="#m4" x="26" y="174.5" width="4" height="4"/><use href="#m0" x="42" y="174.5" width="4" height="4"/><use href="#m5" x="58" y="174.5" width="4" height="4"/><use href="#m6" x="72" y="172.5" width="8" height="8"/><use href="#m1" x="90" y="174.5" width="4" height="4"/><use href="#m11" x="106" y="174.5" width="4" height="4"/><use href="#m9" x="122" y="174.5" width="4" height="4"/><use href="#m7" x="139" y="175.5" width="2" height="2"/><use href="#m8" x="155" y="175.5" width="2" height="2"/><use href="#m7" x="170" y="174.5" width="4" height="4"/><use href="#m5" x="186" y="174.5" width="4" height="4"/><use href="#m11" x="202" y="174.5" width="4" height="4"/><use href="#m9" x="218" y="174.5" width="4" height="4"/><use href="#m2" x="234" y="174.5" width="4" height="4"/><use href="#m10" x="10" y="190.5" width="4" height="4"/><use href="#m6" x="27" y="191.5" width="2" height="2"/><use href="#m2" x="43" y="191.5" width="2" height="2"/><use href="#m7" x="58" y="190.5" width="4" height="4"/><use href="#m5" x="72" y="188.5" width="8" height="8"/><use href="#m4" x="88" y="188.5" width="8" height="8"/><use href="#m5" x="104" y="188.5" width="8" height="8"/><use href="#m2" x="122" y="190.5" width="4" height="4"/><use href="#m9" x="138" y="190.5" width="4" height="4"/><use href="#m8" x="154" y="190.5" width="4" height="4"/><use href="#m7" x="170" y="190.5" width="4" height="4"/><use href="#m12" x="186" y="190.5" width="4" height="4"/><use href="#m0" x="203" y="191.5" width="2" height="2"/><use href="#m1" x="219" y="191.5" width="2" height="2"/><use href="#m0" x="234" y="190.5" width="4" height="4"/><use href="#m10" x="42" y="206.5" width="4" height="4"/><use href="#m2" x="58" y="206.5" width="4" height="4"/><use href="#m0" x="72" y="204.5" width="8" height="8"/><use href="#m8" x="88" y="204.5" width="8" height="8"/><use href="#m7" x="104" y="204.5" width="8" height="8"/><use href="#m5" x="122" y="206.5" width="4" height="4"/><use href="#m7" x="136" y="204.5" width="8" height="8"/><use href="#m1" x="154" y="206.5" width="4" height="4"/><use href="#m0" x="170" y="206.5" width="4" height="4"/><use href="#m3" x="219" y="207.5" width="2" height="2"/><use href="#m8" x="234" y="206.5" width="4" height="4"/><use href="#m5" x="27" y="223.5" width="2" height="2"/><use href="#m9" x="42" y="222.5" width="4" height="4"/><use href="#m0" x="58" y="222.5" width="4" height="4"/><use href="#m2" x="74" y="222.5" width="4" height="4"/><use href="#m11" x="90" y="222.5" width="4" height="4"/><use href="#m12" x="104" y="220.5" width="8" height="8"/><use href="#m2" x="120" y="220.5" width="8" height="8"/><use href="#m10" x="136" y="220.5" width="8" height="8"/><use href="#m9" x="154" y="222.5" width="4" height="4"/><use href="#m5" x="171" y="223.5" width="2" height="2"/><use href="#m6" x="218" y="222.5" width="4" height="4"/><use href="#m5" x="234" y="222.5" width="4" height="4"/><use href="#m2" x="11" y="239.5" width="2" height="2"/><use href="#m3" x="26" y="238.5" width="4" height="4"/><use href="#m12" x="42" y="238.5" width="4" height="4"/><use href="#m4" x="58" y="238.5" width="4" height="4"/><use href="#m11" x="75" y="239.5" width="2" height="2"/><use href="#m10" x="90" y="238.5" width="4" height="4"/><use href="#m8" x="104" y="236.5" width="8" height="8"/><use href="#m4" x="117" y="233.5" width="14" height="14"/><use href="#m11" x="136" y="236.5" width="8" height="8"/><use href="#m11" x="154" y="238.5" width="4" height="4"/><use href="#m12" x="171" y="239.5" width="2" height="2"/><use href="#m7" x="187" y="239.5" width="2" height="2"/><use href="#m6" x="202" y="238.5" width="4" height="4"/><use href="#m11" x="218" y="238.5" width="4" height="4"/><use href="#m5" x="234" y="238.5" width="4" height="4"/><use href="#m6" x="10" y="254.5" width="4" height="4"/><use href="#m4" x="26" y="254.5" width="4" height="4"/><use href="#m7" x="42" y="254.5" width="4" height="4"/><use href="#m10" x="75" y="255.5" width="2" height="2"/><use href="#m7" x="90" y="254.5" width="4" height="4"/><use href="#m7" x="104" y="252.5" width="8" height="8"/><use href="#m6" x="117" y="249.5" width="14" height="14"/><use href="#m12" x="136" y="252.5" width="8" height="8"/><use href="#m12" x="154" y="254.5" width="4" height="4"/><use href="#m10" x="170" y="254.5" width="4" height="4"/><use href="#m2" x="186" y="254.5" width="4" height="4"/><use href="#m12" x="202" y="254.5" width="4" height="4"/><use href="#m3" x="218" y="254.5" width="4" height="4"/><use href="#m6" x="8" y="268.5" width="8" height="8"/><use href="#m3" x="26" y="270.5" width="4" height="4"/><use href="#m2" x="75" y="271.5" width="2" height="2"/><use href="#m1" x="90" y="270.5" width="4" height="4"/><use href="#m6" x="104" y="268.5" width="8" height="8"/><use href="#m3" x="117" y="265.5" width="14" height="14"/><use href="#m12" x="136" y="268.5" width="8" height="8"/><use href="#m6" x="152" y="268.5" width="8" height="8"/><use href="#m11" x="168" y="268.5" width="8" height="8"/><use href="#m12" x="184" y="268.5" width="8" height="8"/><use href="#m12" x="202" y="270.5" width="4" height="4"/><use href="#m0" x="219" y="271.5" width="2" height="2"/></g></svg>
SVG
,
			);
		}
		return isset( $figure[ $nome ] ) ? $figure[ $nome ] : '';
	}
}

// Il campo di moduli dell'apertura (era inc/intestazione-moduli.php)
if ( ! function_exists( 'moi_archivio_moduli' ) ) {
	function moi_archivio_moduli( $args ) {


$variante = isset( $args['variante'] ) ? $args['variante'] : 'campo';
$seme     = isset( $args['seme'] ) ? (int) $args['seme'] : 1;

// Un generatore di numeri "a caso" che dà sempre la stessa sequenza per lo stesso seme
// (così la composizione non cambia a ogni visita e non tocca il caso di PHP)
$caso = function () use ( &$seme ) {
	$seme = ( $seme * 1103515245 + 12345 ) % 2147483648;
	return $seme / 2147483648;
};

// I 13 moduli, presi dal file del tema. Nei moduli con il quadrato di fondo
// il primo tracciato è il fondo (colore --s), gli altri sono il segno (colore --g)
$sorgente = moi_archivio_svg( 'giorno-1' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
preg_match_all( '/<symbol id="m(\d+)" viewBox="0 0 96 96">(.*?)<\/symbol>/s', $sorgente, $trovati, PREG_SET_ORDER );
$simboli = '';
foreach ( $trovati as $trovato ) {
	$tracciati = preg_replace( '/<path /', '<path style="fill:var(--g)" ', $trovato[2] );
	// Il quadrato di fondo (M96 0H0V96H96V0Z o simile) prende il colore del fondo
	$tracciati = preg_replace( '/<path style="fill:var\(--g\)" d="M96 0(\.0+\d*)?H0V96(\.0+\d*)?H96V0(\.0+\d*)?Z"\/>/', '<path style="fill:var(--s)" d="M96 0H0V96H96V0Z"/>', $tracciati, 1 );
	$simboli  .= '<symbol id="im' . (int) $trovato[1] . '" viewBox="0 0 96 96">' . $tracciati . '</symbol>';
}

// I colori dell'identità a coppie: fondo e segno (come nei campi di Figma)
$coppie = array(
	array( '#fab516', '#e43a5c' ),
	array( '#f15f65', '#fab516' ),
	array( '#f38023', '#fab516' ),
	array( '#1ebaab', '#f182b3' ),
	array( '#f182b3', '#1ebaab' ),
	array( '#eca3c8', '#e42d27' ),
	array( '#fab516', '#f38023' ),
);
// I segni da soli (moduli senza fondo): un colore pieno
$singoli = array( '#e42d27', '#f15f65', '#f38023', '#1ebaab', '#f182b3', '#fab516' );
// Moduli uguali girati di un quarto: solo questi possono girare da fermi senza scatti
$simmetrici = array( 0, 1, 5, 6, 7, 8, 9, 10, 12 );

$moduli = array(); // ogni voce: x, y, lato, modulo, fondo, segno, ritardo, classe

if ( 'moi' === $variante ) {
	/*
	 * LA SCRITTA MOI: griglia di 15 colonne × 7 righe, passo 52, modulo 40 (come moi-in-moduli.png).
	 * Tre moduli che si alternano dall'alto in basso: cornice corallo, stella su giallo, quadrotti su corallo.
	 */
	$passo   = 52;
	$lato    = 40;
	$lettere = array(
		// M: colonne 0–4
		array( array( 0, 0 ), array( 4, 0 ), array( 0, 1 ), array( 1, 1 ), array( 3, 1 ), array( 4, 1 ), array( 0, 2 ), array( 2, 2 ), array( 4, 2 ), array( 0, 3 ), array( 4, 3 ), array( 0, 4 ), array( 4, 4 ), array( 0, 5 ), array( 4, 5 ), array( 0, 6 ), array( 4, 6 ) ),
		// O: colonne 6–10
		array( array( 7, 0 ), array( 8, 0 ), array( 9, 0 ), array( 6, 1 ), array( 10, 1 ), array( 6, 2 ), array( 10, 2 ), array( 6, 3 ), array( 10, 3 ), array( 6, 4 ), array( 10, 4 ), array( 6, 5 ), array( 10, 5 ), array( 7, 6 ), array( 8, 6 ), array( 9, 6 ) ),
		// I: colonne 12–14
		array( array( 12, 0 ), array( 13, 0 ), array( 14, 0 ), array( 13, 1 ), array( 13, 2 ), array( 13, 3 ), array( 13, 4 ), array( 13, 5 ), array( 12, 6 ), array( 13, 6 ), array( 14, 6 ) ),
	);
	$tipi    = array(
		array( 9, '#f15f65', '#f15f65' ), // cornice corallo
		array( 5, '#fab516', '#e43a5c' ), // stella corallo su giallo
		array( 6, '#f15f65', '#fab516' ), // quadrotti gialli su corallo
	);
	$pieni   = array();
	$conta   = 0;
	foreach ( $lettere as $indice_lettera => $celle ) {
		foreach ( $celle as $cella ) {
			$tipo      = $tipi[ ( $cella[0] + $cella[1] ) % 3 ];
			$pieni[ $cella[0] . '-' . $cella[1] ] = true;
			// Staging: prima la M, poi la O, poi la I; dentro ogni lettera dall'alto in basso
			$moduli[] = array(
				'x'      => $cella[0] * $passo + 6,
				'y'      => $cella[1] * $passo + 6,
				'lato'   => $lato,
				'modulo' => $tipo[0],
				'fondo'  => $tipo[1],
				'segno'  => $tipo[2],
				'ritardo' => $indice_lettera * 380 + $cella[1] * 70 + (int) ( $caso() * 60 ),
				'classe' => ( 0 === $conta++ % 7 ) ? 'intestazione-modulo intestazione-modulo-gira' : 'intestazione-modulo',
			);
		}
	}
	// La polvere: moduli piccoli nelle caselle vuote, arrivano dopo le lettere (follow-through)
	for ( $riga = 0; $riga < 7; $riga++ ) {
		for ( $colonna = 0; $colonna < 15; $colonna++ ) {
			if ( isset( $pieni[ $colonna . '-' . $riga ] ) || $caso() > 0.38 ) {
				continue;
			}
			$piccolo  = $caso() > 0.5 ? 8 : 4;
			$moduli[] = array(
				'x'       => $colonna * $passo + 26 - $piccolo / 2,
				'y'       => $riga * $passo + 26 - $piccolo / 2,
				'lato'    => $piccolo,
				'modulo'  => (int) floor( $caso() * 13 ),
				'fondo'   => $singoli[ (int) floor( $caso() * count( $singoli ) ) ],
				'segno'   => $singoli[ (int) floor( $caso() * count( $singoli ) ) ],
				'ritardo' => 1300 + (int) ( $caso() * 700 ),
				'classe'  => 'intestazione-modulo intestazione-modulo-polvere',
			);
		}
	}
	$larghezza = 15 * $passo;
	$altezza   = 7 * $passo;
	$allinea   = 'xMidYMid meet';
} else {
	/*
	 * IL CAMPO: griglia di 20 × 13 caselle da 24. I moduli sono grandi vicino ai due "fuochi"
	 * (angolo in alto a destra e, più debole, in basso a destra) e diventano polvere lontano.
	 */
	$colonne = 20;
	$righe   = 13;
	$passo   = 24;
	$fuochi  = array( array( $colonne - 1, 0, 1 ), array( $colonne - 3, $righe - 1, 0.7 ) );
	$diagonale = sqrt( $colonne * $colonne + $righe * $righe );
	for ( $riga = 0; $riga < $righe; $riga++ ) {
		for ( $colonna = 0; $colonna < $colonne; $colonna++ ) {
			// t: quanto la casella è lontana dal fuoco più vicino (0 = sul fuoco, 1 = lontanissima)
			$t = 1;
			foreach ( $fuochi as $fuoco ) {
				$distanza = sqrt( pow( $colonna - $fuoco[0], 2 ) + pow( $riga - $fuoco[1], 2 ) ) / ( $diagonale * 0.62 * $fuoco[2] );
				$t        = min( $t, $distanza );
			}
			// Più lontano, più è probabile una casella vuota
			if ( $caso() > 1.05 - $t * 0.75 ) {
				continue;
			}
			$forza = 1 - $t + ( $caso() - 0.5 ) * 0.25;
			if ( $forza > 0.78 ) {
				$quota = 1;
			} elseif ( $forza > 0.6 ) {
				$quota = 0.66;
			} elseif ( $forza > 0.42 ) {
				$quota = 0.42;
			} elseif ( $forza > 0.25 ) {
				$quota = 0.25;
			} else {
				$quota = 0.12;
			}
			$lato    = round( ( $passo - 2 ) * $quota, 1 );
			$modulo  = (int) floor( $caso() * 13 );
			$coppia  = $coppie[ (int) floor( $caso() * count( $coppie ) ) ];
			$singolo = $singoli[ (int) floor( $caso() * count( $singoli ) ) ];
			$grande  = $quota >= 0.66;
			$moduli[] = array(
				'x'       => $colonna * $passo + ( $passo - $lato ) / 2,
				'y'       => $riga * $passo + ( $passo - $lato ) / 2,
				'lato'    => $lato,
				'modulo'  => $modulo,
				'fondo'   => $grande ? $coppia[0] : $singolo,
				'segno'   => $grande ? $coppia[1] : $singolo,
				// Staging: entrano prima i moduli grandi vicino al fuoco, poi l'onda si allarga
				'ritardo' => (int) ( $t * 1100 + $caso() * 160 ),
				'classe'  => ( $quota >= 1 && in_array( $modulo, $simmetrici, true ) && $caso() < 0.3 )
					? 'intestazione-modulo intestazione-modulo-gira'
					: ( $quota <= 0.25 ? 'intestazione-modulo intestazione-modulo-polvere' : 'intestazione-modulo' ),
			);
		}
	}
	$larghezza = $colonne * $passo;
	$altezza   = $righe * $passo;
	// Su schermi bassi e larghi (telefono) si taglia, tenendo sempre l'angolo in alto a destra
	$allinea = 'xMaxYMin slice';
}

// I moduli che girano da fermi: uno ogni tanto, ognuno con la sua pausa (secondary action)
$giro = 0;
?>
<svg class="intestazione-moduli intestazione-moduli-<?php echo esc_attr( $variante ); ?>"
	viewBox="0 0 <?php echo (int) $larghezza; ?> <?php echo (int) $altezza; ?>"
	preserveAspectRatio="<?php echo esc_attr( $allinea ); ?>"
	aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
	<defs><?php echo $simboli; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tracciati SVG del tema ?></defs>
	<?php foreach ( $moduli as $modulo ) : ?>
		<?php
		$stile = '--d:' . (int) $modulo['ritardo'] . 'ms;--s:' . $modulo['fondo'] . ';--g:' . $modulo['segno'];
		if ( false !== strpos( $modulo['classe'], 'gira' ) ) {
			$stile .= ';--pausa:' . ( 5 + ( $giro++ % 4 ) * 2.5 ) . 's';
		}
		?>
		<use href="#im<?php echo (int) $modulo['modulo']; ?>" class="<?php echo esc_attr( $modulo['classe'] ); ?>"
			x="<?php echo esc_attr( $modulo['x'] ); ?>" y="<?php echo esc_attr( $modulo['y'] ); ?>"
			width="<?php echo esc_attr( $modulo['lato'] ); ?>" height="<?php echo esc_attr( $modulo['lato'] ); ?>"
			style="<?php echo esc_attr( $stile ); ?>"/>
	<?php endforeach; ?>
</svg>

<?php
	}
}

get_header();

// Cartella del tema: da qui leggiamo le icone a moduli in img/ (stampate dentro la pagina,
// così prendono il colore del testo con currentColor)
$cartella_img = get_stylesheet_directory() . '/img';
$icona_esterno = moi_archivio_svg( 'icona-link-esterno' );
$icona_interno = moi_archivio_svg( 'icona-link-interno' );
$icona_corso   = moi_archivio_svg( 'icona-in-corso' );
$bollino       = moi_archivio_svg( 'bollino-citta' );

// L'icona di ogni edizione (img/anno-2018.svg ... anno-2026.svg): un piccolo disegno che ricorda
// l'identità visiva di quell'anno, ridisegnato con forme semplici (non è il logo dell'edizione).
// Stampata nella pagina, così nel tema scuro i fondi bianchi diventano scuri (custom.css)
$icona_anno = function ( $anno ) use ( $cartella_img ) {
	return moi_archivio_svg( 'anno-' . $anno );
};

// Le edizioni passate, dalla più recente. Il tema c'è solo se il sito di quell'anno lo dichiara:
// 2023–2019 hanno solo il nome «Matter of Identity», il 2018 si chiamava «NABA Rivista».
// 'siti': uno per città; 'citta' vuota = un solo sito ("Apri il sito")
$edizioni = array(
	array(
		'anno' => '2025',
		'tema' => 'Between what is and what could be',
		'siti' => array(
			array( 'citta' => __( 'Milano', 'moi' ), 'colore' => 'arancio', 'url' => 'https://workshop.naba.it/2025/milano/' ),
			array( 'citta' => __( 'Roma', 'moi' ), 'colore' => 'verde-acqua', 'url' => 'https://workshop.naba.it/2025/roma/' ),
		),
	),
	array( 'anno' => '2024', 'tema' => __( 'Le intelligenze multiple', 'moi' ), 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/2024/' ) ) ),
	array( 'anno' => '2023', 'tema' => '', 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/2023/' ) ) ),
	array( 'anno' => '2022', 'tema' => '', 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/2022/' ) ) ),
	array( 'anno' => '2021', 'tema' => '', 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/2021/' ) ) ),
	array( 'anno' => '2020', 'tema' => '', 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/2020/' ) ) ),
	array( 'anno' => '2019', 'tema' => '', 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/luglio2019/' ) ) ),
	array( 'anno' => '2018', 'tema' => 'NABA Rivista', 'siti' => array( array( 'citta' => '', 'url' => 'https://workshop.naba.it/2018/' ) ) ),
);

// L'edizione in corso porta alla pagina Il progetto (se non c'è, alla Home)
$progetto          = moi_pagina_progetto();
$pagina_edizione   = $progetto ? get_permalink( $progetto ) : home_url( '/' );
$archivio_workshop = get_post_type_archive_link( 'workshop' );
?>

<?php
// id="content": qui arriva il link "Vai al contenuto" di Understrap (tabindex -1 per ricevere il focus)
?>
<main class="wrapper template-archivio p-0" id="content" tabindex="-1">

	<?php // 1. APERTURA: titolo a sinistra, campo modulare animato accanto ?>
	<section class="pagina-intestazione archivio-apertura position-relative overflow-hidden" aria-labelledby="archivio-titolo">
		<div class="pagina-intestazione-testi">
			<p class="pagina-intestazione-occhiello"><?php esc_html_e( 'Matter of Identity · dal 2018', 'moi' ); ?></p>
			<h1 class="pagina-intestazione-titolo" id="archivio-titolo"><?php esc_html_e( 'Archivio', 'moi' ); ?></h1>
			<p class="pagina-intestazione-intro"><?php esc_html_e( 'Dal 2018 MOI cambia tema e identità ogni anno. Qui trovi tutte le edizioni, dalla più recente: apri un sito per tornare dentro quell’anno.', 'moi' ); ?></p>
		</div>
		<?php // L'illustrazione a moduli (solo decorazione, animata): inc/intestazione-moduli.php ?>
		<div class="pagina-intestazione-illustrazione">
			<?php moi_archivio_moduli( array( 'variante' => 'campo', 'seme' => 11 ) ); ?>
		</div>
	</section>

	<?php // 2 e 3. LE EDIZIONI: un elenco, la prima è quella in corso ?>
	<section class="archivio-elenco" aria-labelledby="archivio-elenco-titolo">
		<h2 class="visually-hidden" id="archivio-elenco-titolo"><?php esc_html_e( 'Le edizioni', 'moi' ); ?></h2>
		<ol class="archivio-edizioni list-unstyled mb-0">

			<?php // --i: posizione nell'elenco, per l'entrata a cascata dall'alto (custom.css, ARCHIVIO · MOVIMENTO) ?>
			<li class="archivio-edizione archivio-in-corso" style="--i: 0;">
				<?php // L'icona dell'edizione: un modulo dell'identità 2026 (solo decorazione) ?>
				<span class="archivio-icona" aria-hidden="true"><?php echo $icona_anno( '2026' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?></span>
				<p class="archivio-anno mb-0">2026</p>
				<div class="archivio-edizione-testi">
					<p class="archivio-in-corso-etichetta d-flex align-items-center mb-0">
						<?php echo $icona_corso; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?>
						<?php esc_html_e( 'Edizione in corso', 'moi' ); ?>
					</p>
					<h3 class="archivio-in-corso-tema mb-0"><?php esc_html_e( 'Fantasia', 'moi' ); ?></h3>
					<p class="archivio-in-corso-date mb-0"><?php esc_html_e( '30 nov – 4 dic 2026', 'moi' ); ?></p>
				</div>
				<a class="archivio-vai d-flex align-items-center justify-content-between" href="<?php echo esc_url( $pagina_edizione ); ?>">
					<?php esc_html_e( 'Vai all’edizione', 'moi' ); ?>
					<?php echo $icona_interno; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?>
				</a>
			</li>

			<?php foreach ( $edizioni as $posizione => $edizione ) : ?>
				<?php // Un solo sito: sul telefono anno e bottone stanno sulla stessa riga (classe archivio-edizione-una) ?>
				<li class="archivio-edizione archivio-edizione-<?php echo esc_attr( $edizione['anno'] ); ?><?php echo 1 === count( $edizione['siti'] ) ? ' archivio-edizione-una' : ''; ?>" style="--i: <?php echo (int) $posizione + 1; ?>;">
					<?php // L'icona dell'edizione: ricorda l'identità visiva di quell'anno (solo decorazione) ?>
					<span class="archivio-icona" aria-hidden="true"><?php echo $icona_anno( $edizione['anno'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?></span>
					<p class="archivio-anno mb-0"><?php echo esc_html( $edizione['anno'] ); ?></p>
					<div class="archivio-edizione-testi">
						<?php if ( $edizione['tema'] ) : ?>
							<p class="archivio-tema mb-0"><?php echo esc_html( $edizione['tema'] ); ?></p>
						<?php endif; ?>
					</div>
					<ul class="archivio-siti list-unstyled d-flex flex-column flex-md-row mb-0">
						<?php foreach ( $edizione['siti'] as $sito ) : ?>
							<?php
							// Il nome del bottone: la città, oppure "Apri il sito"
							$nome_sito = $sito['citta'] ? $sito['citta'] : __( 'Apri il sito', 'moi' );
							?>
							<li>
								<?php if ( $sito['url'] ) : ?>
									<a class="archivio-sito d-flex align-items-center" href="<?php echo esc_url( $sito['url'] ); ?>">
								<?php else : ?>
									<span class="archivio-sito archivio-sito-vuoto d-flex align-items-center">
								<?php endif; ?>
									<?php if ( $sito['citta'] ) : ?>
										<?php // Il bollino della città: arancio Milano, verde acqua Roma (decorazione) ?>
										<span class="archivio-bollino archivio-bollino-<?php echo esc_attr( $sito['colore'] ); ?> flex-shrink-0"><?php echo $bollino; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?></span>
									<?php endif; ?>
									<?php if ( $sito['url'] ) : ?>
										<span class="archivio-sito-nome">
											<?php echo esc_html( $nome_sito ); ?>
											<?php // Per chi usa il lettore di schermo: l'anno e che il link esce dal sito ?>
											<span class="visually-hidden"><?php echo esc_html( sprintf( /* translators: %s: anno */ __( '(edizione %s, sito esterno)', 'moi' ), $edizione['anno'] ) ); ?></span>
										</span>
										<?php echo $icona_esterno; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG del tema ?>
									<?php else : ?>
										<?php // Indirizzo non ancora scritto: niente link e niente freccia ?>
										<span class="archivio-sito-nome"><?php echo esc_html( $sito['citta'] ? $sito['citta'] : __( 'Sito non disponibile', 'moi' ) ); ?></span>
									<?php endif; ?>
								<?php if ( $sito['url'] ) : ?>
									</a>
								<?php else : ?>
									</span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</li>
			<?php endforeach; ?>

		</ol>
	</section>

	<?php // 4. FASCIA ROSA: i racconti di quest'anno ?>
	<section class="pagina-sezione pagina-sezione-rosa archivio-racconti" aria-label="<?php esc_attr_e( 'Racconti', 'moi' ); ?>">
		<div class="d-flex flex-column flex-md-row align-items-md-center archivio-racconti-riga">
			<p class="archivio-racconti-testo mb-0"><?php esc_html_e( 'Ogni edizione lascia domande aperte. Quelle di quest’anno sono nei racconti di MOI 2026.', 'moi' ); ?></p>
			<a class="archivio-racconti-bottone" href="<?php echo esc_url( $archivio_workshop ); ?>"><?php esc_html_e( 'Leggi i racconti', 'moi' ); ?></a>
		</div>
	</section>

</main>

<?php
get_footer();
