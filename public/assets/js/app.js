const qs = (sel, root = document) => root.querySelector(sel);
const qsa = (sel, root = document) => Array.from(root.querySelectorAll(sel));

function clamp01(v) {
  return Math.max(0, Math.min(1, v));
}

function sameOrigin(href) {
  try {
    const u = new URL(href, window.location.href);
    return u.origin === window.location.origin;
  } catch {
    return false;
  }
}

function toast(type, message) {
  const host = qs(".toast-host");
  if (!host) return;

  const el = document.createElement("div");
  el.className = "toast";
  el.dataset.type = type;
  el.innerHTML = `
    <div class="toast-row">
      <div>
        <div class="toast-title">${type === "error" ? "Error" : type === "success" ? "Success" : "Notice"}</div>
        <div class="toast-msg"></div>
      </div>
      <button class="toast-close" type="button" aria-label="Dismiss">✕</button>
    </div>
    <div class="toast-progress"><span></span></div>
  `;
  qs(".toast-msg", el).textContent = message;
  host.appendChild(el);
  requestAnimationFrame(() => el.classList.add("show"));

  const progress = qs(".toast-progress > span", el);
  progress.animate([{ transform: "scaleX(1)" }, { transform: "scaleX(0)" }], {
    duration: 4000,
    easing: "linear",
    fill: "forwards",
  });

  const close = () => {
    el.classList.remove("show");
    setTimeout(() => el.remove(), 220);
  };

  qs(".toast-close", el).addEventListener("click", close);
  setTimeout(close, 4200);
}

function mountFlashToasts() {
  const node = qs("#flash-data");
  if (!node) return;
  let items = [];
  try {
    items = JSON.parse(node.textContent || "[]");
  } catch {
    items = [];
  }
  items.forEach((it) => {
    if (it && typeof it.message === "string") {
      toast(it.type || "info", it.message);
    }
  });
}

function mountPageTransitions() {
  document.addEventListener("click", (e) => {
    const a = e.target.closest("a");
    if (!a) return;
    if (a.target && a.target !== "_self") return;
    const href = a.getAttribute("href");
    if (!href || href.startsWith("mailto:") || href.startsWith("tel:")) return;
    if (href.startsWith("#")) return;
    if (!sameOrigin(href)) return;
    if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    e.preventDefault();
    document.body.classList.add("is-leaving");
    setTimeout(() => {
      window.location.href = a.href;
    }, 160);
  });
}

function mountNavbar() {
  const navbar = qs("[data-navbar]");
  if (!navbar) return;

  const indicator = qs("[data-nav-indicator]", navbar);
  const links = qsa("[data-nav-link]", navbar);

  const updateIndicator = (target) => {
    if (!indicator || !target) return;
    const r1 = navbar.getBoundingClientRect();
    const r2 = target.getBoundingClientRect();
    const left = r2.left - r1.left;
    indicator.style.width = `${r2.width}px`;
    indicator.style.transform = `translateX(${left}px)`;
  };

  const activeLink = () => {
    const path = window.location.pathname;
    const exact = links.find((l) => {
      try {
        return new URL(l.href).pathname === path;
      } catch {
        return false;
      }
    });
    return exact || links[0];
  };

  const setActive = () => updateIndicator(activeLink());
  window.addEventListener("resize", setActive, { passive: true });
  setTimeout(setActive, 0);

  links.forEach((l) => {
    l.addEventListener("mouseenter", () => updateIndicator(l));
    l.addEventListener("focus", () => updateIndicator(l));
  });
  navbar.addEventListener("mouseleave", setActive);

  const onScroll = () => {
    const y = window.scrollY || 0;
    navbar.classList.toggle("is-scrolled", y > 80);

    const hero = qs(".hero");
    if (hero) {
      const max = Math.max(1, hero.offsetHeight * 0.9);
      const out = clamp01(y / max);
      hero.style.setProperty("--hero-out", String(out));
    }
  };
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  const toggle = qs("[data-nav-toggle]");
  const drawer = qs("[data-nav-drawer]");
  if (toggle && drawer) {
    toggle.addEventListener("click", () => {
      const open = !drawer.classList.contains("is-open");
      drawer.classList.toggle("is-open", open);
      toggle.classList.toggle("is-open", open);
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }
}

function mountRevealWords() {
  qsa("[data-reveal-words]").forEach((el) => {
    const text = (el.textContent || "").trim();
    if (!text) return;
    const parts = text.split(/\s+/).filter(Boolean);
    el.textContent = "";
    parts.forEach((w, i) => {
      const span = document.createElement("span");
      span.className = "w";
      span.style.setProperty("--i", String(i));
      span.textContent = w + (i === parts.length - 1 ? "" : " ");
      el.appendChild(span);
    });
    requestAnimationFrame(() => el.classList.add("is-active"));
  });
}

function mountObservers() {
  const items = qsa("[data-anim], .tile, .timeline, .card-stagger, [data-stagger]");
  if (items.length === 0) return;

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add("in-view");
          io.unobserve(e.target);
        }
      });
    },
    { threshold: 0.18 }
  );
  items.forEach((el) => io.observe(el));
}

