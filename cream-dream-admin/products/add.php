<?php
require_once __DIR__ . '/../config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
$data = [
    'name' => $_POST['name'] ?? '',
    'category' => $_POST['category'] ?? 'Scoops',
    'type' => $_POST['type'] ?? 'Scoop',
    'flavour' => $_POST['flavour'] ?? '',
    'price' => (float)($_POST['price'] ?? 0),
    'actualPrice' => !empty($_POST['actualPrice']) ? (float)$_POST['actualPrice'] : (float)($_POST['price'] ?? 0),
    'offer' => (int)($_POST['offer'] ?? 0),
    'imageUrl' => trim($_POST['imageUrl'] ?? ''),
    'description' => trim($_POST['description'] ?? ''),
];
$result = api_post('/products', $data);
if ($result) {
    header('Location: index.php?added=1');
} else {
    header('Location: index.php?error=1');
}
exit;
