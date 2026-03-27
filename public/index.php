<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

render_page('Swiftly Resolve', function (): void {
    ?>
    <main>
      <section class="hero" id="top">
        <div class="container hero-inner hero-exit">
          <div>
            <h1 class="hero-title reveal-words" data-reveal-words>Resolve disputes faster with motion-precise clarity.</h1>
            <p class="hero-sub" data-anim="fade-up" style="transition-delay:300ms">
              Professional case handling, transparent status updates, and a client experience designed to feel effortless.
            </p>
            <div class="hero-ctas" data-anim="fade-up" style="transition-delay:500ms">
              <a class="btn btn-primary btn-shimmer" href="<?= h(url('/user/submit-case.php')) ?>">Submit a Case</a>
              <a class="btn btn-ghost" href="#how-it-works">How It Works</a>
            </div>
            <div class="stats-strip" data-anim="fade-up" style="transition-delay:650ms">
              <div class="stat">
                <div class="stat-num" data-count="1200">0</div>
                <div class="stat-lbl">Cases reviewed</div>
              </div>
              <div class="stat">
                <div class="stat-num" data-count="92" data-format="pct">0%</div>
                <div class="stat-lbl">Client satisfaction</div>
              </div>
              <div class="stat">
                <div class="stat-num" data-count="48">0</div>
                <div class="stat-lbl">Avg. hours to first response</div>
              </div>
              <div class="stat">
                <div class="stat-num" data-count="3200">0</div>
                <div class="stat-lbl">Documents processed</div>
              </div>
            </div>
          </div>
          <svg class="hero-emblem" viewBox="0 0 200 200" aria-hidden="true">
            <defs>
              <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#00BFA5"/>
                <stop offset="1" stop-color="#00BFA5"/>
              </linearGradient>
            </defs>
            <circle cx="100" cy="100" r="84" fill="none" stroke="url(#g)" stroke-width="5" opacity=".9"/>
            <path d="M70 85h60l-9 14H79l-9-14zm15 18h30v10H85v-10zm7 10h16l7 35H85l7-35z" fill="url(#g)" opacity=".9"/>
            <path d="M65 72c12-18 58-18 70 0" fill="none" stroke="url(#g)" stroke-width="5" stroke-linecap="round" opacity=".9"/>
          </svg>
        </div>
      </section>

      <section class="section" id="services">
        <div class="container">
          <div data-anim="fade-up">
            <h2 class="section-title"><span class="title-underline">Services</span></h2>
            <p class="section-kicker">From submission to resolution, every step is structured, visible, and designed for speed.</p>
          </div>
          <div class="cards" style="margin-top:22px">
            <?php
            $serviceIcons = [
                'intake' => '<svg viewBox="0 0 24 24"><path d="M7 6V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1"/><path d="M6 6h12v15a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V6z"/><path d="M9 11h6M9 15h6"/></svg>',
                'mediation' => '<svg viewBox="0 0 24 24"><path d="M4 12a4 4 0 0 1 4-4h1"/><path d="M20 12a4 4 0 0 0-4-4h-1"/><path d="M8 8v8"/><path d="M16 8v8"/><path d="M9 12h6"/></svg>',
                'review' => '<svg viewBox="0 0 24 24"><path d="M12 2l7 4v6c0 5-3 9-7 10-4-1-7-5-7-10V6l7-4z"/><path d="M9 12l2 2 4-4"/></svg>',
                'updates' => '<svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 7h18s-3 0-3-7"/><path d="M10 19a2 2 0 0 0 4 0"/></svg>',
            ];
            $services = [
                ['title' => 'Case Intake', 'desc' => 'Structured submission with guided steps and document handling.', 'icon' => 'intake'],
                ['title' => 'Mediation Support', 'desc' => 'Clear milestones, messaging, and evidence tracking.', 'icon' => 'mediation'],
                ['title' => 'Resolution Review', 'desc' => 'Status-driven workflow with audit-ready timelines.', 'icon' => 'review'],
                ['title' => 'Client Updates', 'desc' => 'Notifications, summaries, and professional reporting.', 'icon' => 'updates'],
            ];
            foreach ($services as $i => $s): ?>
              <div class="card card-stagger" data-anim="fade-up" style="transition-delay:<?= h((string)($i * 100)) ?>ms">
                <div class="card-ic" aria-hidden="true"><?= $serviceIcons[(string)($s['icon'] ?? '')] ?? '' ?></div>
                <h3><?= h($s['title']) ?></h3>
                <p><?= h($s['desc']) ?></p>
                <a class="learn" href="<?= h(url('/register.php')) ?>">Learn More <span class="arr" aria-hidden="true">→</span></a>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="section" id="how-it-works">
        <div class="container">
          <div data-anim="fade-up">
            <h2 class="section-title"><span class="title-underline">How It Works</span></h2>
            <p class="section-kicker">A 5-step process that keeps everyone aligned from the first upload to final outcome.</p>
          </div>
          <div class="timeline" data-anim="fade-up" style="transition-delay:120ms">
            <div class="timeline-top">
              <svg class="timeline-svg" viewBox="0 0 900 28" preserveAspectRatio="none" aria-hidden="true">
                <path d="M10 14 C 180 14, 180 14, 350 14 S 520 14, 690 14 S 860 14, 890 14" stroke-dasharray="8 10" />
              </svg>
            </div>
            <div class="steps">
              <?php
              $steps = ['Submit', 'Review', 'Mediation', 'Decision', 'Resolved'];
              foreach ($steps as $i => $label): ?>
                <div class="step" style="transition-delay:<?= h((string)(220 + $i * 90)) ?>ms">
                  <div class="ring" aria-hidden="true"></div>
                  <div class="step-circle" style="animation-delay:<?= h((string)(240 + $i * 90)) ?>ms"><?= h((string)($i + 1)) ?></div>
                  <div class="step-lbl" style="transition-delay:<?= h((string)(340 + $i * 90)) ?>ms"><?= h($label) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>

      <section class="section" id="why-us">
        <div class="container">
          <div class="why-head" data-anim="fade-up">
            <h2 class="section-title"><span class="title-underline">Why Choose Us</span></h2>
            <p class="section-kicker">Built for accountable casework — clear ownership, visible progress, and audit-ready records.</p>
          </div>

          <div class="why-grid">
            <div class="why-card why-card-main" data-anim="slide-left">
              <div class="why-features">
                <div class="why-feature">
                  <div class="why-ic" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M4 8h16M7 8V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/><path d="M6 8v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V8"/></svg>
                  </div>
                  <div>
                    <h3>Role-based dashboards</h3>
                    <p>Clients and staff see the right information at the right time.</p>
                  </div>
                </div>

                <div class="why-feature">
                  <div class="why-ic" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M7 12l3 3 7-7"/><path d="M21 12a9 9 0 1 1-9-9 9 9 0 0 1 9 9z"/></svg>
                  </div>
                  <div>
                    <h3>Status-driven workflow</h3>
                    <p>Every case moves through clear states with timestamped updates.</p>
                  </div>
                </div>

                <div class="why-feature">
                  <div class="why-ic" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/><path d="M7 8h10M7 12h7"/></svg>
                  </div>
                  <div>
                    <h3>Fast communication</h3>
                    <p>Messages and documents stay attached to the case history.</p>
                  </div>
                </div>

                <div class="why-feature">
                  <div class="why-ic" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M7 3h10v18H7z"/><path d="M9 7h6M9 11h6M9 15h4"/></svg>
                  </div>
                  <div>
                    <h3>Professional outputs</h3>
                    <p>Summaries and reporting designed for review and record-keeping.</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="why-card why-card-side" data-anim="slide-right">
              <div class="why-side-top">
                <div class="why-pill">Experience</div>
                <h3>Calm by default</h3>
                <p>Clean layouts, consistent spacing, and purposeful motion to keep users oriented.</p>
              </div>
              <ul class="why-side-list">
                <li><span class="why-dot" aria-hidden="true"></span>Readable tables and clear status chips</li>
                <li><span class="why-dot" aria-hidden="true"></span>Subtle transitions that confirm actions</li>
                <li><span class="why-dot" aria-hidden="true"></span>Responsive dashboards that work on mobile</li>
              </ul>
              <div class="why-side-actions">
                <a class="btn btn-primary" href="<?= h(url('/login.php')) ?>">Explore the dashboard</a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section" id="industries">
        <div class="container">
          <div data-anim="fade-up">
            <h2 class="section-title"><span class="title-underline">Industries</span></h2>
            <p class="section-kicker">Built to adapt to workflows across regulated and customer-facing environments.</p>
          </div>
          <div class="tiles">
            <?php
            $industryIcons = [
                'finance' => '<svg viewBox="0 0 24 24"><path d="M4 10h16"/><path d="M6 10V7l6-3 6 3v3"/><path d="M6 10v10"/><path d="M10 10v10"/><path d="M14 10v10"/><path d="M18 10v10"/><path d="M4 20h16"/></svg>',
                'insurance' => '<svg viewBox="0 0 24 24"><path d="M12 2l7 4v6c0 5-3 9-7 10-4-1-7-5-7-10V6l7-4z"/><path d="M9 12l2 2 4-4"/></svg>',
                'healthcare' => '<svg viewBox="0 0 24 24"><path d="M12 21s-7-4.4-9.5-8.7C.6 8.7 2.7 5.5 6 5.5c1.8 0 3.2 1 4 2.2.8-1.2 2.2-2.2 4-2.2 3.3 0 5.4 3.2 3.5 6.8C19 16.6 12 21 12 21z"/><path d="M12 9v6"/><path d="M9 12h6"/></svg>',
                'retail' => '<svg viewBox="0 0 24 24"><path d="M6 7l1-3h10l1 3"/><path d="M4 7h16l-1 14H5L4 7z"/><path d="M9 11v-1a3 3 0 0 1 6 0v1"/></svg>',
                'logistics' => '<svg viewBox="0 0 24 24"><path d="M3 7h11v10H3z"/><path d="M14 10h4l3 3v4h-7v-7z"/><path d="M7 19a2 2 0 1 0 0 .1"/><path d="M18 19a2 2 0 1 0 0 .1"/></svg>',
                'services' => '<svg viewBox="0 0 24 24"><path d="M7 6V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1"/><path d="M4 6h16v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6z"/><path d="M9 11h6"/><path d="M9 15h6"/></svg>',
                'property' => '<svg viewBox="0 0 24 24"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 10v11h14V10"/><path d="M10 21v-6h4v6"/></svg>',
                'education' => '<svg viewBox="0 0 24 24"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M21 10v6"/><path d="M6 11v5c0 1 3 3 6 3s6-2 6-3v-5"/></svg>',
                'hospitality' => '<svg viewBox="0 0 24 24"><path d="M4 11h16"/><path d="M6 11V9a3 3 0 0 1 3-3h6a3 3 0 0 1 3 3v2"/><path d="M6 15v-4"/><path d="M18 15v-4"/><path d="M5 18h14"/></svg>',
                'utilities' => '<svg viewBox="0 0 24 24"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg>',
                'manufacturing' => '<svg viewBox="0 0 24 24"><path d="M3 21V10l6 3V10l6 3V10l6 3v8H3z"/><path d="M6 21v-4h4v4"/><path d="M14 21v-6h4v6"/></svg>',
                'public' => '<svg viewBox="0 0 24 24"><path d="M4 10h16"/><path d="M12 3l8 5H4l8-5z"/><path d="M6 10v10"/><path d="M10 10v10"/><path d="M14 10v10"/><path d="M18 10v10"/><path d="M4 20h16"/></svg>',
            ];
            $industries = [
                ['label' => 'Finance', 'icon' => 'finance'],
                ['label' => 'Insurance', 'icon' => 'insurance'],
                ['label' => 'Healthcare', 'icon' => 'healthcare'],
                ['label' => 'Retail', 'icon' => 'retail'],
                ['label' => 'Logistics', 'icon' => 'logistics'],
                ['label' => 'Professional Services', 'icon' => 'services'],
                ['label' => 'Property', 'icon' => 'property'],
                ['label' => 'Education', 'icon' => 'education'],
                ['label' => 'Hospitality', 'icon' => 'hospitality'],
                ['label' => 'Utilities', 'icon' => 'utilities'],
                ['label' => 'Manufacturing', 'icon' => 'manufacturing'],
                ['label' => 'Public Sector', 'icon' => 'public'],
            ];
            foreach ($industries as $i => $ind): ?>
              <div class="tile" style="transition-delay:<?= h((string)($i * 90)) ?>ms">
                <div class="tile-ic" aria-hidden="true"><?= $industryIcons[(string)($ind['icon'] ?? '')] ?? '' ?></div>
                <div class="tile-lbl"><?= h((string)($ind['label'] ?? '')) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="section" id="testimonials">
        <div class="container">
          <div data-anim="fade-up">
            <h2 class="section-title"><span class="title-underline">Testimonials</span></h2>
            <p class="section-kicker">A slider with cross-fade transitions, pause-on-hover, and touch swipe support.</p>
          </div>
          <div class="slider" data-slider data-anim="fade-up" style="transition-delay:120ms">
            <div class="slides">
              <?php
              $slides = [
                  ['q' => 'The workflow made our dispute intake feel controlled and professional from minute one.', 'w' => 'Operations Lead, UK'],
                  ['q' => 'Clear steps, clear status, and the UI feedback is exactly what clients expect.', 'w' => 'Client Success Manager'],
                  ['q' => 'Fast to use, easy to audit, and the small motion cues keep users oriented.', 'w' => 'Compliance Officer'],
              ];
              foreach ($slides as $i => $s): ?>
                <div class="slide<?= $i === 0 ? ' is-active' : '' ?>" data-slide>
                  <p class="quote">“<?= h($s['q']) ?>”</p>
                  <div class="who"><?= h($s['w']) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="slider-controls">
              <div class="dots">
                <?php foreach ($slides as $i => $_): ?>
                  <button class="dot<?= $i === 0 ? ' is-active' : '' ?>" type="button" data-dot aria-label="Go to slide <?= h((string)($i + 1)) ?>"></button>
                <?php endforeach; ?>
              </div>
              <div class="arrows">
                <button class="icon-btn" type="button" data-prev aria-label="Previous">←</button>
                <button class="icon-btn" type="button" data-next aria-label="Next">→</button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="cta-banner" data-anim="fade-up">
            <div class="cta-copy">
              <h2>Ready to submit your first case?</h2>
              <p>Start in minutes with a guided form and instant progress visibility.</p>
            </div>
            <a class="btn btn-primary pulse-ring idle btn-gold-hover" href="<?= h(url('/register.php')) ?>">Get Started</a>
          </div>
        </div>
      </section>

      <footer class="site-footer">
        <div class="container footer-grid">
          <div class="footer-card" data-anim="fade-up">
            <div class="brand">
              <span class="brand-mark" aria-hidden="true"></span>
              <span class="brand-text">Swiftly Resolve</span>
            </div>
            <p style="margin:10px 0 0;line-height:1.6;color:var(--muted)">Secure case intake, tracking, and client updates.</p>
            <div class="socials">
              <a class="social" href="#" aria-label="LinkedIn">in</a>
              <a class="social" href="#" aria-label="X">x</a>
              <a class="social" href="#" aria-label="Email">@</a>
            </div>
          </div>
          <div class="footer-card" data-anim="fade-up" style="transition-delay:80ms">
            <div style="font-weight:900">Quick Links</div>
            <div class="footer-links">
              <a href="#services">Services</a>
              <a href="#how-it-works">How It Works</a>
              <a href="#industries">Industries</a>
              <a href="#testimonials">Testimonials</a>
            </div>
          </div>
          <div class="footer-card" data-anim="fade-up" style="transition-delay:160ms">
            <div style="font-weight:900">Account</div>
            <div class="footer-links">
              <a href="<?= h(url('/login.php')) ?>">Login</a>
              <a href="<?= h(url('/register.php')) ?>">Register</a>
              <a href="<?= h(url('/user/dashboard.php')) ?>">User Dashboard</a>
              <a href="<?= h(url('/admin/dashboard.php')) ?>">Admin Dashboard</a>
            </div>
          </div>
        </div>
      </footer>
    </main>
    <?php
}, ['layout' => 'public', 'pageId' => 'home']);
