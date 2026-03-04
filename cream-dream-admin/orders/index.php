<?php
require_once __DIR__ . '/../config.php';
$orders = api_get('/orders');
if (!is_array($orders)) $orders = [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - Cream-Dream Admin</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #FCE4EC; }
        h1, h2 { color: #880E4F; }
        nav { margin-bottom: 24px; }
        nav a { margin-right: 16px; color: #E91E63; text-decoration: none; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #E91E63; color: white; }
        .status { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .status-Placed { background: #FFF3E0; color: #E65100; }
        ul { margin: 0; padding-left: 18px; }
    </style>
</head>
<body>
    <h1>🍨 Cream-Dream Admin</h1>
    <nav>
        <a href="../index.php">Dashboard</a>
        <a href="../products/index.php">Products</a>
        <a href="index.php">Orders</a>
    </nav>
    <h2>All Orders</h2>
    <?php if (empty($orders)): ?>
        <p>No orders yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User ID</th>
                    <th>Items</th>
                    <th>Total (₹)</th>
                    <th>Status</th>
                    <th>Delivery Address</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): 
                    $id = is_array($o['_id'] ?? null) ? ($o['_id']['$oid'] ?? '') : ($o['_id'] ?? $o['id'] ?? '');
                    $userId = is_array($o['userId'] ?? null) ? ($o['userId']['$oid'] ?? '') : ($o['userId'] ?? '');
                    $addr = $o['deliveryAddress'] ?? [];
                    $addrStr = trim(($addr['addressLine'] ?? '') . ', ' . ($addr['city'] ?? '') . ', ' . ($addr['state'] ?? '') . ' - ' . ($addr['pincode'] ?? ''));
                ?>
                <tr>
                    <td><?= htmlspecialchars(is_string($id) ? $id : json_encode($id)) ?></td>
                    <td><?= htmlspecialchars($userId) ?></td>
                    <td>
                        <ul>
                            <?php foreach ($o['products'] ?? [] as $item): ?>
                                <li><?= htmlspecialchars($item['name'] ?? '') ?> × <?= (int)($item['quantity'] ?? 0) ?> — ₹<?= number_format($item['price'] ?? 0) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </td>
                    <td>₹<?= number_format($o['totalAmount'] ?? 0) ?></td>
                    <td><span class="status status-<?= htmlspecialchars($o['status'] ?? 'Placed') ?>"><?= htmlspecialchars($o['status'] ?? 'Placed') ?></span></td>
                    <td><?= htmlspecialchars($addrStr) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
