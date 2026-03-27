<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

$errors = [];
$shake = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = (string)($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if (trim($email) === '') {
        $errors['email'] = 'Email is required.';
    }
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    }

    if ($errors === []) {
        if (auth_login($email, $password)) {
            $user = auth_user();
            flash_set('success', 'Welcome back.');
            if (($user['role'] ?? '') === 'admin') {
                redirect('/admin/dashboard.php');
            }
            redirect('/user/dashboard.php');
        }
        $errors['form'] = 'Invalid email or password.';
        $shake = true;
    } else {
        $shake = true;
    }
}

render_page('Login', function () use ($errors, $shake): void {
    ?>
    <main class="auth-wrap">
      <div class="auth-shell">
        <section class="brand-panel" data-anim="slide-left">
          <div class="brand">
            <span class="brand-mark" aria-hidden="true"></span>
            <span class="brand-text">Swiftly Resolve</span>
          </div>
          <h2>Welcome back</h2>
          <p>Log in to review cases, send updates, and stay aligned with every next step.</p>
          <div style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap">
            <a class="btn btn-ghost" href="<?= h(url('/index.php')) ?>">Back to site</a>
            <a class="btn btn-primary" href="<?= h(url('/register.php')) ?>">Create account</a>
          </div>
        </section>

        <section class="auth-card<?= $shake ? ' shake' : '' ?>" data-anim="slide-right"<?= $shake ? ' data-shake-on-load' : '' ?>>
          <h1>Login</h1>
          <div class="muted">Use demo accounts: user@swiftlyresolve.test / User123! or admin@swiftlyresolve.test / Admin123!</div>
          <?php if (isset($errors['form'])): ?>
            <div style="margin-top:12px;color:#00BFA5;font-weight:900"><?= h($errors['form']) ?></div>
          <?php endif; ?>

          <form class="form" method="post" data-loading>
            <div class="field<?= isset($errors['email']) ? ' error' : '' ?>">
              <label for="email">Email</label>
              <input class="input" id="email" name="email" type="email" autocomplete="email" value="<?= h((string)($_POST['email'] ?? '')) ?>" required>
              <span class="xmark" aria-hidden="true">!</span>
              <?php if (isset($errors['email'])): ?><div class="err"><?= h($errors['email']) ?></div><?php endif; ?>
            </div>

            <div class="field<?= isset($errors['password']) ? ' error' : '' ?>">
              <label for="password">Password</label>
              <input class="input" id="password" name="password" type="password" autocomplete="current-password" required>
              <button class="pw-toggle" type="button" aria-label="Toggle password" data-password-toggle="#password"></button>
              <span class="xmark" aria-hidden="true">!</span>
              <?php if (isset($errors['password'])): ?><div class="err"><?= h($errors['password']) ?></div><?php endif; ?>
            </div>

            <button class="btn btn-primary" type="submit" data-loading-btn>
              <span class="btn-text">Sign In</span>
              <span class="spinner" aria-hidden="true" style="display:none"></span>
            </button>
          </form>
        </section>
      </div>
    </main>
    <?php
}, ['layout' => 'public', 'pageId' => 'login']);