function mountStaggers() {
  qsa("[data-stagger]").forEach((root) => {
    const items = qsa("[data-stagger-item]", root);
    if (items.length === 0) return;
    items.forEach((el, i) => {
      setTimeout(() => el.classList.add("in"), 60 + i * 80);
    });
  });
}

function mountCounters() {
  const counters = qsa("[data-count]");
  if (counters.length === 0) return;

  const run = (el) => {
    const target = Number(el.dataset.count || "0");
    const duration = 900;
    const start = performance.now();
    const from = 0;
    const format = el.dataset.format || "int";
    const label = el.closest(".stat")?.querySelector(".stat-lbl");

    const tick = (t) => {
      const p = clamp01((t - start) / duration);
      const eased = 1 - Math.pow(1 - p, 3);
      const value = from + (target - from) * eased;
      if (format === "money") {
        el.textContent = "£" + Math.round(value).toLocaleString();
      } else if (format === "pct") {
        el.textContent = Math.round(value) + "%";
      } else {
        el.textContent = Math.round(value).toLocaleString();
      }
      if (p < 1) requestAnimationFrame(tick);
      else if (label) label.classList.add("show");
    };
    requestAnimationFrame(tick);
  };

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        run(e.target);
        io.unobserve(e.target);
      });
    },
    { threshold: 0.4 }
  );

  counters.forEach((el) => io.observe(el));
}

function mountBackToTop() {
  const btn = qs("[data-back-to-top]");
  if (!btn) return;
  const onScroll = () => {
    const y = window.scrollY || 0;
    btn.hidden = y < 400;
    btn.classList.toggle("show", y >= 400);
  };
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });
  btn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
}

function mountSlider() {
  const slider = qs("[data-slider]");
  if (!slider) return;

  const slides = qsa("[data-slide]", slider);
  const dots = qsa("[data-dot]", slider);
  const prev = qs("[data-prev]", slider);
  const next = qs("[data-next]", slider);

  let index = 0;
  let timer = null;

  const show = (i) => {
    index = (i + slides.length) % slides.length;
    slides.forEach((s, k) => s.classList.toggle("is-active", k === index));
    dots.forEach((d, k) => d.classList.toggle("is-active", k === index));
  };

  const start = () => {
    stop();
    timer = setInterval(() => show(index + 1), 4000);
  };
  const stop = () => {
    if (timer) clearInterval(timer);
    timer = null;
  };

  dots.forEach((d, k) => d.addEventListener("click", () => show(k)));
  prev?.addEventListener("click", () => show(index - 1));
  next?.addEventListener("click", () => show(index + 1));

  slider.addEventListener("mouseenter", stop);
  slider.addEventListener("mouseleave", start);

  let x0 = null;
  slider.addEventListener(
    "touchstart",
    (e) => {
      x0 = e.touches?.[0]?.clientX ?? null;
    },
    { passive: true }
  );
  slider.addEventListener(
    "touchend",
    (e) => {
      const x1 = e.changedTouches?.[0]?.clientX ?? null;
      if (x0 == null || x1 == null) return;
      const dx = x1 - x0;
      if (Math.abs(dx) > 35) show(index + (dx < 0 ? 1 : -1));
      x0 = null;
    },
    { passive: true }
  );

  show(0);
  start();
}

