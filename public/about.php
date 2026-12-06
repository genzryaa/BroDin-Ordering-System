<?php
require_once dirname(__DIR__) . '/src/Config/database.php';
$pageTitle = 'About Us | Bro Din Station';
require_once dirname(__DIR__) . '/views/partials/header.php';
require_once dirname(__DIR__) . '/views/partials/navbar_customer.php';
?>
<!-- Back-to-top button -->
<button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" id="scrollTopBtn" title="Go to top">
    <img src="assets/images/icons/arrow.png" alt="Top" style="height: 26px; width: 26px;">
</button>

<!-- 1. Hero Banner (Matches your original Garamond title over background.png) -->
<header class="d-flex align-items-center justify-content-center text-center text-white"
        style="min-height: 52vh; background: linear-gradient(rgba(0, 0, 0, 0.62), rgba(0, 0, 0, 0.72)), url('assets/images/brand/background.png') center/cover no-repeat;">
    <div class="container py-5">
        <img src="assets/images/brand/LogoRestaurant.png" alt="Bro Din Station Logo" class="mb-3" style="width: 110px;">
        <h1 class="display-2 fw-bold brand-heading mb-2">BRO DIN STATION</h1>
        <p class="lead text-light opacity-75 fst-italic" style="font-family: Georgia, 'Times New Roman', serif;">
            "Makanan ala barat mampu bayar"
        </p>
    </div>
</header>

<!-- 2. Our Qualities Section (quality.png, delivery.png, resepi.png) -->
<section class="py-5 text-white" style="background-color: #1C1A1A;">
    <div class="container py-3">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="position-relative rounded-4 overflow-hidden shadow mx-auto" style="max-width: 280px;">
                    <img src="assets/images/brand/quality.png" alt="Quality Foods" class="img-fluid w-100" style="filter: brightness(0.62);">
                    <div class="position-absolute top-50 start-50 translate-middle w-100 px-3">
                        <h3 class="fw-bold mb-0">Quality Foods</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="position-relative rounded-4 overflow-hidden shadow mx-auto" style="max-width: 280px;">
                    <img src="assets/images/brand/delivery.png" alt="Fastest Delivery" class="img-fluid w-100" style="filter: brightness(0.62);">
                    <div class="position-absolute top-50 start-50 translate-middle w-100 px-3">
                        <h3 class="fw-bold mb-0">Fastest Delivery</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="position-relative rounded-4 overflow-hidden shadow mx-auto" style="max-width: 280px;">
                    <img src="assets/images/brand/resepi.png" alt="Original Recipes" class="img-fluid w-100" style="filter: brightness(0.62);">
                    <div class="position-absolute top-50 start-50 translate-middle w-100 px-3">
                        <h3 class="fw-bold mb-0">Original Recipes</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Our Story Section (Jalan Melor - Ketereh story + images/image.jpg) -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge text-dark fw-semibold mb-2" style="background-color: #e6a975;">Our Story</span>
                <h2 class="display-4 fw-bold mb-4" style="font-family: Georgia, serif; color: #8B4513;">
                    About Us
                </h2>
                <p class="fs-5 text-secondary lh-lg" style="font-family: Georgia, 'Times New Roman', serif;">
                    The Bro Din Station story began with the opening of our first restaurant on
                    <strong>Jalan Melor - Ketereh</strong>. Recognized as a favorite destination for affordable Western cuisine,
                    we are constantly working to serve our customers with great moments, warm hospitality, and memorable food.
                </p>
                <a href="customer/menu.php" class="btn btn-lg fw-bold text-dark px-4 mt-3" style="background-color: #e6a975;">
                    Explore Our Menu
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="assets/images/menu/image.jpg" alt="Bro Din Station Dish" class="img-fluid rounded-4 shadow" style="max-height: 400px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- 4. Location Map & Contact Info Section (Your exact Kelantan location & numbers) -->
<section class="py-5 text-white" style="background-color: #1C1A1A;">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="ratio ratio-4x3 rounded-4 overflow-hidden shadow">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3968.2661344977346!2d102.251194!3d5.9580264!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31b6a2ccc043f027%3A0x431f74b32da079ed!2sBro%20Din%20Station!5e0!3m2!1sen!2smy!4v1684853238304!5m2!1sen!2smy"
                        style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
            <div class="col-lg-6 text-center text-lg-start">
                <h2 class="display-5 fw-bold mb-3" style="font-family: Georgia, serif; color: #e6a975;">Visit or Call Us</h2>
                <hr class="border-secondary my-4">
                <p class="fs-5 font-monospace mb-3">
                    <i class="bi bi-telephone-fill text-warning me-2"></i>
                    019-911 8558 &nbsp;|&nbsp; 013-966 6650 &nbsp;|&nbsp; 019-900 0911
                </p>
                <p class="fs-5 font-monospace text-light opacity-75 mb-4">
                    <i class="bi bi-geo-alt-fill text-warning me-2"></i>
                    PT 1261, Jalan Melor - Ketereh, 16450 Ketereh, Kelantan, Malaysia
                </p>
                <a href="contact.php" class="btn btn-lg fw-bold text-dark px-4"
                   style="background-color: #e6a975; font-family: Copperplate, Georgia, serif;">
                    CONTACT US
                </a>
            </div>
        </div>
    </div>
</section>
<?php require_once dirname(__DIR__) . '/views/partials/footer.php'; ?>