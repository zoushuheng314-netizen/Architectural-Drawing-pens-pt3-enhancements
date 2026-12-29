<?php
$loggedUser = $_SESSION['user'] ?? null;
$displayName = $loggedUser['staff_name'] ?? 'User';
$displayEmail = $loggedUser['staff_email'] ?? 'user@email.com';
$displayRole = $loggedUser['staff_role'] ?? '';
?>
<div id="mySidebar" class="col-auto bg-dark text-white offcanvas-lg offcanvas-start">
  <div class="p-4">
    <a href="<?= BASE_URL ?>" class="navbar-brand text-white text-decoration-none">
      <div class="row">
        <h5 class="mb-0">Architectural Drawing pens</h5>
      </div>
    </a>
    <hr>
    
    <ul class="mynav nav nav-pills flex-column">
    
      <li class="nav-item mb-3 mt-2">
        <a href="<?= BASE_URL ?>" class="text-decoration-none text-white">
          <i class="bi bi-house-fill me-2"></i> Home
        </a>
      </li>
      
      <li class="nav-item mb-3">
        <a href="<?= BASE_URL ?>dashboardcontroller" class="text-decoration-none text-white">
          <i class="bi bi-bar-chart-line-fill me-2"></i> Dashboard
        </a>
      </li>
      
      <li class="nav-item mb-3">
        <a href="<?= BASE_URL ?>productcontroller" class="text-decoration-none text-white">
          <i class="bi bi-box-seam me-2"></i> Products
        </a>
      </li>
      
      <li class="nav-item mb-3">
        <a href="<?= BASE_URL ?>customercontroller" class="text-decoration-none text-white">
          <i class="bi bi-people me-2"></i> Customers
        </a>
      </li>
      
      <li class="nav-item mb-3">
        <a href="<?= BASE_URL ?>staffcontroller" class="text-decoration-none text-white">
          <i class="bi bi-person-badge me-2"></i> Staffs
        </a>
      </li>
      
      <li class="nav-item mb-3">
        <a href="<?= BASE_URL ?>ordercontroller" class="text-decoration-none text-white">
          <i class="bi bi-cart me-2"></i> Orders
        </a>
      </li>
    </ul>
    
    <hr>
    
    <div class="dropdown">
      <a href="#" class="text-decoration-none text-white dropdown-toggle d-inline-block align-middle" data-bs-toggle="dropdown">
        <div class="rounded-circle bg-secondary text-center d-inline-block align-middle" style="width: 40px; height: 40px; line-height: 40px;">
          <i class="bi bi-person-fill text-white fs-5"></i>
        </div>
        <div class="d-inline-block align-middle ms-2 text-start">
          <h6 class="mb-0 text-nowrap"><?= htmlspecialchars($displayName) ?></h6>
          <small class="text-white-50 text-nowrap d-block"><?= htmlspecialchars($displayEmail) ?></small>
        </div>
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
        <?php if ($displayRole): ?>
          <li><span class="dropdown-item-text small text-muted">Role: <?= htmlspecialchars($displayRole) ?></span></li>
          <li><hr class="dropdown-divider"></li>
        <?php endif; ?>
        <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>authcontroller/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
      </ul>
    </div>
  </div>
</div>