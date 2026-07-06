<?php
$pageTitle = 'Dashboard';
$userId    = auth()['id'];

// KPIs — use mock values if DB has no metrics yet
$kpisRaw = Metric::kpiSummary($userId);
$kpiCards = [
  ['Total Reach',     number_format($kpisRaw['reach']['value']       ?: 2400000), $kpisRaw['reach']['change']       ?: 14.2, 'var(--cyan)'],
  ['Engagement Rate', ($kpisRaw['engagement']['value'] ?: 7.4) . '%',             $kpisRaw['engagement']['change']  ?: 2.1,  'var(--green)'],
  ['New Followers',   number_format(3821),                                          18.6, 'var(--purple)'],
  ['Link Clicks',     number_format($kpisRaw['clicks']['value']       ?: 12490),   $kpisRaw['clicks']['change']      ?: -3.4, 'var(--orange)'],
  ['Impressions',     number_format($kpisRaw['impressions']['value']  ?: 8900000), $kpisRaw['impressions']['change'] ?: 22.3, 'var(--pink)'],
  ['Conversions',     number_format(1243),                                          9.8,  'var(--green)'],
];

// Fallback chart data
$weeklyFallback = '[{"day":"Mon","facebook":3100,"instagram":4200,"reddit":1200,"twitter":1800,"website":3400},{"day":"Tue","facebook":2900,"instagram":5800,"reddit":1400,"twitter":2100,"website":3900},{"day":"Wed","facebook":3400,"instagram":4900,"reddit":1100,"twitter":1600,"website":3600},{"day":"Thu","facebook":4100,"instagram":6200,"reddit":1800,"twitter":2400,"website":4300},{"day":"Fri","facebook":3800,"instagram":7100,"reddit":2100,"twitter":2900,"website":4700},{"day":"Sat","facebook":2600,"instagram":8400,"reddit":1700,"twitter":2200,"website":5100},{"day":"Sun","facebook":2200,"instagram":6800,"reddit":1500,"twitter":1900,"website":4400}]';
$trendFallback  = '[{"month":"Jan","avg_engagement":4.2},{"month":"Feb","avg_engagement":5.1},{"month":"Mar","avg_engagement":4.8},{"month":"Apr","avg_engagement":6.3},{"month":"May","avg_engagement":5.9},{"month":"Jun","avg_engagement":7.2},{"month":"Jul","avg_engagement":6.8},{"month":"Aug","avg_engagement":8.1},{"month":"Sep","avg_engagement":7.6},{"month":"Oct","avg_engagement":8.9},{"month":"Nov","avg_engagement":9.2},{"month":"Dec","avg_engagement":10.1}]';

$weeklyJson = !empty($weeklyChart) ? json_encode($weeklyChart) : $weeklyFallback;
$trendJson  = !empty($trend)       ? json_encode($trend)       : $trendFallback;
?>

<!-- KPI Grid -->
<div class="kpi-grid" style="margin-bottom:22px">
  <?php foreach ($kpiCards as [$label,$value,$change,$color]): ?>
  <div class="kpi-card" style="border-color:<?= $color ?>22">
    <div class="kpi-glow" style="background:<?= $color ?>0d"></div>
    <div class="kpi-label"><?= e($label) ?></div>
    <div class="kpi-value" style="color:<?= $color ?>"><?= e($value) ?></div>
    <div class="kpi-change <?= $change >= 0 ? 'kpi-up' : 'kpi-down' ?>">
      <?= $change >= 0 ? '▲' : '▼' ?> <?= abs($change) ?>% vs last period
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Charts Row -->
<div class="grid-2" style="margin-bottom:20px">
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Weekly Reach by Platform</div>
        <div class="card-sub">Daily impressions across connected accounts</div>
      </div>
    </div>
    <div class="card-body">
      <div class="chart-wrap" style="height:230px">
        <canvas id="chart-reach"></canvas>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">Engagement Rate Trend</div>
        <div class="card-sub">Monthly average across all platforms</div>
      </div>
    </div>
    <div class="card-body">
      <div class="chart-wrap" style="height:230px">
        <canvas id="chart-engagement"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Accounts + Posts -->
