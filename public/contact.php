<?php
require_once dirname(__DIR__) . '/src/Config/database.php';
$pageTitle = 'Contact Us | Bro Din Station';
require_once dirname(__DIR__) . '/views/partials/header.php';
require_once dirname(__DIR__) . '/views/partials/navbar_customer.php';
?>
<!-- Back-to-top button -->
<button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" id="scrollTopBtn" title="Go to top">
    <img src="assets/images/icons/arrow.png" alt="Top" style="height: 26px; width: 26px;">
</button>

<!-- Burlywood Header Banner from your original design -->
<header class="py-5 text-center border-bottom" style="background-color: #DEB887;">
    <div class="container py-2">
        <h1 class="display-5 fw-bold mb-2">
            Want to contact <span style="color: #800000; text-shadow: 1px 1px 4px rgba(255,255,255,0.8);">Bro Din Station</span>?
        </h1>
        <p class="lead text-dark mb-0">Here are a few ways to get in touch with us.</p>
    </div>
</header>

<main class="container py-5">
    <div class="row g-4 justify-content-center">
        <!-- Left Column: Authentic Ketereh Location & Phone Numbers -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h4 class="fw-bold mb-3" style="color: #8B4513;">Restaurant Details</h4>
                <p class="text-muted small mb-4">
                    Reach out for table reservations, catering inquiries, or feedback on our Western menu.
                </p>

                <div class="d-flex align-items-start mb-3">
                    <i class="bi bi-geo-alt-fill fs-5 me-3" style="color: #b35900;"></i>
                    <div>
                        <strong class="d-block">Address</strong>
                        <span class="text-muted">PT 1261, Jalan Melor - Ketereh, 16450 Ketereh, Kelantan, Malaysia</span>
                    </div>
                </div>

                <div class="d-flex align-items-start mb-3">
                    <i class="bi bi-telephone-fill fs-5 me-3" style="color: #b35900;"></i>
                    <div>
                        <strong class="d-block">Hotline / WhatsApp</strong>
                        <span class="text-muted">019-911 8558 &bull; 013-966 6650 &bull; 019-900 0911</span>
                    </div>
                </div>

                <div class="d-flex align-items-start">
                    <i class="bi bi-clock-fill fs-5 me-3" style="color: #b35900;"></i>
                    <div>
                        <strong class="d-block">Opening Hours</strong>
                        <span class="text-muted">Daily: 4:00 PM – 12:00 AM</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Contact Form with Live Character Counter -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4">
                <h3 class="fw-bold text-center mb-4" style="color: #8B4513;">Contact Form</h3>

                <?php if (!empty($_SESSION['flash_success'])): ?>
                    <div class="alert alert-success"><?= e($_SESSION['flash_success']) ?></div>
                    <?php unset($_SESSION['flash_success']); ?>
                <?php endif; ?>
                <?php if (!empty($_SESSION['flash_error'])): ?>
                    <div class="alert alert-danger"><?= e($_SESSION['flash_error']) ?></div>
                    <?php unset($_SESSION['flash_error']); ?>
                <?php endif; ?>

                <form action="/brodin-ordering-system/src/Actions/contact/submit_contact.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Name" required autofocus>
                    </div>

                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>

                    <div class="mb-3">
                        <input type="tel" name="mobile" class="form-control" placeholder="Mobile Number (e.g. 019-9118558)" required>
                    </div>

                    <div class="mb-3">
                        <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                    </div>

                    <div class="mb-3">
                        <textarea name="message" id="contactMessage" class="form-control" placeholder="Message" maxlength="140" rows="5" required></textarea>
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">Max character length: 140</small>
                            <small id="charCountLabel" class="fw-semibold text-muted">140 characters remaining</small>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn fw-bold px-4 text-dark" style="background-color: #e6a975;">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const msgInput = document.getElementById('contactMessage');
    const counter  = document.getElementById('charCountLabel');
    if (msgInput && counter) {
        msgInput.addEventListener('input', () => {
            const left = 140 - msgInput.value.length;
            counter.textContent = `${left} character${left === 1 ? '' : 's'} remaining`;
            counter.classList.toggle('text-danger', left <= 20);
        });
    }
});
</script>
<?php require_once dirname(__DIR__) . '/views/partials/footer.php'; ?>