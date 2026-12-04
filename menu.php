<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = (int)($_POST['product_id'] ?? 0); $qty = max(1, (int)($_POST['qty'] ?? 1));
    $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + $qty;
    header('Location: menu.php?added=1'); exit;
}
$title = 'Our Bakes'; require 'header.php';
$emoji = ['Bread'=>'🍞','Cakes'=>'🎂','Pastries'=>'🥐'];
if (isset($_GET['added'])) echo '<div class="msg ok">Added to your basket 🧺</div>';
echo '<h1>Our Bakes</h1>';
$res = $db->query("SELECT p.*, c.category_name FROM products p JOIN categories c USING(category_id)
                   WHERE p.is_active=1 ORDER BY c.category_name, p.product_name");
$cur = null;
while ($p = $res->fetch_assoc()):
    if ($cur !== $p['category_name']) {
        if ($cur !== null) echo '</div>';
        $cur = $p['category_name']; echo '<h2 class="cat">' . ($emoji[$cur] ?? '🧁') . ' ' . e($cur) . '</h2><div class="grid">';
    } ?>
  <div class="card">
    <div class="ico"><?= $emoji[$p['category_name']] ?? '🧁' ?></div>
    <h3><?= e($p['product_name']) ?></h3>
    <div class="price"><?= peso($p['price']) ?></div>
    <p class="muted"><?= $p['stock_qty'] > 0 ? $p['stock_qty'] . ' left today' : 'Sold out' ?></p>
    <?php if ($p['stock_qty'] > 0): ?>
    <form method="post">
      <input type="hidden" name="product_id" value="<?= (int)$p['product_id'] ?>">
      <input type="number" name="qty" value="1" min="1" max="<?= (int)$p['stock_qty'] ?>">
      <button>Add</button>
    </form>
    <?php endif; ?>
  </div>
<?php endwhile; if ($cur !== null) echo '</div>';
require 'footer.php';
