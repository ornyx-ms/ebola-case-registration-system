<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/ui.php";
$siteAssetPrefix = $asset_prefix ?? "";
$siteNavPrefix = $nav_prefix ?? "";
$currentScript = str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '');
$isSection = static function (string $needle) use ($currentScript): bool {
    return strpos($currentScript, $needle) !== false;
};
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#102a43">
  <title><?= htmlspecialchars($page_title ?? "Ebola Surveillance System", ENT_QUOTES, "UTF-8") ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= htmlspecialchars($siteAssetPrefix, ENT_QUOTES, "UTF-8") ?>assets/css/style.css?v=20261213a">
  <script>document.documentElement.classList.add('js-ready');</script>
</head>
<body>
<header class="topbar">
  <a class="brand-lockup" href="<?= htmlspecialchars($siteNavPrefix, ENT_QUOTES, "UTF-8") ?>dashboard.php" aria-label="Ebola Surveillance dashboard">
    <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span></span>
    <span class="brand-copy"><strong>Ebola Surveillance</strong><small>Information System</small></span>
  </a>
  <?php if (!empty($_SESSION['user_id'])): ?>
    <button class="mobile-menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" data-menu-toggle><span></span><span></span><span></span></button>
    <nav class="topbar-nav" data-menu aria-label="Primary navigation">
      <div class="topbar-links">
        <a class="<?= $isSection('/dashboard.php') ? 'is-active' : '' ?>" href="<?= htmlspecialchars($siteNavPrefix, ENT_QUOTES, "UTF-8") ?>dashboard.php">Dashboard</a>
        <a class="<?= $isSection('/cases/') ? 'is-active' : '' ?>" href="<?= htmlspecialchars($siteNavPrefix, ENT_QUOTES, "UTF-8") ?>cases/index.php">Cases</a>
        <a class="<?= $isSection('/contacts/') ? 'is-active' : '' ?>" href="<?= htmlspecialchars($siteNavPrefix, ENT_QUOTES, "UTF-8") ?>contacts/index.php">Contacts</a>
        <a class="<?= $isSection('/exposures/') ? 'is-active' : '' ?>" href="<?= htmlspecialchars($siteNavPrefix, ENT_QUOTES, "UTF-8") ?>exposures/index.php">Exposures</a>
        <a class="<?= $isSection('/followups/') ? 'is-active' : '' ?>" href="<?= htmlspecialchars($siteNavPrefix, ENT_QUOTES, "UTF-8") ?>followups/index.php">Follow-ups</a>
        <a class="<?= $isSection('/referrals/') ? 'is-active' : '' ?>" href="<?= htmlspecialchars($siteNavPrefix, ENT_QUOTES, "UTF-8") ?>referrals/index.php">Referrals</a>
        <a class="<?= $isSection('/reports/') ? 'is-active' : '' ?>" href="<?= htmlspecialchars($siteNavPrefix, ENT_QUOTES, "UTF-8") ?>reports/index.php">Reports</a>
      </div>
      <div class="topbar-account">
        <span class="nav-user"><?= htmlspecialchars($_SESSION['full_name'] ?? 'User', ENT_QUOTES, 'UTF-8') ?></span>
        <a class="logout-link" href="<?= htmlspecialchars($siteNavPrefix, ENT_QUOTES, "UTF-8") ?>logout.php">Log out <span aria-hidden="true">↗</span></a>
      </div>
    </nav>
  <?php endif; ?>
</header>
<main class="container">
