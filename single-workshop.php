<?php

/**
 * SINGOLO WORKSHOP. Indirizzo: /workshop/nome-del-workshop/
 * CSS: css/custom.css, sezione "Singolo workshop"
 *
 * Il workshop non ha il testo dell'editor: tutto arriva dai campi ACF
 * del gruppo "Workshop", letti con get_field() e the_field().
 */

get_header();
?>
<div>
	<article class="workshop-articolo">
		<!-- Fascia superiore con header del tema -->
		<div class="workshop-banner">
			<img class="img-fluid w-100 workshop-banner-img" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/img/header/Header-animato-del-tema.svg'); ?>" alt="" width="1440" height="180">
		</div>

		<div class="container workshop-contenitore">
			<!-- Intestazione dell'articolo -->
			<div class="d-flex align-items-center workshop-kicker">
				<img class="img-fluid w-100 workshop-kicker-icona" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/img/icone_temi/riposo/tema-05.svg'); ?>" alt="" width="24" height="24">
				<span>STORIE DA INVENTARE · INTERVISTA · ITA-28</span>
			</div>
			<h1 class="display-5 fw-bold workshop-titolo">L’editoria indipendente</h1>

			<p class="text-muted workshop-sottotitolo">
				Genesi, storia, analisi e cultura creativa dei prodotti editoriali non legati ai grandi gruppi editoriali
			</p>

			<div class="d-flex flex-wrap align-items-center gap-3 small workshop-meta">
				<span>
					<span class="card-docente-nome">Lula Lakin</span>
				</span>
				<span>Fashion</span>
				<span>1–2 dicembre</span>
			</div>


			<!-- Layout a due colonne: corpo articolo a sinistra, "Suggeriti" a destra -->
			<div class="row g-4 align-items-start">
				<div class="col-12 col-lg-8">
					<div class="workshop-corpo">
						<p class="workshop-battute">LETTURA 4 MIN · 1200 BATTUTE</p>

						<div class="workshop-testo">
							<p>
								Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
							</p>
							<p>
								Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
							</p>
							<p>
								Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
							</p>
							<p>
								Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
							</p>
						</div>

						<figure class="workshop-media">
							<div class="workshop-ratio-16-9">
								<!-- Sostituisci src con il percorso reale della foto dell'articolo -->
								<img class="img-fluid w-100" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/img/foto-articolo.jpg'); ?>" alt="Approfondimento visivo del workshop" loading="lazy">
							</div>
							<figcaption class="text-muted small workshop-didascalia">
								Didascalia: cosa si vede e perché conta. Fonte: team Social MOI 2026
							</figcaption>
						</figure>

						<blockquote class="workshop-citazione">
							«Una citazione in evidenza che spezza il ritmo della lettura e valorizza un passaggio chiave del racconto.»
						</blockquote>

						<div class="workshop-testo">
							<p>
								Proseguimento del racconto dopo la citazione, con spaziature costanti e proporzioni controllate su mobile, tablet e desktop.
							</p>
						</div>
					</div>
				</div>

				<!-- Colonna laterale: Suggeriti -->
				<aside class="col-12 col-lg-4">
					<div class="workshop-suggeriti">
						<h2 class="h5 fw-bold workshop-suggeriti-titolo">Suggeriti</h2>

						<div class="d-flex flex-column gap-4">
							<a class="text-decoration-none card-suggerito" href="#">
								<div class="card-suggerito-media">
									<img class="img-fluid w-100" src="img/foto-suggerito-1.jpg" alt="" loading="lazy">
								</div>
								<div class="d-flex align-items-stretch justify-content-between card-suggerito-corpo">
									<span class="fw-bold card-suggerito-titolo">Haute couture embroidery</span>
									<span class="d-flex align-items-center justify-content-center card-suggerito-badge">
										<img class="img-fluid w-100 card-suggerito-icona" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/img/icone_temi/riposo/tema-03.svg'); ?>" alt="" width="96" height="96" loading="lazy">
									</span>
								</div>
							</a>

							<a class="text-decoration-none card-suggerito" href="#">
								<div class="card-suggerito-media">
									<img class="img-fluid w-100" src="img/foto-suggerito-2.jpg" alt="" loading="lazy">
								</div>
								<div class="d-flex align-items-stretch justify-content-between card-suggerito-corpo">
									<span class="fw-bold card-suggerito-titolo">Dream machines</span>
									<span class="d-flex align-items-center justify-content-center card-suggerito-badge card-suggerito-badge--alt">
										<img class="img-fluid w-100 card-suggerito-icona" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/img/icone_temi/riposo/tema-08.svg'); ?>" alt="" width="96" height="96" loading="lazy">
									</span>
								</div>
							</a>
						</div>
					</div>
				</aside>
				</a>
			</div>
		</div>
		</aside>
</div>
</div>
</article>

