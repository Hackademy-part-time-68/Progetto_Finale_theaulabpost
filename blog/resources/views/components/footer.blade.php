<footer class="tap-footer">
  <div class="footer-container">
    <div class="tap-footer-brand">
      <div class="brand-with-logo">
        <div class="footer-logo-wrap">
          <x-logo style="width: 90px; height: 90px;" />
        </div>
        <div class="footer-brand-text">
          <h2>The aulab <span>post</span></h2>
          <p>Cerca. Trova. Affare.</p>
        </div>
      </div>
    </div>

    <div class="tap-footer-links">
      <h4 class="footer-links-title">
        <span class="footer-links-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" role="img" aria-hidden="true" focusable="false">
            <path d="M10.6 13.4a1 1 0 0 1 0-1.4l3-3a3 3 0 0 1 4.2 4.2l-2 2a3 3 0 0 1-4.2 0 1 1 0 1 1 1.4-1.4 1 1 0 0 0 1.4 0l2-2a1 1 0 1 0-1.4-1.4l-3 3a1 1 0 0 1-1.4 0Zm2.8-2.8a1 1 0 0 1 0 1.4l-3 3a3 3 0 0 1-4.2-4.2l2-2a3 3 0 0 1 4.2 0 1 1 0 1 1-1.4 1.4 1 1 0 0 0-1.4 0l-2 2a1 1 0 0 0 1.4 1.4l3-3a1 1 0 0 1 1.4 0Z" />
          </svg>
        </span>
        <span>Link utili</span>
      </h4>
      <ul>
        <li><a href="{{ route('welcome') }}">Home</a></li>
        <li><a href="{{ route('articoli.index') }}">Articoli</a></li>
        <li><a href="{{ route('contacts') }}">Assistenza</a></li>
        <li><a href="{{ route('chi_siamo') }}">Chi siamo</a></li>
      </ul>
    </div>

    <div class="tap-footer-links">
      <h4 class="footer-support-title">
        <span class="footer-support-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" role="img" aria-hidden="true" focusable="false">
            <path d="M12 2a7 7 0 0 0-7 7v1.1a3 3 0 0 0-2 2.8v2.2a3 3 0 0 0 3 3h1v-6H6V9a6 6 0 1 1 12 0v3h-1v6h1a3 3 0 0 0 3-3v-2.2a3 3 0 0 0-2-2.8V9a7 7 0 0 0-7-7Zm3 18.5a2.5 2.5 0 0 1-2.5 2.5h-3a1.5 1.5 0 0 1 0-3h3v-1h2.5a2 2 0 0 1 0 4Z" />
          </svg>
        </span>
        <span>Supporto</span>
      </h4>
      <ul>
        <li><a href="{{ route('welcome') }}">FAQ</a></li>
        <li><a href="{{ route('welcome') }}">Termini e condizioni</a></li>
        <li><a href="{{ route('welcome') }}">Privacy e policy</a></li>
      </ul>
    </div>

    <div class="tap-footer-links">
      <h4 class="footer-follow-title">
        <span class="footer-follow-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" role="img" aria-hidden="true" focusable="false">
            <path d="M7.8 12a3.2 3.2 0 1 1 3.2 3.2A3.2 3.2 0 0 1 7.8 12Zm8.7-5.2a2.1 2.1 0 1 1 2.1 2.1 2.1 2.1 0 0 1-2.1-2.1ZM5.4 16.6c.9-1.2 2.7-2 4.6-2s3.7.8 4.6 2v2H5.4ZM15.7 16.6c.4-.6 1.3-1 2.3-1s1.9.4 2.3 1v2h-4.6Z" />
          </svg>
        </span>
        <span>Seguici</span>
      </h4>
      <div class="social-icons">
        <a href="https://www.facebook.com/aulab/?locale=it_IT" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
          <svg viewBox="0 0 24 24" role="img" aria-hidden="true" focusable="false">
            <path d="M22 12a10 10 0 1 0-11.6 9.9v-7H8v-2.9h2.4V9.8c0-2.4 1.4-3.7 3.6-3.7 1 0 2.1.2 2.1.2v2.3H15c-1.2 0-1.6.8-1.6 1.5v1.8H16.8L16.4 15H13.4v6.9A10 10 0 0 0 22 12Z" />
          </svg>
        </a>
        <a href="https://www.tiktok.com/@aulab.it" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
          <svg viewBox="0 0 24 24" role="img" aria-hidden="true" focusable="false">
            <path d="M17 3c.3 2.1 1.9 3.7 4 4v3.1c-1.8-.1-3.4-.7-4.7-1.7V15a6 6 0 1 1-6-6c.4 0 .8 0 1.2.1v3.2a2.9 2.9 0 1 0 2 2.7V3h3.5Z" />
          </svg>
        </a>
        <a href="https://www.instagram.com/?hl=it" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
          <svg viewBox="0 0 24 24" role="img" aria-hidden="true" focusable="false">
            <path d="M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4Zm0 2a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H7Zm5 3a4 4 0 1 1 0 8 4 4 0 0 1 0-8Zm0 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm4.8-2.2a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4Z" />
          </svg>
        </a>
        <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
          <svg viewBox="0 0 24 24" role="img" aria-hidden="true" focusable="false">
            <path d="M6.94 9.5H4V20h2.94V9.5ZM5.47 8.1a1.7 1.7 0 1 1 0-3.4 1.7 1.7 0 0 1 0 3.4ZM20 20h-2.9v-5.4c0-1.3 0-3-1.9-3s-2.2 1.4-2.2 2.9V20H10V9.5h2.8v1.4h.1c.4-.8 1.4-1.7 3-1.7 3.2 0 3.8 2.1 3.8 4.9V20Z" />
          </svg>
        </a>
        <a href="https://www.youtube.com/c/auLAB" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
          <svg viewBox="0 0 24 24" role="img" aria-hidden="true" focusable="false">
            <path d="M23 12s0-3.3-.4-4.8c-.2-.8-.8-1.4-1.6-1.6C19.6 5.2 12 5.2 12 5.2s-7.6 0-9 .4c-.8.2-1.4.8-1.6 1.6C1 8.7 1 12 1 12s0 3.3.4 4.8c.2.8.8 1.4 1.6 1.6 1.4.4 9 .4 9 .4s7.6 0 9-.4c.8-.2 1.4-.8 1.6-1.6.4-1.5.4-4.8.4-4.8Zm-13 3V9l5 3-5 3Z" />
          </svg>
        </a>
      </div>
      <div class="footer-visit">
        <h5 class="footer-visit-title">
          <span class="footer-visit-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" role="img" aria-hidden="true" focusable="false">
              <path d="M12 2c-3.87 0-7 3.13-7 7 0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z" />
            </svg>
          </span>
          <span>Vieni a trovarci</span>
        </h5>
        <p class="footer-random-address">Via del Corso 123, Roma</p>
      </div>
    </div>

    <div class="tap-footer-links tap-footer-center">
      <h5>Lavora con noi</h5>
      <p>Se sei interessato a lavorare con noi, invia la tua candidatura da <a href="{{ route('job.apply.form') }}">questa pagina</a>.</p>
    </div>
  </div>

  <div class="tap-footer-bottom">
    © 2026 The Aulab Post. Tutti i diritti riservati.
  </div>
</footer>
