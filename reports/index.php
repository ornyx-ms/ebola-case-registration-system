<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/database.php';

function report_h($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$caseTotal = (int)$pdo->query("SELECT COUNT(*) FROM cases")->fetchColumn();
$contactTotal = (int)$pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$exposureTotal = (int)$pdo->query("SELECT COUNT(*) FROM exposures")->fetchColumn();
$followUpTotal = (int)$pdo->query("SELECT COUNT(*) FROM follow_ups")->fetchColumn();
$referralTotal = (int)$pdo->query("SELECT COUNT(*) FROM referrals")->fetchColumn();

$caseStatuses = $pdo->query("
    SELECT case_status AS label, COUNT(*) AS total
    FROM cases
    GROUP BY case_status
    ORDER BY FIELD(case_status, 'Suspected', 'Probable', 'Confirmed', 'Discarded')
")->fetchAll();

$contactStatuses = $pdo->query("
    SELECT follow_up_status AS label, COUNT(*) AS total
    FROM contacts
    GROUP BY follow_up_status
    ORDER BY follow_up_status
")->fetchAll();

$followUpOutcomes = $pdo->query("
    SELECT follow_up_outcome AS label, COUNT(*) AS total
    FROM follow_ups
    GROUP BY follow_up_outcome
    ORDER BY follow_up_outcome
")->fetchAll();

$referralStatuses = $pdo->query("
    SELECT referral_status AS label, COUNT(*) AS total
    FROM referrals
    GROUP BY referral_status
    ORDER BY referral_status
")->fetchAll();

$countyRows = $pdo->query("
    SELECT COALESCE(NULLIF(county, ''), 'Not recorded') AS label, COUNT(*) AS total
    FROM cases
    GROUP BY COALESCE(NULLIF(county, ''), 'Not recorded')
    ORDER BY total DESC, label ASC
    LIMIT 10
")->fetchAll();

$recentCases = $pdo->query("
    SELECT case_id, case_code, date_reported, county, sub_county, case_status
    FROM cases
    ORDER BY created_at DESC, case_id DESC
    LIMIT 10
")->fetchAll();

function report_section(string $title, array $rows, int $total = 0): void {
    $max = 0;
    foreach ($rows as $row) $max = max($max, (int)$row['total']);
    echo '<section class="panel report-panel">';
    echo '<div class="panel-header"><h2>' . report_h($title) . '</h2><span class="count-badge">' . count($rows) . ' group' . (count($rows) === 1 ? '' : 's') . '</span></div>';
    if (!$rows) {
        echo '<p class="muted">No records available yet.</p>';
    } else {
        echo '<div class="report-bars">';
        foreach ($rows as $row) {
            $value = (int)$row['total'];
            $width = $max > 0 ? (int)round(($value / $max) * 100) : 0;
            $pct = $total > 0 ? round(($value / $total) * 100) : null;
            echo '<div class="report-bar-row">';
            echo '<div class="report-bar-label"><span>' . report_h($row['label']) . '</span><strong>' . $value . ($pct !== null ? ' <span class="muted small">(' . $pct . '%)</span>' : '') . '</strong></div>';
            echo '<div class="report-bar-track"><div class="report-bar-fill" style="width:0%" data-bar-width="' . $width . '%"></div></div>';
            echo '</div>';
        }
        echo '</div>';
    }
    echo '</section>';
}

$page_title = "Reports";
$nav_prefix = "../";
$asset_prefix = "../";
require __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Reports</span>
    </nav>
    <h1>Surveillance Reports</h1>
    <p class="muted">Summary of surveillance records and case distributions.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="../dashboard.php">Back to dashboard</a>
    <a class="button teal" href="export_cases.php" data-no-loading="true">Export cases CSV</a>
  </div>
</section>

<div class="section-kicker"><span>SURVEILLANCE TOTALS</span><span class="section-rule"></span></div>
<div class="grid stats-grid report-stats">
  <section class="card stat-card"><span class="stat-icon stat-blue">▣</span><div><p class="stat-label">Registered cases</p><p class="stat-number" data-count="<?= $caseTotal ?>"><?= $caseTotal ?></p></div><span class="stat-foot">Total records</span></section>
  <section class="card stat-card"><span class="stat-icon stat-teal">◎</span><div><p class="stat-label">Registered contacts</p><p class="stat-number" data-count="<?= $contactTotal ?>"><?= $contactTotal ?></p></div><span class="stat-foot">Total records</span></section>
  <section class="card stat-card"><span class="stat-icon stat-amber">⌁</span><div><p class="stat-label">Exposure records</p><p class="stat-number" data-count="<?= $exposureTotal ?>"><?= $exposureTotal ?></p></div><span class="stat-foot">Total records</span></section>
  <section class="card stat-card"><span class="stat-icon stat-violet">↻</span><div><p class="stat-label">Follow-up records</p><p class="stat-number" data-count="<?= $followUpTotal ?>"><?= $followUpTotal ?></p></div><span class="stat-foot">Total records</span></section>
  <section class="card stat-card"><span class="stat-icon stat-navy">↗</span><div><p class="stat-label">Referrals</p><p class="stat-number" data-count="<?= $referralTotal ?>"><?= $referralTotal ?></p></div><span class="stat-foot">Total records</span></section>
</div>

<div class="section-kicker"><span>DISTRIBUTION BREAKDOWN</span><span class="section-rule"></span></div>
<div class="grid report-grid">
  <?php report_section('Cases by status', $caseStatuses, $caseTotal); ?>
  <?php report_section('Contacts by follow-up status', $contactStatuses, $contactTotal); ?>
  <?php report_section('Follow-up outcomes', $followUpOutcomes, $followUpTotal); ?>
  <?php report_section('Referrals by status', $referralStatuses, $referralTotal); ?>
  <?php report_section('Cases by county (top 10)', $countyRows, $caseTotal); ?>
</div>

<div class="section-kicker"><span>RECENT ACTIVITY</span><span class="section-rule"></span></div>
<section class="panel report-panel">
  <div class="panel-header">
    <div>
      <h2>Recently registered cases</h2>
      <p class="muted small">Latest 10 case records, ordered by registration time.</p>
    </div>
    <div class="heading-actions">
      <span class="count-badge"><?= count($recentCases) ?> shown</span>
      <a class="button secondary" href="export_cases.php" data-no-loading="true">Export cases CSV</a>
    </div>
  </div>
  <?php if (!$recentCases): ?>
    <div class="empty-state"><strong>No case records available yet</strong>Register a case to see recent activity here.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Case code</th><th>Date reported</th><th>County</th><th>Sub-county</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($recentCases as $case): ?>
          <tr>
            <td class="cell-nowrap"><span class="code-badge"><?= report_h($case['case_code']) ?></span></td>
            <td class="cell-nowrap"><?= report_h($case['date_reported']) ?></td>
            <td><?= report_h($case['county'] ?: 'Not recorded') ?></td>
            <td><?= report_h($case['sub_county'] ?: 'Not recorded') ?></td>
            <td class="cell-nowrap"><span class="pill <?= report_h(status_pill_class($case['case_status'])) ?>"><span class="pill-dot" aria-hidden="true"></span><?= report_h($case['case_status']) ?></span></td>
            <td class="cell-nowrap"><a class="table-action" href="../cases/view.php?id=<?= (int)$case['case_id'] ?>">View <span aria-hidden="true">→</span></a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
