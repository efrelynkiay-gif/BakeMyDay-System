<?php
require_once 'config.php';
if (!is_staff()) { header('Location: login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {   // mark paid + completed
    $oid = (int)$_POST['order_id']; $m = $_POST['method'];
    $db->begin_transaction();
    $p = $db->prepare("INSERT INTO payments (order_id, amount_paid, payment_method)
                       SELECT order_id, total_amount, ? FROM orders WHERE order_id=? AND status='pending'");
    $p->bind_param('si', $m, $oid); $p->execute();
    if ($p->affected_rows) { $db->query("UPDATE orders SET status='completed' WHERE order_id=$oid"); }
    $db->commit(); header('Location: staff.php'); exit;
}
$title = 'Dashboard'; require 'header.php'; ?>
<h1>Bakery dashboard</h1>

<h2>Daily sales</h2>
<table><tr><th>Date</th><th>Orders</th><th>Total sales</th></tr>
<?php $r = $db->query('SELECT * FROM vw_daily_sales ORDER BY sales_date DESC LIMIT 14');
while ($x = $r->fetch_assoc()) echo '<tr><td>'.e($x['sales_date']).'</td><td>'.(int)$x['total_orders'].'</td><td>'.peso($x['total_sales']).'</td></tr>'; ?>
</table>

<h2>Monthly sales</h2>
<table><tr><th>Month</th><th>Orders</th><th>Total sales</th></tr>
<?php $r = $db->query('SELECT * FROM vw_monthly_sales ORDER BY sales_month DESC LIMIT 12');
while ($x = $r->fetch_assoc()) echo '<tr><td>'.e($x['sales_month']).'</td><td>'.(int)$x['total_orders'].'</td><td>'.peso($x['total_sales']).'</td></tr>'; ?>
</table>

<h2>Orders</h2>
<table><tr><th>#</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr>
<?php $r = $db->query('SELECT * FROM orders ORDER BY order_date DESC LIMIT 30');
while ($o = $r->fetch_assoc()): ?>
<tr><td><?= (int)$o['order_id'] ?></td><td><?= e($o['customer_name']) ?></td><td><?= e($o['order_date']) ?></td>
<td><?= peso($o['total_amount']) ?></td><td><?= e($o['status']) ?></td><td>
<?php if ($o['status'] === 'pending'): ?>
<form method="post"><input type="hidden" name="order_id" value="<?= (int)$o['order_id'] ?>">
<select name="method"><option>cash</option><option>gcash</option><option>card</option></select>
<button>Mark paid</button></form><?php endif; ?></td></tr>
<?php endwhile; ?></table>

<h2>Low stock</h2>
<table><tr><th>Item</th><th>Stock</th></tr>
<?php $r = $db->query('SELECT product_name AS n, stock_qty AS q FROM products WHERE stock_qty <= reorder_level
        UNION SELECT ingredient_name, quantity FROM ingredients WHERE quantity <= reorder_level');
while ($x = $r->fetch_assoc()) echo '<tr><td>'.e($x['n']).'</td><td>'.e($x['q']).'</td></tr>'; ?>
</table>
<?php require 'footer.php'; ?>
