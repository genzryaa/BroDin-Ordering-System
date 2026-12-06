<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="/brodin-ordering-system/public/manager/dashboard.php">
            <i class="bi bi-speedometer2 me-1"></i> BroDin Manager
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#managerNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="managerNav">
            <?php if (!empty($_SESSION['manager_id'])): ?>
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="menu-list.php">Menu Items</a></li>
                    <li class="nav-item"><a class="nav-link" href="restaurant-profile.php">Restaurant</a></li>
                    <li class="nav-item"><a class="nav-link" href="messages.php">Messages</a></li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link text-warning" href="/brodin-ordering-system/public/index.php" target="_blank">
                            <i class="bi bi-box-arrow-up-right"></i> View Storefront
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <?= e($_SESSION['manager_name'] ?? 'Manager') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item text-danger" href="/brodin-ordering-system/src/Actions/auth/manager_logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            <?php else: ?>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/brodin-ordering-system/public/index.php">Back to Storefront</a></li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>