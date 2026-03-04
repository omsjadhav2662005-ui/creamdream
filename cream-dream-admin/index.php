<?php
require_once 'config.php';
$orders = api_get('/orders');
if (!is_array($orders)) $orders = [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cream-Dream Admin</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #FCE4EC; }
        h1 { color: #880E4F; }
        nav { margin-bottom: 24px; }
        nav a { margin-right: 16px; color: #E91E63; text-decoration: none; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #E91E63; color: white; }
        .empty { padding: 24px; text-align: center; color: #666; }
        .status { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .status-Placed { background: #FFF3E0; color: #E65100; }
    </style>
</head>
<body>
    <h1>🍨 Cream-Dream Admin</h1>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="products/index.php">Products</a>
        <a href="orders/index.php">Orders</a>
    </nav>
    <h2>Recent Orders</h2>
    <?php if (empty($orders)): ?>
        <p class="empty">No orders yet.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Total (₹)</th>
                    <th>Status</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_slice($orders, 0, 10) as $o): 
                    $oid = is_array($o['_id'] ?? null) ? ($o['_id']['$oid'] ?? '') : ($o['_id'] ?? $o['id'] ?? '');
                ?>
                <tr>
                    <td><?= htmlspecialchars(is_string($oid) ? substr($oid, 0, 8) . '...' : '') ?></td>
                    <td><?= htmlspecialchars(is_array($o['userId'] ?? null) ? ($o['userId']['$oid'] ?? '') : ($o['userId'] ?? '-')) ?></td>
                    <td>₹<?= number_format($o['totalAmount'] ?? 0) ?></td>
                    <td><span class="status status-<?= htmlspecialchars($o['status'] ?? 'Placed') ?>"><?= htmlspecialchars($o['status'] ?? 'Placed') ?></span></td>
                    <td><?php $a = $o['deliveryAddress'] ?? []; echo htmlspecialchars(($a['addressLine'] ?? '') . ', ' . ($a['city'] ?? '') . ' - ' . ($a['pincode'] ?? '')); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