function mountDropdowns() {
  const bell = qs("[data-bell]");
  const avatar = qs("[data-avatar]");
  const notif = qs('[data-dropdown="notifications"]');
  const acct = qs('[data-dropdown="account"]');
  const badge = qs("[data-notification-badge]");

  const closeAll = () => {
    notif?.classList.remove("open");
    acct?.classList.remove("open");
  };

  bell?.addEventListener("click", (e) => {
    e.stopPropagation();
    const open = !notif?.classList.contains("open");
    closeAll();
    notif?.classList.toggle("open", open);
    if (open) bell.classList.add("wobble");
    setTimeout(() => bell?.classList.remove("wobble"), 900);
  });

  avatar?.addEventListener("click", (e) => {
    e.stopPropagation();
    const open = !acct?.classList.contains("open");
    closeAll();
    acct?.classList.toggle("open", open);
  });

  document.addEventListener("click", closeAll);
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closeAll();
  });

  if (badge && !badge.hidden) {
    setTimeout(() => bell?.classList.add("wobble"), 220);
    setTimeout(() => bell?.classList.remove("wobble"), 1100);
  }
}

function mountSidebar() {
  const sidebar = qs("[data-sidebar]");
  const toggle = qs("[data-sidebar-toggle]");
  if (!sidebar || !toggle) return;

  const stored = localStorage.getItem("sr_sidebar") || "";
  if (stored === "collapsed") sidebar.classList.add("collapsed");

  toggle.addEventListener("click", () => {
    const collapsed = !sidebar.classList.contains("collapsed");
    sidebar.classList.toggle("collapsed", collapsed);
    localStorage.setItem("sr_sidebar", collapsed ? "collapsed" : "expanded");
  });

  const path = window.location.pathname;
  qsa("[data-side-link]").forEach((a) => {
    try {
      const p = new URL(a.href).pathname;
      a.classList.toggle("active", p === path);
    } catch {}
  });

  if (window.matchMedia("(max-width: 760px)").matches) {
    const openMobile = () => sidebar.classList.add("mobile-open");
    const closeMobile = () => sidebar.classList.remove("mobile-open");
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") closeMobile();
    });
    qs(".topbar-title")?.addEventListener("click", openMobile);
    document.addEventListener("click", (e) => {
      if (!sidebar.contains(e.target) && !e.target.closest("[data-sidebar-toggle]")) closeMobile();
    });
  }
}

function mountAuthForms() {
  qsa("[data-shake-on-load]").forEach((el) => {
    requestAnimationFrame(() => {
      el.classList.add("shake");
      setTimeout(() => el.classList.remove("shake"), 600);
    });
  });

  qsa("[data-password-toggle]").forEach((btn) => {
    const target = qs(btn.dataset.passwordToggle);
    if (!target) return;
    btn.addEventListener("click", () => {
      const isPw = target.getAttribute("type") === "password";
      target.setAttribute("type", isPw ? "text" : "password");
      btn.classList.toggle("flip", isPw);
    });
  });

  const reg = qs("[data-register]");
  if (reg) {
    const pw = qs("[data-pw]", reg);
    const strengthBar = qs("[data-strength-bar]", reg);
    const strengthLabel = qs("[data-strength-label]", reg);
    const confirm = qs("[data-confirm]", reg);
    const submit = qs("[data-submit]", reg);

    const validate = () => {
      const v = (pw?.value || "").trim();
      const c = (confirm?.value || "").trim();

      let score = 0;
      if (v.length >= 8) score++;
      if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
      if (/\d/.test(v)) score++;
      if (/[^A-Za-z0-9]/.test(v)) score++;

      const pct = Math.round((score / 4) * 100);
      if (strengthBar) strengthBar.style.width = `${pct}%`;
      if (strengthBar) strengthBar.style.background = "#00BFA5";

      if (strengthLabel) {
        strengthLabel.classList.add("show");
        strengthLabel.textContent = pct >= 75 ? "Strong" : pct >= 45 ? "Fair" : "Weak";
      }

      const matchOk = v !== "" && c !== "" && v === c;
      const ok = pct >= 45 && matchOk;
      if (submit) submit.disabled = !ok;
      if (confirm) confirm.closest(".field")?.classList.toggle("valid", matchOk);
      if (confirm) confirm.closest(".field")?.classList.toggle("error", c !== "" && !matchOk);
    };

    pw?.addEventListener("input", validate);
    confirm?.addEventListener("input", validate);
    validate();
  }

  qsa("form[data-loading]").forEach((form) => {
    const btn = qs("[data-loading-btn]", form);
    form.addEventListener("submit", () => {
      if (btn) btn.classList.add("loading");
    });
  });
}

