<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

// $pageTitle y $baseDir deben definirse en cada página antes de incluir el header
$pageTitle = $pageTitle ?? APP_NAME . ' - Farmacia y Bienestar';
$baseDir = $baseDir ?? './';
$activePage = $activePage ?? 'home';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageDescription ?? 'Farmacia moderna con atención 24/7, medicamentos, cuidado personal y envíos a domicilio.') ?>">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= htmlspecialchars(asset_url('assets/css/styles.css', $baseDir)) ?>">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
<?php include __DIR__ . '/navbar.php'; ?>
