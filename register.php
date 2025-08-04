<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $department = $_POST['department'];
    $stmt = $conn->prepare("INSERT INTO users (username, password, department) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $department);
    if ($stmt->execute()) {
        header("Location: login.php");
        exit;
    } else {
        $error = "Registration failed";
    }
}
?>
<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>
<div class="container-fluid">
  <div class="row justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="col-md-3">
      <?php include 'sidebar.php'; ?>
    </div>
    <div class="col-md-6">
      <div class="card shadow-lg p-5 mt-4">
        <h2 class="mb-4 text-center"><i class="bi bi-person-plus me-2"></i>Register</h2>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Department</label>
            <input name="department" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
        <?php if(isset($error)) echo "<div class='alert alert-danger mt-3'>$error</div>"; ?>
        <div class="mt-3 text-center">
          <span>Already have an account? <a href="login.php">Login</a></span>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?> 