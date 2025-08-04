<?php
require 'config.php';
include 'header.php';
include 'navbar.php';
?>
<div class="container-fluid">
  <div class="row">
    <div class="col-md-3">
      <?php include 'sidebar.php'; ?>
    </div>
    <div class="col-md-9">
      <div class="card shadow-sm p-4 mt-4">
        <h2 class="mb-4"><i class="bi bi-people me-2"></i>Departments</h2>
        <ul class="list-group list-group-flush">
        <?php $result = $conn->query("SELECT DISTINCT department FROM users");
        while($row = $result->fetch_assoc()): ?>
          <li class="list-group-item bg-transparent text-light border-0 fs-5"><i class="bi bi-building me-2 text-info"></i><?php echo htmlspecialchars($row['department']); ?></li>
        <?php endwhile; ?>
        </ul>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?> 