<footer class="piede-sito">
	<div class="piede-striscia">
		<img class="img-fluid w-100" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/img/striscia_footer/Striscia_poster.svg'); ?>" alt="" width="1440" height="48">
	</div>

	<div class="piede-corpo">
		<div class="container">
			<div class="row g-4">
				<div class="col-12 col-lg-4">
					<div class="piede-brand">MOI 2026</div>
					<p class="piede-sottotitolo">Matter of Identity</p>
					<p class="piede-descrizione">Intensive workshop · 30 nov – 4 dic 2026 · NABA Milano</p>
				</div>

				<div class="col-6 col-md-4 col-lg-3">
					<h2 class="piede-titolo">Esplora</h2>
					<ul class="list-unstyled piede-lista">
						<li><a href="#">Racconti</a></li>
						<li><a href="#">Temi</a></li>
						<li><a href="#">Il progetto</a></li>
						<li><a href="#">Redazione</a></li>
						<li><a href="#">Archivio</a></li>
					</ul>
				</div>

				<div class="col-6 col-md-4 col-lg-2">
					<h2 class="piede-titolo">Social</h2>
					<ul class="list-unstyled piede-lista">
						<li><a href="#">Instagram</a></li>
						<li><a href="#">TikTok</a></li>
						<li><a href="#">YouTube</a></li>
					</ul>
				</div>

				<div class="col-12 col-md-4 col-lg-3">
					<h2 class="piede-titolo">Accessibilità</h2>
					<ul class="list-unstyled piede-lista">
						<li><a href="#">Dichiarazione di accessibilità</a></li>
						<li><button type="button" class="piede-azione">Ferma movimento</button></li>
						<li>
							<span class="d-block piede-lingue-label">Lingua</span>
							<span class="fw-bold piede-lingue">IT · EN · 中文</span>
						</li>
					</ul>
				</div>
			</div>

			<div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 piede-base">
				<div class="piede-istituzione">
					<img class="img-fluid w-100 piede-logo-naba" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/img/logo_naba/logo-naba-bianco.png'); ?>" alt="NABA – Nuova Accademia di Belle Arti" width="144" height="48">
				</div>

				<p class="m-0 piede-copyright">© 2026 NABA – Nuova Accademia di Belle Arti</p>

				<ul class="list-inline m-0 piede-legali">
					<li class="list-inline-item"><a href="#">Privacy</a></li>
					<li class="list-inline-item"><a href="#">Cookie</a></li>
					<li class="list-inline-item"><a href="#">Crediti</a></li>
					<li class="list-inline-item"><a href="#">Termini</a></li>
				</ul>
			</div>
		</div>
	</div>
</footer>

<div class="wrapper workshop">

	<?php while (have_posts()) : ?>
		<?php the_post(); ?>
		<?php $copertina = get_field('copertina'); ?>
		<?php $video = get_field('video'); ?>

		<?php if ($copertina) : ?>
			<div class="workshop-copertina">
				<img class="img-fluid w-100" src="<?php echo esc_url($copertina['url']); ?>" alt="<?php echo esc_attr($copertina['alt']); ?>">
			</div>
		<?php endif; ?>

		<div class="container py-5">
			<div class="row g-5">

				<?php // Colonna grande: titolo, descrizione, galleria, video 
				?>
				<div class="col-lg-8">
					<h1 class="workshop-titolo"><?php the_title(); ?></h1>
					<span class="workshop-sottotitolo d-block"><?php the_field('sottotitolo_en'); ?></span>

					<div class="workshop-descrizione mt-4"><?php the_field('descrizione'); ?></div>

					<?php // Galleria: fino a 6 immagini 
					?>
					<?php get_template_part('snippets/galleria-workshop'); ?>

					<?php if ($video) : ?>
						<div class="workshop-video mt-4">
							<video class="w-100" src="<?php echo esc_url($video); ?>" controls playsinline preload="metadata"></video>
						</div>
					<?php endif; ?>
				</div>

				<?php // Colonna piccola: docente, luogo, date, tipo, crediti 
				?>
				<div class="col-lg-4">
					<div class="workshop-info">
						<span class="workshop-etichetta d-block"><?php esc_html_e('Docenti', 'moi'); ?></span>

						<?php
						/*
						 * IL RIPETITORE "docenti": un piccolo Loop dentro il Loop.
						 * have_rows( 'docenti' )  "c'è ancora un docente?"
						 * the_row()               "prepara il prossimo": da qui the_sub_field() parla di lui
						 * the_sub_field( 'nome' ) stampa un campo della riga
						 */
						?>
						<?php while (have_rows('docenti')) : ?>
							<?php the_row(); ?>
							<div class="workshop-docente mb-3">
								<span class="workshop-docente-nome d-block fw-semibold"><?php the_sub_field('nome'); ?></span>
								<span class="workshop-docente-bio d-block"><?php the_sub_field('bio'); ?></span>
							</div>
						<?php endwhile; ?>

						<span class="workshop-luogo d-block"><?php the_field('luogo'); ?></span>
						<span class="workshop-date d-block mb-3"><?php the_field('date'); ?></span>

						<?php // Tipo del workshop come etichette cliccabili 
						?>
						<?php get_template_part('snippets/tag-workshop'); ?>

						<span class="workshop-etichetta d-block mt-3"><?php esc_html_e('Redazione', 'moi'); ?></span>
						<span class="workshop-crediti d-block"><?php the_field('crediti'); ?></span>
					</div>
				</div>

			</div>

			<a class="workshop-indietro btn btn-outline-dark mt-5" href="<?php echo esc_url(get_post_type_archive_link('workshop')); ?>"><?php esc_html_e('Tutti i workshop', 'moi'); ?></a>
		</div>

	<?php endwhile; ?>

</div>

<?php
get_footer();
