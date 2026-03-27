<?php
declare(strict_types=1);

function render_page(string $title, callable $render, array $options = []): void
{
    $layout = (string)($options['layout'] ?? 'public');
    $user = auth_user();
    $flash = flash_all();
    $bodyClass = trim((string)($options['bodyClass'] ?? ''));
    $pageId = trim((string)($options['pageId'] ?? ''));
    $firstLogin = (bool)($options['firstLogin'] ?? false);
    $unread = $user !== null ? notifications_unread_count((string)($user['id'] ?? '')) : 0;

    $navLinks = [];
    if ($layout === 'public') {
        $navLinks = [
            ['label' => 'Home', 'href' => url('/index.php')],
            ['label' => 'Services', 'href' => url('/index.php#services')],
            ['label' => 'How It Works', 'href' => url('/index.php#how-it-works')],
            ['label' => 'Industries', 'href' => url('/index.php#industries')],
            ['label' => 'Testimonials', 'href' => url('/index.php#testimonials')],
        ];
    }

    $dashboardLinks = [];
    if ($layout === 'user') {
        $dashboardLinks = [
            ['label' => 'Dashboard', 'href' => url('/user/dashboard.php'), 'icon' => 'grid'],
            ['label' => 'Submit Case', 'href' => url('/user/submit-case.php'), 'icon' => 'plus'],
            ['label' => 'My Cases', 'href' => url('/user/my-cases.php'), 'icon' => 'table'],
            ['label' => 'Notifications', 'href' => url('/user/notifications.php'), 'icon' => 'bell'],
        ];
    }
    if ($layout === 'admin') {
        $dashboardLinks = [
            ['label' => 'Dashboard', 'href' => url('/admin/dashboard.php'), 'icon' => 'grid'],
            ['label' => 'Cases', 'href' => url('/admin/cases.php'), 'icon' => 'table'],
            ['label' => 'Users', 'href' => url('/admin/users.php'), 'icon' => 'users'],
            ['label' => 'Settings', 'href' => url('/admin/settings.php'), 'icon' => 'gear'],
        ];
    }

    header('Content-Type: text/html; charset=UTF-8');
    ?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($title) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= h(url('/assets/css/app.css')) ?>">
  <script defer src="<?= h(url('/assets/js/app.js')) ?>"></script>
</head>
<body class="<?= h($bodyClass) ?>"<?= $pageId !== '' ? ' data-page="' . h($pageId) . '"' : '' ?><?= $firstLogin ? ' data-first-login="1"' : '' ?>>
  <div class="page-transition" aria-hidden="true"></div>
  <div class="toast-host" aria-live="polite" aria-atomic="true"></div>
  <script type="application/json" id="flash-data"><?= h(json_encode($flash, JSON_UNESCAPED_SLASHES) ?: '[]') ?></script>

<?php if ($layout === 'public'): ?>
  <header class="site-header">
    <nav class="navbar" data-navbar>
      <div class="container navbar-inner">
        <a class="brand" href="<?= h(url('/index.php')) ?>">
          <span class="brand-mark" aria-hidden="true"></span>
          <span class="brand-text">Swiftly Resolve</span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" data-nav-toggle>
          <span class="nav-toggle-bars" aria-hidden="true">
            <span></span><span></span><span></span>
          </span>
        </button>
        <div class="nav-links" data-nav-links>
          <div class="nav-indicator" aria-hidden="true" data-nav-indicator></div>
          <?php foreach ($navLinks as $link): ?>
            <a class="nav-link" href="<?= h($link['href']) ?>" data-nav-link><?= h($link['label']) ?></a>
          <?php endforeach; ?>
        </div>
        <div class="nav-actions">
          <?php if ($user === null): ?>
            <a class="btn btn-ghost" href="<?= h(url('/login.php')) ?>" data-cta="login">Login</a>
            <a class="btn btn-primary" href="<?= h(url('/register.php')) ?>" data-cta="get-started">Get Started</a>
          <?php else: ?>
            <a class="btn btn-ghost" href="<?= h(($user['role'] ?? '') === 'admin' ? url('/admin/dashboard.php') : url('/user/dashboard.php')) ?>">Dashboard</a>
            <a class="btn btn-primary" href="<?= h(url('/logout.php')) ?>">Logout</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="nav-drawer" data-nav-drawer>
        <div class="container nav-drawer-inner">
          <?php foreach ($navLinks as $link): ?>
            <a class="nav-drawer-link" href="<?= h($link['href']) ?>"><?= h($link['label']) ?></a>
          <?php endforeach; ?>
          <div class="nav-drawer-actions">
            <?php if ($user === null): ?>
              <a class="btn btn-ghost" href="<?= h(url('/login.php')) ?>">Login</a>
              <a class="btn btn-primary" href="<?= h(url('/register.php')) ?>">Get Started</a>
            <?php else: ?>
              <a class="btn btn-ghost" href="<?= h(($user['role'] ?? '') === 'admin' ? url('/admin/dashboard.php') : url('/user/dashboard.php')) ?>">Dashboard</a>
              <a class="btn btn-primary" href="<?= h(url('/logout.php')) ?>">Logout</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </nav>
  </header>
<?php endif; ?>

<?php if ($layout === 'user' || $layout === 'admin'): ?>
  <div class="dashboard">
    <aside class="sidebar" data-sidebar>
      <div class="sidebar-top">
        <a class="brand brand-compact" href="<?= h(url('/index.php')) ?>">
          <span class="brand-mark" aria-hidden="true"></span>
          <span class="brand-text">Swiftly Resolve</span>
        </a>
        <button class="sidebar-toggle" type="button" aria-label="Toggle sidebar" data-sidebar-toggle>
          <span class="chev" aria-hidden="true"></span>
        </button>
      </div>
      <nav class="sidebar-nav">
        <?php foreach ($dashboardLinks as $link): ?>
          <a class="side-link" href="<?= h($link['href']) ?>" data-side-link>
            <span class="side-ic" data-ic="<?= h($link['icon']) ?>" aria-hidden="true"></span>
            <span class="side-label"><?= h($link['label']) ?></span>
            <?php if ($link['label'] === 'Notifications'): ?>
              <span class="badge" data-notification-badge<?= $unread > 0 ? '' : ' hidden' ?>><?= h((string)$unread) ?></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
        <a class="side-link side-link-logout" href="<?= h(url('/logout.php')) ?>" data-side-link>
          <span class="side-ic" data-ic="logout" aria-hidden="true"></span>
          <span class="side-label">Logout</span>
        </a>
      </nav>
    </aside>
    <main class="dash-main">
      <header class="topbar" data-topbar>
        <div class="topbar-left">
          <div class="topbar-title"><?= h($title) ?></div>
        </div>
        <div class="topbar-right">
          <button class="icon-btn" type="button" aria-label="Notifications" data-bell>
            <span class="ic-bell" aria-hidden="true"></span>
          </button>
          <div class="dropdown" data-dropdown="notifications">
            <div class="dropdown-panel" data-dropdown-panel>
              <div class="dropdown-title">Notifications</div>
              <div class="dropdown-item">New message on Case #SR-1024</div>
              <div class="dropdown-item">Status updated: Under Review</div>
              <a class="dropdown-link" href="<?= h($layout === 'admin' ? url('/admin/cases.php') : url('/user/notifications.php')) ?>">View all</a>
            </div>
          </div>
          <button class="avatar" type="button" aria-label="Account menu" data-avatar>
            <span class="avatar-circle" aria-hidden="true"><?= h(strtoupper(substr((string)($user['name'] ?? 'U'), 0, 1))) ?></span>
            <span class="avatar-name"><?= h((string)($user['name'] ?? '')) ?></span>
          </button>
          <div class="dropdown" data-dropdown="account">
            <div class="dropdown-panel" data-dropdown-panel>
              <div class="dropdown-item">Signed in as <strong><?= h((string)($user['email'] ?? '')) ?></strong></div>
              <a class="dropdown-link" href="<?= h(url('/index.php')) ?>">Public site</a>
              <a class="dropdown-link danger" href="<?= h(url('/logout.php')) ?>">Logout</a>
            </div>
          </div>
        </div>
      </header>
      <div class="dash-content">
<?php endif; ?>

<?php $render(); ?>

<?php if ($layout === 'user' || $layout === 'admin'): ?>
      </div>
    </main>
  </div>
<?php endif; ?>

  <button class="back-to-top" type="button" aria-label="Back to top" data-back-to-top hidden>
    <span aria-hidden="true">↑</span>
  </button>
</body>
</html>
<?php
}
