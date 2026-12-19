<?php
if (!function_exists('url')) {
    require_once __DIR__ . '/init.php';
}

$pageTitle = $pageTitle ?? 'Bruce Wheels';
$extraCss  = $extraCss ?? [];
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Bruce Wheels</title>

    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Oswald:wght@500;700&display=swap" rel="stylesheet">
    <link href="<?= e(url('assets/css/theme.css')) ?>" rel="stylesheet">
    <?php foreach ($extraCss as $css): ?>
        <link href="<?= e(url($css)) ?>" rel="stylesheet">
    <?php endforeach; ?>
</head>

<body class="d-flex flex-column min-vh-100">
    <?php include __DIR__ . '/navbar.php'; ?>
    <?php include __DIR__ . '/components/flash.php'; ?>
    <main class="flex-grow-1">
