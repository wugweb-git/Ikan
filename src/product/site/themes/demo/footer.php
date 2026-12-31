<?php
/**
 * Block-theme footer wrapper — renders parts/footer.html (wp:ikan/footer + wp:ikan/bottom-nav).
 */
$is_app_shell = ! empty( $GLOBALS['ikan_app_shell'] );
if ( ! $is_app_shell ) {
  if ( function_exists( 'block_template_part' ) ) {
    block_template_part( 'footer' );
  } else {
    echo do_blocks( '<!-- wp:template-part {"slug":"footer","theme":"demo"} /-->' );
  }
}
?>
    </div><!-- /.flex -->
  </div><!-- /#root -->

<!-- Mobile Navigation Drawer & Scripts -->
<script>
// Persist first-touch UTM, Referrer, and Landing Page cookies for FluentCRM attribution
(function() {
  try {
    var params = new URLSearchParams(window.location.search);
    ["utm_source", "utm_medium", "utm_campaign", "utm_term", "utm_content"].forEach(function(k) {
      var v = params.get(k);
      if (v) document.cookie = "ikan_" + k + "=" + encodeURIComponent(v) + "; path=/; max-age=2592000; SameSite=Lax";
    });
    if (document.referrer && document.referrer.indexOf(location.hostname) === -1 && document.cookie.indexOf("ikan_referrer=") === -1) {
      document.cookie = "ikan_referrer=" + encodeURIComponent(document.referrer) + "; path=/; max-age=2592000; SameSite=Lax";
    }
    if (document.cookie.indexOf("ikan_landing=") === -1) {
      document.cookie = "ikan_landing=" + encodeURIComponent(location.href) + "; path=/; max-age=2592000; SameSite=Lax";
    }
  } catch (e) {}
})();

document.addEventListener("DOMContentLoaded", function() {
  // Initialize Lucide Icons
  if (typeof lucide !== 'undefined' && lucide.createIcons) {
    lucide.createIcons();
  }

  // Mobile nav toggle matching PublicBottomNavMobile.tsx
  var mnavToggle = document.querySelector(".mnav__toggle");
  var mnavMenu = document.querySelector(".mnav__menu");
  var mnav = document.querySelector(".mnav");
  if (mnavToggle && mnavMenu) {
    mnavToggle.addEventListener("click", function(e) {
      e.stopPropagation();
      var isHidden = mnavMenu.style.display === "none";
      mnavMenu.style.display = isHidden ? "grid" : "none";
      mnavToggle.setAttribute("aria-expanded", isHidden ? "true" : "false");
    });

    // Close on click outside
    document.addEventListener("click", function(e) {
      if (mnav && !mnav.contains(e.target) && mnavMenu.style.display !== "none") {
        mnavMenu.style.display = "none";
        mnavToggle.setAttribute("aria-expanded", "false");
      }
    });

    // Close on Escape key
    document.addEventListener("keydown", function(e) {
      if (e.key === "Escape" && mnavMenu.style.display !== "none") {
        mnavMenu.style.display = "none";
        mnavToggle.setAttribute("aria-expanded", "false");
      }
    });
  }

  // Accordion triggers (FAQs etc)
  document.querySelectorAll("[data-radix-collection-item], button[data-state]").forEach(function(btn) {
    btn.addEventListener("click", function() {
      var state = btn.getAttribute("data-state");
      var nextState = state === "open" ? "closed" : "open";
      btn.setAttribute("data-state", nextState);
      var contentId = btn.getAttribute("aria-controls");
      if (contentId) {
        var content = document.getElementById(contentId);
        if (content) {
          content.setAttribute("data-state", nextState);
          if (nextState === "open") {
            content.removeAttribute("hidden");
          } else {
            content.setAttribute("hidden", "");
          }
        }
      }
    });
  });

  // Authentic Scroll Reveal IntersectionObserver (matching ikan2)
  var revealElements = document.querySelectorAll(".reveal, .about-reveal, [data-reveal]");
  if ("IntersectionObserver" in window) {
    var revealObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("reveal-in", "is-in");
          revealObserver.unobserve(entry.target);
        }
      });
    }, { rootMargin: "0px 0px -4% 0px", threshold: 0.05 });

    revealElements.forEach(function(el) {
      if (!el.classList.contains("reveal-in") && !el.classList.contains("is-in")) {
        revealObserver.observe(el);
      }
    });

    // Safety fallback: reveal all elements after 1s so content is never hidden on mobile
    setTimeout(function() {
      revealElements.forEach(function(el) {
        el.classList.add("reveal-in", "is-in");
      });
    }, 1000);
  } else {
    revealElements.forEach(function(el) {
      el.classList.add("reveal-in", "is-in");
    });
  }

  // Universal Newsletter Subscription Handler (supports .js-ikan-newsletter-form & #newsletter-email)
  document.querySelectorAll("form.js-ikan-newsletter-form, form").forEach(function(nForm) {
    var isNewsletter = nForm.classList.contains("js-ikan-newsletter-form");
    var emailInput = isNewsletter ? nForm.querySelector("input[type='email']") : nForm.querySelector("#newsletter-email");
    var submitBtn = nForm.querySelector("button[type='submit']");
    if (!emailInput || !submitBtn || nForm.dataset.ikanNewsletterBound === "1") {
      return;
    }
    nForm.dataset.ikanNewsletterBound = "1";

    nForm.addEventListener("submit", async function(e) {
      e.preventDefault();
      var errEl = nForm.querySelector(".newsletter-error");
      if (errEl) errEl.remove();

      var emailVal = emailInput.value.trim();
      if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
        var msg = document.createElement("p");
        msg.className = "newsletter-error text-xs text-red-600 mt-2";
        msg.setAttribute("role", "alert");
        msg.textContent = "Please enter a valid email address.";
        nForm.appendChild(msg);
        emailInput.focus();
        return;
      }

      var origHtml = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.textContent = "Subscribing...";

      var fd = new FormData();
      fd.append("action", "ikan_newsletter_submit");
      fd.append("nonce", window.ikanAjax ? window.ikanAjax.nonce : "");
      fd.append("email", emailVal);

      try {
        var ajaxUrl = window.ikanAjax ? window.ikanAjax.ajax_url : "/wp-admin/admin-ajax.php";
        var res = await fetch(ajaxUrl, { method: "POST", body: fd });
        if (!res.ok) throw new Error("HTTP " + res.status);
        var data = await res.json();
        if (data && data.success) {
          nForm.innerHTML = '<div class="p-3 bg-emerald-50 text-emerald-800 rounded-xl text-xs font-semibold text-center" role="status">' + (data.data && data.data.message ? data.data.message : "Thank you! You are subscribed.") + '</div>';
        } else {
          var errMsg = (data && data.data && data.data.message) ? data.data.message : "Subscription error. Please try again.";
          var pErr = document.createElement("p");
          pErr.className = "newsletter-error text-xs text-red-600 mt-2";
          pErr.setAttribute("role", "alert");
          pErr.textContent = errMsg;
          nForm.appendChild(pErr);
          submitBtn.disabled = false;
          submitBtn.innerHTML = origHtml;
        }
      } catch (err) {
        var nErr = document.createElement("p");
        nErr.className = "newsletter-error text-xs text-red-600 mt-2";
        nErr.setAttribute("role", "alert");
        nErr.textContent = "Network error. Please try again.";
        nForm.appendChild(nErr);
        submitBtn.disabled = false;
        submitBtn.innerHTML = origHtml;
      }
    });
  });
});
</script>

<?php wp_footer(); ?>
</body>
</html>
