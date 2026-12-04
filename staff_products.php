<?php
require_once 'config.php';
if (!is_staff()) { header('Location: login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'add') {
        $s = $db->prepare('INSERT INTO products (category_id, product_name, price, stock_qty) VALUES (?,?,?,?)');
        $s->bind_param('isdi', $_POST['category_id'], $_POST['name'], $_POST['price'], $_POST['stock']); $s->execute();
    } else {
        $act = isset($_POST['active']) ? 1 : 0;
        $s = $db->prepare('UPDATE products SET price=?, stock_qty=?, is_active=? WHERE product_id=?');
        $s->bind_param('diii', $_POST['price'], $_POST['stock'], $act, $_POST['product_id']); $s->execute();
    }
    header('Location: staff_products.php'); exit;
}
$title = 'Products'; require 'header.php'; ?>
<h1>Manage products</h1>
<form method="post" class="card"><input type="hidden" name="action" value="add">
  <h3>Add a product</h3>
  <input name="name" placeholder="Product name" required>
  <select name="category_id"><?php $c = $db->query('SELECT * FROM categories');
    while ($x = $c->fetch_assoc()) echo '<option value="'.(int)$x['category_id'].'">'.e($x['category_name']).'</option>'; ?></select>
  <input type="number" step="0.01" name="price" placeholder="Price" required style="width:100px">
  <input type="number" name="stock" placeholder="Stock" required style="width:90px">
  <button>Add</button>
</form>
<table><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Shown</th><th></th></tr>
<?php $r = $db->query('SELECT p.*, c.category_name FROM products p JOIN categories c USING(category_id) ORDER BY c.category_name, p.product_name');
while ($p = $r->fetch_assoc()): ?>
<tr><form method="post"><input type="hidden" name="action" value="update"><input type="hidden" name="product_id" value="<?= (int)$p['product_id'] ?>">
<td><?= e($p['product_name']) ?></td><td><?= e($p['category_name']) ?></td>
<td><input type="number" step="0.01" name="price" value="<?= e($p['price']) ?>" style="width:90px"></td>
<td><input type="number" name="stock" value="<?= (int)$p['stock_qty'] ?>"></td>
<td><input type="checkbox" name="active" <?= $p['is_active'] ? 'checked' : '' ?>></td>
<td><button>Save</button></td></form></tr>
<?php endwhile; ?></table>
<?php require 'footer.php'; ?>
