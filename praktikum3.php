<?php

// =============================================
// PRAKTIKUM 3: Static + Final Method
// Sistem Produk Sederhana - mini toko kartun! 🛒
// =============================================

// --- CLASS PRODUK ---
class Produk {
    public static $jumlahProduk = 0;

    public $nama;
    public $harga;
    public $emoji; // biar lebih seru!

    public function __construct($nama, $harga, $emoji = '📦') {
        $this->nama  = $nama;
        $this->harga = $harga;
        $this->emoji = $emoji;
    }

    // tambahkan produk dan update counter static
    public function tambahProduk() {
        self::$jumlahProduk++;
    }
}

// --- CLASS TRANSAKSI ---
class Transaksi {

    // final method - dikunci, ga bisa diubah sama class anak!
    final public function prosesTransaksi($produk, $qty) {
        $total = $produk->harga * $qty;
        return [
            'nama'  => $produk->nama,
            'emoji' => $produk->emoji,
            'qty'   => $qty,
            'harga' => $produk->harga,
            'total' => $total,
        ];
    }
}

// =============================================
// SETUP DATA PRODUK (minimal 3, kita bikin 4)
// =============================================

$daftarProduk = [
    new Produk("Topi Katak Lucu",    75000,  "🐸"),
    new Produk("Ransel Dinosaurus",  210000, "🦕"),
    new Produk("Kaos Buaya Keren",   130000, "🐊"),
    new Produk("Sepatu Kura-Kura",   295000, "🐢"),
];

foreach ($daftarProduk as $p) {
    $p->tambahProduk();
}

// buat simulasi transaksi
$transaksi = new Transaksi();

$simulasi = [
    [$daftarProduk[0], 3],
    [$daftarProduk[1], 1],
    [$daftarProduk[2], 2],
];

$hasilTransaksi = [];
$grandTotal = 0;

