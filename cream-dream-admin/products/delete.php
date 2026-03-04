<?php
require_once __DIR__ . '/../config.php';
$id = $_GET['id'] ?? '';
if ($id) {
    api_delete('/products/' . $id);
}
header('Location: index.php');
exit;
