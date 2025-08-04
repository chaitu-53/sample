<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top w-100" style="border-radius:0;">
  <div class="container-fluid px-4">
    <span class="navbar-brand fw-bold">Task Manager</span>
    <div class="ms-auto">
      <?php if(isset($_SESSION['user'])): ?>
        <span class="text-light fw-semibold">Hello, <?php echo htmlspecialchars($_SESSION['user']['username']); ?></span>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div style="height:56px;"></div> <!-- Spacer for fixed navbar --> 