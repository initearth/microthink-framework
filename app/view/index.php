<?php
if (!isset($feedbacks) || !is_array($feedbacks)) {
    $feedbacks = [];
}
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <title>Feedbacks</title>
</head>
<body>
<h1>Feedbacks</h1>

<ul>
<?php foreach ($feedbacks as $feedback): ?>
    <li>
        #<?= (int) $feedback['id'] ?>
        <?= htmlspecialchars((string) $feedback['title'], ENT_QUOTES, 'UTF-8') ?>
    </li>
<?php endforeach; ?>
</ul>

<h2>Categories</h2>
<ul>
[t:loop sql="SELECT bid, bname FROM category ORDER BY bid ASC"]
<li>[!--i--]. [!--bname--]</li>
[/t:loop]
</ul>
</body>
</html>
