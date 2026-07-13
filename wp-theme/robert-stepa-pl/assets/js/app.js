/* Robert Stepa — comportements partagés : nav, dropdown, audio simulé, formulaire */
(function () {
  "use strict";

  /* ---------- Dropdown Services (desktop) ---------- */
  document.querySelectorAll(".nav-drop").forEach(function (drop) {
    var btn = drop.querySelector("button");
    if (!btn) return;
    btn.addEventListener("click", function (e) {
      e.stopPropagation();
      drop.classList.toggle("open");
      btn.setAttribute("aria-expanded", drop.classList.contains("open") ? "true" : "false");
    });
    var closeTimer = null;
    drop.addEventListener("mouseenter", function () {
      if (closeTimer) { clearTimeout(closeTimer); closeTimer = null; }
      drop.classList.add("open");
    });
    drop.addEventListener("mouseleave", function () {
      closeTimer = setTimeout(function () { drop.classList.remove("open"); }, 350);
    });
  });
  document.addEventListener("click", function () {
    document.querySelectorAll(".nav-drop.open").forEach(function (d) { d.classList.remove("open"); });
  });

  /* ---------- Nav mobile ---------- */
  var toggle = document.querySelector(".nav-toggle");
  var mobileNav = document.querySelector(".mobile-nav");
  if (toggle && mobileNav) {
    toggle.addEventListener("click", function () {
      var open = mobileNav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
    mobileNav.querySelectorAll("a").forEach(function (a) {
      a.addEventListener("click", function () {
        mobileNav.classList.remove("open");
        toggle.setAttribute("aria-expanded", "false");
      });
    });
  }

  /* ---------- Lecteurs audio (démo simulée, jamais d'autoplay) ----------
     Quand les vrais enregistrements seront fournis, ajouter data-src="…"
     sur .audio-card : le lecteur utilisera alors le fichier réel.        */
  var BAR_HEIGHTS = [12, 22, 30, 18, 34, 26, 14, 36, 24, 16, 30, 38, 20, 12, 28, 34, 18, 24, 36, 14, 26, 32, 16, 22, 34, 20, 28, 12];

  document.querySelectorAll(".audio-card").forEach(function (card) {
    var wave = card.querySelector(".audio-wave");
    var playBtn = card.querySelector(".audio-play");
    var timeEl = card.querySelector(".audio-time");
    var duration = parseInt(card.getAttribute("data-duration") || "38", 10);
    var src = card.getAttribute("data-src");
    var audio = null;
    if (src) { audio = new Audio(src); audio.preload = "metadata"; }

    BAR_HEIGHTS.forEach(function (h) {
      var bar = document.createElement("span");
      bar.style.height = h + "px";
      wave.appendChild(bar);
    });
    var bars = Array.prototype.slice.call(wave.children);

    function fmt(s) {
      s = Math.max(0, Math.round(s));
      return Math.floor(s / 60) + ":" + ("0" + (s % 60)).slice(-2);
    }
    timeEl.textContent = fmt(duration);

    var playing = false, elapsed = 0, timer = null;
    var iconPlay = playBtn.querySelector(".ic-play");
    var iconPause = playBtn.querySelector(".ic-pause");

    function render() {
      var ratio = Math.min(1, elapsed / duration);
      bars.forEach(function (b, i) {
        b.classList.toggle("played", i < ratio * bars.length);
      });
      timeEl.textContent = fmt(duration - elapsed);
    }
    function stop(reset) {
      playing = false;
      clearInterval(timer);
      if (audio) audio.pause();
      iconPlay.style.display = "";
      iconPause.style.display = "none";
      if (reset) { elapsed = 0; if (audio) audio.currentTime = 0; render(); timeEl.textContent = fmt(duration); }
    }
    playBtn.addEventListener("click", function () {
      if (playing) { stop(false); return; }
      playing = true;
      iconPlay.style.display = "none";
      iconPause.style.display = "";
      if (audio) audio.play();
      timer = setInterval(function () {
        elapsed += 0.2;
        if (audio && !isNaN(audio.currentTime)) elapsed = audio.currentTime;
        if (elapsed >= duration) { elapsed = duration; render(); stop(true); return; }
        render();
      }, 200);
    });
  });

  /* ---------- Rotateur "Bien plus qu'un interprète" ---------- */
  var rotator = document.querySelector(".about-rotator:not(.static)");
  if (rotator) {
    var rotSlides = rotator.querySelectorAll(".rotator-slide");
    var rotDots = rotator.querySelectorAll(".rotator-dots button");
    var rotCurrent = 0;
    var rotTimer = null;

    var rotShow = function (i) {
      rotCurrent = i;
      rotSlides.forEach(function (s, k) { s.classList.toggle("active", k === i); });
      rotDots.forEach(function (d, k) { d.classList.toggle("active", k === i); });
    };
    rotDots.forEach(function (d, k) {
      d.addEventListener("click", function () {
        rotShow(k);
      });
    });
  }

  /* ---------- Formulaire de contact (démo) ---------- */
  var form = document.querySelector(".contact-form");
  if (form) {
    var select = form.querySelector("select");
    if (select) {
      select.addEventListener("change", function () {
        select.classList.toggle("filled", select.value !== "");
      });
    }
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var success = form.querySelector(".form-success");
      if (success) {
        success.classList.add("show");
        success.textContent = "Dziękujemy! Państwa zapytanie zostało wysłane. Odpowiedź w ciągu 24 godzin.";
      }
      form.querySelectorAll("input, textarea").forEach(function (el) { el.value = ""; });
      if (select) { select.value = ""; select.classList.remove("filled"); }
    });
  }

  /* ---------- Apparition au défilement (anime l'arrivée des sections) ---------- */
  (function () {
    if (!("IntersectionObserver" in window)) return;
    var sel = ".section-photo, .section-head, .service-card, .audio-card, .process-step, .target-card, .testi-card, .video-card, .contact-form";
    var els = [].slice.call(document.querySelectorAll(sel));
    if (!els.length) return;
    document.documentElement.classList.add("reveal-ready");
    els.forEach(function (el) { el.setAttribute("data-reveal", ""); });
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        var el = e.target;
        var sibs = [].slice.call(el.parentNode.children).filter(function (n) {
          return n.nodeType === 1 && n.hasAttribute("data-reveal");
        });
        var idx = sibs.indexOf(el);
        el.style.transitionDelay = Math.min(idx, 5) * 80 + "ms";
        el.classList.add("in");
        io.unobserve(el);
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -8% 0px" });
    els.forEach(function (el) { io.observe(el); });
  })();
})();
