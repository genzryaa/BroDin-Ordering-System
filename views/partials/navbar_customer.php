<?php $cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'qty')); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/brodin-ordering-system/public/index.php"
           style="font-family: Copperplate, Georgia, serif; font-size: 1.55rem; color: #e6a975;">
            Bro Din Station
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/brodin-ordering-system/public/index.php">HOME</a></li>
                <li class="nav-item"><a class="nav-link" href="/brodin-ordering-system/public/customer/menu.php">MENU</a></li>
                <li class="nav-item"><a class="nav-link" href="/brodin-ordering-system/public/about.php">ABOUT US</a></li>
                <li class="nav-item"><a class="nav-link" href="/brodin-ordering-system/public/contact.php">CONTACT US</a></li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                <?php if (!empty($_SESSION['manager_id'])): ?>
                    <li class="nav-item">
                        <span class="nav-link text-light">Welcome, <?= e($_SESSION['manager_name']) ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm fw-bold text-dark" style="background-color: #e6a975;"
                           href="/brodin-ordering-system/public/manager/dashboard.php">MANAGER PANEL</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="/brodin-ordering-system/src/Actions/auth/manager_logout.php">Log Out</a>
                    </li>

                <?php elseif (!empty($_SESSION['customer_id'])): ?>
                    <li class="nav-item">
                        <span class="nav-link text-light">Welcome, <?= e($_SESSION['customer_name']) ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/brodin-ordering-system/public/customer/orders.php">My Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm fw-bold text-dark" style="background-color: #e6a975;"
                           href="/brodin-ordering-system/public/customer/cart.php">
                            <i class="bi bi-cart3"></i> Cart (<span id="nav-cart-count"><?= $cartCount ?></span>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="/brodin-ordering-system/src/Actions/auth/customer_logout.php">Log Out</a>
                    </li>

                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn fw-bold px-4 text-dark" style="background-color: #e6a975;"
                           href="/brodin-ordering-system/public/login.php">
                            <i class="bi bi-person-circle me-1"></i> Sign In
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>