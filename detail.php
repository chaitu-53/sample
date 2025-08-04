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
        <ul class="list-group list-group-flush mb-4">
        <?php $departments = $conn->query("SELECT DISTINCT department FROM users");
        while($row = $departments->fetch_assoc()): ?>
          <li class="list-group-item bg-transparent border-0 fs-5">
            <a href="?dept=<?php echo urlencode($row['department']); ?>" class="text-info"><i class="bi bi-building me-2"></i><?php echo htmlspecialchars($row['department']); ?></a>
          </li>
        <?php endwhile; ?>
        </ul>
        <?php if(isset($_GET['dept'])): $dept = $_GET['dept']; $users = $conn->query("SELECT * FROM users WHERE department='$dept'"); ?>
          <h4 class="mb-3">Employees in <span class="text-info"><?php echo htmlspecialchars($dept); ?></span></h4>
          <ul class="list-group list-group-flush">
            <?php while($user = $users->fetch_assoc()): ?>
              <li class="list-group-item bg-transparent border-0 fs-6"><i class="bi bi-person-circle me-2"></i><?php echo htmlspecialchars($user['username']); ?></li>
            <?php endwhile; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?> 