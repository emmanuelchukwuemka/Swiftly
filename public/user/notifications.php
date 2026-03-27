<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/bootstrap.php';

auth_require('user');
$user = auth_user();
$uid = (string)($user['id'] ?? '');

$action = (string)($_GET['action'] ?? '');
$nid = (string)($_GET['id'] ?? '');

if ($action === 'mark_read' && $nid !== '') {
    notifications_mark_read($uid, $nid);
    flash_set('success', 'Marked as read.');
    redirect('/user/notifications.php');
}
if ($action === 'mark_all') {
    notifications_mark_all_read($uid);
    flash_set('success', 'All notifications marked as read.');
    redirect('/user/notifications.php');
}
if ($action === 'delete' && $nid !== '') {
    notifications_delete($uid, $nid);
    flash_set('success', 'Notification deleted.');
    redirect('/user/notifications.php');
}

$items = notifications_for_user($uid);

render_page('Notifications', function () use ($items): void {
    ?>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:12px;flex-wrap:wrap">
      <div>
        <div style="font-weight:900;font-size:16px">Notifications</div>
        <div style="margin-top:6px;color:var(--muted);line-height:1.6">Unread items show a soft pulsing gold border.</div>
      </div>
      <a class="btn btn-ghost" href="<?= h(url('/user/notifications.php?action=mark_all')) ?>">Mark all read</a>
    </div>

    <div class="notices" data-anim="fade-up" style="transition-delay:120ms">
      <?php foreach ($items as $n): ?>
        <?php
        $read = ($n['read'] ?? false) === true;
        ?>
        <div class="notice<?= $read ? ' read' : ' unread' ?>" data-notice>
          <div>
            <div style="font-weight:900"><?= h((string)($n['text'] ?? '')) ?></div>
            <div style="margin-top:6px;color:var(--muted);font-weight:800;font-size:12px"><?= h(date('M j, Y g:ia', strtotime((string)($n['created_at'] ?? 'now')))) ?></div>
          </div>
          <div class="notice-actions">
            <?php if (!$read): ?>
              <a href="<?= h(url('/user/notifications.php?action=mark_read&id=' . urlencode((string)($n['id'] ?? '')))) ?>">
                <button class="mini-btn" type="button" data-notice-action="read">Mark read</button>
              </a>
            <?php endif; ?>
            <a href="<?= h(url('/user/notifications.php?action=delete&id=' . urlencode((string)($n['id'] ?? '')))) ?>">
              <button class="mini-btn danger" type="button" data-notice-action="delete">Delete</button>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if ($items === []): ?>
        <div class="notice read" data-notice>
          <div style="font-weight:900;color:var(--muted)">No notifications.</div>
        </div>
      <?php endif; ?>
    </div>
    <?php
}, ['layout' => 'user', 'pageId' => 'notifications']);

