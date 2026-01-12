<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <a href="./index.html" class="brand-link">
      <img
        src="dist/assets/img/logo.png"
        alt="Loan System Logo"
        class="brand-image opacity-75 shadow"
      />
      <span class="brand-text fw-light">Loan Management</span>
    </a>
  </div>
  <!--end::Sidebar Brand-->

  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        role="navigation"
        aria-label="Main navigation"
        data-accordion="false"
        id="navigation"
      >

        <!-- Dashboard -->
        <li class="nav-item menu-open">
          <a href="dashboard.php" class="nav-link active">
            <i class="nav-icon bi bi-speedometer2"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- Borrowers -->
        <li class="nav-item">
          <a href="borrower.php" class="nav-link">
            <i class="nav-icon bi bi-file-earmark-text"></i>
            <p>Borrowers</p>
          </a>
        </li>

        <!-- Loan Management -->
        <li class="nav-item">
          <a href="loan.php" class="nav-link">
            <i class="nav-icon bi bi-bank"></i>
            <p>Loan Management</p>
          </a>
        </li>

        <!-- Payments -->
        <li class="nav-item">
          <a href="payment.php" class="nav-link">
            <i class="nav-icon bi bi-cash-coin"></i>
            <p>Payments</p>
          </a>
        </li>

        <!-- Reports -->
        <li class="nav-item">
          <a href="report.php" class="nav-link">
            <i class="nav-icon bi bi-bar-chart-line"></i>
            <p>Reports</p>
          </a>
        </li>

        <!-- Users -->
        <li class="nav-item">
          <a href="user-managment.php" class="nav-link">
            <i class="nav-icon bi bi-people"></i>
            <p>User Management</p>
          </a>
        </li>

        <!-- Logout -->
        <li class="nav-item">
          <a href="logout.php" class="nav-link">
            <i class="nav-icon bi bi-box-arrow-right"></i>
            <p>Logout</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>
<!--end::Sidebar-->
