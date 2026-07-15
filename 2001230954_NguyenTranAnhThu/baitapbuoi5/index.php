<?php
// ============================================================
// TRANG 1: index.php — Trang chủ hiển thị đường dẫn các bài
// ============================================================
$baiList = [
    // [ số bài, tên file, tiêu đề, mô tả ngắn, màu, icon ]
    ['01', 'bai01.php', 'Thống kê sản phẩm theo loại',        'COUNT + LEFT JOIN + GROUP BY',                 '#4CAF50', '📊'],
    ['02', 'bai02.php', 'Tổng doanh thu từng ngày',           'SUM + JOIN + GROUP BY',                        '#2196F3', '📅'],
    ['03', 'bai03.php', 'Loại hàng có trên 5 sản phẩm',      'GROUP BY + HAVING',                            '#FF9800', '🔍'],
    ['04', 'bai04.php', 'Khách hàng & tổng tiền đã mua',     'Multi-JOIN + HAVING + SUM',                    '#9C27B0', '👤'],
    ['05', 'bai05.php', 'Sản phẩm đắt nhất theo loại',       'Correlated Subquery + MAX',                    '#F44336', '💎'],
    ['06', 'bai06.php', 'Sản phẩm chưa được đặt hàng',       'LEFT JOIN + IS NULL (Anti-join)',              '#607D8B', '📦'],
    ['07', 'bai07.php', 'Khách hàng mua nhiều nhất',         'ORDER BY DESC + LIMIT 1',                      '#FF5722', '🏆'],
    ['08', 'bai08.php', 'Thống kê SL & doanh thu theo loại', 'Multi-JOIN + SUM × 2',                         '#3F51B5', '📈'],
    ['09', 'bai09.php', 'Top 3 sản phẩm bán chạy nhất',      'ORDER BY DESC + LIMIT 3',                      '#E91E63', '🥇'],
    ['10', 'bai10.php', 'Top 5 khách hàng chi tiêu nhiều',   'COUNT DISTINCT + LIMIT 5',                     '#009688', '💰'],
    ['11', 'bai11.php', 'Loại hàng có doanh thu cao nhất',   'Multi-JOIN + SUM + ORDER BY',                  '#FF5722', '👑'],
    ['12', 'bai12.php', 'Tất cả SP & số lần đặt hàng',       'LEFT JOIN + COUNT (NULL = 0)',                 '#455A64', '🛒'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 5 — Lập Trình Mã Nguồn Mở</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f1a;
            color: #e2e8f0;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ===== ANIMATED BACKGROUND ===== */
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 10%, rgba(99,102,241,.18) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 90%, rgba(236,72,153,.14) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 50% 50%, rgba(16,185,129,.08) 0%, transparent 60%);
            pointer-events: none;
        }

        /* ===== HEADER ===== */
        .header {
            position: relative; z-index: 1;
            text-align: center;
            padding: 60px 20px 40px;
        }

        .header-badge {
            display: inline-block;
            background: linear-gradient(135deg, rgba(99,102,241,.25), rgba(236,72,153,.25));
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50px;
            padding: 6px 20px;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: .5px;
            color: #a5b4fc;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            background: linear-gradient(135deg, #c7d2fe 0%, #a5b4fc 40%, #f9a8d4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .header p {
            color: #94a3b8;
            font-size: 16px;
            max-width: 550px;
            margin: 0 auto 30px;
            line-height: 1.6;
        }

        /* ===== NAV BUTTONS ===== */
        .nav-btns {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: all .25s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            box-shadow: 0 4px 20px rgba(99,102,241,.4);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(99,102,241,.55);
        }

        .btn-secondary {
            background: rgba(255,255,255,.07);
            color: #c7d2fe;
            border: 1px solid rgba(255,255,255,.12);
        }
        .btn-secondary:hover {
            background: rgba(255,255,255,.12);
            transform: translateY(-2px);
        }

        /* ===== STATS ROW ===== */
        .stats-row {
            position: relative; z-index: 1;
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin: 0 20px 50px;
        }

        .stat-card {
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 16px;
            padding: 20px 28px;
            text-align: center;
            min-width: 120px;
            backdrop-filter: blur(10px);
        }
        .stat-card .num {
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #a5b4fc, #f9a8d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-card .lbl {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
            font-weight: 500;
            letter-spacing: .3px;
        }

        /* ===== GRID ===== */
        .grid-container {
            position: relative; z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 80px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        /* ===== CARD ===== */
        .card {
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 20px;
            padding: 24px;
            text-decoration: none;
            color: inherit;
            display: block;
            transition: all .3s cubic-bezier(.4,0,.2,1);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(8px);
        }

        /* Glowing top border on hover */
        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: var(--card-color);
            opacity: 0;
            transition: opacity .3s ease;
        }

        /* Bottom shimmer */
        .card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at top, var(--card-glow) 0%, transparent 70%);
            opacity: 0;
            transition: opacity .3s ease;
            pointer-events: none;
        }

        .card:hover {
            transform: translateY(-6px);
            border-color: rgba(255,255,255,.18);
            box-shadow: 0 20px 40px rgba(0,0,0,.3);
        }
        .card:hover::before { opacity: 1; }
        .card:hover::after  { opacity: .07; }

        /* ===== CARD INNER ===== */
        .card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .card-icon {
            font-size: 28px;
            line-height: 1;
        }

        .card-num {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--card-color);
            background: rgba(255,255,255,.06);
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid var(--card-border);
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 8px;
            line-height: 1.35;
        }

        .card-desc {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
            font-family: 'Courier New', monospace;
            background: rgba(0,0,0,.2);
            padding: 5px 10px;
            border-radius: 6px;
            display: inline-block;
        }

        .card-footer {
            margin-top: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-link-text {
            font-size: 13px;
            font-weight: 600;
            color: var(--card-color);
        }

        .card-arrow {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--card-bg);
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
            transition: transform .2s ease;
        }

        .card:hover .card-arrow { transform: translateX(4px); }

        /* ===== SECTION DIVIDER ===== */
        .section-label {
            position: relative; z-index: 1;
            max-width: 1200px;
            margin: 0 auto 16px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .section-label span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #64748b;
        }
        .section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255,255,255,.06);
        }

        /* ===== FOOTER ===== */
        footer {
            position: relative; z-index: 1;
            text-align: center;
            padding: 20px;
            font-size: 13px;
            color: #334155;
            border-top: 1px solid rgba(255,255,255,.04);
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header class="header">
        <div class="header-badge">📘 LTMNM — Chương 3 — Lab 5</div>
        <h1>Tương Tác CSDL<br>MySQL &amp; PDO</h1>
        <p>Bài thực hành sử dụng Aggregate Functions, JOIN, Subquery và các truy vấn nâng cao.</p>

        <div class="nav-btns">
            <a href="all.php" class="btn btn-primary">
                ▶ Chạy Toàn Bộ Chương Trình
            </a>
            <a href="LTMNM_Chuong3_Lab5.v1.0.pdf" target="_blank" class="btn btn-secondary">
                📄 Xem PDF Đề Bài
            </a>
        </div>
    </header>

    <!-- STATS ROW -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="num">12</div>
            <div class="lbl">Bài tập</div>
        </div>
        <div class="stat-card">
            <div class="num">5</div>
            <div class="lbl">Bảng CSDL</div>
        </div>
        <div class="stat-card">
            <div class="num">10</div>
            <div class="lbl">Sản phẩm mẫu</div>
        </div>
        <div class="stat-card">
            <div class="num">4</div>
            <div class="lbl">Kỹ thuật SQL</div>
        </div>
    </div>

    <!-- SECTION: BÀI TẬP TẠI LỚP (01-07) -->
    <div class="section-label">
        <span>Bài tập tại lớp (01 – 07)</span>
    </div>

    <div class="grid-container" style="padding-bottom:10px">
        <?php
        // Màu glow tương ứng
        $glows = [
            '#4CAF50' => 'rgba(76,175,80,.15)',
            '#2196F3' => 'rgba(33,150,243,.15)',
            '#FF9800' => 'rgba(255,152,0,.15)',
            '#9C27B0' => 'rgba(156,39,176,.15)',
            '#F44336' => 'rgba(244,67,54,.15)',
            '#607D8B' => 'rgba(96,125,139,.15)',
            '#FF5722' => 'rgba(255,87,34,.15)',
            '#3F51B5' => 'rgba(63,81,181,.15)',
            '#E91E63' => 'rgba(233,30,99,.15)',
            '#009688' => 'rgba(0,150,136,.15)',
            '#455A64' => 'rgba(69,90,100,.15)',
        ];

        // Hiển thị bài 01-07
        foreach (array_slice($baiList, 0, 7) as $bai):
            [$num, $file, $title, $desc, $color, $icon] = $bai;
            $glow   = $glows[$color] ?? 'rgba(255,255,255,.05)';
            $border = str_replace('.15)', '.4)', $glow);
        ?>
        <a href="<?= $file ?>"
           class="card"
           style="--card-color:<?= $color ?>;--card-glow:<?= $glow ?>;--card-bg:<?= $glow ?>;--card-border:<?= $border ?>">
            <div class="card-header">
                <span class="card-icon"><?= $icon ?></span>
                <span class="card-num">BÀI <?= $num ?></span>
            </div>
            <div class="card-title"><?= $title ?></div>
            <code class="card-desc"><?= $desc ?></code>
            <div class="card-footer">
                <span class="card-link-text">Xem kết quả →</span>
                <div class="card-arrow" style="background:<?= $glow ?>">→</div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- SECTION: BÀI TẬP ÔN LUYỆN (08-12) -->
    <div class="section-label">
        <span>Bài tập ôn luyện (08 – 12)</span>
    </div>

    <div class="grid-container">
        <?php foreach (array_slice($baiList, 7) as $bai):
            [$num, $file, $title, $desc, $color, $icon] = $bai;
            $glow   = $glows[$color] ?? 'rgba(255,255,255,.05)';
            $border = str_replace('.15)', '.4)', $glow);
        ?>
        <a href="<?= $file ?>"
           class="card"
           style="--card-color:<?= $color ?>;--card-glow:<?= $glow ?>;--card-bg:<?= $glow ?>;--card-border:<?= $border ?>">
            <div class="card-header">
                <span class="card-icon"><?= $icon ?></span>
                <span class="card-num">BÀI <?= $num ?></span>
            </div>
            <div class="card-title"><?= $title ?></div>
            <code class="card-desc"><?= $desc ?></code>
            <div class="card-footer">
                <span class="card-link-text">Xem kết quả →</span>
                <div class="card-arrow" style="background:<?= $glow ?>">→</div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>

    <footer>
        <p>Trường ĐH Công Thương TP.HCM &nbsp;·&nbsp; Khoa CNTT &nbsp;·&nbsp; Môn LTMNM</p>
    </footer>

</body>
</html>
