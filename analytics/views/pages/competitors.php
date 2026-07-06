<?php /* competitors.php */ $pageTitle='Competitor Analysis'; ?>

<div class="grid-2" style="margin-bottom:18px">
  <div class="card">
    <div class="card-header"><div><div class="card-title">Competitive Radar</div><div class="card-sub">You vs. industry average (0–100 score)</div></div></div>
    <div class="card-body"><div class="chart-wrap" style="height:270px"><canvas id="chart-radar"></canvas></div></div>
  </div>

  <div class="card">
    <div class="card-header"><div class="card-title">Head-to-Head</div></div>
    <div style="padding:0 22px">
      <?php $items=[['Engagement Rate','7.4%','4.4% avg',true],['Follower Growth','+12.4%','+5.7% avg',true],['Total Followers','24.8K','33.6K avg',false],['Avg Post Reach','25K','21K avg',true],['Posts / Week','7','11 avg',false]];
      foreach($items as [$l,$y,$t,$win]): ?>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border)">
        <div>
          <div style="font-size:13px;font-weight:600"><?= $l ?></div>
          <div style="font-size:11px;color:var(--muted);margin-top:2px">Industry avg: <?= $t ?></div>
        </div>
        <div style="display:flex;align-items:center;gap:8px">
          <span style="font-size:15px;font-weight:800;color:<?= $win?'var(--green)':'var(--muted)' ?>"><?= $y ?></span>
          <span><?= $win?'✅':'📈' ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header"><div class="card-title">Competitor Table</div></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Brand</th><th>Followers</th><th>Eng. Rate</th><th>Posts/Week</th><th>Growth</th></tr></thead>
      <tbody>
        <?php $comps=[['BrandAlpha',52000,3.8,12,5.2,false],['DigitalFlow',38000,5.1,9,8.7,false],['MetricPulse ✦',24800,7.4,7,12.4,true],['SocialCore',19200,4.2,14,3.1,false]];
        foreach($comps as [$name,$fol,$eng,$posts,$growth,$you]): ?>
        <tr style="background:<?= $you?'rgba(56,189,248,.04)':'' ?>">
          <td style="font-weight:<?= $you?800:400 ?>;color:<?= $you?'var(--cyan)':'var(--text)' ?>"><?= $name ?></td>
          <td><?= number_format($fol) ?></td>
          <td style="color:<?= $eng>5?'var(--green)':'var(--muted)' ?>"><?= $eng ?>%</td>
          <td style="color:var(--muted)"><?= $posts ?></td>
          <td style="color:var(--green)">+<?= $growth ?>%</td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<script>document.addEventListener('DOMContentLoaded', initCompetitorRadar);</script>
