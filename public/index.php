<?php
require_once dirname(__DIR__) . '/src/Config/database.php';
$pdo = getDB();

// Fetch 4 featured dishes for the landing page
$featured = $pdo->query('SELECT * FROM food_items WHERE is_available = 1 ORDER BY id ASC LIMIT 4')->fetchAll();

$pageTitle = 'Home | Bro Din Station';
require_once dirname(__DIR__) . '/views/partials/header.php';
require_once dirname(__DIR__) . '/views/partials/navbar_customer.php';
?>
<!-- Back-to-top button from your original design -->
<button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" id="scrollTopBtn" title="Go to top">
    <img src="assets/images/icons/arrow.png" alt="Top" style="height: 26px; width: 26px;">
</button>

<!-- Hero Section using your original background.png, LogoRestaurant.png & tagline -->
<header class="hero-brodin d-flex align-items-center text-white"
        style="background: linear-gradient(rgba(0, 0, 0, 0.58), rgba(0, 0, 0, 0.72)), url('assets/images/brand/background.png') center/cover no-repeat;">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-7">
                <img src="assets/images/brand/LogoRestaurant.png" alt="Bro Din Station Logo" class="mb-3" style="width: 140px;">
                <h1 class="display-3 fw-bold brand-heading mb-2">BRO DIN STATION</h1>
                <hr class="border-warning opacity-75 my-3" style="max-width: 420px; border-width: 2px;">
                <h3 class="fst-italic fw-normal text-light mb-4" style="font-family: Georgia, 'Times New Roman', serif;">
                    "Makanan ala barat mampu bayar"
                </h3>
                <div class="d-flex flex-wrap gap-3">
                    <a href="customer/menu.php" class="btn btn-lg fw-bold px-4 text-dark" style="background-color: #e6a975; border: none;">
                        VIEW MENU <i class="bi bi-chevron-right ms-1"></i>
                    </a>
                    <?php if (empty($_SESSION['customer_id']) && empty($_SESSION['manager_id'])): ?>
                        <a href="customer/login.php" class="btn btn-outline-light btn-lg px-4">Sign In</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Featured Western Dishes Section -->
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0" style="color: #b35900;">Signature Western Favorites</h3>
            <small class="text-muted">Makanan ala barat mampu bayar — freshly cooked to order</small>
        </div>
        <a href="customer/menu.php" class="btn btn-outline-dark btn-sm fw-semibold">Full Menu &rarr;</a>
    </div>

    <div class="row g-4">
        <?php foreach ($featured as $item): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm menu-card">
                    <img src="<?= e($item['image_path']) ?>" class="card-img-top object-fit-cover" style="height: 180px;" alt="<?= e($item['name']) ?>">
                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold mb-1"><?= e($item['name']) ?></h6>
                        <p class="text-muted small flex-grow-1"><?= e($item['description']) ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="fw-bold" style="color: #b35900;">RM <?= number_format((float)$item['price'], 2) ?></span>
                            <a href="customer/menu.php" class="btn btn-sm fw-bold text-dark" style="background-color: #e6a975;">Order</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once dirname(__DIR__) . '/views/partials/footer.php'; ?>