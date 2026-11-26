<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

// Catálogo base de productos de farmacia
$products = [
    [
        'id' => 1,
        'name' => 'Paracetamol 500mg',
        'category' => 'medicamentos',
        'category_label' => 'Medicamentos',
        'laboratory' => 'Laboratorios Bagó',
        'description' => 'Caja con 20 tabletas. Analgésico y antipirético para el alivio del dolor y la fiebre.',
        'price' => 12.50,
        'currency' => 'Bs.',
        'in_stock' => true,
        'badge' => 'Básico',
        'icon' => 'bi-capsule'
    ],
    [
        'id' => 2,
        'name' => 'Ibuprofeno 400mg',
        'category' => 'medicamentos',
        'category_label' => 'Medicamentos',
        'laboratory' => 'Laboratorios IFA',
        'description' => 'Caja con 10 cápsulas blandas. Antiinflamatorio y analgésico de rápida acción.',
        'price' => 18.00,
        'currency' => 'Bs.',
        'in_stock' => true,
        'badge' => 'Popular',
        'icon' => 'bi-capsule-pill'
    ],
    [
        'id' => 3,
        'name' => 'Protector Solar FPS 50+ Oil Control',
        'category' => 'dermocosmetica',
        'category_label' => 'Dermocosmética',
        'laboratory' => 'Eucerin / La Roche-Posay',
        'description' => 'Frasco 50ml con textura ligera toque seco. Protección UVA/UVB avanzada.',
        'price' => 135.00,
        'currency' => 'Bs.',
        'in_stock' => true,
        'badge' => 'Dermatológico',
        'icon' => 'bi-sun'
    ],
    [
        'id' => 4,
        'name' => 'Serum Ácido Hialurónico B5',
        'category' => 'dermocosmetica',
        'category_label' => 'Dermocosmética',
        'laboratory' => 'Dermacare',
        'description' => 'Frasco gotero 30ml. Hidratación intensiva y reparación de la barrera cutánea.',
        'price' => 160.00,
        'currency' => 'Bs.',
        'in_stock' => true,
        'badge' => 'Top Ventas',
        'icon' => 'bi-droplet-half'
    ],
    [
        'id' => 5,
        'name' => 'Vitamina C 1000mg + Zinc Efervescente',
        'category' => 'suplementos',
        'category_label' => 'Vitaminas & Suplementos',
        'laboratory' => 'Redoxon / Bayer',
        'description' => 'Tubo con 10 tabletas efervescentes sabor naranja. Refuerzo del sistema inmune.',
        'price' => 35.00,
        'currency' => 'Bs.',
        'in_stock' => true,
        'badge' => 'Defensas',
        'icon' => 'bi-lightning-charge'
    ],
    [
        'id' => 6,
        'name' => 'Colágeno Hidrolizado + Magnesio',
        'category' => 'suplementos',
        'category_label' => 'Vitaminas & Suplementos',
        'laboratory' => 'NutriSalud',
        'description' => 'Pote 400g en polvo. Fortalece articulaciones, ligamentos, piel y cabello.',
        'price' => 140.00,
        'currency' => 'Bs.',
        'in_stock' => true,
        'badge' => 'Salud Ósea',
        'icon' => 'bi-heart-pulse'
    ],
    [
        'id' => 7,
        'name' => 'Botiquín de Primeros Auxilios Portátil',
        'category' => 'primeros-auxilios',
        'category_label' => 'Primeros Auxilios',
        'laboratory' => 'FarmaSalud Equipos',
        'description' => 'Estuche impermeable con antiséptico, vendas, gasas estériles, tijeras y curitas.',
        'price' => 85.00,
        'currency' => 'Bs.',
        'in_stock' => true,
        'badge' => 'Esencial',
        'icon' => 'bi-bandaid'
    ],
    [
        'id' => 8,
        'name' => 'Tensiómetro Digital de Brazo',
        'category' => 'primeros-auxilios',
        'category_label' => 'Primeros Auxilios',
        'laboratory' => 'Omron Healthcare',
        'description' => 'Monitor automático de presión arterial y ritmo cardíaco con memoria para 30 lecturas.',
        'price' => 290.00,
        'currency' => 'Bs.',
        'in_stock' => true,
        'badge' => 'Precisión',
        'icon' => 'bi-speedometer2'
    ]
];

// Filtros vía AJAX
$search = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');

$filtered = array_filter($products, function ($item) use ($search, $category) {
    if ($category !== '' && $item['category'] !== $category) {
        return false;
    }
    if ($search !== '') {
        $searchLower = mb_strtolower($search, 'UTF-8');
        $nameMatch = str_contains(mb_strtolower($item['name'], 'UTF-8'), $searchLower);
        $descMatch = str_contains(mb_strtolower($item['description'], 'UTF-8'), $searchLower);
        $labMatch = str_contains(mb_strtolower($item['laboratory'], 'UTF-8'), $searchLower);
        if (!$nameMatch && !$descMatch && !$labMatch) {
            return false;
        }
    }
    return true;
});

echo json_encode([
    'success' => true,
    'total' => count($filtered),
    'data' => array_values($filtered)
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