function mountWizard() {
  const root = qs("[data-wizard]");
  if (!root) return;

  const steps = qsa("[data-wizard-step]", root);
  const minis = qsa("[data-mini]", root);
  const progress = qs("[data-progress]", root);
  const next = qs("[data-next-step]", root);
  const back = qs("[data-prev-step]", root);
  const submit = qs("[data-final-submit]", root);
  const drop = qs("[data-drop]", root);
  const fileInput = qs("[data-file-input]", root);
  const filesList = qs("[data-files]", root);
  const summary = qs("[data-summary]", root);

  let index = 0;
  let chosen = [];

  const update = () => {
    steps.forEach((s, i) => s.classList.toggle("active", i === index));
    minis.forEach((m, i) => {
      m.classList.toggle("active", i === index);
      m.classList.toggle("done", i < index);
    });
    const pct = (index / (steps.length - 1)) * 100;
    if (progress) progress.style.width = `${pct}%`;
    if (back) back.hidden = index === 0;
    if (next) next.hidden = index >= steps.length - 1;
    if (submit) submit.hidden = index !== steps.length - 1;

    if (index === steps.length - 1 && summary) {
      const fields = qsa("[data-sum]", summary);
      fields.forEach((f, i) => {
        f.style.transitionDelay = `${i * 70}ms`;
        f.classList.add("in-view");
      });
    }
  };

  const fillSummary = () => {
    if (!summary) return;
    qsa("[data-sum-field]", summary).forEach((el) => {
      const name = el.dataset.sumField;
      const input = qs(`[name="${CSS.escape(name)}"]`, root);
      if (input) el.textContent = input.value || "—";
    });
    const fileCount = qs("[data-sum-files]", summary);
    if (fileCount) fileCount.textContent = String(chosen.length);
  };

  next?.addEventListener("click", () => {
    fillSummary();
    index = Math.min(index + 1, steps.length - 1);
    update();
  });
  back?.addEventListener("click", () => {
    index = Math.max(index - 1, 0);
    update();
  });

  const addFiles = (list) => {
    if (!list || list.length === 0) return;
    chosen = chosen.concat(Array.from(list));
    if (filesList) filesList.innerHTML = "";
    chosen.forEach((f, i) => {
      const row = document.createElement("div");
      row.className = "file";
      row.innerHTML = `<div><strong>${f.name}</strong><div style="color:var(--muted);font-size:12px;margin-top:2px">${Math.round(
        f.size / 1024
      )} KB</div></div><button class="file-remove" type="button" aria-label="Remove">✕</button>`;
      qs(".file-remove", row).addEventListener("click", () => {
        chosen.splice(i, 1);
        addFiles([]);
        fillSummary();
      });
      filesList?.appendChild(row);
      requestAnimationFrame(() => row.classList.add("in"));
    });
  };

  fileInput?.addEventListener("change", (e) => {
    addFiles(e.target.files);
    fillSummary();
  });

  if (drop) {
    ["dragenter", "dragover"].forEach((ev) =>
      drop.addEventListener(
        ev,
        (e) => {
          e.preventDefault();
          drop.classList.add("drag");
        },
        { passive: false }
      )
    );
    ["dragleave", "drop"].forEach((ev) =>
      drop.addEventListener(
        ev,
        (e) => {
          e.preventDefault();
          drop.classList.remove("drag");
        },
        { passive: false }
      )
    );
    drop.addEventListener(
      "drop",
      (e) => {
        addFiles(e.dataTransfer.files);
        fillSummary();
      },
      { passive: false }
    );
  }

  root.addEventListener("input", () => {
    try {
      const data = {};
      qsa("input, textarea, select", root).forEach((i) => {
        if (!i.name) return;
        if (i.type === "file") return;
        data[i.name] = i.value;
      });
      localStorage.setItem("sr_draft_case", JSON.stringify(data));
      const autosave = qs("[data-autosave]", root);
      if (autosave) {
        autosave.textContent = "Saving…";
        autosave.style.opacity = "1";
        setTimeout(() => {
          autosave.textContent = "Saved ✓";
          setTimeout(() => (autosave.style.opacity = "0"), 900);
        }, 300);
      }
    } catch {}
  });

  try {
    const raw = localStorage.getItem("sr_draft_case");
    if (raw) {
      const data = JSON.parse(raw);
      Object.entries(data || {}).forEach(([k, v]) => {
        const input = qs(`[name="${CSS.escape(k)}"]`, root);
        if (input) input.value = String(v);
      });
    }
  } catch {}

  update();
}

