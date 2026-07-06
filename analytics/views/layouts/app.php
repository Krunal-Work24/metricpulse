<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle ?? 'Dashboard') ?> — MetricPulse</title>
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="app-shell">

  <!-- ── Sidebar ───────────────────────────────────── -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon">M</div>
      <span class="logo-text">MetricPulse</span>
    </div>

    <nav class="sidebar-nav">
      <?php
      $nav = [
        ['dashboard',   '▦', 'Dashboard'],
        ['campaigns',   '◎', 'Campaigns'],
        ['reports',     '⊞', 'Reports'],
        ['audience',    '◉', 'Audience'],
        ['competitors', '⊗', 'Competitors'],
        ['planner',     '▤', 'Planner'],
        ['integrations','⊕', 'Integrations'],
        ['settings',    '⊙', 'Settings'],
      ];
      $currentPage = $page ?? 'dashboard';
      foreach ($nav as [$id, $icon, $label]):
      ?>
      <a href="<?= url($id) ?>" class="nav-item <?= $currentPage === $id ? 'active' : '' ?>">
        <span class="nav-icon"><?= $icon ?></span>
        <span class="nav-label"><?= $label ?></span>
      </a>
      <?php endforeach; ?>
    </nav>

    <a href="/metricpulse/index.php" class="nav-item" style="margin-top:auto;border-top:1px solid var(--border);opacity:.75">
      <span class="nav-icon">←</span>
      <span class="nav-label">Back to CareerCompass</span>
    </a>

    <div class="sidebar-user">
      <div class="user-avatar"><?= e(auth()['avatar'] ?? 'U') ?></div>
      <div>
        <div class="user-name"><?= e(auth()['name'] ?? '') ?></div>
        <div class="user-plan"><?= ucfirst(auth()['plan'] ?? 'free') ?> Plan</div>
      </div>
    </div>
  </aside>

  <!-- ── Main area ──────────────────────────────────── -->
  <div class="main-area">

    <!-- Topbar -->
    <header class="topbar">
      <div class="topbar-left">
        <button class="btn-icon" id="sidebar-toggle" title="Toggle sidebar">☰</button>
        <h1 class="page-title"><?= e($pageTitle ?? ucfirst($page ?? 'Dashboard')) ?></h1>
      </div>
      <div class="topbar-right">
        <select class="date-select" id="date-range">
          <option value="7">Last 7 Days</option>
          <option value="30">Last 30 Days</option>
          <option value="90">Last 90 Days</option>
          <option value="365">This Year</option>
        </select>

        <!-- Notifications -->
        <div class="notif-badge" style="position:relative">
          <button class="btn-icon" id="notif-btn" title="Notifications">
            🔔
            <?php if (!empty($notifCount) && $notifCount > 0): ?>
            <span class="notif-dot" id="notif-count"><?= $notifCount ?></span>
            <?php endif; ?>
          </button>
          <div class="notif-dropdown" id="notif-dropdown">
            <div class="notif-header">
              <span>Notifications</span>
              <a href="#" style="font-size:11px;color:var(--cyan)">Mark all read</a>
            </div>
            <?php
            $notifs = Notification::allByUser(auth()['id']);
            foreach ($notifs as $n):
            ?>
            <div class="notif-item <?= $n['is_read'] ? '' : 'unread' ?>">
              <span class="notif-dot-ind"><?= $n['is_read'] ? '○' : '●' ?></span>
              <div>
                <div class="notif-msg"><?= e($n['message']) ?></div>
                <div class="notif-time"><?= date('M j, g:ia', strtotime($n['created_at'])) ?></div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <a href="<?= url('logout') ?>" class="btn btn-ghost btn-sm">Log Out</a>
      </div>
    </header>

    <!-- Page content -->
    <main class="page-content">
      <?php
      $pageFile = VIEW_PATH . '/pages/' . ($page ?? 'dashboard') . '.php';
      if (file_exists($pageFile)) require $pageFile;
      else echo '<p>Page not found.</p>';
      ?>
    </main>
  </div>
</div>

<script>window.BASE_PATH = "<?= BASE_PATH ?>";</script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
