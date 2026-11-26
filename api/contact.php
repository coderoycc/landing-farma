<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Método HTTP no permitido.'
    ]);
    exit;
}

// Obtener datos (form-data o json)
$input = $_POST;
if (empty($input)) {
    $raw = file_get_contents('php://input');
    $input = json_decode($raw, true) ?? [];
}

$name = trim($input['name'] ?? 'Cliente Web');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');
$subject = trim($input['subject'] ?? 'Consulta');
$message = trim($input['message'] ?? '');

if (empty($phone) || empty($message)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Por favor completa el teléfono y el detalle de tu medicamento o consulta.'
    ]);
    exit;
}

// Simulación de procesamiento o guardado
echo json_encode([
    'success' => true,
    'message' => "¡Gracias, {$name}! Hemos recibido tu consulta sobre '{$subject}'. Un farmacéutico se comunicará contigo al {$phone}.",
    'data' => [
        'received_at' => date('Y-m-d H:i:s'),
        'phone' => $phone
    ]
], JSON_UNESCAPED_UNICODE);
