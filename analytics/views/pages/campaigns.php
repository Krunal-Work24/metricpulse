<?php $pageTitle = 'Campaigns'; ?>

<!-- Summary cards -->
<div class="grid-3" style="margin-bottom:20px">
  <?php
  $s = $summary ?? [];
  $cards = [
    ['Total Budget',    '$' . number_format($s['total_budget'] ?? 0),      'var(--cyan)'],
    ['Total Spent',     '$' . number_format($s['total_spent'] ?? 0),       'var(--pink)'],
    ['Conversions',     number_format($s['total_conversions'] ?? 0),        'var(--green)'],
  ];
  foreach ($cards as [$l,$v,$c]):
  ?>
  <div class="card" style="padding:20px 24px;border-color:<?= $c ?>22">
    <div class="kpi-label"><?= $l ?></div>
    <div class="kpi-value" style="color:<?= $c ?>"><?= $v ?></div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Flash -->
<?php $msg = flash('success'); if ($msg): ?><div class="flash flash-success"><?= e($msg) ?></div><?php endif; ?>

<!-- Table card -->
<div class="card">
  <div class="card-header">
    <div class="card-title">All Campaigns</div>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
      <!-- Status filters -->
      <?php foreach (['all','active','completed','draft'] as $s): ?>
      <a href="<?= url('campaigns') ?>?status=<?= $s ?>"
         class="btn btn-ghost btn-sm filter-btn <?= ($status??'all') === $s ? 'active' : '' ?>"
         style="<?= ($status??'all') === $s ? 'border-color:var(--cyan);color:var(--cyan);background:rgba(56,189,248,.08)' : '' ?>">
        <?= ucfirst($s) ?>
      </a>
      <?php endforeach; ?>
      <button class="btn btn-primary btn-sm" id="btn-add-campaign">+ New Campaign</button>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Campaign</th><th>Platform</th><th>Budget</th><th>Spent</th>
          <th>Conversions</th><th>ROI</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $statusColors = ['active'=>'green','completed'=>'purple','draft'=>'orange','paused'=>'red'];
        $platColors   = ['Instagram'=>'pink','Facebook'=>'cyan','Twitter'=>'cyan','Twitter/X'=>'cyan','Reddit'=>'orange','Career Advisor'=>'purple'];
        foreach ($campaigns as $c):
          $pct = $c['budget'] > 0 ? min(100, round(($c['spent'] / $c['budget']) * 100)) : 0;
          $sc  = $statusColors[$c['status']] ?? 'cyan';
          $pc  = $platColors[$c['platform']] ?? 'cyan';
        ?>
        <tr>
          <td style="font-weight:600"><?= e($c['name']) ?></td>
          <td><span class="badge badge-<?= $pc ?>"><?= e($c['platform']) ?></span></td>
          <td>$<?= number_format($c['budget']) ?></td>
          <td>
            $<?= number_format($c['spent']) ?>
            <div class="progress">
              <div class="progress-fill" style="width:<?= $pct ?>%;background:<?= $pct>90?'var(--red)':'var(--cyan)' ?>"></div>
            </div>
          </td>
          <td style="color:var(--green)"><?= number_format($c['conversions']) ?></td>
          <td><?= $c['roi'] > 0 ? '<span style="color:var(--green)">+' . $c['roi'] . '%</span>' : '<span style="color:var(--dim)">—</span>' ?></td>
          <td><span class="badge badge-<?= $sc ?>"><?= e($c['status']) ?></span></td>
          <td>
            <form method="POST" action="<?= url('campaigns/' . $c['id'] . '/delete') ?>" style="display:inline">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-danger btn-sm" data-confirm="Delete this campaign?">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($campaigns)): ?>
        <tr><td colspan="8" style="text-align:center;color:var(--dim);padding:32px">No campaigns found. Create your first one!</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Campaign Modal -->
<div id="campaign-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);backdrop-filter:blur(4px);z-index:500;align-items:center;justify-content:center">
  <div class="card" style="width:100%;max-width:480px;padding:28px;position:relative">
    <button id="modal-close" style="position:absolute;top:16px;right:16px;background:none;border:none;color:var(--muted);font-size:20px;cursor:pointer">✕</button>
    <h2 style="margin-bottom:20px;font-size:18px">New Campaign</h2>
    <form method="POST" action="<?= url('campaigns') ?>">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Campaign Name</label>
        <input type="text" name="name" class="form-control" placeholder="Summer Launch 2025" required>
      </div>
      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Platform</label>
          <select name="platform" class="form-control">
            <option>Facebook</option><option>Instagram</option>
            <option>Reddit</option><option>Twitter/X</option>
            <option>Career Advisor</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="draft">Draft</option>
            <option value="active">Active</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Budget ($)</label>
        <input type="number" name="budget" class="form-control" placeholder="5000" min="0" step="0.01">
      </div>
      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Start Date</label>
          <input type="date" name="start_date" class="form-control">
        </div>
        <div class="form-group">
          <label class="form-label">End Date</label>
          <input type="date" name="end_date" class="form-control">
        </div>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Create Campaign</button>
    </form>
  </div>
</div>
