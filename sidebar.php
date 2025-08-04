<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<div class="d-flex flex-column flex-shrink-0 p-3 bg-white border-end shadow-sm" style="width: 220px; min-height: 90vh;">
  <ul class="nav nav-pills flex-column mb-auto gap-2">
    <li class="nav-item"><a href="index.php" class="nav-link"><i class="bi bi-house-door me-2"></i>Dashboard</a></li>
    <li><a href="master.php" class="nav-link"><i class="bi bi-people me-2"></i>Employees</a></li>
    <li><a href="tasks.php" class="nav-link"><i class="bi bi-clipboard2-check me-2"></i>Tasks</a></li>
    <li><a href="reports.php" class="nav-link"><i class="bi bi-bar-chart-line me-2"></i>Reports</a></li>
    <?php if(isset($_SESSION['user'])): ?>
      <li class="mt-3"><a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
    <?php endif; ?>
  </ul>
</div> 