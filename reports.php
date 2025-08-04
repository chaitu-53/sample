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
        <h2 class="mb-4"><i class="bi bi-bar-chart-line me-2"></i>Task Management Report</h2>
        <div class="row g-3">
          <?php $result = $conn->query("SELECT status, COUNT(*) as count FROM tasks GROUP BY status");
          $statuses = ['pending' => 0, 'in_progress' => 0, 'completed' => 0];
          while($row = $result->fetch_assoc()) { $statuses[$row['status']] = $row['count']; }
          ?>
          <div class="col-md-3">
            <div class="card text-center p-3 bg-light">
              <div class="fs-4 fw-bold text-info">Pending</div>
              <div class="display-6 fw-bold"><?php echo $statuses['pending']; ?></div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card text-center p-3 bg-light">
              <div class="fs-4 fw-bold text-warning">In Progress</div>
              <div class="display-6 fw-bold"><?php echo $statuses['in_progress']; ?></div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card text-center p-3 bg-light">
              <div class="fs-4 fw-bold text-success">Completed</div>
              <div class="display-6 fw-bold"><?php echo $statuses['completed']; ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?> 