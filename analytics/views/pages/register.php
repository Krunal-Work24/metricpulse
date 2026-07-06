<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign Up — MetricPulse</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<div style="position:absolute;inset:0;background:radial-gradient(ellipse 60% 50% at 50% 0%,rgba(56,189,248,.05),transparent 70%);pointer-events:none"></div>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon">M</div>
      <h1>MetricPulse</h1>
      <p class="auth-sub">Create your free account</p>
    </div>

    <?php if ($error): ?>
    <div class="flash flash-error"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card card-body">
      <div class="auth-tabs" style="margin-bottom:24px">
        <a href="<?= url('login') ?>"    class="auth-tab">Log In</a>
        <a href="<?= url('register') ?>" class="auth-tab active">Sign Up</a>
      </div>

      <form method="POST" action="<?= url('register') ?>">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" placeholder="Alex Johnson" required autocomplete="name">
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" placeholder="you@example.com" required autocomplete="email">
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Min 8 characters" required>
        </div>
        <div class="form-group">
          <label class="form-label">Confirm Password</label>
          <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:4px;font-size:15px;padding:12px">
          Create Account →
        </button>
      </form>
    </div>

    <div style="text-align:center;margin-top:16px;font-size:12px;color:var(--dim)">
      Already have an account? <a href="<?= url('login') ?>" style="color:var(--cyan)">Log in</a>
    </div>
  </div>
</div>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
