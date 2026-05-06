<?php
declare(strict_types=1);

if (!isset($navBase, $navCurrent, $navPageTitle)) {
    throw new LogicException('app_shell_start: ต้องกำหนด $navBase, $navCurrent, และ $navPageTitle');
}
$navPageSubtitle = $navPageSubtitle ?? '';
$navUserBadge = $navUserBadge ?? null;
?>
<div class="app-shell">
<input type="checkbox" id="app-sidebar-toggle" class="app-sidebar-state" tabindex="-1" aria-hidden="true">
<?php require __DIR__ . '/app_nav.php'; ?>
<button type="button" class="sidebar-scrim" aria-label="ปิดเมนู" tabindex="-1"></button>
<div class="app-main-column">
<header class="app-mobile-header">
  <button type="button" class="sidebar-menu-btn" aria-label="เปิดหรือปิดเมนู" aria-expanded="false" aria-controls="app-shell-sidebar">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
      <line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/>
    </svg>
  </button>
  <span class="app-mobile-title"><?= htmlspecialchars($navPageTitle, ENT_QUOTES, 'UTF-8') ?></span>
</header>
<main class="app-main">
