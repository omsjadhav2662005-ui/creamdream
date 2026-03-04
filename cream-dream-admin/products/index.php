<?php
require_once __DIR__ . '/../config.php';
$products = api_get('/products');
if (!is_array($products)) $products = [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Cream-Dream Admin</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #FCE4EC; }
        h1, h2 { color: #880E4F; }
        nav { margin-bottom: 24px; }
        nav a { margin-right: 16px; color: #E91E63; text-decoration: none; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #E91E63; color: white; }
        .btn { display: inline-block; padding: 8px 16px; background: #E91E63; color: white; text-decoration: none; border-radius: 6px; border: none; cursor: pointer; font-size: 14px; }
        .btn:hover { background: #C2185B; }
        .btn-danger { background: #c62828; }
        .btn-danger:hover { background: #b71c1c; }
        form { max-width: 500px; background: white; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 24px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 4px; }
        .img-preview { max-width: 120px; max-height: 120px; margin-top: 8px; }
    </style>
</head>
<body>
    <h1>🍨 Cream-Dream Admin</h1>
    <nav>
        <a href="../index.php">Dashboard</a>
        <a href="index.php">Products</a>
        <a href="../orders/index.php">Orders</a>
    </nav>

    <h2>Add Product</h2>
    <form method="post" action="add.php">
        <label>Name</label>
        <input type="text" name="name" required>
        <label>Category</label>
        <select name="category">
            <option>Gelato</option>
            <option>Cookies & Cream</option>
            <option>Cones</option>
            <option>Scoops</option>
            <option>Kulfi</option>
            <option>Candy Ice Cream</option>
            <option>Vegan</option>
        </select>
        <label>Type</label>
        <select name="type">
            <option>Cone</option>
            <option>Scoop</option>
            <option>Family Pack</option>
            <option>Kulfi</option>
            <option>Candy Ice Cream</option>
            <option>Vegan</option>
        </select>
        <label>Flavour</label>
        <input type="text" name="flavour" required>
        <label>Price (₹)</label>
        <input type="number" name="price" step="0.01" required>
        <label>Actual Price (₹) - optional</label>
        <input type="number" name="actualPrice" step="0.01">
        <label>Offer % - optional</label>
        <input type="number" name="offer" value="0" min="0" max="100">
        <label>Image URL - optional</label>
        <input type="url" name="imageUrl">
        <label>Description - optional</label>
        <input type="text" name="description">
        <p style="margin-top: 20px;">
            <button type="submit" class="btn">Add Product</button>
        </p>
    </form>

    <h2>All Products</h2>
    <?php if (empty($products)): ?>
        <p>No products. Add one above.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): 
                    $id = is_array($p['_id'] ?? null) ? ($p['_id']['$oid'] ?? $p['_id'] ?? '') : ($p['_id'] ?? $p['id'] ?? '');
                ?>
                <tr>
                    <td>
                        <?php if (!empty($p['imageUrl'])): ?>
                            <img src="<?= htmlspecialchars($p['imageUrl']) ?>" alt="" class="img-preview">
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($p['name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($p['category'] ?? '') ?></td>
                    <td><?= htmlspecialchars($p['type'] ?? '') ?></td>
                    <td>₹<?= number_format($p['price'] ?? 0) ?></td>
                    <td>
                        <a href="delete.php?id=<?= urlencode($id) ?>" class="btn btn-danger" onclick="return confirm('Delete this product?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
