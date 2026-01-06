<?php
$raw = $_GET['names'] ?? '';
$parts = explode(',', $raw);
$names = array_filter(array_map('trim', $parts));

function h($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html>
<body>
<h3>Bài 1 - Chuỗi → Danh sách tên</h3>

<p><b>Chuỗi gốc:</b> <?= h($raw) ?></p>

<?php if (empty($names)): ?>
    <p><b>Chưa có dữ liệu hợp lệ</b></p>
<?php else: ?>
    <p><b>Số lượng tên hợp lệ:</b> <?= count($names) ?></p>
    <ol>
        <?php foreach ($names as $n): ?>
            <li><?= h($n) ?></li>
        <?php endforeach; ?>
    </ol>
<?php endif; ?>

<p>URL test: ex1_names.php?names=An,Binh, Chi, ,Dung</p>
</body>
</html>
