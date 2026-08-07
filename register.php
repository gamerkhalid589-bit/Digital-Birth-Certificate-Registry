<?php
$pageTitle = "Register Birth";
include 'includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="panel">
      <div class="panel-head">
        <div>
          <div class="section-title">New Birth Record</div>
          <div style="font-size:.8rem; color:#8a8474;">Fill in all fields, then save to the registry.</div>
        </div>
      </div>
      <div class="panel-body">

        <?php if (isset($_GET['saved'])): ?>
          <div class="alert alert-success">
            Record saved successfully. Registry No: <strong><?php echo htmlspecialchars($_GET['saved']); ?></strong>
          </div>
        <?php endif; ?>

        <form action="save_birth.php" method="POST">
          <div class="mb-3">
            <label class="form-label">Child's full name</label>
            <input type="text" name="child_name" class="form-control" required placeholder="e.g. Amina Yusuf Warsame">
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label">Date of birth</label>
              <input type="date" name="date_of_birth" class="form-control" required>
            </div>
            <div class="col-6">
              <label class="form-label">Sex</label>
              <select name="sex" class="form-select" required>
                <option value="Female">Female</option>
                <option value="Male">Male</option>
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Mother's full name</label>
            <input type="text" name="mother_name" class="form-control mb-2" required placeholder="e.g. Hodan Ali Farah">
            <label class="form-label">Father's full name</label>
            <input type="text" name="father_name" class="form-control" required placeholder="e.g. Yusuf Warsame Nur">
          </div>

          <div class="mb-4">
            <label class="form-label">Place of birth</label>
            <input type="text" name="place_of_birth" class="form-control mb-2" required value="Hargeisa General Hospital">
            <label class="form-label">Attending midwife / doctor</label>
            <input type="text" name="attending_staff" class="form-control" placeholder="Staff name">
          </div>

          <button type="submit" class="btn btn-registry px-3">Save to Registry</button>
          <a href="index.php" class="btn btn-outline-registry px-3">Cancel</a>
        </form>

      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>