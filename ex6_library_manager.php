<?php
require_once "Book.php";
function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$list = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = $_POST['data'] ?? '';
    $q = trim($_POST['q'] ?? '');
    $sort = isset($_POST['sort']);

    foreach (explode(';', $raw) as $rec) {
        $f = explode('-', trim($rec));
        if (count($f) === 3 && is_numeric($f[2])) {
            $list[] = new Book($f[0], $f[1], (int)$f[2]);
        }
    }

    if ($q !== '') {
        $list = array_filter($list, fn($b)=>stripos($b->getTitle(), $q) !== false);
    }

    if ($sort) {
        usort($list, fn($a,$b)=>$b->getQty() <=> $a->getQty());
    }
}

$totalBooks = count($list);
$totalQty = array_sum(array_map(fn($b)=>$b->getQty(), $list));
$outStock = count(array_filter($list, fn($b)=>$b->getQty()==0));

$maxBook = null;
foreach ($list as $b) {
    if (!$maxBook || $b->getQty() > $maxBook->getQty()) $maxBook = $b;
}
?>
<!DOCTYPE html>
<html>
<body>
<h3>Bài 6A - Library Manager</h3>

<form method="post">
<textarea name="data" rows="4" cols="60"><?= h($_POST['data'] ?? '') ?></textarea><br>
Search Title: <input name="q" value="<?= h($_POST['q'] ?? '') ?>">
<label><input type="checkbox" name="sort" <?= isset($_POST['sort'])?'checked':'' ?>> Sort Qty giảm</label><br>
<button>Parse & Show</button>
</form>

<table border="1" cellpadding="5">
<tr><th>STT</th><th>ID</th><th>Title</th><th>Qty</th><th>Status</th></tr>
<?php foreach ($list as $i=>$b): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= h($b->getId()) ?></td>
<td><?= h($b->getTitle()) ?></td>
<td><?= $b->getQty() ?></td>
<td><?= $b->status() ?></td>
</tr>
<?php endforeach; ?>
</table>

<p>Tổng đầu sách: <?= $totalBooks ?></p>
<p>Tổng số quyển: <?= $totalQty ?></p>
<p>Sách qty lớn nhất: <?= $maxBook ? h($maxBook->getTitle()) : '-' ?></p>
<p>Số sách Out of stock: <?= $outStock ?></p>
</body>
</html>
