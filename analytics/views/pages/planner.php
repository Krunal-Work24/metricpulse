<?php $pageTitle = 'Content Planner'; ?>

<?php $msg=flash('success'); if($msg): ?><div class="flash flash-success"><?= e($msg) ?></div><?php endif; ?>
<?php $err=flash('error');   if($err): ?><div class="flash flash-error"><?= e($err) ?></div><?php endif; ?>

<!-- New post form -->
<div class="card" style="padding:24px;border-color:rgba(56,189,248,.15);margin-bottom:18px">
  <div style="font-size:15px;font-weight:700;margin-bottom:14px">✍️ Create New Post</div>
  <form method="POST" action="<?= url('planner') ?>">
    <?= csrf_field() ?>
    <div class="form-group">
      <textarea name="content" class="form-control" placeholder="What do you want to share? Use emojis, hashtags…" required></textarea>
    </div>
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <label class="form-label" style="margin:0">Platform:</label>
        <?php $platLabels=['facebook'=>'Facebook','instagram'=>'Instagram','reddit'=>'Reddit','twitter'=>'Twitter / X','website'=>'Career Advisor']; foreach($platLabels as $p=>$pl): ?>
        <label style="cursor:pointer;display:flex;align-items:center;gap:5px;font-size:13px">
          <input type="radio" name="platform" value="<?= $p ?>" <?= $p==='facebook'?'checked':'' ?>> <?= e($pl) ?>
        </label>
        <?php endforeach; ?>
      </div>
      <div style="display:flex;gap:10px;align-items:center">
        <input type="datetime-local" name="scheduled_at" class="form-control" style="width:auto">
        <button type="submit" class="btn btn-primary">Schedule →</button>
      </div>
    </div>
  </form>
</div>

<!-- Queue -->
<div class="card">
  <div class="card-header">
    <div class="card-title">📅 Scheduled Queue</div>
    <span class="badge badge-cyan"><?= count($posts) ?> posts</span>
  </div>
  <?php if(empty($posts)): ?>
  <div style="padding:36px;text-align:center;color:var(--dim)">No posts in queue. Add one above.</div>
  <?php else:
  $statusColor=['scheduled'=>'green','draft'=>'orange','published'=>'purple'];
  $platColor=['facebook'=>'cyan','instagram'=>'pink','reddit'=>'orange','twitter'=>'cyan','website'=>'purple'];
  $platLabel=['facebook'=>'Facebook','instagram'=>'Instagram','reddit'=>'Reddit','twitter'=>'Twitter / X','website'=>'Career Advisor'];
  foreach($posts as $post):
    $sc=$statusColor[$post['status']]??'cyan';
    $pc=$platColor[$post['platform']]??'cyan';
  ?>
  <div style="padding:16px 22px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:flex-start;gap:16px">
    <div style="flex:1">
      <div style="display:flex;gap:7px;margin-bottom:8px">
        <span class="badge badge-<?= $pc ?>"><?= e($platLabel[$post['platform']] ?? ucfirst($post['platform'])) ?></span>
        <span class="badge badge-<?= $sc ?>"><?= e($post['status']) ?></span>
      </div>
      <div style="font-size:13px;line-height:1.5;margin-bottom:6px"><?= e($post['content']) ?></div>
      <div style="font-size:11px;color:var(--dim)">🕐 <?= $post['scheduled_at'] ? date('M j, Y · g:ia', strtotime($post['scheduled_at'])) : 'Not scheduled' ?></div>
    </div>
    <form method="POST" action="<?= url('planner/' . $post['id'] . '/delete') ?>">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-danger btn-sm" data-confirm="Remove this post?">Remove</button>
    </form>
  </div>
  <?php endforeach; endif; ?>
</div>
