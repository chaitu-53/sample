<nav>
  <a href="index.php">Home</a> |
  <a href="master.php">Departments</a> |
  <a href="detail.php">Tasks</a> |
  <a href="reports.php">Reports</a> |
  <?php if(isset($_SESSION['user'])): ?>
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="login.php">Login</a> |
    <a href="register.php">Register</a>
  <?php endif; ?>
</nav> 