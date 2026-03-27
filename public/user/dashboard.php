<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/bootstrap.php';

auth_require('user');
$user = auth_user();
$first = (bool)($_SESSION['auth_first_login'] ?? false);
$_SESSION['auth_first_login'] = false;

$cases = cases_for_user((string)($user['id'] ?? ''));

render_page('User Dashboard', function () use ($user, $cases, $first): void {
    $greeting = 'Welcome back, ' . (string)($user['name'] ?? 'User') . '.';
    ?>
    <div>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
        <div style="font-weight:900;font-size:16px">
          <span data-typewriter="<?= h($greeting) ?>"><?= h($greeting) ?></span>
        </div>
        <a class="btn btn-primary" href="<?= h(url('/user/submit-case.php')) ?>" data-anim="scale-in">+ Submit New Case</a>
      </div>

      <div class="grid-4" style="margin-top:14px">
        <div class="kpi" data-anim="fade-up">
          <div class="k">Total cases</div>
          <div class="v" data-count="<?= h((string)count($cases)) ?>">0</div>
        </div>
        <div class="kpi" data-anim="fade-up" style="transition-delay:80ms">
          <div class="k">Under review</div>
          <div class="v" data-count="<?= h((string)count(array_filter($cases, fn($c) => ($c['status'] ?? '') === 'Under Review'))) ?>">0</div>
        </div>
        <div class="kpi" data-anim="fade-up" style="transition-delay:160ms">
          <div class="k">In progress</div>
          <div class="v" data-count="<?= h((string)count(array_filter($cases, fn($c) => ($c['status'] ?? '') === 'In Progress'))) ?>">0</div>
        </div>
        <div class="kpi" data-anim="fade-up" style="transition-delay:240ms">
          <div class="k">Resolved</div>
          <div class="v" data-count="<?= h((string)count(array_filter($cases, fn($c) => ($c['status'] ?? '') === 'Resolved'))) ?>">0</div>
        </div>
      </div>

      <?php if ($cases === []): ?>
        <div class="empty" data-anim="fade-up" style="transition-delay:120ms">
          <div>
            <div style="font-weight:900;font-size:16px">No cases yet</div>
            <div style="margin-top:8px;color:var(--muted);line-height:1.6">Submit your first case to start tracking progress and messages.</div>
          </div>
          <div class="floaty" aria-hidden="true"></div>
        </div>
      <?php else: ?>
        <div class="table" data-anim="fade-up" style="transition-delay:120ms">
          <table>
            <thead>
              <tr>
                <th>Case</th>
                <th>Title</th>
                <th>Status</th>
                <th>Updated</th>
              </tr>
            </thead>
            <tbody data-stagger>
              <?php foreach ($cases as $c): ?>
                <?php
                $status = (string)($c['status'] ?? '');
                $cls = 'status';
                if ($status === 'Under Review') $cls .= ' review pulse';
                elseif ($status === 'In Progress') $cls .= ' progress pulse';
                elseif ($status === 'Resolved') $cls .= ' resolved';
                else $cls .= ' review';
                ?>
                <tr data-stagger-item>
                  <td><a href="<?= h(url('/user/case-detail.php?id=' . urlencode((string)($c['id'] ?? '')))) ?>" style="font-weight:900;color:var(--gold-2)"><?= h((string)($c['id'] ?? '')) ?></a></td>
                  <td><?= h((string)($c['title'] ?? '')) ?></td>
                  <td><span class="<?= h($cls) ?>"><?= h($status) ?></span></td>
                  <td><?= h(date('M j, Y', strtotime((string)($c['updated_at'] ?? 'now')))) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
    <?php
}, ['layout' => 'user', 'pageId' => 'user-dashboard', 'firstLogin' => $first]);

