<?php
include "auth/dhc.php"; // your database connection
include "tables/borrowes.php";
// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Handle messages from add action
$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);

// Fetch all borrowers
$query  = "SELECT * FROM borrower ORDER BY borrower_id DESC";
$result = $conn->query($query);
?>

<?php include "includes/header.php"; ?>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<div class="app-wrapper">

  <!-- Header -->
  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#">
            <i class="bi bi-list"></i>
          </a>
        </li>
        <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Home</a></li>
        <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Contact</a></li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <?php include "includes/navbar.php"; ?>
        <?php include "includes/navbar.links.php"; ?>
      </ul>
    </div>
  </nav>

  <!-- Sidebar -->
  <?php include "includes/sidebar.php"; ?>

  <!-- Main -->
  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-6">
            <h3 class="mb-0">Borrowers</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Borrowers</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="app-content">
      <div class="container-fluid py-4">

        <!-- Messages -->
        <?php if ($success): ?>
          <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <!-- Add Borrower Button -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addBorrowerModal">
          <i class="bi bi-plus-lg"></i> Add Borrower
        </button>

        <!-- Borrowers Table -->
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="fw-semibold mb-3">All Borrowers</h5>

            <?php if ($result->num_rows > 0): ?>
              <div class="table-responsive">
                <table class="table table-striped table-bordered">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Full Name</th>
                      <th>Birth Date</th>
                      <th>Phone</th>
                      <th>Email</th>
                      <th>Address</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                      <tr>
                        <td><?= $row['borrower_id'] ?></td>
                        <td><?= $row['fname'] . ' ' . $row['lname'] ?></td>
                        <td><?= $row['bith'] ?></td>
                        <td><?= $row['phone'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['address'] ?></td>
                      </tr>
                    <?php endwhile; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <div class="text-center text-muted py-5">
                No borrowers yet. Click <strong>Add Borrower</strong> to create one.
              </div>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>

    <!-- Add Borrower Modal -->
    <div class="modal fade" id="addBorrowerModal" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">Add New Borrower</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <form action="borrower.php" method="POST">
            <div class="modal-body">
              <div class="row g-3">

                <div class="col-md-6">
                  <label class="form-label">First Name</label>
                  <input type="text" name="fname" class="form-control" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Last Name</label>
                  <input type="text" name="lname" class="form-control" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Birth Date</label>
                  <input type="date" name="bith" class="form-control">
                </div>

                <div class="col-md-6">
                  <label class="form-label">Phone</label>
                  <input type="text" name="phone" class="form-control">
                </div>

                <div class="col-md-6">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" class="form-control">
                </div>

                <div class="col-md-12">
                  <label class="form-label">Address</label>
                  <textarea name="address" class="form-control" rows="2"></textarea>
                </div>

              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Save Borrower</button>
            </div>
          </form>

        </div>
      </div>
    </div>

  </main>

  <!-- Footer -->
  <?php include "includes/footer.php"; ?>

</div>

<?php include "includes/script-links.php"; ?>
</body>
</html>
