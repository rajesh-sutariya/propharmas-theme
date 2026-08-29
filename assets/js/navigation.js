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
