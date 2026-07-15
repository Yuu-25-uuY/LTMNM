<?php
// ============================================================
// TRANG 2: all.php — Chạy thống nhất toàn bộ 12 bài tập
// ============================================================
require 'db.php';

// =====================================================
// HÀM TIỆN ÍCH: tạo bảng HTML từ mảng kết quả PDO
// =====================================================
/**
 * renderTable($rows, $columns)
 * @param array  $rows    - Mảng kết quả từ fetchAll()
 * @param array  $columns - ['key' => 'Tiêu đề cột', ...]
 * @param string $moneyKey - Tên cột cần format tiền (tùy chọn)
 */
function renderTable(array $rows, array $columns, array $moneyKeys = []): string {
    if (empty($rows)) {
        return '<p class="empty-msg">⚠ Không có dữ liệu thỏa điều kiện.</p>';
    }
    $html  = '<div class="table-wrap"><table>';
    $html .= '<thead><tr>';
    foreach ($columns as $header) {
        $html .= '<th>' . htmlspecialchars($header) . '</th>';
    }
    $html .= '</tr></thead><tbody>';

    foreach ($rows as $row) {
        $html .= '<tr>';
        foreach ($columns as $key => $header) {
            $val = $row[$key] ?? '—';
            if (in_array($key, $moneyKeys)) {
                $val = number_format((float)$val, 0, ',', '.') . ' đ';
                $html .= '<td class="money">' . $val . '</td>';
            } else {
                $html .= '<td>' . htmlspecialchars((string)$val) . '</td>';
            }
        }
        $html .= '</tr>';
    }
    $html .= '</tbody></table></div>';
    return $html;
}

// =====================================================
// THỰC HIỆN TẤT CẢ 12 BÀI TẬP
// =====================================================

