<?php
require_once 'config.php';
$cart = $_SESSION['cart'] ?? [];
if (isset($_GET['remove'])) { unset($_SESSION['cart'][(int)$_GET['remove']]); header('Location: cart.php'); exit; }
$err = ''; $ok = '';

$items = []; $total = 0;
if ($cart) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $r = $db->query("SELECT * FROM products WHERE product_id IN ($ids) AND is_active=1");
    while ($p = $r->fetch_assoc()) {
        $p['qty'] = $cart[$p['product_id']]; $p['sub'] = $p['qty'] * $p['price'];
        $total += $p['sub']; $items[] = $p;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $items) {
    if (!isset($_SESSION['user'])) { header('Location: login.php?need=1'); exit; }
    $db->begin_transaction();
    try {
        foreach ($items as $it) {   // lock + check stock
            $s = $db->prepare('SELECT stock_qty FROM products WHERE product_id=? FOR UPDATE');
            $s->bind_param('i', $it['product_id']); $s->execute();
            $stock = $s->get_result()->fetch_row()[0];
            if ($stock < $it['qty']) throw new Exception('Not enough stock for ' . $it['product_name']);
        }
        $uid = $_SESSION['user']['user_id']; $name = $_SESSION['user']['full_name'];
        $o = $db->prepare('INSERT INTO orders (user_id, customer_name, total_amount) VALUES (?,?,?)');
        $o->bind_param('isd', $uid, $name, $total); $o->execute(); $oid = $db->insert_id;
        foreach ($items as $it) {
            $i = $db->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?,?,?,?)');
            $i->bind_param('iiid', $oid, $it['product_id'], $it['qty'], $it['price']); $i->execute();
            $u = $db->prepare('UPDATE products SET stock_qty = stock_qty - ? WHERE product_id=?');
            $u->bind_param('ii', $it['qty'], $it['product_id']); $u->execute();
        }
        $db->commit(); $_SESSION['cart'] = []; $items = [];
        $ok = "Order #$oid placed! Please pay at pickup.";
    } catch (Exception $ex) { $db->rollback(); $err = $ex->getMessage(); }
}

$title = 'Basket'; require 'header.php'; ?>
<h1>Your basket</h1>
<?php if ($ok) echo '<div class="msg ok">' . e($ok) . '</div>'; if ($err) echo '<div class="msg">' . e($err) . '</div>'; ?>
<?php if (!$items): ?><p>Your basket is empty. <a href="menu.php">Browse the menu</a>.</p>
<?php else: ?>
<table><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
<?php foreach ($items as $it): ?>
<tr><td><?= e($it['product_name']) ?></td><td><?= peso($it['price']) ?></td><td><?= (int)$it['qty'] ?></td>
<td><?= peso($it['sub']) ?></td><td><a href="cart.php?remove=<?= (int)$it['product_id'] ?>">Remove</a></td></tr>
<?php endforeach; ?>
<tr><th colspan="3">Total</th><th colspan="2"><?= peso($total) ?></th></tr></table>
<form method="post"><button>Place order</button></form>
<?php endif; require 'footer.php'; ?>