foreach ($simulasi as [$produk, $qty]) {
    $hasil = $transaksi->prosesTransaksi($produk, $qty);
    $hasilTransaksi[] = $hasil;
    $grandTotal += $hasil['total'];
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🛒 Toko Kartun - Gianoop</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', sans-serif;
            background: #e8f5e9;
            background-image:
                url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cpath d='M40 10 Q50 0 60 10 Q70 20 60 30 Q50 40 40 30 Q30 20 40 10Z' fill='%234caf50' fill-opacity='0.06'/%3E%3C/g%3E%3C/svg%3E");
            min-height: 100vh;
            padding: 30px 20px;
        }

        /* --- dekorasi pojok --- */
        body::before {
            content: '🌿';
            position: fixed;
            font-size: 4rem;
            top: 15px;
            left: 15px;
            opacity: 0.2;
            animation: sway 3s ease-in-out infinite;
        }
        body::after {
            content: '🌱';
            position: fixed;
            font-size: 3rem;
            bottom: 20px;
            right: 20px;
            opacity: 0.2;
            animation: sway 3s ease-in-out infinite 1.5s;
        }

        @keyframes sway {
            0%, 100% { transform: rotate(-8deg); }
            50%       { transform: rotate(8deg); }
        }

        .container {
            max-width: 760px;
            margin: 0 auto;
        }

        /* --- HEADER --- */
        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header .mascot {
            font-size: 5.5rem;
            display: block;
            animation: jump 1.8s ease-in-out infinite;
        }

        @keyframes jump {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            40%       { transform: translateY(-18px) rotate(-5deg); }
            60%       { transform: translateY(-14px) rotate(5deg); }
        }

        .header h1 {
            font-family: 'Fredoka One', cursive;
            font-size: 2.8rem;
            color: #1b5e20;
            text-shadow: 4px 4px 0px #a5d6a7, 6px 6px 0px #c8e6c9;
        }

        .header p {
            color: #388e3c;
            font-weight: 700;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        /* --- BADGE LABEL --- */
        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 20px;
            margin-left: 10px;
            vertical-align: middle;
        }

        .badge-static { background: #c8e6c9; color: #1b5e20; border: 2px solid #81c784; }
        .badge-final  { background: #fff9c4; color: #f57f17; border: 2px solid #ffcc02; }

        /* --- CARD --- */
        .card {
            background: white;
            border-radius: 28px;
            border: 3px solid #66bb6a;
            box-shadow: 7px 7px 0px #a5d6a7;
            padding: 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
        }

        /* pita dekorasi atas */
        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 8px;
            background: repeating-linear-gradient(
                -45deg,
                #4caf50, #4caf50 10px,
                #a5d6a7 10px, #a5d6a7 20px
            );
        }

        .card-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.4rem;
            color: #2e7d32;
            margin-top: 4px;
            margin-bottom: 20px;
        }

        /* --- PRODUK GRID --- */
        .produk-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        @media(max-width: 480px) {
            .produk-grid { grid-template-columns: 1fr; }
        }

        .produk-card {
            background: #f1f8e9;
            border: 2px solid #aed581;
            border-radius: 20px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: default;
        }

        .produk-card:hover {
            transform: translateY(-4px) rotate(-1deg);
            box-shadow: 0 8px 20px #c8e6c9;
        }

        .produk-emoji {
            font-size: 2.8rem;
            min-width: 50px;
            text-align: center;
            filter: drop-shadow(2px 2px 2px rgba(0,0,0,0.15));
        }

        .produk-info {}

        .produk-nama {
            font-weight: 800;
            font-size: 0.92rem;
            color: #1b5e20;
            line-height: 1.3;
        }

        .produk-harga {
            font-family: 'Fredoka One', cursive;
            font-size: 1.1rem;
            color: #388e3c;
            margin-top: 3px;
        }

        /* --- COUNTER TOTAL --- */
        .total-counter {
            margin-top: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            border: 3px dashed #66bb6a;
            border-radius: 20px;
            padding: 16px 24px;
        }

        .counter-num {
            font-family: 'Fredoka One', cursive;
            font-size: 4rem;
            color: #2e7d32;
            line-height: 1;
            text-shadow: 3px 3px 0px #a5d6a7;
        }

        .counter-text {
            font-size: 0.9rem;
            font-weight: 800;
            color: #388e3c;
        }

        /* --- TRANSAKSI TABLE --- */
        .transaksi-table {
            width: 100%;
            border-collapse: collapse;
        }

        .transaksi-table thead th {
            background: #4caf50;
            color: white;
            font-family: 'Fredoka One', cursive;
            font-size: 0.9rem;
            font-weight: normal;
            padding: 10px 14px;
            text-align: left;
        }

        .transaksi-table thead th:first-child { border-radius: 14px 0 0 0; }
        .transaksi-table thead th:last-child  { border-radius: 0 14px 0 0; text-align: right; }

        .transaksi-table tbody tr {
            border-bottom: 2px solid #e8f5e9;
            transition: background 0.2s;
        }

        .transaksi-table tbody tr:hover { background: #f1f8e9; }

        .transaksi-table tbody tr:last-child { border-bottom: none; }

        .transaksi-table td {
            padding: 13px 14px;
            font-size: 0.9rem;
            color: #2e7d32;
            font-weight: 700;
        }

        .transaksi-table td:last-child {
            text-align: right;
            font-family: 'Fredoka One', cursive;
            font-size: 1.05rem;
            color: #1b5e20;
        }

        .produk-td {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qty-badge {
            background: #c8e6c9;
            color: #1b5e20;
            border-radius: 8px;
            padding: 2px 9px;
            font-size: 0.78rem;
            font-weight: 800;
        }

        /* --- GRAND TOTAL --- */
        .grand-total {
            margin-top: 16px;
            background: linear-gradient(135deg, #2e7d32, #4caf50);
            border-radius: 18px;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 4px 4px 0px #1b5e20;
        }

        .gt-label {
            font-family: 'Fredoka One', cursive;
            font-size: 1.3rem;
            color: #c8e6c9;
        }

        .gt-val {
            font-family: 'Fredoka One', cursive;
            font-size: 2rem;
            color: white;
            text-shadow: 2px 2px 0px rgba(0,0,0,0.2);
        }

        /* --- FINAL NOTE --- */
        .final-note {
            background: #fff9c4;
            border: 2px solid #ffcc02;
            border-radius: 16px;
            padding: 14px 18px;
            margin-top: 18px;
            font-size: 0.85rem;
            color: #795548;
            font-weight: 700;
        }

        .final-note span {
            background: #ffcc02;
            color: #333;
            border-radius: 6px;
            padding: 1px 7px;
            font-size: 0.78rem;
            margin-right: 4px;
        }

        footer {
            text-align: center;
            color: #81c784;
            font-size: 0.82rem;
            font-weight: 800;
            margin-top: 10px;
            padding-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <span class="mascot">🐊</span>
        <h1>Toko Kartun Giana!</h1>
        <p>Praktikum 3 — Static Variable + Final Method OOP 🌿</p>
    </div>

    <!-- DAFTAR PRODUK -->
    <div class="card">
        <div class="card-title">
            📦 Daftar Produk
            <span class="section-badge badge-static">static $jumlahProduk</span>
        </div>

        <div class="produk-grid">
            <?php foreach ($daftarProduk as $p): ?>
            <div class="produk-card">
                <div class="produk-emoji"><?= $p->emoji ?></div>
                <div class="produk-info">
                    <div class="produk-nama"><?= htmlspecialchars($p->nama) ?></div>
                    <div class="produk-harga">Rp <?= number_format($p->harga, 0, ',', '.') ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- COUNTER TOTAL PRODUK -->
        <div class="total-counter">
            <div class="counter-num"><?= Produk::$jumlahProduk ?></div>
            <div class="counter-text">total produk<br>terdaftar di toko! 🎉</div>
        </div>
    </div>

    <!-- SIMULASI TRANSAKSI -->
    <div class="card">
        <div class="card-title">
            🧾 Simulasi Transaksi
            <span class="section-badge badge-final">final method</span>
        </div>

        <table class="transaksi-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga Satuan</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hasilTransaksi as $h): ?>
                <tr>
                    <td>
                        <div class="produk-td">
                            <span><?= $h['emoji'] ?></span>
                            <?= htmlspecialchars($h['nama']) ?>
                        </div>
                    </td>
                    <td>Rp <?= number_format($h['harga'], 0, ',', '.') ?></td>
                    <td><span class="qty-badge">×<?= $h['qty'] ?></span></td>
                    <td>Rp <?= number_format($h['total'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="grand-total">
            <div class="gt-label">💰 Grand Total</div>
            <div class="gt-val">Rp <?= number_format($grandTotal, 0, ',', '.') ?></div>
        </div>

        <div class="final-note">
            <span>INFO</span>
            Method <strong>prosesTransaksi()</strong> adalah <strong>final method</strong> —
            artinya terkunci dan ga bisa di-override sama class turunan. Aman dari modifikasi! 🔒
        </div>
    </div>

    <footer>🌱 Praktikum 3 — Gianoop | Static + Final Method OOP PHP 🐊</footer>

</div>
</body>
</html>
