<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed. Use POST.']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON payload']);
    exit;
}

$snacks = [
    'munchers' => 7,
    'doodoo' => 5,
    'vinegar_pusit' => 2,
];

$snack = isset($data['snack']) ? trim($data['snack']) : null;
$cash = isset($data['cash']) ? $data['cash'] : null;
$qty = isset($data['qty']) ? $data['qty'] : null;

if ($snack === null || $cash === null || $qty === null || $snack === '' || $cash === '' || $qty === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'One or more fields are empty']);
    exit;
}

if (!array_key_exists($snack, $snacks)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Unknown snack selected']);
    exit;
}

if (!is_numeric($cash) || !is_numeric($qty)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Cash and quantity must be numeric']);
    exit;
}

$cash = floatval($cash);
$qty = intval($qty);

if ($cash < 0 || $qty < 1) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid cash or quantity values']);
    exit;
}

$price = $snacks[$snack];
$total = $price * $qty;

if ($cash < $total) {
    http_response_code(200);
    echo json_encode([
        'success' => false,
        'message' => 'Insufficient cash',
        'required' => number_format($total, 2),
        'given' => number_format($cash, 2)
    ]);
    exit;
}

$change = $cash - $total;
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => "Purchased {$qty} x {$snack} at PHP {$price} each (total PHP " . number_format($total, 2) . ")",
    'change' => number_format($change, 2)
]);
exit;

