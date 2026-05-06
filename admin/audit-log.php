<?php
require_once '../config.php';
require_once '../functions.php';
applySecurityHeaders();
requirePermission('view:audit');

$filters = [
    'action' => trim((string) ($_GET['action'] ?? '')),
    'entity_type' => trim((string) ($_GET['entity_type'] ?? '')),
    'search' => trim((string) ($_GET['search'] ?? '')),
];

$perPage = 10;
$page = (int) ($_GET['page'] ?? 1);
if ($page < 1) {
  $page = 1;
}
$totalRows = getAuditLogCount($filters);
$totalPages = max(1, (int) ceil($totalRows / $perPage));
if ($page > $totalPages) {
  $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$logs = getAuditLogs($filters, $perPage, $offset);
$actions = auditActionOptions();
$entityTypes = auditEntityTypeOptions();

$queryBase = array_filter([
  'action' => $filters['action'],
  'entity_type' => $filters['entity_type'],
  'search' => $filters['search'],
], static fn($value): bool => $value !== '' && $value !== null);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Audit Log — <?= SITE_NAME ?></title>
<link rel="stylesheet" href="../app.css.php">
<style>
.filters{display:grid;grid-template-columns:1fr 1fr 1.2fr auto;gap:12px;align-items:end}
.details{max-width:380px;white-space:pre-wrap;word-break:break-word;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:12px;color:var(--theme-text-muted)}
.pagination{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:14px}
.pagination a,.pagination span{display:inline-flex;align-items:center;justify-content:center;min-width:38px;padding:8px 12px;border-radius:8px;border:1px solid var(--theme-border-soft);text-decoration:none;font-size:13px}
.pagination a{background:var(--theme-surface);color:var(--theme-text)}
.pagination a:hover{background:var(--theme-surface-alt)}
.pagination .disabled{color:var(--theme-text-muted);background:var(--theme-surface-soft)}
.pagination .current{background:var(--theme-primary);color:var(--theme-primary-text);border-color:var(--theme-primary)}
@media(max-width:1100px){.filters{grid-template-columns:1fr}table{display:block;overflow-x:auto;white-space:nowrap}}
</style>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
<?php
$navBase = '../';
$navCurrent = 'audit';
$navPageTitle = 'Audit Log';
$navPageSubtitle = SITE_NAME;
require __DIR__ . '/../includes/app_shell_start.php';
?>

<div class="container container-xl">
  <div class="panel">
    <form method="GET" class="filters">
      <div>
        <label>Action</label>
        <select name="action">
          <option value="">ทั้งหมด</option>
          <?php foreach ($actions as $action): ?>
          <option value="<?= htmlspecialchars($action) ?>" <?= $filters['action'] === $action ? 'selected' : '' ?>><?= htmlspecialchars($action) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Entity Type</label>
        <select name="entity_type">
          <option value="">ทั้งหมด</option>
          <?php foreach ($entityTypes as $entityType): ?>
          <option value="<?= htmlspecialchars($entityType) ?>" <?= $filters['entity_type'] === $entityType ? 'selected' : '' ?>><?= htmlspecialchars($entityType) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>ค้นหา</label>
        <input type="text" name="search" value="<?= htmlspecialchars($filters['search']) ?>" placeholder="actor, entity key, details">
      </div>
      <button type="submit">กรองข้อมูล</button>
    </form>
  </div>

  <div class="panel">
    <table>
      <thead>
        <tr>
          <th>เวลา</th>
          <th>Action</th>
          <th>Entity</th>
          <th>Actor</th>
          <th>IP</th>
          <th>Request ID</th>
          <th>Details</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($logs as $log): ?>
        <tr>
          <td><?= htmlspecialchars($log['created_at']) ?></td>
          <td><?= htmlspecialchars($log['action']) ?></td>
          <td><?= htmlspecialchars($log['entity_type'] . ':' . $log['entity_key']) ?></td>
          <td><?= htmlspecialchars((string) ($log['actor_name'] ?? '-')) ?></td>
          <td><?= htmlspecialchars((string) ($log['ip_address'] ?? '-')) ?></td>
          <td><?= htmlspecialchars((string) ($log['request_id'] ?? '-')) ?></td>
          <td class="details"><?= htmlspecialchars((string) ($log['details'] ?? '')) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="pagination">
      <div style="font-size:13px;color:var(--theme-text-muted)">
        แสดง <?= $totalRows > 0 ? (int) ($offset + 1) : 0 ?>-<?= (int) min($offset + $perPage, $totalRows) ?> จาก <?= (int) $totalRows ?> รายการ
      </div>
      <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
        <?php if ($page > 1): ?>
          <a href="?<?= htmlspecialchars(http_build_query($queryBase + ['page' => 1])) ?>">หน้าแรก</a>
          <a href="?<?= htmlspecialchars(http_build_query($queryBase + ['page' => $page - 1])) ?>">ก่อนหน้า</a>
        <?php else: ?>
          <span class="disabled">หน้าแรก</span>
          <span class="disabled">ก่อนหน้า</span>
        <?php endif; ?>

        <span class="current">หน้า <?= (int) $page ?> / <?= (int) $totalPages ?></span>

        <?php if ($page < $totalPages): ?>
          <a href="?<?= htmlspecialchars(http_build_query($queryBase + ['page' => $page + 1])) ?>">ถัดไป</a>
          <a href="?<?= htmlspecialchars(http_build_query($queryBase + ['page' => $totalPages])) ?>">หน้าสุดท้าย</a>
        <?php else: ?>
          <span class="disabled">ถัดไป</span>
          <span class="disabled">หน้าสุดท้าย</span>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../includes/app_shell_end.php'; ?>
</body>
</html>