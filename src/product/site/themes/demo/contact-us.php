<?php
/**
 * Template Name: Let's Talk
 * Template Post Type: page
 * Description: Authentic iKAN Health Contact page
 * Text comes from the page's "Page content (shared with the app)" box
 * (Ikan_Content::page_data( 'contact' )), which app.ikanhealth.in/contact reads too.
 *
 * @package iKAN_Health
 */

$c = Ikan_Content::page_data( 'contact' );
$ikan_phone = '<svg xmlns="http://www.w3.org/2000/svg" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>';
$ikan_mail = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>';
get_header(); ?>
<?php
if ( function_exists( 'ikan_maybe_render_replaced_blocks' ) && ikan_maybe_render_replaced_blocks() ) {
  get_footer();
  return;
}
?>

<main id="main-content" tabindex="-1" role="main" aria-label="Let's Talk" class="ikan2-theme info-page site-page-below-nav outline-none">
  <section class="info-band">
    <div class="info-band__inner">
      <p class="info-eyebrow">Let's Talk</p>
      <h1 class="info-title"><?php echo esc_html( $c['heroTitle'] ?? '' ); ?></h1>
      <p class="info-subtitle"><?php echo esc_html( $c['heroSubtitle'] ?? '' ); ?></p>

      <!-- Urgent Crisis Alert (First on page) -->
      <aside class="contact-crisis" aria-label="Urgent help">
        <svg class="contact-crisis__icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
          <path d="M12 8v4"/><path d="M12 16h.01"/>
        </svg>
        <div>
          <p class="contact-crisis__title"><?php echo esc_html( $c['crisisCard']['title'] ?? '' ); ?></p>
          <p class="contact-crisis__body"><?php echo esc_html( $c['crisisCard']['description'] ?? '' ); ?></p>
          <div class="contact-crisis__actions">
            <?php foreach ( (array) ( $c['crisisCard']['buttons'] ?? array() ) as $b ) : ?>
              <a href="<?php echo esc_url( $b['action'] ?? '' ); ?>" class="contact-crisis__button">
                <?php printf( $ikan_phone, 16 ); // phpcs:ignore ?>
                <?php echo esc_html( $b['label'] ?? '' ); ?>
              </a>
            <?php endforeach; ?>
            <a href="<?php echo esc_url( home_url( '/faq' ) ); ?>" class="contact-crisis__button contact-crisis__button--secondary">
              More helplines
            </a>
          </div>
        </div>
      </aside>

      <!-- Contact Methods Grid -->
      <div class="contact-methods">
        <?php foreach ( (array) ( $c['contactMethods'] ?? array() ) as $m ) : ?>
          <a href="<?php echo esc_url( $m['action'] ?? '' ); ?>" class="contact-method">
            <?php echo 'phone' === ( $m['icon'] ?? '' ) ? sprintf( $ikan_phone, 24 ) : $ikan_mail; // phpcs:ignore ?>
            <p class="contact-method__title"><?php echo esc_html( $m['title'] ?? '' ); ?></p>
            <p class="contact-method__desc"><?php echo esc_html( $m['description'] ?? '' ); ?></p>
            <p class="contact-method__value"><?php echo esc_html( $m['value'] ?? '' ); ?></p>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Contact Form Section -->
      <section class="contact-form-section">
        <h2 class="contact-form__title"><?php echo esc_html( $c['formTitle'] ?? '' ); ?></h2>
        <p class="contact-form__subtitle"><?php echo esc_html( $c['formSubtitle'] ?? '' ); ?></p>

        <form id="contact-form" class="contact-form" novalidate>
          <?php wp_nonce_field( 'ikan_form_nonce', 'nonce' ); ?>
          <label class="contact-field">
            <span>Name</span>
            <input
              type="text"
              id="contact-name"
              name="name"
              required
              autocomplete="name"
              maxlength="60"
              placeholder="Your full name"
            />
          </label>
          <label class="contact-field">
            <span>Email</span>
            <input
              type="email"
              id="contact-email"
              name="email"
              required
              autocomplete="email"
              maxlength="254"
              placeholder="you@example.com"
            />
          </label>
          <label class="contact-field contact-field--wide">
            <span>Subject (optional)</span>
            <input
              type="text"
              id="contact-subject"
              name="subject"
              maxlength="120"
              placeholder="How can we help?"
            />
          </label>
          <label class="contact-field contact-field--wide">
            <span style="display: flex; justify-content: space-between; align-items: baseline;">
              <span>Message</span>
              <span id="msg-counter" class="text-xs text-muted-foreground" style="font-variant-numeric: tabular-nums;">0/2000</span>
            </span>
            <textarea
              id="contact-message"
              name="message"
              rows="5"
              maxlength="2000"
              required
              placeholder="Write a little more so we can help..."
              oninput="document.getElementById('msg-counter').textContent = this.value.length + '/2000'"
            ></textarea>
          </label>
          <div id="contact-form-error" class="contact-field contact-field--wide p-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-medium" style="display: none;" role="alert"></div>
          <button
            type="submit"
            id="contact-submit-btn"
            class="info-button"
          >
            Send message
          </button>
        </form>

        <div id="contact-form-success" class="contact-sent" style="display: none;" role="status">
          <p style="font-weight: 600; margin: 0 0 4px 0;">Message sent.</p>
          <p style="margin: 0; color: var(--muted-foreground);">We’ll reply within 24 hours to the email address you provided.</p>
        </div>

        <script>
        (function() {
          var form = document.getElementById('contact-form');
          var errBox = document.getElementById('contact-form-error');
          var okBox = document.getElementById('contact-form-success');
          var btn = document.getElementById('contact-submit-btn');
          if (!form) return;
          function showErr(msg) {
            if (!errBox) return;
            errBox.textContent = msg;
            errBox.style.display = 'block';
          }
          form.addEventListener('submit', async function(e) {
            e.preventDefault();
            if (errBox) errBox.style.display = 'none';
            var name = (form.querySelector('#contact-name').value || '').trim();
            var email = (form.querySelector('#contact-email').value || '').trim();
            var subject = (form.querySelector('#contact-subject').value || '').trim();
            var message = (form.querySelector('#contact-message').value || '').trim();
            if (name.length < 2) { showErr('Please enter your full name.'); return; }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showErr('Please enter a valid email address.'); return; }
            if (message.length < 5) { showErr('Please enter a brief message.'); return; }

            var origText = btn ? btn.textContent : 'Send message';
            if (btn) { btn.disabled = true; btn.textContent = 'Sending...'; }
            try {
              var fd = new FormData(form);
              fd.append('action', 'ikan_contact_submit');
              var res = await fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', { method: 'POST', body: fd });
              if (!res.ok) throw new Error('HTTP ' + res.status);
              var data = await res.json();
              if (data && data.success) {
                form.style.display = 'none';
                if (okBox) okBox.style.display = 'block';
              } else {
                var msg = (data && data.data && data.data.message) ? data.data.message : 'Unable to send message. Please check your entries.';
                if (data && data.data && data.data.errors) {
                  var firstKey = Object.keys(data.data.errors)[0];
                  if (firstKey) msg = data.data.errors[firstKey];
                }
                showErr(msg);
                if (btn) { btn.disabled = false; btn.textContent = origText; }
              }
            } catch (err) {
              showErr('Network error. Please try again or email support@ikanhealth.in.');
              if (btn) { btn.disabled = false; btn.textContent = origText; }
            }
          });
        })();
        </script>
      </section>

      <!-- FAQ Teaser Card -->
      <section class="contact-faq">
        <p class="contact-faq__title"><?php echo esc_html( $c['faqCard']['title'] ?? '' ); ?></p>
        <p class="contact-faq__body"><?php echo esc_html( $c['faqCard']['description'] ?? '' ); ?></p>
        <a
          href="<?php echo esc_url( home_url( '/faq' ) ); ?>"
          class="info-button"
          style="text-decoration: none; display: inline-flex;"
        >
          <?php echo esc_html( $c['faqCard']['buttonText'] ?? '' ); ?>
        </a>
      </section>

    </div>
  </section>
</main>

<?php
if ( function_exists( 'ikan_maybe_render_appended_blocks' ) ) {
  ikan_maybe_render_appended_blocks();
}
get_footer(); ?>
