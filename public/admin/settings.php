<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/bootstrap.php';

auth_require('admin');

$settings = storage_read_json('settings.json', [
    'dark_mode' => true,
    'email_notifications' => true,
    'sms_notifications' => false,
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings['dark_mode'] = ((string)($_POST['dark_mode'] ?? '0')) === '1';
    $settings['email_notifications'] = ((string)($_POST['email_notifications'] ?? '0')) === '1';
    $settings['sms_notifications'] = ((string)($_POST['sms_notifications'] ?? '0')) === '1';
    storage_write_json('settings.json', $settings);
    flash_set('success', 'Settings saved.');
    redirect('/admin/settings.php?saved=1');
}

$saved = (string)($_GET['saved'] ?? '') === '1';

render_page('Settings', function () use ($settings, $saved): void {
    ?>
    <?php if ($saved): ?>
      <div class="panel flash-green" data-anim="fade-up" style="margin-bottom:14px">Saved ✓</div>
    <?php endif; ?>

    <div class="tabs" data-tabs>
      <div class="tab-head">
        <div class="tab-ind" data-tab-ind aria-hidden="true"></div>
        <button class="tab-btn active" type="button" data-tab="general">General</button>
        <button class="tab-btn" type="button" data-tab="notifications">Notifications</button>
        <button class="tab-btn" type="button" data-tab="security">Security</button>
      </div>
      <div class="tab-body">
        <div class="unsaved" data-unsaved-banner>Unsaved changes</div>

        <form method="post" data-unsaved data-loading>
          <section class="tab-panel active" data-tab-panel="general">
            <div style="font-weight:900">Theme</div>
            <div style="margin-top:10px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
              <div>
                <div style="font-weight:900">Dark mode</div>
                <div style="margin-top:6px;color:var(--muted);line-height:1.6">Full-page color morph via CSS variables in production.</div>
              </div>
              <label style="display:flex;align-items:center;gap:10px">
                <input type="hidden" name="dark_mode" value="0">
                <input type="checkbox" name="dark_mode" value="1"<?= ($settings['dark_mode'] ?? true) ? ' checked' : '' ?> style="display:none">
                <span class="toggle<?= ($settings['dark_mode'] ?? true) ? ' on' : ' off' ?>" aria-hidden="true"></span>
              </label>
            </div>
          </section>

          <section class="tab-panel" data-tab-panel="notifications">
            <div style="font-weight:900">Notification preferences</div>
            <div style="margin-top:12px;display:grid;gap:12px">
              <div class="panel">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                  <div>
                    <div style="font-weight:900">Email notifications</div>
                    <div style="margin-top:6px;color:var(--muted);line-height:1.6">Smooth pill slide with color transition.</div>
                  </div>
                  <label style="display:flex;align-items:center;gap:10px">
                    <input type="hidden" name="email_notifications" value="0">
                    <input type="checkbox" name="email_notifications" value="1"<?= ($settings['email_notifications'] ?? true) ? ' checked' : '' ?> style="display:none">
                    <span class="toggle<?= ($settings['email_notifications'] ?? true) ? ' on' : ' off' ?>" aria-hidden="true"></span>
                  </label>
                </div>
              </div>
              <div class="panel">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                  <div>
                    <div style="font-weight:900">SMS notifications</div>
                    <div style="margin-top:6px;color:var(--muted);line-height:1.6">Disabled by default.</div>
                  </div>
                  <label style="display:flex;align-items:center;gap:10px">
                    <input type="hidden" name="sms_notifications" value="0">
                    <input type="checkbox" name="sms_notifications" value="1"<?= ($settings['sms_notifications'] ?? false) ? ' checked' : '' ?> style="display:none">
                    <span class="toggle<?= ($settings['sms_notifications'] ?? false) ? ' on' : ' off' ?>" aria-hidden="true"></span>
                  </label>
                </div>
              </div>
            </div>
          </section>

          <section class="tab-panel" data-tab-panel="security">
            <div style="font-weight:900">Password</div>
            <div style="margin-top:10px;color:var(--muted);line-height:1.6">Fields slide down reveal when needed.</div>
            <div style="margin-top:12px">
              <a class="btn btn-ghost" href="#" data-reveal-toggle="#pw-fields">Change Password</a>
            </div>
            <div class="reveal" id="pw-fields" style="margin-top:12px">
              <div class="row">
                <div class="field">
                  <label for="pw1">New password</label>
                  <input class="input" id="pw1" type="password" placeholder="••••••••">
                </div>
                <div class="field">
                  <label for="pw2">Confirm</label>
                  <input class="input" id="pw2" type="password" placeholder="••••••••">
                </div>
              </div>
              <div style="margin-top:10px;color:var(--muted);font-weight:800;font-size:12px">Demo only: fields are UI/interaction scaffolding.</div>
            </div>
          </section>

          <div style="margin-top:14px;display:flex;justify-content:flex-end">
            <button class="btn btn-primary" type="submit" data-loading-btn>
              <span class="btn-text">Save changes</span>
              <span class="spinner" aria-hidden="true" style="display:none"></span>
            </button>
          </div>
        </form>
      </div>
    </div>
    <?php
}, ['layout' => 'admin', 'pageId' => 'admin-settings']);

