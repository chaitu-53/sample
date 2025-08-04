<?php
require 'config.php';
include 'header.php';
include 'navbar.php';
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
// Create
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $user_id = $_SESSION['user']['id'];
    $conn->query("INSERT INTO tasks (user_id, title, description) VALUES ('$user_id', '$title', '$desc')");
}
// Update
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $status = $_POST['status'];
    $conn->query("UPDATE tasks SET title='$title', description='$desc', status='$status' WHERE id='$id'");
}
// Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tasks WHERE id='$id'");
}
$user_id = $_SESSION['user']['id'];
$tasks = $conn->query("SELECT * FROM tasks WHERE user_id='$user_id'");
?>
<div class="container-fluid">
  <div class="row">
    <div class="col-md-3">
      <?php include 'sidebar.php'; ?>
    </div>
    <div class="col-md-9">
      <div class="row mt-4">
        <div class="col-md-7">
          <div class="card shadow-sm p-4 mb-4">
            <h2 class="mb-4"><i class="bi bi-clipboard2-check me-2"></i>Manage Tasks</h2>
            <form method="post">
              <div class="mb-3">
                <label class="form-label">Title *</label>
                <input name="title" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Description</label>
                <input name="description" class="form-control">
              </div>
              <button type="submit" name="add" class="btn btn-primary w-100">Add Task</button>
            </form>
          </div>
        </div>
        <div class="col-md-5">
          <div class="card shadow-sm p-4 mb-4">
            <h4 class="mb-3">Task List</h4>
            <?php while($row = $tasks->fetch_assoc()): ?>
              <div class="d-flex align-items-center justify-content-between mb-3 p-2 rounded bg-dark bg-opacity-10">
                <div>
                  <i class="bi bi-clipboard2-check text-info me-2"></i>
                  <span class="fw-bold"><?php echo htmlspecialchars($row['title']); ?></span>
                  <div class="small text-muted"><?php echo htmlspecialchars($row['description']); ?></div>
                  <span class="badge bg-secondary mt-1"><?php echo htmlspecialchars($row['status']); ?></span>
                </div>
                <div>
                  <form method="post" class="d-inline">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="title" value="<?php echo htmlspecialchars($row['title']); ?>">
                    <input type="hidden" name="description" value="<?php echo htmlspecialchars($row['description']); ?>">
                    <select name="status" class="form-select form-select-sm d-inline w-auto">
                      <option value="pending" <?php if($row['status']=='pending') echo 'selected'; ?>>Pending</option>
                      <option value="in_progress" <?php if($row['status']=='in_progress') echo 'selected'; ?>>In Progress</option>
                      <option value="completed" <?php if($row['status']=='completed') echo 'selected'; ?>>Completed</option>
                    </select>
                    <button type="submit" name="update" class="btn btn-sm btn-success ms-1"><i class="bi bi-check2"></i></button>
                  </form>
                  <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger ms-1" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                </div>
              </div>
            <?php endwhile; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?> 