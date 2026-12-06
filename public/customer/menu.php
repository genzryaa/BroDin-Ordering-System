<?php
require_once dirname(__DIR__, 2) . '/src/Config/database.php';
$pdo = getDB();

$category = $_GET['category'] ?? 'All';
$search   = trim($_GET['q'] ?? '');

$sql = 'SELECT f.*, r.name AS restaurant_name
        FROM food_items f
        JOIN restaurants r ON f.restaurant_id = r.id
        WHERE f.is_available = 1';
$params = [];

if ($category !== 'All') {
    $sql .= ' AND f.category = :category';
    $params['category'] = $category;
}
if ($search !== '') {
    $sql .= ' AND (f.name LIKE :search OR f.description LIKE :search)';
    $params['search'] = "%{$search}%";
}
$sql .= ' ORDER BY f.category, f.id ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$foods = $stmt->fetchAll();

$categories = ['All', 'Main Course', 'Snacks & Sides', 'Beverages', 'Desserts'];
$pageTitle  = 'Menu | Bro Din Station';
$extraCss   = ['menu.css'];

require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_customer.php';
?>
<!-- Back-to-top button -->
<button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" id="scrollTopBtn" title="Go to top">
    <img src="/brodin-ordering-system/public/assets/images/icons/arrow.png" alt="Top" style="height: 26px; width: 26px;">
</button>

<!-- 1. Promotional Carousel (Your original slide002, slide001, slide003) -->
<div id="menuCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#menuCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#menuCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#menuCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="/brodin-ordering-system/public/assets/images/brand/slide002.png" class="d-block w-100 object-fit-cover" style="max-height: 420px;" alt="Promo Slide 1">
        </div>
        <div class="carousel-item">
            <img src="/brodin-ordering-system/public/assets/images/brand/slide001.png" class="d-block w-100 object-fit-cover" style="max-height: 420px;" alt="Promo Slide 2">
        </div>
        <div class="carousel-item">
            <img src="/brodin-ordering-system/public/assets/images/brand/slide003.png" class="d-block w-100 object-fit-cover" style="max-height: 420px;" alt="Promo Slide 3">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#menuCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#menuCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- 2. Burlywood Welcome Banner -->
<div class="py-4 text-center border-bottom" style="background-color: #DEB887;">
    <div class="container">
        <h1 class="fw-bold mb-1" style="font-family: Georgia, serif; color: #3b1d06;">Welcome To BRO DIN STATION</h1>
        <p class="mb-0 text-dark fst-italic">"Makanan ala barat mampu bayar"</p>
    </div>
</div>

<!-- 3. Filter Bar & Menu Grid -->
<main class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <ul class="nav nav-pills gap-2">
            <?php foreach ($categories as $cat): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $category === $cat ? 'active fw-bold text-dark' : 'bg-white text-dark border' ?>"
                       style="<?= $category === $cat ? 'background-color: #e6a975;' : '' ?>"
                       href="?category=<?= urlencode($cat) ?>&q=<?= urlencode($search) ?>">
                        <?= e($cat) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <form class="d-flex gap-2" method="GET">
            <input type="hidden" name="category" value="<?= e($category) ?>">
            <input type="text" name="q" value="<?= e($search) ?>" class="form-control" placeholder="Search Western dishes...">
            <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <?php if (empty($foods)): ?>
        <div class="p-5 rounded-4 text-center" style="background-color: #DEB887;">
            <h2 class="fw-bold text-danger">Oops! No food is available.</h2>
            <p class="mb-3">Try resetting your search filter or check back soon!</p>
            <a href="menu.php" class="btn btn-dark">Show All Dishes</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($foods as $food): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm menu-card">
                        <img src="/brodin-ordering-system/public/<?= e($food['image_path']) ?>"
                             class="card-img-top" alt="<?= e($food['name']) ?>">
                        <div class="card-body d-flex flex-column text-center">
                            <span class="badge bg-light text-dark border align-self-center mb-2"><?= e($food['category']) ?></span>
                            <h5 class="card-title fw-bold mb-1"><?= e($food['name']) ?></h5>
                            <p class="card-text text-muted small flex-grow-1"><?= e($food['description']) ?></p>

                            <h5 class="fw-bold text-danger my-2">MYR <?= number_format((float)$food['price'], 2) ?></h5>

                            <div class="d-flex justify-content-center align-items-center gap-2 mb-3">
                                <label class="small text-muted fw-semibold mb-0">Quantity:</label>
                                <input type="number" min="1" max="25" value="1"
                                       class="form-control form-control-sm text-center dish-qty-input"
                                       style="width: 68px;">
                            </div>

                            <button type="button"
                                    class="btn fw-bold text-dark w-100 btn-add-cart"
                                    style="background-color: #e6a975;"
                                    data-food-id="<?= (int)$food['id'] ?>">
                                <i class="bi bi-cart-plus me-1"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<!-- Toast Notification -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
    <div id="cartToast" class="toast align-items-center text-bg-dark border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="bi bi-check-circle text-warning me-2"></i>Added to your Bro Din cart!</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>