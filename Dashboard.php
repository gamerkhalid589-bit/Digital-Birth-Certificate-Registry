<?php
require_once 'config/db.php';
$pageTitle = "Dashboard";
$activeNav = "dashboard";

$total     = (int) $pdo->query("SELECT COUNT(*) FROM births")->fetchColumn();
$thisMonth = (int) $pdo->query("SELECT COUNT(*) FROM births WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())")->fetchColumn();
$pending   = (int) $pdo->query("SELECT COUNT(*) FROM births WHERE status = 'Pending'")->fetchColumn();

$recent = $pdo->query("SELECT * FROM births ORDER BY id DESC LIMIT 5")->fetchAll();

include 'includes/header.php';
?>

<div class="page-head">
  <span class="eyebrow">Registry Overview</span>
  <h1>Overview</h1>
  <p>Summary of all births recorded in the system.</p>
</div>

<div class="stat-row" style="margin-bottom:32px;">
  <div class="stamp-card">
    <div class="stamp"><span><?php echo $total; ?></span></div>
    <div>
      <div class="label">Total registered</div>
      <div class="value"><?php echo $total; ?></div>
    </div>
  </div>
  <div class="stamp-card">
    <div class="stamp"><span><?php echo $thisMonth; ?></span></div>
    <div>
      <div class="label">Recorded this month</div>
      <div class="value"><?php echo $thisMonth; ?></div>
    </div>
  </div>
  <div class="stamp-card pending">
    <div class="stamp"><span><?php echo $pending; ?></span></div>
    <div>
      <div class="label">Awaiting issue</div>
      <div class="value"><?php echo $pending; ?></div>
    </div>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <div class="section-title">Latest entries</div>
    <a href="ledger.php" class="btn btn-outline-registry">View full ledger →</a>
  </div>
  <div class="panel-body" style="padding-top:6px;">
    <?php if (count($recent) === 0): ?>
      <div class="empty-state">
        <div class="glyph">— · —</div>
        No births have been recorded yet.<br>
        <a href="register.php">Register the first birth</a> to begin the ledger.
      </div>
    <?php else: ?>
      <table class="ledger">
        <thead>
          <tr><th>No.</th><th>Child</th><th>Date of birth</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
          <?php foreach ($recent as $r): ?>
          <tr>
            <td><span class="reg-no"><?php echo htmlspecialchars($r['registry_no']); ?></span></td>
            <td><?php echo htmlspecialchars($r['child_name']); ?></td>
            <td><?php echo date('d M Y', strtotime($r['date_of_birth'])); ?></td>
            <td>
              <?php
                $statusClass = 'status-draft';
                if ($r['status'] === 'Issued') $statusClass = 'status-issued';
                if ($r['status'] === 'Pending') $statusClass = 'status-pending';
              ?>
              <span class="status-chip <?php echo $statusClass; ?>"><?php echo htmlspecialchars($r['status']); ?></span>
            </td>
            <td><a href="ledger.php">View →</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>