function mountFilterSwap() {
  qsa("form[data-auto-filter]").forEach((form) => {
    const targetSel = form.dataset.autoFilter;
    const target = targetSel ? qs(targetSel) : null;
    const submit = () => form.requestSubmit ? form.requestSubmit() : form.submit();

    form.addEventListener("change", () => {
      if (!target) return submit();
      target.classList.remove("in");
      target.classList.add("swap");
      setTimeout(submit, 170);
    });
  });

  qsa("tbody.swap").forEach((tb) => {
    requestAnimationFrame(() => tb.classList.add("in"));
  });
}

function mountNoticeActions() {
  qsa("[data-notice-action]").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const a = btn.closest("a");
      if (!a) return;
      const row = btn.closest("[data-notice]");
      if (!row) return;
      e.preventDefault();
      const isDelete = btn.dataset.noticeAction === "delete";
      if (isDelete) {
        const h = row.getBoundingClientRect().height;
        row.style.height = `${h}px`;
        row.style.overflow = "hidden";
        row.classList.add("removing");
        setTimeout(() => {
          row.style.height = "0px";
          row.style.marginTop = "0px";
          row.style.paddingTop = "0px";
          row.style.paddingBottom = "0px";
        }, 30);
        setTimeout(() => (window.location.href = a.href), 220);
      } else {
        row.classList.add("read");
        setTimeout(() => (window.location.href = a.href), 180);
      }
    });
  });
}

function mountAdminCases() {
  const master = qs("[data-master]");
  const rows = qsa("[data-row]");
  const toolbar = qs("[data-bulk-toolbar]");
  const filterToggle = qs("[data-filter-toggle]");
  const filterPanel = qs("[data-filter-panel]");

  const updateToolbar = () => {
    if (!toolbar) return;
    const any = qsa("[data-row-cb]:checked").length > 0;
    toolbar.classList.toggle("open", any);
  };

  master?.addEventListener("change", () => {
    const checked = master.checked;
    qsa("[data-row-cb]").forEach((cb) => (cb.checked = checked));
    updateToolbar();
  });

  qsa("[data-row-cb]").forEach((cb) => cb.addEventListener("change", updateToolbar));
  updateToolbar();

  filterToggle?.addEventListener("click", () => {
    const open = !filterPanel?.classList.contains("open");
    filterPanel?.classList.toggle("open", open);
  });

  qsa("[data-chip-remove]").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const a = btn.closest("a");
      const chip = btn.closest(".chip");
      if (!a || !chip) return;
      e.preventDefault();
      chip.classList.add("removing");
      setTimeout(() => (window.location.href = a.href), 160);
    });
  });

  qsa("[data-status-select]").forEach((sel) => {
    sel.addEventListener("change", () => {
      const row = sel.closest("tr");
      const badge = qs("[data-status-badge]", row);
      if (!badge) return;
      badge.textContent = sel.value;
      badge.classList.remove("review", "progress", "resolved");
      if (sel.value === "Under Review") badge.classList.add("review");
      else if (sel.value === "In Progress") badge.classList.add("progress");
      else if (sel.value === "Resolved") badge.classList.add("resolved");
    });
  });
}

function mountModals() {
  qsa("[data-modal-open]").forEach((btn) => {
    const sel = btn.dataset.modalOpen;
    const modal = sel ? qs(sel) : null;
    if (!modal) return;
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      modal.classList.add("open");
    });
  });

  qsa("[data-modal-close]").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      const modal = btn.closest(".modal");
      modal?.classList.remove("open");
    });
  });

  qsa(".modal").forEach((m) => {
    m.addEventListener("click", (e) => {
      if (e.target === m || e.target.classList.contains("modal-backdrop")) m.classList.remove("open");
    });
  });

  document.addEventListener("keydown", (e) => {
    if (e.key !== "Escape") return;
    qsa(".modal.open").forEach((m) => m.classList.remove("open"));
  });
}

