<?php
require_once dirname(__DIR__) . '/config/db.php';
require_login();

// status actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $id     = (int)($_POST['id'] ?? 0);
    $status = (string)($_POST['status'] ?? '');
    if ($id && in_array($status, ['new', 'read', 'archived'], true)) {
        db()->prepare('UPDATE inquiries SET status = ? WHERE id = ?')->execute([$status, $id]);
    }
    header('Location: index.php?status=' . urlencode((string)($_GET['status'] ?? 'all')));
    exit;
}

$filter = (string)($_GET['status'] ?? 'all');
$where  = '';
$params = [];
if (in_array($filter, ['new', 'read', 'archived'], true)) {
    $where  = 'WHERE status = ?';
    $params = [$filter];
}
$rows = db()->prepare("SELECT * FROM inquiries $where ORDER BY created_at DESC LIMIT 200");
$rows->execute($params);
$inquiries = $rows->fetchAll();

$counts = ['all' => 0, 'new' => 0, 'read' => 0, 'archived' => 0];
foreach (db()->query('SELECT status, COUNT(*) c FROM inquiries GROUP BY status') as $r) {
    $counts[$r['status']] = (int)$r['c'];
    $counts['all']       += (int)$r['c'];
}
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Inquiries — NorthPoint admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="np-admin-body">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
      <h1 class="np-h2 mb-1">Inquiries</h1>
      <span class="np-tert">Logged in as <?= e($_SESSION['admin_name'] ?? 'staff') ?></span>
    </div>
    <div class="d-flex gap-2 align-items-center">
      <a class="btn np-btn-ghost btn-sm" href="../index.php" target="_blank">View site</a>
      <a class="btn np-btn-solid btn-sm" href="logout.php">Log out</a>
    </div>
  </div>

  <div class="d-flex gap-2 mb-4 flex-wrap">
    <?php foreach (['all' => 'All', 'new' => 'New', 'read' => 'Read', 'archived' => 'Archived'] as $k => $label): ?>
      <a class="np-filter <?= $filter === $k ? 'active' : '' ?>" href="?status=<?= $k ?>">
        <?= $label ?> <span class="np-filter-count"><?= $counts[$k] ?></span>
      </a>
    <?php endforeach; ?>
  </div>

  <?php if (!$inquiries): ?>
    <p class="np-tert">No inquiries in this view yet.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table np-table align-middle">
        <thead>
          <tr><th>Received</th><th>Name</th><th>Contact</th><th>Service</th><th>Property</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($inquiries as $q): ?>
          <tr class="<?= $q['status'] === 'new' ? 'np-row-new' : '' ?>">
            <td class="text-nowrap"><?= e(date('M j, g:ia', strtotime($q['created_at']))) ?>
              <?= $q['is_emergency'] ? '<span class="np-chip ms-1"><span class="np-pulse"></span>urgent</span>' : '' ?></td>
            <td><b><?= e($q['name']) ?></b>
              <?php if ($q['message']): ?><div class="np-msg-preview"><?= e(mb_strimwidth($q['message'], 0, 90, '…')) ?></div><?php endif; ?>
              <?php if ($q['address']): ?><div class="np-tert" style="font-size:12px"><?= e($q['address']) ?></div><?php endif; ?>
            </td>
            <td class="text-nowrap"><?= e($q['phone']) ?><br><span class="np-tert"><?= e($q['email']) ?></span></td>
            <td><?= e($q['service']) ?></td>
            <td><?= e(ucfirst($q['property_type'])) ?></td>
            <td><span class="np-status np-status-<?= e($q['status']) ?>"><?= e($q['status']) ?></span></td>
            <td class="text-nowrap text-end">
              <?php if ($q['status'] !== 'read'): ?>
                <form method="post" class="d-inline"><?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int)$q['id'] ?>"><input type="hidden" name="status" value="read">
                  <button class="btn np-btn-ghost btn-sm">Mark read</button>
                </form>
              <?php endif; ?>
              <?php if ($q['status'] !== 'archived'): ?>
                <form method="post" class="d-inline"><?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int)$q['id'] ?>"><input type="hidden" name="status" value="archived">
                  <button class="btn np-btn-ghost btn-sm">Archive</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
</body></html>
