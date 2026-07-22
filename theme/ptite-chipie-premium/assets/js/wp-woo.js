/**
 * P'tite Chipie — améliorations spécifiques WordPress/WooCommerce.
 * - Boutons +/- autour du champ quantité natif (limites de stock respectées :
 *   min/max/step proviennent des attributs générés par WooCommerce)
 * - Barre d'achat mobile : relaie le clic vers le vrai bouton du formulaire
 * - Anti double-soumission sur le bouton natif
 */
(function () {
  'use strict';

  if (window.__ptcWpWooInit) { return; }
  window.__ptcWpWooInit = true;

  function ready(fn) {
    if (document.readyState !== 'loading') { fn(); }
    else { document.addEventListener('DOMContentLoaded', fn, { once: true }); }
  }

  ready(function () {
    /* Quantité native WooCommerce : ajoute − / + accessibles */
    document.querySelectorAll('.ptc-summary form.cart .quantity').forEach(function (wrap) {
      var input = wrap.querySelector('input.qty');
      if (!input || wrap.querySelector('.ptc-qty-step')) { return; }
      var min = parseFloat(input.min || '1') || 1;
      var step = parseFloat(input.step || '1') || 1;

      function button(label, ariaLabel, delta) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'ptc-qty-step';
        b.textContent = label;
        b.setAttribute('aria-label', ariaLabel);
        b.addEventListener('click', function () {
          var max = parseFloat(input.max || '') || Infinity;
          var val = parseFloat(input.value) || min;
          val = Math.min(max, Math.max(min, val + delta * step));
          input.value = String(val);
          input.dispatchEvent(new Event('change', { bubbles: true }));
        });
        return b;
      }

      wrap.insertBefore(button('−', 'Diminuer la quantité', -1), input);
      wrap.appendChild(button('+', 'Augmenter la quantité', 1));
    });

    /* Anti double-soumission */
    document.querySelectorAll('.ptc-summary form.cart').forEach(function (form) {
      form.addEventListener('submit', function () {
        var btn = form.querySelector('.single_add_to_cart_button');
        if (btn) {
          btn.classList.add('is-busy');
          window.setTimeout(function () { btn.classList.remove('is-busy'); }, 4000);
        }
      });
    });

    /* Barre d'achat mobile : clic relayé au vrai bouton */
    document.querySelectorAll('[data-ptc-proxy-add]').forEach(function (proxy) {
      proxy.addEventListener('click', function () {
        var real = document.querySelector('.ptc-summary form.cart .single_add_to_cart_button');
        if (real) { real.click(); }
      });
    });
  });
})();
