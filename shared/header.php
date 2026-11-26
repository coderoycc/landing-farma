<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/logo.php';

$pageTitle = $pageTitle ?? APP_NAME . ' — Atención Farmacéutica';
$baseDir = $baseDir ?? './';
$activePage = $activePage ?? 'home';
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageDescription ?? 'Farmacia Bernedo en Av. Arce esq. Pando. Medicamentos originales, dermocosmética y cotización de recetas por WhatsApp.') ?>">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- Favicon Oficial Farmacia Bernedo -->
    <link rel="icon" type="image/png" href="<?= htmlspecialchars(asset_url('assets/images/logo/isotipo-bernedo-red.png', $baseDir)) ?>">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Tipografía 100% Uniforme en todo el sitio: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS con Variables Nativas Bootstrap 5.3 -->
    <link rel="stylesheet" href="<?= htmlspecialchars(asset_url('assets/css/styles.css', $baseDir)) ?>">
</head>
<body class="d-flex flex-column min-vh-100">
<?php include __DIR__ . '/navbar.php'; ?>
