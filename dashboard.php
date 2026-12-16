<?php
require_once __DIR__ . "/includes/auth.php";
require_login();
require_once __DIR__ . "/config/database.php";

$caseCount = (int)$pdo->query("SELECT COUNT(*) FROM cases")->fetchColumn();
$contactCount = (int)$pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$followUpCount = (int)$pdo->query("SELECT COUNT(*) FROM follow_ups")->fetchColumn();
$exposureCount = (int)$pdo->query("SELECT COUNT(*) FROM exposures")->fetchColumn();
$userName = $_SESSION["full_name"] ?? "User";

$modules = [
    ["title" => "Case Registration", "description" => "Register, search, view and update surveillance case records.", "url" => "cases/index.php", "action" => "Open cases"],
    ["title" => "Contact Registration", "description" => "Register contacts, view their records and update contact information.", "url" => "contacts/index.php", "action" => "Open contacts"],
    ["title" => "Exposure Records", "description" => "Record and review exposure links between a contact and a case.", "url" => "exposures/index.php", "action" => "Open exposures"],
    ["title" => "Follow-up Records", "description" => "Record contact follow-up dates, outcomes and notes.", "url" => "followups/index.php", "action" => "Open follow-ups"],
    ["title" => "Referrals", "description" => "Record and review referral destination, reason and status.", "url" => "referrals/index.php", "action" => "Open referrals"],
    ["title" => "Reports", "description" => "Review summaries of cases, contacts, follow-ups, exposures and referrals.", "url" => "reports/index.php", "action" => "Open reports"],
];
if (($_SESSION["role"] ?? "") === "System Administrator") {
    $modules[] = ["title" => "User Management", "description" => "Create staff accounts, assign roles, reset passwords and activate or deactivate users.", "url" => "users/index.php", "action" => "Manage users"];
    $modules[] = ["title" => "Audit Logs", "description" => "Review account and system activity for accountability.", "url" => "audit_logs/index.php", "action" => "View audit logs"];
}

$page_title = "Dashboard";
require __DIR__ . "/includes/header.php";
?>
<section class="dashboard-hero">
  <div class="hero-content">
    <span class="eyebrow"><span class="live-dot"></span> SURVEILLANCE WORKSPACE</span>
    <h1>Welcome back,<br><span><?= htmlspecialchars($userName, ENT_QUOTES, "UTF-8") ?></span></h1>
    <p>Manage surveillance records and follow-up activities from one workspace.</p>
    <div class="hero-meta"><span class="role-indicator"><?= htmlspecialchars($_SESSION["role"] ?? "", ENT_QUOTES, "UTF-8") ?></span><span class="hero-meta-note">Your assigned access level</span></div>
  </div>
  <div class="hero-art" aria-hidden="true"><div class="hero-orbit orbit-one"></div><div class="hero-orbit orbit-two"></div><div class="hero-core">ES</div><span class="hero-spark spark-one">✳</span><span class="hero-spark spark-two">+</span></div>
</section>

<div class="section-kicker"><span>AT A GLANCE</span><span class="section-rule"></span></div>
<div class="grid stats-grid">
  <section class="card stat-card"><span class="stat-icon stat-blue">▣</span><div><p class="stat-label">Registered cases</p><p class="stat-number" data-count="<?= $caseCount ?>"><?= $caseCount ?></p></div><span class="stat-foot">Total records</span></section>
  <section class="card stat-card"><span class="stat-icon stat-teal">◎</span><div><p class="stat-label">Registered contacts</p><p class="stat-number" data-count="<?= $contactCount ?>"><?= $contactCount ?></p></div><span class="stat-foot">Total records</span></section>
  <section class="card stat-card"><span class="stat-icon stat-violet">↻</span><div><p class="stat-label">Follow-up records</p><p class="stat-number" data-count="<?= $followUpCount ?>"><?= $followUpCount ?></p></div><span class="stat-foot">Total records</span></section>
  <section class="card stat-card"><span class="stat-icon stat-amber">⌁</span><div><p class="stat-label">Exposure records</p><p class="stat-number" data-count="<?= $exposureCount ?>"><?= $exposureCount ?></p></div><span class="stat-foot">Total records</span></section>
</div>

<section class="panel modules-panel">
  <div class="page-heading">
    <div>
      <h2>System modules</h2>
      <p class="muted">Choose a module to continue working.</p>
    </div>
  </div>
  <div class="grid module-grid">
    <?php
      $moduleIcons = ["Case Registration"=>"▤", "Contact Registration"=>"◎", "Exposure Records"=>"⌁", "Follow-up Records"=>"↻", "Referrals"=>"↗", "Reports"=>"▥", "User Management"=>"♙", "Audit Logs"=>"◷"];
      foreach ($modules as $module):
        $moduleIcon = $moduleIcons[$module["title"]] ?? "✳";
    ?>
      <article class="module-card">
        <div class="module-card-top"><span class="module-icon"><?= htmlspecialchars($moduleIcon) ?></span><span class="module-arrow" aria-hidden="true">↗</span></div>
        <h3><?= htmlspecialchars($module["title"]) ?></h3>
        <p><?= htmlspecialchars($module["description"]) ?></p>
        <a class="module-action" href="<?= htmlspecialchars($module["url"]) ?>"><?= htmlspecialchars($module["action"]) ?><span aria-hidden="true">→</span></a>
      </article>
    <?php endforeach; ?>
</div>

</section>
<?php require __DIR__ . "/includes/footer.php"; ?>
