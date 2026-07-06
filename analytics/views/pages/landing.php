<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>MetricPulse — Digital Marketing Analytics</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<div class="landing">

  <!-- Nav -->
  <nav class="landing-nav">
    <div style="display:flex;align-items:center;gap:10px">
      <div class="logo-icon" style="width:36px;height:36px;font-size:19px">M</div>
      <span class="logo-text" style="font-size:18px">MetricPulse</span>
    </div>
    <div style="display:flex;gap:12px;align-items:center">
      <a href="<?= url('login') ?>"    class="btn btn-ghost btn-sm">Log In</a>
      <a href="<?= url('register') ?>" class="btn btn-primary btn-sm">Get Started Free →</a>
    </div>
  </nav>

  <!-- Hero -->
  <section class="landing-hero">
    <div class="hero-glow"></div>
    <div class="hero-pill">🚀 DIGITAL MARKETING ANALYTICS PLATFORM</div>
    <h1 class="hero-title">Track. Analyse. <span class="hero-grad">Dominate.</span></h1>
    <p class="hero-sub">All your social media analytics, campaign ROI, and audience insights unified in one powerful platform.</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
      <a href="<?= url('register') ?>" class="btn btn-primary" style="font-size:15px;padding:12px 34px;box-shadow:0 0 48px rgba(56,189,248,.22)">Launch Dashboard →</a>
      <a href="<?= url('login') ?>"    class="btn btn-ghost"   style="font-size:15px;padding:12px 34px">View Demo</a>
    </div>
  </section>

  <!-- Stats -->
  <div class="stats-bar">
    <div class="stat-item"><div class="stat-val">2.4M+</div><div class="stat-lbl">Total Reach</div></div>
    <div class="stat-item"><div class="stat-val">7.4%</div><div class="stat-lbl">Avg Engagement</div></div>
    <div class="stat-item"><div class="stat-val">4 Platforms</div><div class="stat-lbl">Integrated</div></div>
    <div class="stat-item"><div class="stat-val">Real-time</div><div class="stat-lbl">Analytics</div></div>
  </div>

  <!-- Features -->
  <div style="padding:60px 40px 20px;text-align:center">
    <h2 style="font-size:32px;margin-bottom:8px">Everything you need to dominate social</h2>
    <p style="color:var(--muted);font-size:15px">Built for marketers, agencies, and growth teams</p>
  </div>
  <div class="features-grid">
    <?php
    $features = [
      ['📊','Live Analytics','Real-time data from all social platforms in one unified dashboard.'],
      ['🔗','Social Integrations','One-click connect: Facebook, Instagram, Reddit, Twitter/X, and your website.'],
      ['📄','Smart Reports','Generate branded PDF & CSV reports with AI-powered summaries.'],
      ['🎯','Campaign ROI Tracker','Track budget, spend, and conversions across every campaign.'],
      ['👥','Audience Insights','Age, gender, geo, and interest breakdowns from real data.'],
      ['⚔️','Competitor Analysis','Benchmark your brand against top competitors with radar charts.'],
    ];
    foreach ($features as [$icon,$title,$desc]):
    ?>
    <div class="feat-card">
      <div class="feat-icon"><?= $icon ?></div>
      <div class="feat-title"><?= $title ?></div>
      <div class="feat-desc"><?= $desc ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- CTA -->
  <section class="cta-section">
    <h2 style="font-size:30px;margin-bottom:12px">Ready to grow your brand?</h2>
    <p style="color:var(--muted);margin-bottom:32px">Free hosting on InfinityFree / 000WebHost · No credit card required</p>
    <a href="<?= url('register') ?>" class="btn btn-primary" style="font-size:16px;padding:14px 44px;box-shadow:0 0 56px rgba(56,189,248,.25)">
      Create Free Account →
    </a>
  </section>

  <footer class="landing-footer">
    <span>© 2025 MetricPulse · All rights reserved</span>
    <span>Built with PHP + MySQL · Free hosting ready</span>
  </footer>
</div>
</body>
</html>
