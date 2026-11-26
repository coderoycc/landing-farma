<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

$input = $_POST;
if (empty($input)) {
    $raw = file_get_contents('php://input');
    $input = json_decode($raw, true) ?? [];
}

$email = trim($input['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Por favor introduce una dirección de correo válida.'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => '¡Suscripción exitosa! Te hemos enviado un cupón de bienvenida a ' . htmlspecialchars($email) . '.'
], JSON_UNESCAPED_UNICODE);