<div class="grid-2">
  <!-- Connected Accounts -->
  <div class="card">
    <div class="card-header"><div class="card-title">Connected Accounts</div></div>
    <div style="padding:0 22px">
      <?php
      $platformIcons = ['facebook'=>'👥','instagram'=>'📷','reddit'=>'👽','twitter'=>'🐦','website'=>'🌐'];
      $platformColors = ['facebook'=>'#60a5fa','instagram'=>'var(--pink)','reddit'=>'#ff6a3d','twitter'=>'var(--cyan)','website'=>'var(--purple)'];
      $platformLabels = ['facebook'=>'Facebook','instagram'=>'Instagram','reddit'=>'Reddit','twitter'=>'Twitter / X','website'=>'Career Advisor'];
      foreach ($accounts as $acc): ?>
      <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border)">
        <div style="display:flex;align-items:center;gap:11px">
          <div style="width:36px;height:36px;border-radius:10px;background:<?= $platformColors[$acc['platform']] ?? 'var(--cyan)' ?>18;display:flex;align-items:center;justify-content:center;font-size:17px;border:1px solid <?= $platformColors[$acc['platform']] ?? 'var(--cyan)' ?>33">
            <?= $platformIcons[$acc['platform']] ?? '📱' ?>
          </div>
          <div>
            <div style="font-size:13px;font-weight:600"><?= e($platformLabels[$acc['platform']] ?? ucfirst($acc['platform'])) ?></div>
            <div style="font-size:11px;color:var(--muted)"><?= e($acc['handle'] ?? '—') ?></div>
          </div>
        </div>
        <div style="text-align:right">
          <div style="font-size:14px;font-weight:700;color:<?= $platformColors[$acc['platform']] ?? 'var(--cyan)' ?>"><?= number_format((int)$acc['followers']) ?></div>
          <div style="font-size:11px;color:var(--green)">+<?= $acc['growth_pct'] ?>%</div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Top Posts -->
  <div class="card">
    <div class="card-header"><div class="card-title">Top Performing Posts</div><div class="card-sub">Last 30 days</div></div>
    <div style="padding:0 22px">
      <?php
      $pcol = ['Facebook'=>'#60a5fa','Instagram'=>'var(--pink)','Reddit'=>'#ff6a3d','Twitter / X'=>'var(--cyan)','Career Advisor'=>'var(--purple)'];
      $plabel = ['facebook'=>'Facebook','instagram'=>'Instagram','reddit'=>'Reddit','twitter'=>'Twitter / X','website'=>'Career Advisor'];
      foreach ($posts as $post): ?>
      <div style="padding:12px 0;border-bottom:1px solid var(--border)">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px">
          <span class="badge" style="background:<?= ($pcol[$plabel[$post['platform']] ?? ucfirst($post['platform'])] ?? 'var(--cyan)') ?>20;color:<?= ($pcol[$plabel[$post['platform']] ?? ucfirst($post['platform'])] ?? 'var(--cyan)') ?>">
            <?= e($plabel[$post['platform']] ?? ucfirst($post['platform'])) ?>
          </span>
          <span style="font-size:11px;color:var(--dim)"><?= date('M j', strtotime($post['published_at'])) ?></span>
        </div>
        <div style="font-size:13px;color:var(--text);line-height:1.5;margin-bottom:7px;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical">
          <?= e($post['content']) ?>
        </div>
        <div style="display:flex;gap:14px">
          <span style="font-size:12px;color:var(--muted)">❤️ <?= number_format($post['likes']) ?></span>
          <span style="font-size:12px;color:var(--muted)">💬 <?= number_format($post['comments']) ?></span>
          <span style="font-size:12px;color:var(--muted)">🔁 <?= number_format($post['shares']) ?></span>
          <span style="font-size:12px;color:var(--muted)">👁️ <?= number_format(round($post['reach']/1000)) ?>K</span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  initDashboardCharts(<?= $weeklyJson ?>, <?= $trendJson ?>);
});
</script>
