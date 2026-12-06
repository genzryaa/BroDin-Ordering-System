<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/Middleware/auth_manager.php';

$pdo = getDB();
$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();

$pageTitle = 'Customer Inquiries | Bro Din Station';
$extraCss  = ['dashboard.css'];
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_manager.php';
?>
<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Customer Contact Messages</h2>
            <small class="text-muted">Inquiries submitted from the storefront contact form</small>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0 dashboard-table">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Sender</th>
                        <th>Subject</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($messages)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No messages received yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <tr>
                                <td class="small text-muted text-nowrap">
                                    <?= date('d M Y, h:i A', strtotime($msg['created_at'])) ?>
                                </td>
                                <td>
                                    <strong><?= e($msg['name']) ?></strong><br>
                                    <small class="text-muted"><?= e($msg['email']) ?></small>
                                    <?php if (!empty($msg['phone'])): ?>
                                        <br><small class="text-muted"><?= e($msg['phone']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= e($msg['subject']) ?></td>
                                <td><?= e($msg['message']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>