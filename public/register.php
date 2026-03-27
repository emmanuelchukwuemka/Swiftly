<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

$errors = [];
$shake = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = (string)($_POST['name'] ?? '');
    $email = (string)($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');
    $terms = (string)($_POST['terms'] ?? '');

    if (trim($name) === '') {
        $errors['name'] = 'Name is required.';
    }
    if (trim($email) === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Valid email is required.';
    }
    if (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters.';
    }
    $score = 0;
    $score += strlen($password) >= 8 ? 1 : 0;
    $score += (preg_match('/[A-Z]/', $password) && preg_match('/[a-z]/', $password)) ? 1 : 0;
    $score += preg_match('/\d/', $password) ? 1 : 0;
    $score += preg_match('/[^A-Za-z0-9]/', $password) ? 1 : 0;
    if ($score < 2) {
        $errors['password'] ??= 'Password strength is too weak.';
    }
    if ($confirm === '' || $confirm !== $password) {
        $errors['confirm_password'] = 'Passwords must match.';
    }
    if ($terms !== '1') {
        $errors['terms'] = 'You must accept the terms.';
    }

    if ($errors === []) {
        $res = auth_register($name, $email, $password);
        if (($res['ok'] ?? false) === true) {
            flash_set('success', 'Account created.');
            redirect('/user/dashboard.php');
        }
        $errors['form'] = (string)($res['error'] ?? 'Registration failed.');
        $shake = true;
    } else {
        $shake = true;
    }
}

render_page('Register', function () use ($errors, $shake): void {
    ?>
    <main class="auth-wrap">
      <div class="auth-shell" data-register>
        <section class="brand-panel" data-anim="slide-left">
          <div class="brand">
            <span class="brand-mark" aria-hidden="true"></span>
            <span class="brand-text">Swiftly Resolve</span>
          </div>
          <h2>Get started</h2>
          <p>Create your account to submit cases, upload documents, and receive status updates with precision feedback.</p>
          <div style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap">
            <a class="btn btn-ghost" href="<?= h(url('/index.php')) ?>">Back to site</a>
            <a class="btn btn-primary" href="<?= h(url('/login.php')) ?>">I have an account</a>
          </div>
        </section>

        <section class="auth-card<?= $shake ? ' shake' : '' ?>" data-anim="slide-right"<?= $shake ? ' data-shake-on-load' : '' ?>>
          <h1>Register</h1>
          <div class="muted">Passwords require at least fair strength and must match in real time.</div>
          <?php if (isset($errors['form'])): ?>
            <div style="margin-top:12px;color:#00BFA5;font-weight:900"><?= h($errors['form']) ?></div>
          <?php endif; ?>

          <form class="form" method="post" data-loading>
            <div class="field<?= isset($errors['name']) ? ' error' : '' ?>">
              <label for="name">Full name</label>
              <input class="input" id="name" name="name" type="text" autocomplete="name" value="<?= h((string)($_POST['name'] ?? '')) ?>" required>
              <span class="xmark" aria-hidden="true">!</span>
              <span class="checkmark" aria-hidden="true">✓</span>
              <?php if (isset($errors['name'])): ?><div class="err"><?= h($errors['name']) ?></div><?php endif; ?>
            </div>

            <div class="field<?= isset($errors['email']) ? ' error' : '' ?>">
              <label for="email">Email</label>
              <input class="input" id="email" name="email" type="email" autocomplete="email" value="<?= h((string)($_POST['email'] ?? '')) ?>" required>
              <span class="xmark" aria-hidden="true">!</span>
              <span class="checkmark" aria-hidden="true">✓</span>
              <?php if (isset($errors['email'])): ?><div class="err"><?= h($errors['email']) ?></div><?php endif; ?>
            </div>

            <div class="row">
              <div class="field<?= isset($errors['password']) ? ' error' : '' ?>">
                <label for="password">Password</label>
                <input class="input" id="password" name="password" type="password" autocomplete="new-password" required data-pw>
                <button class="pw-toggle" type="button" aria-label="Toggle password" data-password-toggle="#password"></button>
                <span class="xmark" aria-hidden="true">!</span>
                <span class="checkmark" aria-hidden="true">✓</span>
                <div class="strength"><span data-strength-bar></span></div>
                <div class="strength-label" data-strength-label>Weak</div>
                <?php if (isset($errors['password'])): ?><div class="err"><?= h($errors['password']) ?></div><?php endif; ?>
              </div>

              <div class="field<?= isset($errors['confirm_password']) ? ' error' : '' ?>">
                <label for="confirm_password">Confirm</label>
                <input class="input" id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required data-confirm>
                <span class="xmark" aria-hidden="true">!</span>
                <span class="checkmark" aria-hidden="true">✓</span>
                <?php if (isset($errors['confirm_password'])): ?><div class="err"><?= h($errors['confirm_password']) ?></div><?php endif; ?>
              </div>
            </div>

            <label class="check">
              <input type="checkbox" name="terms" value="1"<?= (($_POST['terms'] ?? '') === '1') ? ' checked' : '' ?>>
              <span class="check-box" aria-hidden="true">
                <svg viewBox="0 0 18 18"><path d="M4 9.5l3 3.2 7-8"/></svg>
              </span>
              <span>I agree to the terms</span>
            </label>
            <?php if (isset($errors['terms'])): ?><div class="err" style="margin-top:-6px"><?= h($errors['terms']) ?></div><?php endif; ?>

            <button class="btn btn-primary" type="submit" data-loading-btn data-submit disabled>
              <span class="btn-text">Create Account</span>
              <span class="spinner" aria-hidden="true" style="display:none"></span>
            </button>
          </form>
        </section>
      </div>
    </main>
    <?php
}, ['layout' => 'public', 'pageId' => 'register']);
