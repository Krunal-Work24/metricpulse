<?php $pageTitle = 'Settings'; $u = auth(); ?>

<?php if($success??''): ?><div class="flash flash-success"><?= e($success) ?></div><?php endif; ?>
<?php if($error??''):   ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>

<div style="max-width:700px;display:flex;flex-direction:column;gap:18px">

  <!-- Profile -->
  <div class="card">
    <div class="card-header"><div class="card-title">👤 Profile</div></div>
    <div class="card-body">
      <div style="display:flex;align-items:center;gap:18px;margin-bottom:24px">
        <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,var(--purple),var(--cyan));display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:800;color:#fff"><?= e($u['avatar']??'U') ?></div>
        <div>
          <div style="font-weight:700;font-size:15px"><?= e($u['name']??'') ?></div>
          <div style="font-size:12px;color:var(--purple);margin-top:3px"><?= ucfirst($u['plan']??'free') ?> Plan</div>
        </div>
      </div>
      <form method="POST" action="<?= url('settings') ?>">
        <?= csrf_field() ?>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="<?= e($u['name']??'') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="<?= e($u['email']??'') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">New Password <span style="color:var(--dim)">(leave blank to keep)</span></label>
            <input type="password" name="password" class="form-control" placeholder="Min 8 characters" autocomplete="new-password">
          </div>
          <div class="form-group">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" placeholder="Repeat new password">
          </div>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </form>
    </div>
  </div>

  <!-- Notifications -->
  <div class="card">
    <div class="card-header"><div class="card-title">🔔 Notifications</div></div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:18px">
      <?php
      $notifItems = [
        ['Email Alerts',    'Get important alerts delivered to your inbox'],
        ['Weekly Digest',   'Auto-send weekly performance summary every Monday'],
        ['Campaign Alerts', 'Notify when campaign budget thresholds are hit'],
        ['Milestones',      'Celebrate follower count milestones automatically'],
      ];
      foreach ($notifItems as $i => [$label,$desc]):
      ?>
      <div style="display:flex;justify-content:space-between;align-items:center">
        <div>
          <div style="font-weight:600;font-size:13px;margin-bottom:2px"><?= $label ?></div>
          <div style="font-size:12px;color:var(--muted)"><?= $desc ?></div>
        </div>
        <button class="toggle <?= $i < 3 ? 'on' : '' ?>">
          <div class="toggle-knob"></div>
        </button>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Plan & Billing -->
  <div class="card" style="border-color:rgba(167,139,250,.25)">
    <div class="card-header"><div class="card-title">💎 Plan &amp; Billing</div></div>
    <div class="card-body">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
        <div>
          <div style="font-size:20px;font-weight:800;background:linear-gradient(90deg,var(--cyan),var(--purple));-webkit-background-clip:text;-webkit-text-fill-color:transparent"><?= ucfirst($u['plan']??'free') ?> Plan</div>
          <div style="color:var(--muted);font-size:12px;margin-top:3px">$19/month · Renews July 1, 2026</div>
        </div>
        <button class="btn btn-primary">Upgrade to Agency</button>
      </div>
      <div class="grid-3">
        <?php foreach([['5 Social Accounts',true],['PDF Reports',true],['AI Insights',true],['White-label',false],['Unlimited Accounts',false],['Priority Support',false]] as [$f,$a]): ?>
        <div style="font-size:12px;color:<?= $a?'var(--green)':'var(--dim)' ?>;display:flex;gap:5px"><span><?= $a?'✓':'✗' ?></span><?= $f ?></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Danger Zone -->
  <div class="card" style="border-color:rgba(248,113,113,.2)">
    <div class="card-header" style="color:var(--red)"><div class="card-title">⚠️ Danger Zone</div></div>
    <div class="card-body" style="display:flex;justify-content:space-between;align-items:center">
      <div>
        <div style="font-weight:600;font-size:13px">Delete Account</div>
        <div style="font-size:12px;color:var(--muted);margin-top:4px">Permanently delete your account and all data. Cannot be undone.</div>
      </div>
      <button class="btn btn-danger" data-confirm="Are you sure? This cannot be undone.">Delete Account</button>
    </div>
  </div>

</div>