// --- BÀI 01 ---
$r01 = $pdo->query("
    SELECT c.category_name, COUNT(p.product_id) AS total_products
    FROM categories c
    LEFT JOIN products p ON c.category_id = p.category_id
    GROUP BY c.category_name
    ORDER BY total_products DESC
")->fetchAll();

// --- BÀI 02 ---
$r02 = $pdo->query("
    SELECT o.order_date, SUM(od.quantity * od.price) AS total_revenue
    FROM orders o
    JOIN order_details od ON o.order_id = od.order_id
    GROUP BY o.order_date
    ORDER BY o.order_date ASC
")->fetchAll();

// --- BÀI 03 ---
$r03 = $pdo->query("
    SELECT c.category_name, COUNT(p.product_id) AS total_products
    FROM categories c
    JOIN products p ON c.category_id = p.category_id
    GROUP BY c.category_name
    HAVING COUNT(p.product_id) > 5
    ORDER BY total_products DESC
")->fetchAll();

// --- BÀI 04 ---
$r04 = $pdo->query("
    SELECT c.customer_id, c.name, c.email,
           COUNT(DISTINCT o.order_id) AS total_orders,
           SUM(od.quantity * od.price) AS total_spent
    FROM customers c
    JOIN orders o       ON c.customer_id = o.customer_id
    JOIN order_details od ON o.order_id  = od.order_id
    GROUP BY c.customer_id, c.name, c.email
    HAVING total_spent > 1000000
    ORDER BY total_spent DESC
")->fetchAll();

// --- BÀI 05 ---
$r05 = $pdo->query("
    SELECT c.category_name, p.name AS product_name, p.price
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    WHERE p.price = (
        SELECT MAX(p2.price) FROM products p2
        WHERE p2.category_id = p.category_id
    )
    ORDER BY c.category_name
")->fetchAll();

// --- BÀI 06 ---
$r06 = $pdo->query("
    SELECT p.product_id, p.name, c.category_name, p.price
    FROM products p
    LEFT JOIN order_details od ON p.product_id = od.product_id
    LEFT JOIN categories c     ON p.category_id = c.category_id
    WHERE od.product_id IS NULL
    ORDER BY p.product_id
")->fetchAll();

// --- BÀI 07 ---
$r07 = $pdo->query("
    SELECT c.customer_id, c.name, c.email,
           SUM(od.quantity)            AS total_items,
           SUM(od.quantity * od.price) AS total_spent
    FROM customers c
    JOIN orders o       ON c.customer_id = o.customer_id
    JOIN order_details od ON o.order_id  = od.order_id
    GROUP BY c.customer_id, c.name, c.email
    ORDER BY total_items DESC
    LIMIT 1
")->fetchAll();

// --- BÀI 08 ---
$r08 = $pdo->query("
    SELECT c.category_name,
           SUM(od.quantity)            AS total_quantity,
           SUM(od.quantity * od.price) AS total_revenue
    FROM categories c
    JOIN products      p  ON c.category_id = p.category_id
    JOIN order_details od ON p.product_id  = od.product_id
    GROUP BY c.category_id, c.category_name
    ORDER BY total_revenue DESC
")->fetchAll();

// --- BÀI 09 ---
$r09 = $pdo->query("
    SELECT p.name, c.category_name,
           SUM(od.quantity)            AS total_sold,
           SUM(od.quantity * od.price) AS total_revenue
    FROM products p
    JOIN order_details od ON p.product_id  = od.product_id
    JOIN categories c     ON p.category_id = c.category_id
    GROUP BY p.product_id, p.name, c.category_name
    ORDER BY total_sold DESC
    LIMIT 3
")->fetchAll();

// --- BÀI 10 ---
$r10 = $pdo->query("
    SELECT c.name, c.email,
           COUNT(DISTINCT o.order_id)  AS total_orders,
           SUM(od.quantity * od.price) AS total_spent
    FROM customers c
    JOIN orders       o  ON c.customer_id = o.customer_id
    JOIN order_details od ON o.order_id   = od.order_id
    GROUP BY c.customer_id, c.name, c.email
    ORDER BY total_spent DESC
    LIMIT 5
")->fetchAll();

// --- BÀI 11 ---
$r11 = $pdo->query("
    SELECT c.category_name,
           SUM(od.quantity)            AS total_sold,
           SUM(od.quantity * od.price) AS total_revenue
    FROM categories c
    JOIN products      p  ON c.category_id = p.category_id
    JOIN order_details od ON p.product_id  = od.product_id
    GROUP BY c.category_id, c.category_name
    ORDER BY total_revenue DESC
    LIMIT 1
")->fetchAll();

// --- BÀI 12 ---
$r12 = $pdo->query("
    SELECT p.product_id, p.name, c.category_name,
           COUNT(od.order_id)            AS order_count,
           COALESCE(SUM(od.quantity), 0) AS total_qty_sold
    FROM products p
    LEFT JOIN order_details od ON p.product_id  = od.product_id
    LEFT JOIN categories c     ON p.category_id = c.category_id
    GROUP BY p.product_id, p.name, c.category_name
    ORDER BY order_count DESC, p.name ASC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 5 — Tất Cả Bài Tập</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ===== RESET ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #0d0d16;
            color: #e2e8f0;
            min-height: 100vh;
        }

        /* ===== BACKGROUND ===== */
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 0;
            background:
                radial-gradient(ellipse 70% 50% at 10% 0%,  rgba(99,102,241,.12) 0%, transparent 60%),
                radial-gradient(ellipse 60% 40% at 90% 100%, rgba(236,72,153,.10) 0%, transparent 60%);
            pointer-events: none;
        }

        /* ===== TOP NAV ===== */
        .topnav {
            position: sticky; top: 0; z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 28px;
            background: rgba(13,13,22,.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .topnav-brand {
            font-size: 15px;
            font-weight: 700;
            color: #a5b4fc;
            letter-spacing: .3px;
        }

        .topnav-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s;
        }
        .nav-btn-home {
            background: rgba(255,255,255,.07);
            color: #94a3b8;
            border: 1px solid rgba(255,255,255,.1);
        }
        .nav-btn-home:hover { background: rgba(255,255,255,.12); color: #e2e8f0; }

        /* ===== TOC SIDEBAR (Table of Contents) ===== */
        .layout {
            position: relative; z-index: 1;
            display: flex;
            max-width: 1400px;
            margin: 0 auto;
            gap: 0;
        }

        .toc {
            position: sticky;
            top: 57px;
            width: 220px;
            flex-shrink: 0;
            height: calc(100vh - 57px);
            overflow-y: auto;
            padding: 24px 16px;
            border-right: 1px solid rgba(255,255,255,.06);
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.1) transparent;
        }

        .toc-title {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #475569;
            margin-bottom: 14px;
            padding-left: 8px;
        }

        .toc a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
            transition: all .2s;
            margin-bottom: 2px;
        }

        .toc a:hover, .toc a.active {
            background: rgba(99,102,241,.12);
            color: #a5b4fc;
        }

        .toc .toc-num {
            font-size: 10px;
            font-weight: 700;
            color: inherit;
            opacity: .7;
            min-width: 22px;
        }

        .toc-section {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #334155;
            padding: 12px 10px 4px;
        }

        /* ===== MAIN CONTENT ===== */
        .main {
            flex: 1;
            padding: 32px 36px 80px;
            min-width: 0;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            margin-bottom: 40px;
            padding-bottom: 24px;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .page-header h1 {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #c7d2fe, #a5b4fc, #f9a8d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #64748b;
            font-size: 14px;
        }

        /* ===== BÀI TẬP SECTION ===== */
        .bai-section {
            margin-bottom: 48px;
            scroll-margin-top: 80px;
        }

        .bai-header {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 20px;
        }

        .bai-icon-wrap {
            width: 48px; height: 48px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
            border: 1px solid var(--bai-border);
            background: var(--bai-bg);
        }

        .bai-meta {}

        .bai-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--bai-color);
            margin-bottom: 4px;
        }

        .bai-title {
            font-size: 20px;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 6px;
        }

        .bai-req {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        /* ===== SQL BLOCK ===== */
        .sql-block {
            background: rgba(0,0,0,.35);
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 16px;
            overflow-x: auto;
        }

        .sql-block-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #475569;
            margin-bottom: 10px;
        }

        .sql-block pre {
            font-family: 'Courier New', monospace;
            font-size: 13px;
            color: #94a3b8;
            line-height: 1.65;
            white-space: pre-wrap;
        }

        /* SQL highlighting */
        .sql-block pre .kw  { color: #a5b4fc; font-weight: 700; }  /* Từ khóa SQL */
        .sql-block pre .fn  { color: #86efac; }                      /* Hàm: COUNT, SUM */
        .sql-block pre .cm  { color: #475569; font-style: italic; }  /* Comment */
        .sql-block pre .str { color: #fde68a; }                      /* Chuỗi */

        /* ===== TABLE ===== */
        .table-wrap {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead tr { background: rgba(255,255,255,.06); }

        th {
            padding: 12px 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .4px;
            color: var(--bai-color, #94a3b8);
            border-bottom: 1px solid rgba(255,255,255,.07);
            white-space: nowrap;
        }

        td {
            padding: 11px 16px;
            border-bottom: 1px solid rgba(255,255,255,.04);
            color: #cbd5e1;
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,.025); }

        .money {
            text-align: right;
            font-weight: 600;
            color: #fca5a5;
            font-variant-numeric: tabular-nums;
        }

        .empty-msg {
            padding: 20px;
            color: #64748b;
            font-style: italic;
            font-size: 14px;
            background: rgba(255,255,255,.03);
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,.06);
        }

        /* ===== BADGE ===== */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-zero   { background: rgba(239,68,68,.15);  color: #fca5a5; }
        .badge-low    { background: rgba(251,146,60,.15); color: #fdba74; }
        .badge-medium { background: rgba(250,204,21,.12); color: #fde68a; }
        .badge-high   { background: rgba(34,197,94,.12);  color: #86efac; }

        /* ===== DIVIDER ===== */
        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.07), transparent);
            margin-bottom: 48px;
        }

        /* Highlight đặc biệt cho winner/champion */
        .winner-row td { background: rgba(34,197,94,.06) !important; color: #86efac !important; }
        .winner-row td.money { color: #86efac !important; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            .toc { display: none; }
            .main { padding: 20px 16px 60px; }
        }

        /* ===== SCROLL TO TOP ===== */
        .scroll-top {
            position: fixed;
            bottom: 30px; right: 30px;
            width: 44px; height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white; font-size: 18px;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none;
            box-shadow: 0 4px 16px rgba(99,102,241,.4);
            transition: transform .2s;
            z-index: 99;
        }
        .scroll-top:hover { transform: translateY(-3px); }
    </style>
</head>
<body>

<!-- TOP NAVIGATION -->
<nav class="topnav">
    <span class="topnav-brand">📘 LTMNM — Lab 5 &nbsp;/&nbsp; Toàn Bộ Bài Tập</span>
    <div class="topnav-right">
        <a href="index.php" class="nav-btn nav-btn-home">← Trang Chủ</a>
    </div>
</nav>

<div class="layout">

    <!-- TABLE OF CONTENTS -->
    <aside class="toc">
        <div class="toc-title">Mục Lục</div>

        <div class="toc-section">Bài tập tại lớp</div>
        <a href="#bai01">📊 <span class="toc-num">01</span> Thống kê theo loại</a>
        <a href="#bai02">📅 <span class="toc-num">02</span> Doanh thu mỗi ngày</a>
        <a href="#bai03">🔍 <span class="toc-num">03</span> Loại &gt; 5 sản phẩm</a>
        <a href="#bai04">👤 <span class="toc-num">04</span> KH & tổng tiền</a>
        <a href="#bai05">💎 <span class="toc-num">05</span> SP đắt nhất / loại</a>
        <a href="#bai06">📦 <span class="toc-num">06</span> SP chưa đặt</a>
        <a href="#bai07">🏆 <span class="toc-num">07</span> KH mua nhiều nhất</a>

        <div class="toc-section">Bài tập ôn luyện</div>
        <a href="#bai08">📈 <span class="toc-num">08</span> SL & DT theo loại</a>
        <a href="#bai09">🥇 <span class="toc-num">09</span> Top 3 bán chạy</a>
        <a href="#bai10">💰 <span class="toc-num">10</span> Top 5 chi tiêu</a>
        <a href="#bai11">👑 <span class="toc-num">11</span> Loại DT cao nhất</a>
        <a href="#bai12">🛒 <span class="toc-num">12</span> SP & số lần đặt</a>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="page-header">
            <h1>Kết Quả Toàn Bộ 12 Bài Tập</h1>
            <p>Tất cả truy vấn được thực thi trực tiếp từ CSDL <code>lab3_shop</code> và hiển thị kết quả bên dưới.</p>
        </div>

        <?php
        // =====================================================
        // Cấu hình hiển thị từng bài
        // =====================================================
        $baiConfigs = [

            // BÀI 01
            ['id' => 'bai01', 'num' => '01', 'color' => '#4CAF50', 'icon' => '📊',
             'title'   => 'Thống kê số lượng sản phẩm trong từng loại hàng',
             'require' => 'Hiển thị <code>category_name</code> và số lượng sản phẩm (COUNT) trong mỗi loại.',
             'sql'     => "SELECT c.category_name,\n       COUNT(p.product_id) AS total_products\nFROM categories c\nLEFT JOIN products p ON c.category_id = p.category_id\nGROUP BY c.category_name",
             'data'    => $r01,
             'cols'    => ['category_name' => 'Loại hàng', 'total_products' => 'Số sản phẩm'],
             'money'   => []],

            // BÀI 02
            ['id' => 'bai02', 'num' => '02', 'color' => '#2196F3', 'icon' => '📅',
             'title'   => 'Tính tổng doanh thu từng ngày',
             'require' => 'Hiển thị <code>order_date</code> và tổng doanh thu <code>SUM(quantity × price)</code>.',
             'sql'     => "SELECT o.order_date,\n       SUM(od.quantity * od.price) AS total_revenue\nFROM orders o\nJOIN order_details od ON o.order_id = od.order_id\nGROUP BY o.order_date\nORDER BY o.order_date",
             'data'    => $r02,
             'cols'    => ['order_date' => 'Ngày đặt hàng', 'total_revenue' => 'Tổng doanh thu (VNĐ)'],
             'money'   => ['total_revenue']],

            // BÀI 03
            ['id' => 'bai03', 'num' => '03', 'color' => '#FF9800', 'icon' => '🔍',
             'title'   => 'Tìm loại hàng có trên 5 sản phẩm',
             'require' => 'Hiển thị <code>category_name</code> và số sản phẩm, chỉ hiện loại có &gt; 5 sản phẩm.',
             'sql'     => "SELECT c.category_name,\n       COUNT(p.product_id) AS total_products\nFROM categories c\nJOIN products p ON c.category_id = p.category_id\nGROUP BY c.category_name\nHAVING COUNT(p.product_id) > 5",
             'data'    => $r03,
             'cols'    => ['category_name' => 'Loại hàng', 'total_products' => 'Số sản phẩm'],
             'money'   => []],

            // BÀI 04
            ['id' => 'bai04', 'num' => '04', 'color' => '#9C27B0', 'icon' => '👤',
             'title'   => 'Danh sách khách hàng và tổng tiền đã mua',
             'require' => 'Hiển thị <code>customer_id</code>, <code>name</code>, tổng chi tiêu. Chỉ hiện khách chi &gt; 1.000.000 đ.',
             'sql'     => "SELECT c.customer_id, c.name, c.email,\n       COUNT(DISTINCT o.order_id) AS total_orders,\n       SUM(od.quantity * od.price) AS total_spent\nFROM customers c\nJOIN orders o ON c.customer_id = o.customer_id\nJOIN order_details od ON o.order_id = od.order_id\nGROUP BY c.customer_id, c.name, c.email\nHAVING total_spent > 1000000\nORDER BY total_spent DESC",
             'data'    => $r04,
             'cols'    => ['customer_id' => 'ID', 'name' => 'Tên khách hàng', 'email' => 'Email',
                           'total_orders' => 'Số đơn', 'total_spent' => 'Tổng chi tiêu (VNĐ)'],
             'money'   => ['total_spent']],

            // BÀI 05
            ['id' => 'bai05', 'num' => '05', 'color' => '#F44336', 'icon' => '💎',
             'title'   => 'Tìm sản phẩm có giá cao nhất trong từng loại hàng',
             'require' => 'Hiển thị <code>category_name</code>, tên sản phẩm đắt nhất của từng loại.',
             'sql'     => "SELECT c.category_name, p.name AS product_name, p.price\nFROM products p\nJOIN categories c ON p.category_id = c.category_id\nWHERE p.price = (\n    SELECT MAX(p2.price) FROM products p2\n    WHERE p2.category_id = p.category_id\n)",
             'data'    => $r05,
             'cols'    => ['category_name' => 'Loại hàng', 'product_name' => 'Sản phẩm đắt nhất', 'price' => 'Giá (VNĐ)'],
             'money'   => ['price']],

            // BÀI 06
            ['id' => 'bai06', 'num' => '06', 'color' => '#607D8B', 'icon' => '📦',
             'title'   => 'Liệt kê sản phẩm chưa từng được đặt hàng',
             'require' => 'Hiển thị <code>product_id</code>, <code>name</code> của sản phẩm chưa có trong <code>order_details</code>.',
             'sql'     => "SELECT p.product_id, p.name, c.category_name, p.price\nFROM products p\nLEFT JOIN order_details od ON p.product_id = od.product_id\nLEFT JOIN categories c ON p.category_id = c.category_id\nWHERE od.product_id IS NULL",
             'data'    => $r06,
             'cols'    => ['product_id' => 'ID', 'name' => 'Tên sản phẩm', 'category_name' => 'Loại hàng', 'price' => 'Giá (VNĐ)'],
             'money'   => ['price']],

            // BÀI 07
            ['id' => 'bai07', 'num' => '07', 'color' => '#FF5722', 'icon' => '🏆',
             'title'   => 'Khách hàng mua nhiều sản phẩm nhất',
             'require' => 'Hiển thị thông tin khách hàng có tổng số lượng sản phẩm mua nhiều nhất.',
             'sql'     => "SELECT c.customer_id, c.name, c.email,\n       SUM(od.quantity) AS total_items,\n       SUM(od.quantity * od.price) AS total_spent\nFROM customers c\nJOIN orders o ON c.customer_id = o.customer_id\nJOIN order_details od ON o.order_id = od.order_id\nGROUP BY c.customer_id, c.name, c.email\nORDER BY total_items DESC\nLIMIT 1",
             'data'    => $r07,
             'cols'    => ['customer_id' => 'ID', 'name' => 'Tên khách hàng', 'email' => 'Email',
                           'total_items' => 'Tổng SL mua', 'total_spent' => 'Tổng chi tiêu (VNĐ)'],
             'money'   => ['total_spent']],

            // BÀI 08
            ['id' => 'bai08', 'num' => '08', 'color' => '#3F51B5', 'icon' => '📈',
             'title'   => 'Thống kê tổng số lượng và doanh thu của từng loại sản phẩm',
             'require' => 'Hiển thị từng loại hàng cùng tổng số lượng sản phẩm bán ra và tổng doanh thu.',
             'sql'     => "SELECT c.category_name,\n       SUM(od.quantity) AS total_quantity,\n       SUM(od.quantity * od.price) AS total_revenue\nFROM categories c\nJOIN products p ON c.category_id = p.category_id\nJOIN order_details od ON p.product_id = od.product_id\nGROUP BY c.category_id, c.category_name\nORDER BY total_revenue DESC",
             'data'    => $r08,
             'cols'    => ['category_name' => 'Loại hàng', 'total_quantity' => 'Tổng SL bán', 'total_revenue' => 'Doanh thu (VNĐ)'],
             'money'   => ['total_revenue']],

            // BÀI 09
            ['id' => 'bai09', 'num' => '09', 'color' => '#E91E63', 'icon' => '🥇',
             'title'   => 'Tìm 3 sản phẩm bán chạy nhất (theo số lượng)',
             'require' => 'Hiển thị top 3 sản phẩm có tổng số lượng bán ra cao nhất.',
             'sql'     => "SELECT p.name, c.category_name,\n       SUM(od.quantity) AS total_sold,\n       SUM(od.quantity * od.price) AS total_revenue\nFROM products p\nJOIN order_details od ON p.product_id = od.product_id\nJOIN categories c ON p.category_id = c.category_id\nGROUP BY p.product_id, p.name, c.category_name\nORDER BY total_sold DESC\nLIMIT 3",
             'data'    => $r09,
             'cols'    => ['name' => 'Tên sản phẩm', 'category_name' => 'Loại hàng',
                           'total_sold' => 'Tổng SL bán', 'total_revenue' => 'Doanh thu (VNĐ)'],
             'money'   => ['total_revenue']],

            // BÀI 10
            ['id' => 'bai10', 'num' => '10', 'color' => '#009688', 'icon' => '💰',
             'title'   => 'Liệt kê 5 khách hàng chi tiêu nhiều nhất',
             'require' => 'Top 5 khách hàng theo tổng chi tiêu giảm dần.',
             'sql'     => "SELECT c.name, c.email,\n       COUNT(DISTINCT o.order_id) AS total_orders,\n       SUM(od.quantity * od.price) AS total_spent\nFROM customers c\nJOIN orders o ON c.customer_id = o.customer_id\nJOIN order_details od ON o.order_id = od.order_id\nGROUP BY c.customer_id, c.name, c.email\nORDER BY total_spent DESC\nLIMIT 5",
             'data'    => $r10,
             'cols'    => ['name' => 'Tên khách hàng', 'email' => 'Email',
                           'total_orders' => 'Số đơn', 'total_spent' => 'Tổng chi tiêu (VNĐ)'],
             'money'   => ['total_spent']],

            // BÀI 11
            ['id' => 'bai11', 'num' => '11', 'color' => '#FF5722', 'icon' => '👑',
             'title'   => 'Tìm loại hàng có doanh thu cao nhất',
             'require' => 'Chỉ hiển thị 1 loại hàng có tổng doanh thu lớn nhất.',
             'sql'     => "SELECT c.category_name,\n       SUM(od.quantity) AS total_sold,\n       SUM(od.quantity * od.price) AS total_revenue\nFROM categories c\nJOIN products p ON c.category_id = p.category_id\nJOIN order_details od ON p.product_id = od.product_id\nGROUP BY c.category_id, c.category_name\nORDER BY total_revenue DESC\nLIMIT 1",
             'data'    => $r11,
             'cols'    => ['category_name' => 'Loại hàng', 'total_sold' => 'Tổng SL bán', 'total_revenue' => 'Doanh thu (VNĐ)'],
             'money'   => ['total_revenue']],

            // BÀI 12
            ['id' => 'bai12', 'num' => '12', 'color' => '#455A64', 'icon' => '🛒',
             'title'   => 'Liệt kê tất cả sản phẩm và số lần được đặt hàng',
             'require' => 'Tất cả sản phẩm và số lần xuất hiện trong <code>order_details</code>. Chưa đặt thì hiện 0.',
             'sql'     => "SELECT p.product_id, p.name, c.category_name,\n       COUNT(od.order_id) AS order_count,\n       COALESCE(SUM(od.quantity), 0) AS total_qty_sold\nFROM products p\nLEFT JOIN order_details od ON p.product_id = od.product_id\nLEFT JOIN categories c ON p.category_id = c.category_id\nGROUP BY p.product_id, p.name, c.category_name\nORDER BY order_count DESC, p.name ASC",
             'data'    => $r12,
             'cols'    => ['product_id' => 'ID', 'name' => 'Tên sản phẩm', 'category_name' => 'Loại hàng',
                           'total_qty_sold' => 'Tổng SL bán', 'order_count' => 'Số lần đặt'],
             'money'   => []],
        ];

        // =====================================================
        // RENDER TỪNG BÀI
        // =====================================================
        foreach ($baiConfigs as $i => $cfg):
            $color    = $cfg['color'];
            $bg       = 'rgba(' . implode(',', sscanf(ltrim($color,'#'), '%02x%02x%02x')) . ',.10)';
            $border   = 'rgba(' . implode(',', sscanf(ltrim($color,'#'), '%02x%02x%02x')) . ',.30)';
        ?>

        <!-- ===== BÀI <?= $cfg['num'] ?> ===== -->
        <section class="bai-section" id="<?= $cfg['id'] ?>"
                 style="--bai-color:<?= $color ?>;--bai-bg:<?= $bg ?>;--bai-border:<?= $border ?>">

            <div class="bai-header">
                <div class="bai-icon-wrap"><?= $cfg['icon'] ?></div>
                <div class="bai-meta">
                    <div class="bai-label">BÀI <?= $cfg['num'] ?></div>
                    <div class="bai-title"><?= $cfg['title'] ?></div>
                    <div class="bai-req"><?= $cfg['require'] ?></div>
                </div>
            </div>

            <!-- SQL CODE BLOCK -->
            <div class="sql-block">
                <div class="sql-block-label">🗄 Câu truy vấn SQL</div>
                <pre><?= htmlspecialchars($cfg['sql']) ?></pre>
            </div>

            <!-- KẾT QUẢ BÀI 12: CẦN BADGE ĐẶC BIỆT -->
            <?php if ($cfg['id'] === 'bai12'): ?>
                <?php if (empty($cfg['data'])): ?>
                    <p class="empty-msg">⚠ Không có dữ liệu.</p>
                <?php else: ?>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Loại hàng</th>
                                    <th>Tổng SL bán</th>
                                    <th>Số lần đặt</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cfg['data'] as $row):
                                    $cnt = (int)$row['order_count'];
                                    if ($cnt === 0)        { $bc = 'badge-zero';   $bt = 'Chưa đặt'; }
                                    elseif ($cnt === 1)    { $bc = 'badge-low';    $bt = '1 lần'; }
                                    elseif ($cnt <= 3)     { $bc = 'badge-medium'; $bt = $cnt . ' lần'; }
                                    else                   { $bc = 'badge-high';   $bt = $cnt . ' lần'; }
                                ?>
                                <tr>
                                    <td><?= $row['product_id'] ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                                    <td><?= $row['total_qty_sold'] > 0 ? number_format($row['total_qty_sold']) : '—' ?></td>
                                    <td><span class="badge <?= $bc ?>"><?= $bt ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

            <!-- KẾT QUẢ BÀI 07: HIGHLIGHT WINNER -->
            <?php elseif ($cfg['id'] === 'bai07'): ?>
                <?php if (empty($cfg['data'])): ?>
                    <p class="empty-msg">⚠ Không có dữ liệu.</p>
                <?php else:
                    $row = $cfg['data'][0]; ?>
                    <div class="table-wrap">
                        <table>
                            <thead><tr>
                                <th>ID</th><th>Tên khách hàng</th><th>Email</th>
                                <th>Tổng SL mua</th><th>Tổng chi tiêu (VNĐ)</th>
                            </tr></thead>
                            <tbody>
                                <tr class="winner-row">
                                    <td><?= $row['customer_id'] ?></td>
                                    <td>🏆 <?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= $row['total_items'] ?></td>
                                    <td class="money"><?= number_format($row['total_spent'], 0, ',', '.') ?> đ</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

            <!-- KẾT QUẢ BÀI 11: HIGHLIGHT WINNER -->
            <?php elseif ($cfg['id'] === 'bai11'): ?>
                <?php if (empty($cfg['data'])): ?>
                    <p class="empty-msg">⚠ Không có dữ liệu.</p>
                <?php else:
                    $row = $cfg['data'][0]; ?>
                    <div class="table-wrap">
                        <table>
                            <thead><tr>
                                <th>Loại hàng</th><th>Tổng SL bán</th><th>Doanh thu (VNĐ)</th>
                            </tr></thead>
                            <tbody>
                                <tr class="winner-row">
                                    <td>👑 <?= htmlspecialchars($row['category_name']) ?></td>
                                    <td><?= number_format($row['total_sold']) ?></td>
                                    <td class="money"><?= number_format($row['total_revenue'], 0, ',', '.') ?> đ</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

            <!-- CÁC BÀI CÒN LẠI: DÙNG renderTable() -->
            <?php else: ?>
                <?= renderTable($cfg['data'], $cfg['cols'], $cfg['money']) ?>
            <?php endif; ?>

            <!-- Số lượng kết quả -->
            <?php if (!empty($cfg['data'])): ?>
                <p style="margin-top:10px;font-size:12px;color:#475569">
                    ✓ <?= count($cfg['data']) ?> dòng kết quả
                </p>
            <?php endif; ?>

        </section>

        <?php if ($i < count($baiConfigs) - 1): ?>
            <div class="section-divider"></div>
        <?php endif; ?>

        <?php endforeach; ?>

    </main><!-- /main -->
</div><!-- /layout -->

<!-- Scroll to Top -->
<a href="#" class="scroll-top" title="Lên đầu trang">↑</a>

<!-- Active TOC link highlight theo scroll -->
<script>
    const sections = document.querySelectorAll('.bai-section');
    const tocLinks = document.querySelectorAll('.toc a');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                tocLinks.forEach(l => l.classList.remove('active'));
                const active = document.querySelector(`.toc a[href="#${entry.target.id}"]`);
                if (active) active.classList.add('active');
            }
        });
    }, { rootMargin: '-20% 0px -70% 0px' });

    sections.forEach(s => observer.observe(s));
</script>

</body>
</html>
