<?php
require_once "Student.php";

function h($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$students = [
    new Student("SV01","An",3.4),
    new Student("SV02","Binh",2.7),
    new Student("SV03","Chi",3.1),
    new Student("SV04","Dung",2.3),
    new Student("SV05","Hoa",3.8),
];

$gpas = array_map(fn($s)=>$s->getGpa(), $students);
$avg = array_sum($gpas)/count($gpas);

$stats = ['Giỏi'=>0,'Khá'=>0,'Trung bình'=>0];
foreach ($students as $s) $stats[$s->rank()]++;
?>
<!DOCTYPE html>
<html>
<body>
<h3>Bài 4 - Student</h3>

<table border="1" cellpadding="5">
<tr>
<th>STT</th><th>ID</th><th>Name</th><th>GPA</th><th>Rank</th>
</tr>
<?php foreach ($students as $i=>$s): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= h($s->getId()) ?></td>
<td><?= h($s->getName()) ?></td>
<td><?= $s->getGpa() ?></td>
<td><?= $s->rank() ?></td>
</tr>
<?php endforeach; ?>
</table>

<p>GPA trung bình: <?= number_format($avg,2) ?></p>
<ul>
<?php foreach ($stats as $k=>$v): ?>
<li><?= $k ?>: <?= $v ?></li>
<?php endforeach; ?>
</ul>
</body>
</html>
