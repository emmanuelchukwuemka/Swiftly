<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/bootstrap.php';

auth_require('user');
$user = auth_user();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (string)($_POST['action'] ?? '') === 'submit_case') {
    $title = (string)($_POST['title'] ?? '');
    $industry = (string)($_POST['industry'] ?? '');
    $priority = (string)($_POST['priority'] ?? 'Normal');
    $details = (string)($_POST['details'] ?? '');

    if (trim($title) === '') {
        $errors['title'] = 'Title is required.';
    }
    if (trim($details) === '') {
        $errors['details'] = 'Please describe the issue.';
    }
    if ($errors === []) {
        $case = case_create((string)($user['id'] ?? ''), $title, $industry, $details, $priority);
        flash_set('success', 'Case submitted.');
        redirect('/user/case-detail.php?id=' . urlencode((string)$case['id']) . '&confetti=1');
    } else {
        flash_set('error', 'Please correct the highlighted fields.');
    }
}

render_page('Submit Case', function () use ($errors): void {
    ?>
    <form class="wizard" method="post" enctype="multipart/form-data" data-wizard data-loading>
      <input type="hidden" name="action" value="submit_case">
      <div class="wizard-head">
        <div class="progress" aria-label="Progress"><span data-progress></span></div>
        <div class="steps-mini" aria-label="Steps">
          <div class="mini" data-mini>1</div>
          <div class="mini" data-mini>2</div>
          <div class="mini" data-mini>3</div>
          <div class="mini" data-mini>4</div>
        </div>
      </div>
      <div class="wizard-body">
        <div style="display:flex;justify-content:space-between;gap:12px;align-items:center;margin-bottom:10px">
          <div style="font-weight:900">Guided submission</div>
          <div style="color:var(--muted);font-weight:800;font-size:12px;opacity:0;transition:opacity 160ms var(--ease)" data-autosave>Saved ✓</div>
        </div>

        <section class="wizard-step active" data-wizard-step>
          <div class="row">
            <div class="field<?= isset($errors['title']) ? ' error' : '' ?>">
              <label for="title">Case title</label>
              <input class="input" id="title" name="title" type="text" value="<?= h((string)($_POST['title'] ?? '')) ?>" required>
              <span class="xmark" aria-hidden="true">!</span>
              <?php if (isset($errors['title'])): ?><div class="err"><?= h($errors['title']) ?></div><?php endif; ?>
            </div>
            <div class="field">
              <label for="industry">Industry</label>
              <select class="input" id="industry" name="industry">
                <?php
                $industries = ['Finance', 'Insurance', 'Healthcare', 'Retail', 'Logistics', 'Professional Services', 'Property', 'Education', 'Hospitality', 'Utilities'];
                $selected = (string)($_POST['industry'] ?? '');
                foreach ($industries as $ind): ?>
                  <option value="<?= h($ind) ?>"<?= $selected === $ind ? ' selected' : '' ?>><?= h($ind) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="field">
            <label for="priority">Priority</label>
            <select class="input" id="priority" name="priority">
              <?php
              $p = (string)($_POST['priority'] ?? 'Normal');
              foreach (['Normal', 'Urgent'] as $opt): ?>
                <option value="<?= h($opt) ?>"<?= $p === $opt ? ' selected' : '' ?>><?= h($opt) ?></option>
              <?php endforeach; ?>
            </select>
            <div class="hint">Urgent cases get highlight treatment for staff.</div>
          </div>
        </section>

        <section class="wizard-step" data-wizard-step>
          <div class="field<?= isset($errors['details']) ? ' error' : '' ?>">
            <label for="details">Describe the issue</label>
            <textarea class="input" id="details" name="details" rows="7" required><?= h((string)($_POST['details'] ?? '')) ?></textarea>
            <span class="xmark" aria-hidden="true">!</span>
            <?php if (isset($errors['details'])): ?><div class="err"><?= h($errors['details']) ?></div><?php endif; ?>
            <div class="hint">Add key dates, parties involved, and what resolution you are seeking.</div>
          </div>
        </section>

        <section class="wizard-step" data-wizard-step>
          <div class="drop" data-drop>
            <div style="font-weight:900">Drop documents here</div>
            <div style="margin-top:6px;color:var(--muted);line-height:1.6">Drag files into the zone or choose from your device.</div>
            <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap">
              <label class="btn btn-ghost" style="cursor:pointer">
                Choose files
                <input type="file" name="files[]" multiple style="display:none" data-file-input>
              </label>
              <div style="color:var(--muted);font-weight:800;font-size:12px;align-self:center">Accepted: PDF, images, docs</div>
            </div>
            <div class="files" data-files></div>
          </div>
        </section>

        <section class="wizard-step" data-wizard-step>
          <div class="panel" data-summary>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
              <div style="font-weight:900">Review</div>
              <div style="color:var(--muted);font-weight:900">Files: <span data-sum-files>0</span></div>
            </div>
            <div style="margin-top:12px;display:grid;gap:10px">
              <div data-sum class="field" data-anim="fade-up">
                <label>Title</label>
                <div class="input" style="display:flex;align-items:center" data-sum-field="title">—</div>
              </div>
              <div data-sum class="field" data-anim="fade-up">
                <label>Industry</label>
                <div class="input" style="display:flex;align-items:center" data-sum-field="industry">—</div>
              </div>
              <div data-sum class="field" data-anim="fade-up">
                <label>Priority</label>
                <div class="input" style="display:flex;align-items:center" data-sum-field="priority">—</div>
              </div>
              <div data-sum class="field" data-anim="fade-up">
                <label>Details</label>
                <div class="input" style="display:block;min-height:84px;white-space:pre-wrap" data-sum-field="details">—</div>
              </div>
            </div>
          </div>
        </section>
      </div>
      <div class="wizard-nav">
        <button class="btn btn-ghost" type="button" data-prev-step hidden>Back</button>
        <button class="btn btn-primary" type="button" data-next-step>Next</button>
        <button class="btn btn-primary pulse-ring idle" type="submit" data-final-submit data-loading-btn hidden>
          <span class="btn-text">Submit</span>
          <span class="spinner" aria-hidden="true" style="display:none"></span>
        </button>
      </div>
    </form>
    <?php
}, ['layout' => 'user', 'pageId' => 'submit-case']);

