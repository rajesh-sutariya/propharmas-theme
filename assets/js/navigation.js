/**
 * PowPills — progressive enhancement only.
 *
 * The site renders and works entirely without JavaScript. This adds the mobile
 * drawer, the mobile search toggle, and closes the "All Categories" dropdown on
 * outside click. Nothing here is required for content, navigation or SEO.
 */
(function () {
  "use strict";

  /* ---------------------------------------------------------------- drawer */

  var drawer = document.querySelector("[data-pp-drawer]");
  var openers = document.querySelectorAll("[data-pp-drawer-open]");
  var closers = document.querySelectorAll("[data-pp-drawer-close]");
  var lastFocused = null;

  function setDrawer(open) {
    if (!drawer) return;
    drawer.setAttribute("data-open", open ? "true" : "false");
    document.body.style.overflow = open ? "hidden" : "";

    openers.forEach(function (btn) {
      btn.setAttribute("aria-expanded", open ? "true" : "false");
    });

    if (open) {
      lastFocused = document.activeElement;
      var focusable = drawer.querySelector("a, button");
      if (focusable) focusable.focus();
    } else if (lastFocused && typeof lastFocused.focus === "function") {
      lastFocused.focus();
    }
  }

  openers.forEach(function (btn) {
    btn.addEventListener("click", function () {
      setDrawer(true);
    });
  });

  closers.forEach(function (btn) {
    btn.addEventListener("click", function () {
      setDrawer(false);
    });
  });

  /* ---------------------------------------------------------- mobile search */

  var searchToggle = document.querySelector("[data-pp-search-toggle]");
  var searchPanel = document.querySelector("[data-pp-search-panel]");

  if (searchToggle && searchPanel) {
    searchToggle.addEventListener("click", function () {
      var isHidden = searchPanel.hasAttribute("hidden");

      if (isHidden) {
        searchPanel.removeAttribute("hidden");
        searchToggle.setAttribute("aria-expanded", "true");
        var field = searchPanel.querySelector("input");
        if (field) field.focus();
      } else {
        searchPanel.setAttribute("hidden", "");
        searchToggle.setAttribute("aria-expanded", "false");
      }
    });
  }

  /* ------------------------------------------------- dropdown outside click */

  var dropdowns = document.querySelectorAll("details.pp-dropdown");

  document.addEventListener("click", function (event) {
    dropdowns.forEach(function (details) {
      if (details.open && !details.contains(event.target)) {
        details.open = false;
      }
    });
  });

  /* ------------------------------------------------------------------ escape */

  document.addEventListener("keydown", function (event) {
    if (event.key !== "Escape") return;

    if (drawer && drawer.getAttribute("data-open") === "true") {
      setDrawer(false);
    }

    dropdowns.forEach(function (details) {
      details.open = false;
    });
  });
})();


/**
 * Product page tabs.
 *
 * Progressive enhancement: with JavaScript disabled every panel is visible and
 * stacked (see the .pp-tabs__panels rules in style.css), so all content remains
 * readable and indexable. This collapses them into a tab set when JS runs.
 */
