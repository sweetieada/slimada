<?php
// header.php
$current = basename($_SERVER['PHP_SELF']); // 取得現在檔名
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>林晏廷的學習歷程</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <div class="header-title">林晏廷的學習歷程</div>
    <nav>
        <ul>
            <li class="<?php echo ($current == 'index.php') ? 'active' : ''; ?>">
                <a href="index.php">首頁</a>
            </li>
            <li class="<?php echo ($current == 'sa.php') ? 'active' : ''; ?>">
                <a href="sa.php">系統分析與設計</a>
            </li>
            <li class="<?php echo ($current == 'web.php') ? 'active' : ''; ?>">
                <a href="web.php">建置WEB程式設計</a>
            </li>
        </ul>
    </nav>
</header>