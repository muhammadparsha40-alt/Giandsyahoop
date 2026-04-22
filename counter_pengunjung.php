<?php

// =============================================
// PRAKTIKUM 1: Static Variable
// Bikin counter pengunjung pake static variable
// =============================================

class Pengunjung {
    public static $jumlah = 0;

    public function __construct() {
        self::$jumlah++;
    }

    public static function reset() {
        self::$jumlah = 0;
    }
}

// Buat 5 pengunjung
$p1 = new Pengunjung();
$p2 = new Pengunjung();
$p3 = new Pengunjung();
$p4 = new Pengunjung();
$p5 = new Pengunjung();

$sebelumReset = Pengunjung::$jumlah;

Pengunjung::reset();

$sesudahReset = Pengunjung::$jumlah;

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌿 Counter Pengunjung - Gianoop</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', sans-serif;
            background: #e8f5e9;
            background-image:
                radial-gradient(circle at 10% 20%, #c8e6c9 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, #a5d6a7 0%, transparent 40%);
            min-height: 100vh;
            padding: 30px 20px;
        }

        /* --- floating leaves deco --- */
        body::before, body::after {
            content: '🍃';
            position: fixed;
            font-size: 3rem;
            opacity: 0.15;
            animation: float 4s ease-in-out infinite;
        }
        body::before { top: 10%; left: 5%; animation-delay: 0s; }
        body::after  { bottom: 10%; right: 5%; animation-delay: 2s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50%       { transform: translateY(-15px) rotate(10deg); }
        }

        .container {
            max-width: 680px;
            margin: 0 auto;
        }

        /* --- HEADER --- */
        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header .mascot {
            font-size: 5rem;
            display: block;
            animation: bounce 1.5s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-12px); }
        }

        .header h1 {
            font-family: 'Fredoka One', cursive;
            font-size: 2.6rem;
            color: #2e7d32;
            text-shadow: 3px 3px 0px #a5d6a7;
            margin-top: 8px;
        }

        .header p {
            color: #558b2f;
            font-size: 0.95rem;
            font-weight: 600;
            margin-top: 4px;
        }

        /* --- CARD --- */
        .card {
            background: white;
            border-radius: 24px;
            border: 3px solid #66bb6a;
            box-shadow: 6px 6px 0px #a5d6a7, 0 0 0 1px #c8e6c9;
            padding: 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 6px;
            background: repeating-linear-gradient(
                90deg,
                #4caf50, #4caf50 20px,
                #81c784 20px, #81c784 40px
            );
        }

        .card-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.3rem;
            color: #2e7d32;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        /* --- PENGUNJUNG GRID --- */
        .pengunjung-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .p-item {
            text-align: center;
            background: #f1f8e9;
            border: 2px solid #aed581;
            border-radius: 16px;
            padding: 12px 5px;
            transition: transform 0.2s;
        }

        .p-item:hover { transform: scale(1.08); }

        .p-avatar { font-size: 2rem; display: block; }

        .p-label {
            font-size: 0.72rem;
            font-weight: 800;
            color: #558b2f;
            margin-top: 4px;
        }

        /* --- COUNTER DISPLAY --- */
        .counter-row {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .counter-box {
            flex: 1;
            min-width: 140px;
            background: #f1f8e9;
            border: 2px dashed #66bb6a;
            border-radius: 18px;
            padding: 18px;
            text-align: center;
        }

        .counter-num {
            font-family: 'Fredoka One', cursive;
            font-size: 3.5rem;
            line-height: 1;
        }

        .counter-num.green  { color: #2e7d32; }
        .counter-num.orange { color: #ff6f00; }

        .counter-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #558b2f;
            margin-top: 6px;
        }

        /* --- RESET ANIMATION --- */
        .reset-box {
            text-align: center;
            padding: 16px;
            background: #fff8e1;
            border: 2px solid #ffcc02;
            border-radius: 18px;
            margin-bottom: 22px;
        }

        .reset-box p {
            font-size: 1rem;
            font-weight: 700;
            color: #e65100;
        }

        /* --- FOOTER --- */
        footer {
            text-align: center;
            color: #81c784;
            font-size: 0.82rem;
            font-weight: 700;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <span class="mascot">🐸</span>
        <h1>Counter Pengunjung!</h1>
        <p>Praktikum 1 — Static Variable OOP 🌿</p>
    </div>

    <!-- SEBELUM RESET -->
    <div class="card">
        <div class="card-title">📌 Sebelum Reset — <?= $sebelumReset ?> pengunjung masuk!</div>

        <div class="pengunjung-grid">
            <?php
            $avatars = ['🧑', '👩', '🧔', '👧', '🧒'];
            for ($i = 1; $i <= 5; $i++):
            ?>
            <div class="p-item">
                <span class="p-avatar"><?= $avatars[$i - 1] ?></span>
                <div class="p-label">P<?= $i ?></div>
            </div>
            <?php endfor; ?>
        </div>

        <div class="counter-row">
            <div class="counter-box">
                <div class="counter-num green"><?= $sebelumReset ?></div>
                <div class="counter-label">Total Pengunjung<br>Sebelum Reset</div>
            </div>
        </div>
    </div>

    <!-- PROSES RESET -->
    <div class="reset-box">
        <p>🔄 Pengunjung::reset() dipanggil — balik ke nol! POOF! 💨</p>
    </div>

    <!-- SESUDAH RESET -->
    <div class="card">
        <div class="card-title">📌 Sesudah Reset</div>
        <div class="counter-row">
            <div class="counter-box">
                <div class="counter-num orange"><?= $sesudahReset ?></div>
                <div class="counter-label">Total Pengunjung<br>Sesudah Reset</div>
            </div>
        </div>
    </div>

    <footer>🌱 Praktikum 1 — Gianoop | Static Variable OOP PHP 🐸</footer>

</div>
</body>
</html>
