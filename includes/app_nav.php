<?php
declare(strict_types=1);

/**
 * Shared sidebar navigation. Expects $navBase ('' | '../'), $navCurrent, $navPageTitle.
 * Optional: $navPageSubtitle (string), $navUserBadge (?string).
 */
$navPageSubtitle = $navPageSubtitle ?? '';
$navUserBadge = $navUserBadge ?? null;

$rootHref = static function (string $file) use ($navBase): string {
    return $navBase . $file;
};
$adminHref = static function (string $file) use ($navBase): string {
    return $navBase . 'admin/' . $file;
};
$act = static function (string $key) use ($navCurrent): string {
    return ($navCurrent === $key) ? ' is-active' : '';
};

$cu = currentUser();
$logoUrl = $navBase . 'assets/logo-app.png';
?>
<aside class="sidebar" id="app-shell-sidebar" aria-label="เมนูหลัก">
    <div class="sidebar-brand">
        <a href="<?= htmlspecialchars($rootHref('index.php'), ENT_QUOTES, 'UTF-8') ?>" class="sidebar-brand-lockup">
            <span class="sidebar-logo-frame" aria-hidden="true">
                <img src="<?= htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') ?>" class="sidebar-logo" width="200"
                    height="90" alt="">
            </span>
            <span class="sidebar-brand-name"><?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?></span>
        </a>
    </div>
    <div class="sidebar-heading">
        <div class="sidebar-title"><?= htmlspecialchars($navPageTitle, ENT_QUOTES, 'UTF-8') ?></div>
        <?php if ($navPageSubtitle !== ''): ?>
        <div class="sidebar-sub"><?= htmlspecialchars($navPageSubtitle, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
    </div>
    <?php if ($navUserBadge !== null && $navUserBadge !== ''): ?>
    <div class="sidebar-user"><?= htmlspecialchars($navUserBadge, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <nav class="sidebar-nav">
        <?php if (!$cu): ?>
        <a class="sidebar-link<?= $act('dashboard') ?>"
            href="<?= htmlspecialchars($rootHref('index.php'), ENT_QUOTES, 'UTF-8') ?>">Dashboard</a>
        <a class="sidebar-link"
            href="<?= htmlspecialchars($rootHref('login.php'), ENT_QUOTES, 'UTF-8') ?>">เข้าสู่ระบบเจ้าหน้าที่</a>
        <?php else: ?>
        <a class="sidebar-link<?= $act('dashboard') ?>"
            href="<?= htmlspecialchars($rootHref('index.php'), ENT_QUOTES, 'UTF-8') ?>">Dashboard</a>
        <?php if (userCanEditReadiness($cu)): ?>
        <a class="sidebar-link<?= $act('input') ?>"
            href="<?= htmlspecialchars($rootHref('input.php'), ENT_QUOTES, 'UTF-8') ?>">กรอกข้อมูล</a>
        <?php endif; ?>
        <?php if (currentUserCan('manage:users')): ?>
        <a class="sidebar-link<?= $act('users') ?>"
            href="<?= htmlspecialchars($adminHref('users.php'), ENT_QUOTES, 'UTF-8') ?>">จัดการผู้ใช้</a>
        <?php endif; ?>
        <?php if (currentUserCan('manage:units')): ?>
        <a class="sidebar-link<?= $act('units') ?>"
            href="<?= htmlspecialchars($adminHref('units.php'), ENT_QUOTES, 'UTF-8') ?>">จัดการหน่วย</a>
        <?php endif; ?>
        <?php if (currentUserCan('manage:items')): ?>
        <a class="sidebar-link<?= $act('readiness_items') ?>"
            href="<?= htmlspecialchars($adminHref('readiness-items.php'), ENT_QUOTES, 'UTF-8') ?>">รายการประเมิน</a>
        <a class="sidebar-link<?= $act('readiness_display') ?>"
            href="<?= htmlspecialchars($adminHref('readiness-display-settings.php'), ENT_QUOTES, 'UTF-8') ?>">การแสดงผลมิติ</a>
        <a class="sidebar-link<?= $act('manual_overrides') ?>"
            href="<?= htmlspecialchars($adminHref('manual-overrides.php'), ENT_QUOTES, 'UTF-8') ?>">Manual Overrides</a>
        <a class="sidebar-link<?= $act('readiness_sync') ?>"
            href="<?= htmlspecialchars($adminHref('readiness-sync.php'), ENT_QUOTES, 'UTF-8') ?>">Sync Config</a>
        <?php endif; ?>
        <?php if (currentUserCan('manage:api')): ?>
        <a class="sidebar-link<?= $act('api_clients') ?>"
            href="<?= htmlspecialchars($adminHref('api-clients.php'), ENT_QUOTES, 'UTF-8') ?>">API Clients</a>
        <a class="sidebar-link<?= $act('mock_api_map') ?>"
            href="<?= htmlspecialchars($adminHref('mock-percent-mappings.php'), ENT_QUOTES, 'UTF-8') ?>">Mock API
            Map</a>
        <?php endif; ?>
        <?php if (currentUserCan('view:audit')): ?>
        <a class="sidebar-link<?= $act('audit') ?>"
            href="<?= htmlspecialchars($adminHref('audit-log.php'), ENT_QUOTES, 'UTF-8') ?>">Audit Log</a>
        <?php endif; ?>
        <a class="sidebar-link sidebar-link-muted"
            href="<?= htmlspecialchars($rootHref('logout.php'), ENT_QUOTES, 'UTF-8') ?>">ออกจากระบบ</a>
        <?php endif; ?>
    </nav>
</aside>