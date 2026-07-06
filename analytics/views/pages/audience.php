<?php
$pageTitle = 'Audience Insights';
$a = $audience ?? ['age_18_24'=>28,'age_25_34'=>38,'age_35_44'=>19,'age_45_54'=>10,'age_55_plus'=>5,'gender_male'=>54,'gender_female'=>41,'gender_other'=>5,'top_country'=>'India'];
$audienceJson = json_encode($a);
$geoData = [['India',34],['USA',22],['UK',11],['Canada',8],['Australia',6],['Others',19]];
?>

<div class="grid-2" style="margin-bottom:18px">
  <!-- Age Donut -->
  <div class="card">
    <div class="card-header"><div><div class="card-title">Age Distribution</div><div class="card-sub">Audience breakdown by age group</div></div></div>
    <div class="card-body"><div class="chart-wrap" style="height:220px"><canvas id="chart-age"></canvas></div></div>
  </div>

  <!-- Gender bars -->
  <div class="card">
    <div class="card-header"><div><div class="card-title">Gender Split</div><div class="card-sub">All platforms combined</div></div></div>
    <div class="card-body">
      <?php foreach ([['Male',$a['gender_male'],'var(--cyan)'],['Female',$a['gender_female'],'var(--pink)'],['Other',$a['gender_other'],'var(--purple)']] as [$l,$v,$c]): ?>
      <div style="margin-bottom:18px">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px">
          <span style="font-size:13px;color:var(--muted)"><?= $l ?></span>
          <span style="font-size:14px;font-weight:700;color:<?= $c ?>"><?= $v ?>%</span>
        </div>
        <div style="height:7px;background:var(--border);border-radius:4px">
          <div style="height:7px;border-radius:4px;background:<?= $c ?>;width:<?= $v ?>%"></div>
        </div>
      </div>
      <?php endforeach; ?>
      <div style="margin-top:20px;padding:14px;background:var(--bg);border-radius:9px;border:1px solid var(--border)">
        <div style="font-size:11px;color:var(--muted);margin-bottom:4px">TOP MARKET</div>
        <div style="font-size:16px;font-weight:700;color:var(--cyan)">🇮🇳 <?= e($a['top_country'] ?? 'India') ?> · 34% of total audience</div>
      </div>
    </div>
  </div>
</div>

<!-- Geography -->
<div class="card">
  <div class="card-header"><div class="card-title">Top Countries</div></div>
  <div class="card-body">
    <div class="grid-3">
      <?php foreach ($geoData as $i => [$country,$pct]): ?>
      <div style="padding:12px 14px;background:var(--bg);border-radius:10px;border:1px solid var(--border)">
        <div style="display:flex;justify-content:space-between;margin-bottom:8px">
          <span style="font-size:13px;font-weight:600">#<?= $i+1 ?> <?= $country ?></span>
          <span style="font-size:14px;font-weight:800;color:var(--purple)"><?= $pct ?>%</span>
        </div>
        <div style="height:4px;background:var(--border);border-radius:2px">
          <div style="height:4px;border-radius:2px;background:var(--purple);width:<?= round(($pct/34)*100) ?>%"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script>document.addEventListener('DOMContentLoaded',()=>initAudienceCharts(<?= $audienceJson ?>));</script>
