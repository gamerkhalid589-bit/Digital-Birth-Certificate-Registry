<?php
require_once 'config/db.php';
$pageTitle = "Registry Ledger";

$search = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT * FROM births
        WHERE child_name LIKE :q OR registry_no LIKE :q
        ORDER BY id DESC
    ");
    $stmt->execute([':q' => '%' . $search . '%']);
} else {
    $stmt = $pdo->query("SELECT * FROM births ORDER BY id DESC");
}
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="panel">
  <div class="panel-head">
    <div>
      <div class="section-title">Registry Ledger</div>
      <div style="font-size:.8rem; color:#8a8474;">All recorded births, most recent first.</div>
    </div>
    <form method="GET" class="d-flex gap-2">
      <input type="text" name="q" class="form-control form-control-sm" placeholder="Search by name or No."
             value="<?php echo htmlspecialchars($search); ?>">
      <button class="btn btn-sm btn-outline-registry" type="submit">Search</button>
    </form>
  </div>
  <div class="panel-body pt-2">
    <table class="table" style="font-size:.86rem;">
      <thead>
        <tr style="font-size:.7rem; text-transform:uppercase; color:#8a8474;">
          <th>No.</th>
          <th>Child</th>
          <th>Date of Birth</th>
          <th>Facility</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($records) === 0): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">No records found.</td></tr>
        <?php endif; ?>

        <?php foreach ($records as $r): ?>
        <tr>
          <td class="ledger-no"><?php echo htmlspecialchars($r['registry_no']); ?></td>
          <td><?php echo htmlspecialchars($r['child_name']); ?></td>
          <td><?php echo date('d M Y', strtotime($r['date_of_birth'])); ?></td>
          <td><?php echo htmlspecialchars($r['place_of_birth']); ?></td>
          <td>
            <?php
              $statusClass = 'status-draft';
              if ($r['status'] === 'Issued') $statusClass = 'status-issued';
              if ($r['status'] === 'Pending') $statusClass = 'status-pending';
            ?>
            <span class="status-chip <?php echo $statusClass; ?>"><?php echo $r['status']; ?></span>
          </td>
          <td>
            <a href="certificate.php?id=<?php echo $r['id']; ?>" style="color:var(--green); font-size:.8rem; text-decoration:none;">View →</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'includes/footer.php'; ?>