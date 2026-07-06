<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Log In — MetricPulse</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<div style="position:absolute;inset:0;background:radial-gradient(ellipse 60% 50% at 50% 0%,rgba(56,189,248,.05),transparent 70%);pointer-events:none"></div>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon">M</div>
      <h1>MetricPulse</h1>
      <p class="auth-sub">Welcome back — log in to your account</p>
    </div>

    <?php if ($error): ?>
    <div class="flash flash-error"><?= e($error) ?></div>
    <?php endif; ?>
    <?php $s = flash('success'); if ($s): ?>
    <div class="flash flash-success"><?= e($s) ?></div>
    <?php endif; ?>

    <div class="card card-body">
      <div class="auth-tabs" style="margin-bottom:24px">
        <a href="<?= url('login') ?>" class="auth-tab active">Log In</a>
        <a href="<?= url('register') ?>" class="auth-tab">Sign Up</a>
      </div>

      <form method="POST" action="<?= url('login') ?>">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" placeholder="you@example.com" required autocomplete="email">
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="••••••••" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:4px;font-size:15px;padding:12px">
          Log In →
        </button>
      </form>

      <div class="auth-divider"><span>or continue with</span></div>
      <div class="oauth-btns">
        <button class="oauth-btn">🔵 Google</button>
        <button class="oauth-btn">🔷 Facebook</button>
        <button class="oauth-btn">👽 Reddit</button>
      </div>
    </div>

    <div style="text-align:center;margin-top:16px;font-size:12px;color:var(--dim)">
      Don't have an account? <a href="<?= url('register') ?>" style="color:var(--cyan)">Sign up free</a>
    </div>
    <div style="text-align:center;margin-top:8px;font-size:11px;color:var(--dim)">
      Demo: demo@metricpulse.app / password
    </div>
  </div>
</div>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
