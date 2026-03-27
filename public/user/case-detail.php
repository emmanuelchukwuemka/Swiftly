<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/bootstrap.php';

auth_require('user');
$user = auth_user();

$id = (string)($_GET['id'] ?? '');
$case = $id !== '' ? case_find($id) : null;
if ($case === null || (string)($case['user_id'] ?? '') !== (string)($user['id'] ?? '')) {
    flash_set('error', 'Case not found.');
    redirect('/user/my-cases.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (string)($_POST['action'] ?? '') === 'send_message') {
    $text = trim((string)($_POST['message'] ?? ''));
    if ($text !== '') {
        $case['messages'] ??= [];
        $case['messages'][] = ['at' => date(DATE_ATOM), 'by' => 'client', 'text' => $text];
        $case['updated_at'] = date(DATE_ATOM);
        case_save($case);
        flash_set('success', 'Message sent.');
        redirect('/user/case-detail.php?id=' . urlencode($id) . '&sent=1');
    }
    flash_set('error', 'Message cannot be empty.');
    redirect('/user/case-detail.php?id=' . urlencode($id));
}

$sent = (string)($_GET['sent'] ?? '') === '1';
$confetti = (string)($_GET['confetti'] ?? '') === '1';

render_page('Case Detail', function () use ($case, $sent, $confetti): void {
    $status = (string)($case['status'] ?? 'Submitted');
    $cls = 'status';
    if ($status === 'Under Review') $cls .= ' review pulse';
    elseif ($status === 'In Progress') $cls .= ' progress pulse';
    elseif ($status === 'Resolved') $cls .= ' resolved';
    elseif ($status === 'Urgent') $cls .= ' urgent pulse';
    else $cls .= ' review';
    ?>
    <?php if ($confetti): ?>
      <span data-confetti hidden></span>
      <div class="panel" data-anim="fade-up" style="margin-bottom:14px">
        <div style="font-weight:900">Submission complete</div>
        <div style="margin-top:6px;color:var(--muted);font-weight:800">Your case ID:</div>
        <div style="margin-top:8px;font-size:22px;font-weight:900;color:var(--gold-2)" data-typewriter-force data-typewriter="<?= h((string)($case['id'] ?? '')) ?>"><?= h((string)($case['id'] ?? '')) ?></div>
      </div>
    <?php endif; ?>

    <div class="case-head" data-anim="fade-up">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <div>
          <div style="color:var(--muted);font-weight:900"><?= h((string)($case['id'] ?? '')) ?></div>
          <div style="margin-top:6px;font-weight:900;font-size:18px"><?= h((string)($case['title'] ?? '')) ?></div>
          <div style="margin-top:8px;color:var(--muted);font-weight:800">Industry: <?= h((string)($case['industry'] ?? '')) ?></div>
        </div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
          <span class="<?= h($cls) ?>"><?= h($status) ?></span>
          <a class="btn btn-ghost" href="<?= h(url('/user/my-cases.php')) ?>">Back</a>
        </div>
      </div>
    </div>

    <div class="vtime" data-anim="fade-up" style="transition-delay:120ms">
      <div style="font-weight:900;margin-bottom:6px">Activity</div>
      <div data-stagger>
        <?php
        $messages = is_array($case['messages'] ?? null) ? $case['messages'] : [];
        foreach ($messages as $i => $m):
            $by = (string)($m['by'] ?? 'system');
            $text = (string)($m['text'] ?? '');
            $at = (string)($m['at'] ?? '');
            $isUnread = $by === 'staff' && $i === count($messages) - 1;
            ?>
          <div class="evt<?= $sent && $by === 'client' && $i === count($messages) - 1 ? ' new' : '' ?>" data-stagger-item>
            <div class="dot<?= $isUnread ? ' unread' : '' ?>" aria-hidden="true"></div>
            <div class="evt-body">
              <div class="evt-meta"><?= h(ucfirst($by)) ?> · <?= h(date('M j, Y g:ia', strtotime($at !== '' ? $at : 'now'))) ?></div>
              <div class="evt-text"><?= h($text) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <form class="msg-form" method="post" data-loading>
      <input type="hidden" name="action" value="send_message">
      <div class="field" style="flex:1">
        <label for="message">Send a message</label>
        <textarea class="input" id="message" name="message" rows="3" placeholder="Type your update…"></textarea>
      </div>
      <button class="btn btn-primary" type="submit" data-loading-btn style="margin-top:26px">
        <span class="btn-text">Send</span>
        <span class="spinner" aria-hidden="true" style="display:none"></span>
      </button>
    </form>

    <div class="panel" data-anim="fade-up" style="margin-top:14px;transition-delay:180ms">
      <div style="font-weight:900">Documents</div>
      <div style="margin-top:6px;color:var(--muted);line-height:1.6">Thumbnails lift on hover and reveal a download overlay.</div>
      <div class="doc-grid">
        <?php for ($i = 0; $i < 4; $i++): ?>
          <div class="doc" tabindex="0">
            <div style="font-weight:900">Document <?= h((string)($i + 1)) ?></div>
            <div style="margin-top:6px;color:var(--muted);font-weight:800;font-size:12px">PDF · 120 KB</div>
          </div>
        <?php endfor; ?>
      </div>
    </div>
    <?php
}, ['layout' => 'user', 'pageId' => 'case-detail']);

