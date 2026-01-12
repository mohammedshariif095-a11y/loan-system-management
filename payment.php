<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

include "auth/dhc.php";

/* =========================
   FETCH LOANS (FOR DROPDOWN)
========================= */
$loans = $conn->query("
    SELECT 
        l.loan_id,
        CONCAT(b.fname, ' ', b.lname) AS borrower_name,
        l.loan_amount
    FROM loans l
    JOIN borrower b ON l.borrower_id = b.borrower_id
    WHERE l.loan_amount > 0
    ORDER BY l.loan_id DESC
");

/* =========================
   ADD PAYMENT
========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) {

    $loan_id = $_POST['loan_id'];
    $amount = $_POST['payment_amount'];
    $payment_date = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'];

    // INSERT PAYMENT
    $stmt = $conn->prepare("
        INSERT INTO payments
        (loan_id, amount, payment_date, payment_method)
        VALUES (?, ?, ?, ?)
    ");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("idss", $loan_id, $amount, $payment_date, $payment_method);

    if ($stmt->execute()) {

        // UPDATE LOAN BALANCE
        $updateLoan = $conn->prepare("
            UPDATE loans
            SET loan_amount = loan_amount - ?
            WHERE loan_id = ?
        ");
        $updateLoan->bind_param("di", $amount, $loan_id);
        $updateLoan->execute();
        $updateLoan->close();

        // CHECK IF LOAN IS FULLY PAID
        $loanCheck = $conn->query("SELECT loan_amount FROM loans WHERE loan_id = $loan_id");
        $loanRow = $loanCheck->fetch_assoc();
        if ($loanRow['loan_amount'] <= 0) {
            $conn->query("UPDATE loans SET status='paid', loan_amount=0 WHERE loan_id = $loan_id");
        }

        $success = "Payment added and loan balance updated!";
    } else {
        $error = "Failed to add payment!";
    }

    $stmt->close();
}

/* =========================
   FETCH PAYMENTS WITH BORROWER AND REMAINING LOAN
========================= */
$payments = $conn->query("
    SELECT 
        p.payment_id,
        CONCAT(b.fname, ' ', b.lname) AS borrower_name,
        p.amount,
        p.payment_date,
        p.payment_method,
        l.loan_amount AS remaining_loan
    FROM payments p
    JOIN loans l ON p.loan_id = l.loan_id
    JOIN borrower b ON l.borrower_id = b.borrower_id
    ORDER BY p.payment_id DESC
");
?>

<?php include "includes/header.php"; ?>
<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
<div class="app-wrapper">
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

<?php include "includes/sidebar.php"; ?>

<main class="app-main">
<div class="container-fluid py-4">

<h3>Payments</h3>

<?php if (!empty($success)) { ?>
<div class="alert alert-success"><?= $success ?></div>
<?php } ?>

<?php if (!empty($error)) { ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
<i class="bi bi-plus-lg"></i> Add Payment
</button>

<div class="card">
<div class="card-body">

<table class="table table-bordered">
<thead>
<tr>
<th>ID</th>
<th>Borrower</th>
<th>Amount</th>
<th>Date</th>
<th>Method</th>
<th>Remaining Loan</th>
</tr>
</thead>
<tbody>

<?php if ($payments && $payments->num_rows > 0) { ?>
<?php while ($row = $payments->fetch_assoc()) { ?>
<tr>
<td><?= $row['payment_id'] ?></td>
<td><?= htmlspecialchars($row['borrower_name']) ?></td>
<td><?= number_format($row['amount'], 2) ?></td>
<td><?= $row['payment_date'] ?></td>
<td><?= $row['payment_method'] ?></td>
<td><?= number_format($row['remaining_loan'], 2) ?></td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
<td colspan="6" class="text-center">No payments found</td>
</tr>
<?php } ?>

</tbody>
</table>

</div>
</div>

</div>
</main>

<!-- ADD PAYMENT MODAL -->
<div class="modal fade" id="addPaymentModal">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">

<form method="POST">

<div class="modal-header">
<h5 class="modal-title">Add Loan Payment</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<div class="mb-3">
<label>Loan</label>
<select name="loan_id" class="form-select" required>
<option value="">Select Loan</option>
<?php
// Reset loans result pointer
$loans->data_seek(0);
while ($l = $loans->fetch_assoc()) { ?>
<option value="<?= $l['loan_id'] ?>">
<?= $l['borrower_name'] ?> - Remaining: <?= number_format($l['loan_amount'], 2) ?>
</option>
<?php } ?>
</select>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Payment Amount</label>
<input type="number" step="0.01" name="payment_amount" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Payment Date</label>
<input type="date" name="payment_date" class="form-control" required>
</div>
</div>

<div class="mb-3">
<label>Payment Method</label>
<select name="payment_method" class="form-select" required>
<option value="Cash">Cash</option>
<option value="Bank">Bank</option>
<option value="Mobile Money">Mobile Money</option>
</select>
</div>

</div>

<div class="modal-footer">
<button type="submit" name="submit" class="btn btn-primary">Save Payment</button>
</div>

</form>

</div>
</div>
</div>

<?php include "includes/footer.php"; ?>
</div>
<?php include "includes/script-links.php"; ?>
</body>
</html>
