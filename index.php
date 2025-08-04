<?php include 'config.php'; ?>
<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>
<div class="container-fluid">
  <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-3">
      <?php include 'sidebar.php'; ?>
    </div>
    <div class="col-md-7">
      <div class="card shadow-lg p-5 mt-4 text-center">
        <h1 class="display-4 mb-4">Welcome to<br>Task Management System</h1>
        <?php if(isset($_SESSION['user'])): ?>
          <p class="lead fs-3">Hello, <span class="fw-bold text-info"><?php echo $_SESSION['user']['username']; ?></span>!</p>
        <?php else: ?>
          <p class="lead fs-4">Please <a href="login.php" class="fw-bold">login</a> to continue.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?> 