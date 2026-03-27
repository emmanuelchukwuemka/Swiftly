<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/bootstrap.php';

auth_require('admin');

$id = (string)($_GET['id'] ?? '');
$case = $id !== '' ? case_find($id) : null;
if ($case === null) {
    flash_set('error', 'Case not found.');
    redirect('/admin/cases.php');
}

$saved = (string)($_GET['saved'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');
    if ($action === 'update_status') {
        $status = (string)($_POST['status'] ?? '');
        if ($status !== '') {
            $case['status'] = $status;
            $case['updated_at'] = date(DATE_ATOM);
            case_save($case);
            flash_set('success', 'Status updated.');
            redirect('/admin/case-detail.php?id=' . urlencode($id) . '&saved=status');
        }
    }
    if ($action === 'save_notes') {
        $case['notes'] = (string)($_POST['notes'] ?? '');
        $case['updated_at'] = date(DATE_ATOM);
        case_save($case);
        flash_set('success', 'Notes saved.');
        redirect('/admin/case-detail.php?id=' . urlencode($id) . '&saved=notes');
    }
    if ($action === 'assign') {
        $case['assigned_to'] = (string)($_POST['assigned_to'] ?? 'Unassigned');
        $case['updated_at'] = date(DATE_ATOM);
        case_save($case);
        flash_set('success', 'Assignment updated.');
        redirect('/admin/case-detail.php?id=' . urlencode($id) . '&saved=assign');
    }
    if ($action === 'resolve') {
        $case['status'] = 'Resolved';
        $case['updated_at'] = date(DATE_ATOM);
        case_save($case);
        flash_set('success', 'Case resolved.');
        redirect('/admin/case-detail.php?id=' . urlencode($id) . '&saved=resolved&confetti=1');
    }
}

$confetti = (string)($_GET['confetti'] ?? '') === '1';

render_page('Admin Case Detail', function () use ($case, $saved, $confetti): void {
    $status = (string)($case['status'] ?? 'Submitted');
    $prio = (string)($case['priority'] ?? 'Normal');
    $cls = 'status';
    if ($status === 'Under Review') $cls .= ' review pulse';
    elseif ($status === 'In Progress') $cls .= ' progress pulse';
    elseif ($status === 'Resolved') $cls .= ' resolved';
    else $cls .= ' review';
    ?>
    <?php if ($confetti): ?><span data-confetti hidden></span><?php endif; ?>
    <div class="case-head" data-anim="fade-up">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <div>
          <div style="color:var(--muted);font-weight:900"><?= h((string)($case['id'] ?? '')) ?> · <?= h((string)($case['user_id'] ?? '')) ?></div>
          <div style="margin-top:6px;font-weight:900;font-size:18px"><?= h((string)($case['title'] ?? '')) ?></div>
          <div style="margin-top:8px;color:var(--muted);font-weight:800">Industry: <?= h((string)($case['industry'] ?? '')) ?></div>
        </div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
          <span class="<?= h($cls) ?>"><?= h($status) ?></span>
          <span class="status<?= $prio === 'Urgent' ? ' urgent pulse' : '' ?>"><?= h($prio) ?></span>
          <a class="btn btn-ghost" href="<?= h(url('/admin/cases.php')) ?>">Back</a>
        </div>
      </div>
    </div>

    <div class="panel" data-anim="fade-up" style="margin-top:14px;transition-delay:120ms">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <div style="font-weight:900">Status</div>
        <form method="post" style="display:flex;gap:10px;flex-wrap:wrap" data-loading>
          <input type="hidden" name="action" value="update_status">
          <select class="input" name="status" style="max-width:220px;padding:10px 12px;border-radius:16px">
            <?php foreach (['Submitted', 'Under Review', 'In Progress', 'Resolved'] as $opt): ?>
              <option value="<?= h($opt) ?>"<?= $opt === $status ? ' selected' : '' ?>><?= h($opt) ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-primary" type="submit" data-loading-btn>
            <span class="btn-text">Save</span>
            <span class="spinner" aria-hidden="true" style="display:none"></span>
          </button>
        </form>
      </div>
    </div>

    <div class="panel<?= $saved === 'notes' ? ' flash-green' : '' ?>" data-anim="fade-up" style="margin-top:14px;transition-delay:160ms">
      <div style="font-weight:900">Internal notes</div>
      <form method="post" style="margin-top:12px" data-loading>
        <input type="hidden" name="action" value="save_notes">
        <div class="field">
          <label for="notes">Notes</label>
          <textarea class="input" id="notes" name="notes" rows="5"><?= h((string)($case['notes'] ?? '')) ?></textarea>
        </div>
        <div style="margin-top:10px;display:flex;justify-content:flex-end">
          <button class="btn btn-primary" type="submit" data-loading-btn>
            <span class="btn-text">Save notes</span>
            <span class="spinner" aria-hidden="true" style="display:none"></span>
          </button>
        </div>
      </form>
    </div>

    <div class="panel" data-anim="fade-up" style="margin-top:14px;transition-delay:200ms">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <div style="font-weight:900">Assignment</div>
        <form method="post" style="display:flex;gap:10px;flex-wrap:wrap" data-loading>
          <input type="hidden" name="action" value="assign">
          <select class="input" name="assigned_to" style="max-width:220px;padding:10px 12px;border-radius:16px">
            <?php foreach (['Unassigned', 'Admin', 'Senior Reviewer'] as $opt): ?>
              <option value="<?= h($opt) ?>"<?= $opt === (string)($case['assigned_to'] ?? 'Unassigned') ? ' selected' : '' ?>><?= h($opt) ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-primary" type="submit" data-loading-btn>
            <span class="btn-text">Save</span>
            <span class="spinner" aria-hidden="true" style="display:none"></span>
          </button>
        </form>
      </div>
    </div>

    <div class="panel" data-anim="fade-up" style="margin-top:14px;transition-delay:240ms">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <div style="font-weight:900">Resolve action</div>
        <a class="btn btn-primary" href="#" data-modal-open="#resolve-modal">Resolve</a>
      </div>
    </div>

    <div class="modal" id="resolve-modal">
      <div class="modal-backdrop" aria-hidden="true"></div>
      <div class="modal-panel" role="dialog" aria-modal="true" aria-label="Resolve case">
        <div style="font-weight:900;font-size:16px">Confirm resolve</div>
        <div style="margin-top:10px;color:var(--muted);line-height:1.6">This will mark the case as resolved and notify the client in production.</div>
        <div style="margin-top:14px;display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap">
          <a class="btn btn-ghost" href="#" data-modal-close>Cancel</a>
          <form method="post" data-loading>
            <input type="hidden" name="action" value="resolve">
            <button class="btn btn-primary" type="submit" data-loading-btn>
              <span class="btn-text">Confirm</span>
              <span class="spinner" aria-hidden="true" style="display:none"></span>
            </button>
          </form>
        </div>
      </div>
    </div>
    <?php
}, ['layout' => 'admin', 'pageId' => 'admin-case-detail']);

