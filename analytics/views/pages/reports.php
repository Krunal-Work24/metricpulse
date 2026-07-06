<?php $pageTitle = 'Reports'; ?>

<div class="card" style="padding:24px 28px;border-color:rgba(56,189,248,.18);background:linear-gradient(135deg,rgba(56,189,248,.04),rgba(167,139,250,.04));margin-bottom:20px">
  <div style="font-size:17px;font-weight:800;margin-bottom:6px">📄 Report Generator</div>
  <div style="color:var(--muted);font-size:13px;line-height:1.6">Generate branded PDF or CSV reports in one click. Powered by live data from your connected social accounts.</div>
</div>

<div class="grid-auto">
  <?php
  $reports = [
    [1,'📊','Monthly Performance','Full social overview with all KPIs, trends, and top posts.',['All Platforms']],
    [2,'🎯','Campaign ROI Summary','ROI breakdown, budget vs spend across all campaigns.',['All Platforms']],
    [3,'👥','Audience Demographics','Age, gender, geography, and interest breakdowns.',['Instagram','Facebook','Reddit']],
    [4,'📝','Content Performance Audit','Best and worst performing posts by engagement rate.',['All Platforms']],
    [5,'⚔️','Competitor Benchmark','How you stack up against your competitors.',['All Platforms']],
    [6,'📅','Weekly Digest','Quick snapshot: reach, engagement, and top 3 posts.',['All Platforms']],
  ];
  foreach ($reports as [$id,$icon,$name,$desc,$platforms]):
  ?>
  <div class="card" style="padding:22px">
    <div style="display:flex;gap:14px;margin-bottom:14px">
      <div style="width:44px;height:44px;border-radius:12px;background:var(--bg);display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;border:1px solid var(--border)"><?= $icon ?></div>
      <div>
        <div style="font-weight:700;font-size:14px;margin-bottom:4px"><?= $name ?></div>
        <div style="font-size:12px;color:var(--muted);line-height:1.5"><?= $desc ?></div>
      </div>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:5px;margin-bottom:14px">
      <?php foreach ($platforms as $p): ?>
      <span class="badge badge-purple"><?= $p ?></span>
      <?php endforeach; ?>
    </div>
    <div style="display:flex;gap:8px">
      <button class="btn btn-primary btn-generate" style="flex:1;justify-content:center">Generate PDF</button>
      <button class="btn btn-ghost btn-sm">CSV</button>
    </div>
  </div>
  <?php endforeach; ?>
</div>
