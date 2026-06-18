<?php
$current_num = isset($_GET["num"]) ? htmlspecialchars($_GET["num"]) : "";
$has_result = isset($_GET["num"]) && $_GET["num"] !== "";
$num = $has_result ? intval($_GET["num"]) : 0;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สูตรคูณ — กิตติธัช</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0f1117;
            --surface:   #181c27;
            --border:    #2a2f3f;
            --accent:    #6ee7b7;
            --accent2:   #818cf8;
            --text:      #e2e8f0;
            --muted:     #64748b;
            --mono:      'Space Mono', monospace;
            --sans:      'Sarabun', sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--sans);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 48px 16px 80px;
        }

        /* ── Header ── */
        header {
            width: 100%;
            max-width: 520px;
            margin-bottom: 40px;
        }
        .eyebrow {
            font-family: var(--mono);
            font-size: 11px;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 8px;
        }
        h1 {
            font-size: clamp(22px, 5vw, 30px);
            font-weight: 700;
            line-height: 1.2;
            color: var(--text);
        }
        h1 span { color: var(--accent2); }

        .nav-link {
            display: inline-block;
            margin-top: 14px;
            font-family: var(--mono);
            font-size: 12px;
            color: var(--muted);
            text-decoration: none;
            border: 1px solid var(--border);
            padding: 5px 14px;
            border-radius: 6px;
            transition: color .2s, border-color .2s;
        }
        .nav-link:hover { color: var(--accent2); border-color: var(--accent2); }

        /* ── Card ── */
        .card {
            width: 100%;
            max-width: 520px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
        }

        /* ── Form ── */
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .input-row {
            display: flex;
            gap: 10px;
        }
        input[type="number"] {
            flex: 1;
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--text);
            font-family: var(--mono);
            font-size: 20px;
            font-weight: 700;
            padding: 12px 18px;
            border-radius: 10px;
            outline: none;
            transition: border-color .2s;
            -moz-appearance: textfield;
        }
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button { -webkit-appearance: none; }
        input[type="number"]:focus { border-color: var(--accent2); }

        input[type="submit"] {
            background: var(--accent2);
            color: #0f1117;
            font-family: var(--sans);
            font-size: 15px;
            font-weight: 700;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: opacity .15s, transform .1s;
            white-space: nowrap;
        }
        input[type="submit"]:hover  { opacity: .88; }
        input[type="submit"]:active { transform: scale(.97); }

        /* ── Divider ── */
        .divider {
            height: 1px;
            background: var(--border);
            margin: 28px 0;
        }

        /* ── Result ── */
        .result-header {
            display: flex;
            align-items: baseline;
            gap: 10px;
            margin-bottom: 20px;
        }
        .result-header .big {
            font-family: var(--mono);
            font-size: 40px;
            font-weight: 700;
            color: var(--accent);
            line-height: 1;
        }
        .result-header .label {
            font-size: 14px;
            color: var(--muted);
        }

        .table-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2px;
        }
        .row {
            display: flex;
            align-items: center;
            gap: 0;
            padding: 9px 14px;
            border-radius: 8px;
            font-family: var(--mono);
            font-size: 15px;
            transition: background .15s;
        }
        .row:hover { background: rgba(129,140,248,.07); }

        .row .n      { color: var(--accent);  min-width: 36px; font-weight: 700; }
        .row .op     { color: var(--muted);   min-width: 22px; text-align: center; }
        .row .mult   { color: var(--text);    min-width: 28px; }
        .row .eq     { color: var(--muted);   min-width: 22px; text-align: center; }
        .row .result { color: var(--accent2); font-weight: 700; min-width: 50px; text-align: right; margin-left: auto; }
    </style>
</head>
<body>

<header>
    <p class="eyebrow">งานที่ 1 · BIT.2/4 · เลขที่ 18</p>
    <h1>สูตร<span>คูณ</span><br>กิตติธัช</h1>
    <a class="nav-link" href="index.php">← กลับหน้า if</a>
</header>

<div class="card">
    <form action="" method="get">
        <label for="num">แม่สูตรคูณที่ต้องการ</label>
        <div class="input-row">
            <input type="number" name="num" id="num"
                   value="<?= $current_num ?>"
                   placeholder="เช่น 7"
                   required>
            <input type="submit" value="คำนวณ">
        </div>
    </form>

    <?php if ($has_result): ?>
    <div class="divider"></div>

    <div class="result-header">
        <span class="big"><?= $num ?></span>
        <span class="label">สูตรคูณแม่ <?= $num ?></span>
    </div>

    <div class="table-grid">
        <?php for ($i = 1; $i <= 12; $i++): ?>
        <div class="row">
            <span class="n"><?= $num ?></span>
            <span class="op">×</span>
            <span class="mult"><?= $i ?></span>
            <span class="eq">=</span>
            <span class="result"><?= $num * $i ?></span>
        </div>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

</body>
</html>