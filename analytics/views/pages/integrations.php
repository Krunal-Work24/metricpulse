<?php $pageTitle = 'Social Integrations'; ?>

<div class="card" style="padding:22px 26px;border-color:rgba(56,189,248,.15);background:linear-gradient(135deg,rgba(56,189,248,.04),rgba(167,139,250,.04));margin-bottom:18px">
  <div style="font-size:17px;font-weight:800;margin-bottom:6px">🔗 Social Integrations</div>
  <div style="color:var(--muted);font-size:13px;line-height:1.6">Connect your social accounts to pull live analytics and automate reporting in real time.</div>
  <div style="display:flex;gap:22px;margin-top:12px">
    <span style="font-size:12px;color:var(--green)">✓ <?= count(array_filter($accounts,fn($a)=>$a['connected'])) ?> Connected</span>
    <span style="font-size:12px;color:var(--muted)"><?= count(array_filter($accounts,fn($a)=>!$a['connected'])) ?> Available</span>
  </div>
</div>

<div class="integration-grid">
<?php
$icons   = ['instagram'=>'📷','facebook'=>'👥','twitter'=>'🐦','reddit'=>'👽','website'=>'🌐'];
$colors  = ['instagram'=>'var(--pink)','facebook'=>'#60a5fa','twitter'=>'var(--cyan)','reddit'=>'#ff6a3d','website'=>'var(--purple)'];
$descs   = ['instagram'=>'Meta Graph API · Business Account','facebook'=>'Meta Graph API · Facebook Page','twitter'=>'Twitter (X) API v2 · Basic Access','reddit'=>'Reddit API · Subreddit & Post Insights','website'=>'CareerCompass Website · Google Analytics'];
$labels  = ['instagram'=>'Instagram','facebook'=>'Facebook','twitter'=>'Twitter / X','reddit'=>'Reddit','website'=>'Career Advisor'];
foreach ($accounts as $acc):
  $plat = $acc['platform'];
  $c    = $colors[$plat] ?? 'var(--cyan)';
  $label = $labels[$plat] ?? ucfirst($plat);
  $connected = (bool)$acc['connected'];
?>
<div class="int-card" style="border-color:<?= $connected ? $c.'44' : 'var(--border)' ?>">
  <?php if($connected): ?>
  <div style="position:absolute;top:0;right:0;width:52px;height:52px;background:<?= $c ?>0a;border-radius:0 var(--radius) 0 100%"></div>
  <?php endif; ?>

  <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px">
    <div style="display:flex;gap:12px;align-items:center">
      <div class="int-icon-wrap" style="background:<?= $c ?>14;border:1px solid <?= $c ?>28">
        <?= $icons[$plat] ?? '📱' ?>
      </div>
      <div>
        <div style="font-weight:700;font-size:14px"><?= e($label) ?></div>
        <div style="font-size:11px;color:var(--dim);margin-top:2px"><?= $descs[$plat] ?? '' ?></div>
      </div>
    </div>
    <?php if($connected): ?>
    <span class="badge badge-live">LIVE</span>
    <?php endif; ?>
  </div>

  <div class="int-info">
    <?php if($connected): ?>
      <div style="color:var(--dim);font-size:11px;margin-bottom:3px">Connected as</div>
      <div style="color:<?= $c ?>;font-weight:700"><?= e($acc['handle'] ?? '@account') ?></div>
      <?php if($acc['followers']): ?>
      <div style="color:var(--muted);font-size:11px;margin-top:3px"><?= number_format($acc['followers']) ?> followers · Synced <?= $acc['synced_at'] ? date('M j', strtotime($acc['synced_at'])) : 'recently' ?></div>
      <?php endif; ?>
    <?php else: ?>
      <span style="color:var(--dim)">Not connected — click below to authorise</span>
    <?php endif; ?>
  </div>

  <button class="btn btn-connect <?= $connected ? 'btn-danger' : 'btn-primary' ?>"
          style="width:100%;justify-content:center"
          data-platform="<?= $plat ?>" data-connected="<?= (int)$connected ?>">
    <?= $connected ? 'Disconnect' : 'Connect ' . e($label) ?>
  </button>
</div>
<?php endforeach; ?>
</div>
