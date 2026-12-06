<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'BroDin Ordering System') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/brodin-ordering-system/public/assets/css/main.css" rel="stylesheet">
    <?php foreach ($extraCss ?? [] as $cssFile): ?>
        <link href="/brodin-ordering-system/public/assets/css/<?= e($cssFile) ?>" rel="stylesheet">
    <?php endforeach; ?>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">