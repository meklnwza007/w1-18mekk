<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>งานที่ 1 - เครื่องคำนวณสูตรคูณ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrap">

    <div class="header">
        <div class="badge">งานที่ 1 · กิตติธัช BIT.2/4 เลขที่ 18</div>
        <h1 class="title">เครื่องคำนวณสูตรคูณ</h1>
        <p class="subtitle">กรอกเลขแม่สูตรคูณที่ต้องการ (1–99)</p>
        <a href="while.php" class="nav-link">🔄 เปลี่ยนไปใช้ While Loop</a>
    </div>

    <form action="" method="GET">
        <div class="input-row">
            <input
                type="number"
                name="num"
                id="num"
                min="1"
                max="99"
                placeholder="เช่น 2, 5, 12"
                value="<?php echo isset($_GET['num']) ? htmlspecialchars($_GET['num']) : ''; ?>"
                required
            >
            <button type="submit" class="calc-btn">คำนวณ</button>
        </div>
    </form>

    <?php
    if (isset($_GET['num']) && is_numeric($_GET['num'])) :
        $num = intval($_GET['num']);
    ?>

    <div class="result-card">
        <div class="result-header">
            <div class="num-badge"><?php echo $num; ?></div>
            <div>
                <div class="result-header-text">สูตรคูณแม่ <?php echo $num; ?></div>
                <div class="result-header-sub"><?php echo $num; ?> × 1 ถึง <?php echo $num; ?> × 12</div>
            </div>
        </div>

        <div class="rows-grid">
            <?php for ($i = 1; $i <= 12; $i++) : ?>
            <div class="row-item">
                <span class="eq">
                    <span class="n"><?php echo $num; ?></span>
                    × 
                    <span class="n"><?php echo $i; ?></span>
                </span>
                <span class="eq-result">= <?php echo $num * $i; ?></span>
            </div>
            <?php endfor; ?>
        </div>
    </div>

    <?php else : ?>

    <div class="empty">
        <i class="ti ti-math-function"></i>
        กรอกเลขแม่สูตรคูณแล้วกด คำนวณ
    </div>

    <?php endif; ?>

</div>

</body>
</html>