(function () {
  "use strict";

  var bar = document.querySelector(".pp-tabs__bar");
  if (!bar) return;

  var tabs = Array.prototype.slice.call(bar.querySelectorAll(".pp-tabs__tab"));
  var panels = Array.prototype.slice.call(document.querySelectorAll(".pp-tabs__panels .pp-panel"));
  if (!tabs.length || !panels.length) return;

  // Only now that JS is confirmed do we hide anything.
  document.querySelector(".pp-tabs").setAttribute("data-enhanced", "true");

  function show(id) {
    panels.forEach(function (panel) {
      panel.hidden = panel.id !== id;
    });
    tabs.forEach(function (tab) {
      var active = tab.getAttribute("href") === "#" + id;
      tab.classList.toggle("pp-tabs__tab--active", active);
      tab.setAttribute("aria-selected", active ? "true" : "false");
    });
  }

  tabs.forEach(function (tab) {
    tab.setAttribute("role", "tab");
    tab.addEventListener("click", function (event) {
      event.preventDefault();
      var id = (tab.getAttribute("href") || "").replace(/^#/, "");
      if (id) show(id);
    });
  });

  panels.forEach(function (panel) {
    panel.setAttribute("role", "tabpanel");
  });

  // Open the first tab, or the one referenced by the URL hash.
  var fromHash = window.location.hash.replace(/^#/, "");
  var initial = panels.some(function (p) { return p.id === fromHash; })
    ? fromHash
    : panels[0].id;

  show(initial);
})();



/**
 * Homepage "Popular Products" tab group.
 *
 * Same contract as the product tabs: every panel is server-rendered and visible
 * until JavaScript confirms it can switch between them, so the products are always
 * in the HTML for crawlers.
 */
(function () {
  "use strict";

  var group = document.querySelector("[data-pp-tabgroup]");
  if (!group) return;

  var tabs = Array.prototype.slice.call(group.querySelectorAll(".pp-ptabs__tab"));
  var panels = Array.prototype.slice.call(group.querySelectorAll(".pp-ptabs__panel"));
  if (tabs.length < 2 || !panels.length) return;

  group.setAttribute("data-enhanced", "true");

  function show(id) {
    panels.forEach(function (panel) {
      panel.classList.toggle("is-active", panel.id === id);
    });
    tabs.forEach(function (tab) {
      var active = tab.getAttribute("href") === "#" + id;
      tab.classList.toggle("pp-ptabs__tab--active", active);
      tab.setAttribute("aria-selected", active ? "true" : "false");
    });
  }

  tabs.forEach(function (tab) {
    tab.setAttribute("role", "tab");
    tab.addEventListener("click", function (event) {
      event.preventDefault();
      var id = (tab.getAttribute("href") || "").replace(/^#/, "");
      if (id) show(id);
    });
  });

  show(panels[0].id);
})();


/**
 * Product gallery — one image at a time, dots to switch.
 *
 * The React page rendered five static dots with the second hard-coded as active.
 * Here the dots are real: one per gallery image, and clicking one shows it.
 */
(function () {
  "use strict";

  var gallery = document.querySelector("[data-pp-gallery]");
  if (!gallery) return;

  var images = Array.prototype.slice.call(gallery.querySelectorAll(".pp-gallery__img"));
  var dots = Array.prototype.slice.call(gallery.querySelectorAll("[data-pp-dot]"));
  if (images.length < 2 || !dots.length) return;

  dots.forEach(function (dot) {
    dot.addEventListener("click", function () {
      var index = parseInt(dot.getAttribute("data-pp-dot"), 10);
      if (isNaN(index)) return;

      images.forEach(function (img, i) {
        img.classList.toggle("is-active", i === index);
      });
      dots.forEach(function (d, i) {
        d.classList.toggle("is-active", i === index);
      });
    });
  });
})();


/**
 * Quantity steppers.
 *
 * WooCommerce renders a bare number input. React had − / + buttons either side, so
 * those are added around the real input rather than replacing it: the input keeps its
 * name, min, max and step, so the form still posts exactly what WooCommerce expects.
 *
 * On the cart page a change also submits the form, because React's cart updated
 * immediately. Submits are debounced so holding down "+" sends one request, not ten.
 */
(function () {
  "use strict";

  var wrappers = Array.prototype.slice.call(
    document.querySelectorAll(".pp-qty, .pp-buybox__cart .quantity")
  );
  if (!wrappers.length) return;

  var timer = null;

  function debounceSubmit(form) {
    if (!form) return;
    if (timer) window.clearTimeout(timer);
    timer = window.setTimeout(function () {
      // Prefer the real "Update cart" button so WooCommerce sees the expected value.
      var update = form.querySelector("[name='update_cart']");
      if (update) {
        update.disabled = false;
        update.click();
      } else {
        form.submit();
      }
    }, 600);
  }

  function makeButton(label, text) {
    var button = document.createElement("button");
    button.type = "button";
    button.className = "pp-qty__btn";
    button.setAttribute("aria-label", label);
    button.textContent = text;
    return button;
  }

  wrappers.forEach(function (wrap) {
    var input = wrap.querySelector("input.qty");
    if (!input || wrap.querySelector(".pp-qty__btn")) return;

    var form = input.closest("form");
    var isCart = !!(form && form.classList.contains("woocommerce-cart-form"));

    var minus = makeButton("Decrease quantity", "\u2212");
    var plus = makeButton("Increase quantity", "+");

    function step(direction) {
      var min = parseFloat(input.getAttribute("min"));
      var max = parseFloat(input.getAttribute("max"));
      var stepSize = parseFloat(input.getAttribute("step")) || 1;
      var current = parseFloat(input.value);

      if (isNaN(current)) current = isNaN(min) ? 1 : min;
      if (isNaN(min)) min = 1;

      var next = current + direction * stepSize;
      if (next < min) next = min;
      if (!isNaN(max) && max > 0 && next > max) next = max;

      if (next === current) return;

      input.value = String(next);
      // Let WooCommerce's own listeners react to the change.
      input.dispatchEvent(new Event("change", { bubbles: true }));

      if (isCart) debounceSubmit(form);
    }

    minus.addEventListener("click", function () {
      step(-1);
    });
    plus.addEventListener("click", function () {
      step(1);
    });

    wrap.insertBefore(minus, input);
    wrap.appendChild(plus);
  });
})();


/**
 * Pack-size button grid, and the per-unit price that follows it.
 *
 * WooCommerce needs its own <select> to price and validate a variable product, but the
 * React design shows a grid of buttons with the pack label above its price. So the
 * select stays in the form and keeps doing its job; this builds the grid from the
 * select's own options and drives it.
 *
 * Because the grid only appears once this code has run, a visitor without JavaScript
 * sees the ordinary select and can still buy. Nothing is hidden until the replacement
 * is confirmed working.
 */
(function () {
  "use strict";

  var buybox = document.querySelector("[data-pp-buybox]");
  if (!buybox) return;

  var form = buybox.querySelector("form.variations_form");
  if (!form) return;

  var selects = Array.prototype.slice.call(form.querySelectorAll("select[name^='attribute_']"));

  /* ------------------------------------------------ variation price lookup */

  var variations = [];
  try {
    var raw = form.getAttribute("data-product_variations");
    // WooCommerce sets this to "false" when the catalogue is large and it uses AJAX.
    if (raw && raw !== "false") variations = JSON.parse(raw) || [];
  } catch (e) {
    variations = [];
  }

  /**
   * Re-format a price string, replacing its number with a new value while keeping the
   * original currency symbol, position and separators. Returns null if the shape of the
   * string is not recognised, in which case callers leave the existing markup alone.
   */
  function reprice(html, value) {
    if (!html) return null;

    var match = html.match(/([0-9][0-9.,\s]*)/);
    if (!match) return null;

    var sample = match[1];
    var decimalSep = ".";
    var thousandSep = ",";

    // Whichever separator appears last, with 1-2 digits after it, is the decimal one.
    var tail = sample.match(/[.,](\d{1,2})$/);
    if (tail) {
      decimalSep = sample.charAt(sample.length - tail[1].length - 1);
      thousandSep = decimalSep === "." ? "," : ".";
    }

    var fixed = value.toFixed(2);
    var parts = fixed.split(".");
    var whole = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousandSep);
    var formatted = whole + decimalSep + parts[1];

    return html.replace(sample, formatted);
  }

  /** Leading whole number in a label: "40 Tablet/s" -> 40. */
  function unitsIn(label) {
    var match = String(label).match(/(?:^|[^0-9])([0-9]{1,4})(?![0-9])/);
    if (!match) return 0;
    var n = parseInt(match[1], 10);
    return isNaN(n) || n < 1 ? 0 : n;
  }

  function findVariation(values) {
    for (var i = 0; i < variations.length; i++) {
      var attrs = variations[i].attributes || {};
      var ok = true;
      for (var key in values) {
        if (!Object.prototype.hasOwnProperty.call(values, key)) continue;
        var want = values[key];
        var have = attrs[key];
        // An empty attribute in the variation means "any value".
        if (have && have !== want) {
          ok = false;
          break;
        }
      }
      if (ok) return variations[i];
    }
    return null;
  }

  function currentValues() {
    var values = {};
    selects.forEach(function (select) {
      values[select.name] = select.value;
    });
    return values;
  }

  /* ------------------------------------------- per-unit price + sale lines */

  var unitNodes = Array.prototype.slice.call(document.querySelectorAll("[data-pp-unitprice]"));
  var mrpLine = document.querySelector(".pp-buybox__mrp");
  var mrpNode = document.querySelector("[data-pp-mrp]");
  var saveLine = document.querySelector(".pp-buybox__save");
  var saveNode = document.querySelector("[data-pp-save]");
  var packLabelNode = document.querySelector("[data-pp-packlabel]");

  // Remember the server-rendered markup so it can be restored on reset.
  var initialUnit = unitNodes.map(function (node) {
    return node.innerHTML;
  });

  function updatePrices(selectedLabel) {
    var values = currentValues();
    var allChosen = selects.every(function (s) {
      return s.value !== "";
    });

    if (!allChosen) {
      unitNodes.forEach(function (node, i) {
        node.innerHTML = initialUnit[i];
      });
      if (packLabelNode) packLabelNode.textContent = "";
      return;
    }

    if (packLabelNode && selectedLabel) {
      packLabelNode.textContent = " \u00b7 " + selectedLabel;
    }

    var variation = findVariation(values);
    if (!variation) return;

    var price = parseFloat(variation.display_price);
    var regular = parseFloat(variation.display_regular_price);
    var template = variation.price_html || initialUnit[0];

    // Per-unit figure, only when the pack size states a real quantity.
    var units = unitsIn(selectedLabel || "");
    if (!isNaN(price) && units > 0) {
      var perUnit = reprice(template, price / units);
      if (perUnit) {
        unitNodes.forEach(function (node) {
          node.innerHTML = perUnit;
        });
      }
    } else if (!isNaN(price)) {
      var packPrice = reprice(template, price);
      if (packPrice) {
        unitNodes.forEach(function (node) {
          node.innerHTML = packPrice;
        });
      }
    }

    // MRP and savings only exist when this variation is genuinely discounted.
    var onSale = !isNaN(price) && !isNaN(regular) && regular > price;

    if (mrpLine && mrpNode) {
      if (onSale) {
        var mrpHtml = reprice(template, units > 0 ? regular / units : regular);
        if (mrpHtml) mrpNode.innerHTML = mrpHtml;
        mrpLine.hidden = false;
      } else {
        mrpLine.hidden = true;
      }
    }

    if (saveLine && saveNode) {
      if (onSale) {
        var savedHtml = reprice(template, units > 0 ? (regular - price) / units : regular - price);
        var percent = Math.round(((regular - price) / regular) * 100);
        saveNode.textContent = (savedHtml ? savedHtml.replace(/<[^>]*>/g, "") : "") + " (" + percent + "%)";
        saveLine.hidden = false;
      } else {
        saveLine.hidden = true;
      }
    }
  }

  /* --------------------------------------------------------- build the grid */

  // Only a single-attribute product can be represented as a flat grid. With two or
  // more attributes a grid would have to guess combinations, so the native selects stay.
  if (selects.length === 1) {
    var select = selects[0];
    var options = Array.prototype.slice.call(select.options).filter(function (option) {
      return option.value !== "";
    });

    if (options.length) {
      var wrap = document.createElement("div");
      wrap.className = "pp-packgrid";

      var heading = document.createElement("p");
      heading.className = "pp-buybox__label";
      var label = form.querySelector("label[for='" + select.id + "']");
      heading.textContent = label ? label.textContent.trim() : "Pack Size";

      var buttons = [];

      options.forEach(function (option) {
        var probe = currentValues();
        probe[select.name] = option.value;

        var variation = findVariation(probe);

        var button = document.createElement("button");
        button.type = "button";
        button.className = "pp-packgrid__btn";
        button.setAttribute("data-value", option.value);

        var labelSpan = document.createElement("span");
        labelSpan.className = "pp-packgrid__label";
        labelSpan.textContent = option.textContent.trim();
        button.appendChild(labelSpan);

        if (variation && variation.price_html) {
          var priceSpan = document.createElement("span");
          priceSpan.className = "pp-packgrid__price";
          // price_html can contain markup; take its text so the button stays plain.
          var tmp = document.createElement("div");
          tmp.innerHTML = variation.price_html;
          priceSpan.textContent = (tmp.textContent || "").trim();
          button.appendChild(priceSpan);
        }

        if (variation && variation.is_in_stock === false) {
          button.disabled = true;
        }

        button.addEventListener("click", function () {
          select.value = option.value;
          select.dispatchEvent(new Event("change", { bubbles: true }));

          buttons.forEach(function (b) {
            b.classList.toggle("is-active", b === button);
          });

          updatePrices(labelSpan.textContent);
        });

        buttons.push(button);
        wrap.appendChild(button);
      });

      var target = form.querySelector(".variations") || form;
      target.parentNode.insertBefore(heading, target);
      target.parentNode.insertBefore(wrap, target);
      form.classList.add("pp-packgrid-active");

      // Preselect the first in-stock option so a price is shown immediately, matching
      // React's `useState(0)` default of the first variant.
      var first = buttons.filter(function (b) {
        return !b.disabled;
      })[0];

      if (first) {
        first.click();
      }
    }
  }

  // Keep prices in step when the select is changed directly, or reset.
  selects.forEach(function (select) {
    select.addEventListener("change", function () {
      var chosen = select.options[select.selectedIndex];
      updatePrices(chosen ? chosen.textContent.trim() : "");
    });
  });

  var reset = form.querySelector(".reset_variations");
  if (reset) {
    reset.addEventListener("click", function () {
      window.setTimeout(function () {
        unitNodes.forEach(function (node, i) {
          node.innerHTML = initialUnit[i];
        });
        if (mrpLine) mrpLine.hidden = true;
        if (saveLine) saveLine.hidden = true;
        if (packLabelNode) packLabelNode.textContent = "";
        Array.prototype.slice.call(form.querySelectorAll(".pp-packgrid__btn")).forEach(function (b) {
          b.classList.remove("is-active");
        });
      }, 0);
    });
  }
})();


/**
 * Sticky bar "Add to Cart".
 *
 * Clicks the real add-to-cart button so the sticky bar and the buy box cannot
 * disagree about which variation is being added. If the button is disabled — no
 * variation chosen yet, or out of stock — it scrolls to the form instead of failing
 * silently.
 */
(function () {
  "use strict";

  var trigger = document.querySelector("[data-pp-sticky-add]");
  if (!trigger) return;

  var buybox = document.querySelector("[data-pp-buybox]");
  if (!buybox) return;

  trigger.addEventListener("click", function (event) {
    var button = buybox.querySelector("button.single_add_to_cart_button");
    if (!button) return;

    var disabled = button.disabled || button.classList.contains("disabled");

    if (disabled) {
      // Let the anchor's own href scroll the page to the form.
      return;
    }

    event.preventDefault();
    button.click();
  });
})();