function mountTabs() {
  qsa("[data-tabs]").forEach((root) => {
    const head = qs(".tab-head", root);
    const buttons = qsa("[data-tab]", root);
    const panels = qsa("[data-tab-panel]", root);
    const ind = qs("[data-tab-ind]", root);
    if (!head || buttons.length === 0 || panels.length === 0) return;

    const activate = (name) => {
      buttons.forEach((b) => b.classList.toggle("active", b.dataset.tab === name));
      panels.forEach((p) => p.classList.toggle("active", p.dataset.tabPanel === name));
      const activeBtn = buttons.find((b) => b.dataset.tab === name) || buttons[0];
      if (ind && activeBtn) {
        const r1 = head.getBoundingClientRect();
        const r2 = activeBtn.getBoundingClientRect();
        ind.style.width = `${r2.width}px`;
        ind.style.transform = `translateX(${r2.left - r1.left}px)`;
      }
    };

    buttons.forEach((b) => b.addEventListener("click", () => activate(b.dataset.tab)));
    setTimeout(() => activate(buttons.find((b) => b.classList.contains("active"))?.dataset.tab || buttons[0].dataset.tab), 0);

    const form = qs("form[data-unsaved]", root);
    const banner = qs("[data-unsaved-banner]", root);
    if (form && banner) {
      let dirty = false;
      const show = () => banner.classList.toggle("show", dirty);
      form.addEventListener("input", () => {
        dirty = true;
        show();
      });
      form.addEventListener("submit", () => {
        dirty = false;
        show();
      });
    }

    qsa("[data-reveal-toggle]", root).forEach((btn) => {
      const sel = btn.dataset.revealToggle;
      const target = sel ? qs(sel, root) : null;
      if (!target) return;
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        target.classList.toggle("open");
      });
    });
  });
}

function mountConfetti() {
  const el = qs("[data-confetti]");
  if (!el) return;
  const host = document.createElement("div");
  host.className = "confetti";
  document.body.appendChild(host);
  for (let i = 0; i < 26; i++) {
    const p = document.createElement("i");
    const x = (Math.random() * 2 - 1) * 220;
    p.style.left = `${50 + (Math.random() * 30 - 15)}%`;
    p.style.setProperty("--x", `${x}px`);
    p.style.top = `${Math.random() * 10}px`;
    p.style.background = "linear-gradient(135deg,#00BFA5,#00BFA5)";
    host.appendChild(p);
  }
  setTimeout(() => host.remove(), 1100);
}

function mountTypewriter() {
  const should = document.body.dataset.firstLogin === "1";
  const nodes = qsa("[data-typewriter], [data-typewriter-force]");
  if (!should && nodes.every((n) => !n.hasAttribute("data-typewriter-force"))) return;
  nodes.forEach((el) => {
    if (!should && !el.hasAttribute("data-typewriter-force")) return;
    const full = el.dataset.typewriter || el.textContent || "";
    el.textContent = "";
    let i = 0;
    const tick = () => {
      i++;
      el.textContent = full.slice(0, i);
      if (i < full.length) {
        setTimeout(tick, 24);
      }
    };
    setTimeout(tick, 160);
  });
}

function mountToggleSync() {
  qsa("label").forEach((lab) => {
    const cb = qs('input[type="checkbox"]', lab);
    const pill = qs(".toggle", lab);
    if (!cb || !pill) return;
    const sync = () => {
      pill.classList.toggle("on", cb.checked);
      pill.classList.toggle("off", !cb.checked);
    };
    cb.addEventListener("change", sync);
    sync();
  });
}

document.addEventListener("DOMContentLoaded", () => {
  mountFlashToasts();
  mountPageTransitions();
  mountNavbar();
  mountRevealWords();
  mountObservers();
  mountStaggers();
  mountCounters();
  mountSlider();
  mountBackToTop();
  mountDropdowns();
  mountSidebar();
  mountAuthForms();
  mountWizard();
  mountFilterSwap();
  mountNoticeActions();
  mountAdminCases();
  mountModals();
  mountTabs();
  mountToggleSync();
  mountConfetti();
  mountTypewriter();

  qsa(".btn-shimmer").forEach((b) => b.classList.add("is-shimmering"));
});
