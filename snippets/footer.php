
<footer class="piede-sito">
  <!-- Striscia decorativa superiore -->
  <div class="piede-striscia">
    <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/img/striscia_footer/Striscia_poster.svg' ); ?>" alt="" width="1440" height="48">
  </div>

  <div class="piede-corpo">
    <div class="container">
      <!-- Riga principale: identità MOI 2026 + 3 colonne di link -->
      <div class="row g-4">
        <div class="col-12 col-lg-4">
          <div class="piede-brand">MOI 2026</div>
          <p class="piede-sottotitolo">Matter of Identity</p>
          <p class="piede-descrizione">Intensive workshop · 30 nov – 4 dic 2026 · NABA Milano</p>
        </div>

        <div class="col-6 col-md-4 col-lg-3">
          <h2 class="piede-titolo">Esplora</h2>
          <ul class="piede-lista list-unstyled">
            <li><a href="#">Racconti</a></li>
            <li><a href="#">Temi</a></li>
            <li><a href="#">Il progetto</a></li>
            <li><a href="#">Redazione</a></li>
            <li><a href="#">Archivio</a></li>
          </ul>
        </div>

        <div class="col-6 col-md-4 col-lg-2">
          <h2 class="piede-titolo">Social</h2>
          <ul class="piede-lista list-unstyled">
            <li><a href="#">Instagram</a></li>
            <li><a href="#">TikTok</a></li>
            <li><a href="#">YouTube</a></li>
          </ul>
        </div>

        <div class="col-12 col-md-4 col-lg-3">
          <h2 class="piede-titolo">Accessibilità</h2>
          <ul class="piede-lista list-unstyled">
            <li><a href="#">Dichiarazione di accessibilità</a></li>
            <li><button type="button" class="piede-azione">Ferma movimento</button></li>
            <li>
              <span class="piede-lingue-label d-block">Lingua</span>
              <span class="piede-lingue">IT · EN · 中文</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Riga inferiore: logo NABA, copyright e note legali -->
      <div class="piede-base d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
        <div class="piede-istituzione">
          <img class="piede-logo-naba" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/img/logo_naba/logo-naba-bianco.png' ); ?>" alt="NABA – Nuova Accademia di Belle Arti" width="144" height="48">
        </div>

        <p class="piede-copyright m-0">© 2026 NABA – Nuova Accademia di Belle Arti</p>

        <ul class="piede-legali list-inline m-0">
          <li class="list-inline-item"><a href="#">Privacy</a></li>
          <li class="list-inline-item"><a href="#">Cookie</a></li>
          <li class="list-inline-item"><a href="#">Crediti</a></li>
          <li class="list-inline-item"><a href="#">Termini</a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>