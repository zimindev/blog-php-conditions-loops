<?php if ($posts): ?>
  <?php foreach ($posts as $post): ?>
    <h2><?= htmlspecialchars($post['title']) ?></h2>
  <?php endforeach; ?>
<?php else: ?>
  <p>Nothing here yet.</p>
<?php endif; ?>
