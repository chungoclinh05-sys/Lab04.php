<?php
require_once "Product.php";
function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$list = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = $_POST['data'] ?? '';
    $minPrice = $_POST['minPrice'] ?? '';
    $sort = isset($_POST['sort']);

    foreach (explode(';', $raw) as $rec) {
        $f = explode('-', trim($rec));
        if (count($f)==4 && is_numeric($f[2]) && is_numeric($f[3])) {
            $list[] = new Product($f[0],$f[1],(float)$f[2],(int)$f[3]);
        }
    }

    if ($minPrice !== '') {
        $list = array_filter($list, fn($p)=>$p->getPrice() >= (float)$minPrice);
    }

    if ($sort) {
        usort($list, fn($a,$b)=>$b->amount() <=> $a->amount());
    }
}

$total = array_sum(array_map(fn($p)=>$p->amount(), $list));
$avgPrice = $list ? array_sum(array_map(fn($p)=>$p->getPrice(),$list))/count($list) : 0;

$maxProduct = null;
foreach ($list as $p) {
    if (!$maxProduct || $p->amount() > $maxProduct->amount()) $maxProduct = $p;
}
?>
<!DOCTYPE html>
<html>
<body>
<h3>Bài 6B - Mini Sales Manager</h3>

<form method="post">
<textarea name="data" rows="4" cols="60"><?= h($_POST['data'] ?? '') ?></textarea><br>
Min Price: <input name="minPrice" value="<?= h($_POST['minPrice'] ?? '') ?>">
<label><input type="checkbox" name="sort" <?= isset($_POST['sort'])?'checked':'' ?>> Sort Amount giảm</label><br>
<button>Parse & Show</button>
</form>

<table border="1" cellpadding="5">
<tr>
<th>STT</th><th>ID</th><th>Name</th><th>Price</th><th>Qty</th><th>Amount</th>
</tr>
<?php foreach ($list as $i=>$p): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= h($p->getId()) ?></td>
<td><?= h($p->getName()) ?></td>
<td><?= $p->getPrice() ?></td>
<td><?= $p->getQty() ?></td>
<td>
<?= $p->getQty()<=0 ? "<span style='color:red'>Invalid qty</span>" : $p->amount() ?>
</td>
</tr>
<?php endforeach; ?>
</table>

<p>Tổng tiền: <?= $total ?></p>
<p>Avg price: <?= number_format($avgPrice,2) ?></p>
<p>Sản phẩm amount lớn nhất: <?= $maxProduct ? h($maxProduct->getName()) : '-' ?></p>
</body>
</html>
