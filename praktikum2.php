<?php

// =============================================
// PRAKTIKUM 2: Static Method
// Class Matematika + Luas Persegi + HTML Form
// =============================================

class Matematika {

    public static function kali($a, $b) {
        return $a * $b;
    }

    public static function bagi($a, $b) {
        if ($b == 0) return "Eh, ga bisa bagi nol! 🚫";
        return $a / $b;
    }

    public static function tambah($a, $b) {
        return $a + $b;
    }

    public static function kurang($a, $b) {
        return $a - $b;
    }

    public static function luasPersegi($sisi) {
        return $sisi * $sisi;
    }
}

$angka1    = isset($_POST['angka1'])  ? (float) $_POST['angka1']  : null;
$angka2    = isset($_POST['angka2'])  ? (float) $_POST['angka2']  : null;
$sisiInput = isset($_POST['sisi'])    ? (float) $_POST['sisi']    : null;
$submitted = isset($_POST['hitung']);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🧮 Kalkulator Ajaib - Gianoop</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', sans-serif;
            background: #e8f5e9;
            background-image:
                url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%2366bb6a' fill-opacity='0.08'%3E%3Ccircle cx='30' cy='30' r='10'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            min-height: 100vh;
            padding: 30px 20px;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
        }

        /* --- HEADER --- */
        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header .mascot {
            font-size: 5rem;
            display: block;
            animation: wiggle 2s ease-in-out infinite;
        }

        @keyframes wiggle {
            0%, 100% { transform: rotate(-5deg); }
            50%       { transform: rotate(5deg); }
        }

        .header h1 {
            font-family: 'Fredoka One', cursive;
            font-size: 2.6rem;
            color: #1b5e20;
            text-shadow: 3px 3px 0px #a5d6a7;
        }

        .header p {
            color: #388e3c;
            font-weight: 700;
            font-size: 0.9rem;
            margin-top: 4px;
        }

        /* --- CARD --- */
        .card {
            background: white;
            border-radius: 24px;
            border: 3px solid #4caf50;
            box-shadow: 6px 6px 0px #a5d6a7;
            padding: 26px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
        }

        .card-stripe {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 8px;
            background: repeating-linear-gradient(
                -45deg,
                #4caf50, #4caf50 8px,
                #81c784 8px, #81c784 16px
            );
        }

        .card-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.3rem;
            color: #2e7d32;
            margin-bottom: 18px;
            margin-top: 6px;
        }

        /* --- DEMO GRID --- */
        .demo-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media(max-width: 480px) {
            .demo-grid { grid-template-columns: 1fr; }
        }

        .demo-item {
            background: #f1f8e9;
            border: 2px solid #aed581;
            border-radius: 16px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .demo-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px #c8e6c9;
        }

        .demo-icon {
            font-size: 1.8rem;
            min-width: 40px;
            text-align: center;
        }

        .demo-info {}

        .demo-expr {
            font-size: 0.78rem;
            color: #777;
            font-weight: 700;
        }

        .demo-result {
            font-family: 'Fredoka One', cursive;
            font-size: 1.5rem;
            color: #2e7d32;
        }

        /* --- FORM --- */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        @media(max-width: 480px) {
            .form-grid { grid-template-columns: 1fr; }
        }

        .form-group label {
            display: block;
            font-weight: 800;
            font-size: 0.85rem;
            color: #388e3c;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #a5d6a7;
            border-radius: 14px;
            font-family: 'Nunito', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: #1b5e20;
            background: #f9fbe7;
            outline: none;
            transition: border-color 0.25s, box-shadow 0.25s;
        }

        .form-group input:focus {
            border-color: #4caf50;
            box-shadow: 0 0 0 3px #c8e6c9;
        }

        .form-group.full { grid-column: 1 / -1; }

        .btn-hitung {
            grid-column: 1 / -1;
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #4caf50, #2e7d32);
            border: none;
            border-radius: 18px;
            border-bottom: 4px solid #1b5e20;
            color: white;
            font-family: 'Fredoka One', cursive;
            font-size: 1.3rem;
            cursor: pointer;
            transition: transform 0.15s, border-bottom 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-hitung:hover {
            transform: translateY(-2px);
        }

        .btn-hitung:active {
            transform: translateY(2px);
            border-bottom-width: 1px;
        }

        /* --- HASIL --- */
        .hasil-box {
            margin-top: 20px;
            background: #f1f8e9;
            border: 3px solid #81c784;
            border-radius: 20px;
            padding: 20px;
        }

        .hasil-title {
            font-family: 'Fredoka One', cursive;
            font-size: 1.2rem;
            color: #2e7d32;
            margin-bottom: 14px;
        }

        .hasil-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        @media(max-width: 480px) {
            .hasil-grid { grid-template-columns: 1fr; }
        }

        .hasil-item {
            background: white;
            border: 2px solid #c8e6c9;
            border-radius: 14px;
            padding: 12px;
            text-align: center;
        }

        .hasil-tag {
            display: inline-block;
            background: #4caf50;
            color: white;
            font-size: 0.72rem;
            font-weight: 800;
            border-radius: 20px;
            padding: 2px 10px;
            margin-bottom: 6px;
        }

        .hasil-val {
            font-family: 'Fredoka One', cursive;
            font-size: 1.6rem;
            color: #1b5e20;
        }

        .hasil-expr {
            font-size: 0.78rem;
            color: #888;
            font-weight: 700;
        }

        footer {
            text-align: center;
            color: #81c784;
            font-size: 0.82rem;
            font-weight: 800;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <span class="mascot">🦎</span>
        <h1>Kalkulator Ajaib!</h1>
        <p>Praktikum 2 — Static Method OOP 🌿</p>
    </div>

    <!-- DEMO STATIC METHOD -->
    <div class="card">
        <div class="card-stripe"></div>
        <div class="card-title">⚡ Demo Static Method (4 & 5)</div>
        <div class="demo-grid">
            <div class="demo-item">
                <span class="demo-icon">✖️</span>
                <div class="demo-info">
                    <div class="demo-expr">kali(4, 5)</div>
                    <div class="demo-result"><?= Matematika::kali(4, 5) ?></div>
                </div>
            </div>
            <div class="demo-item">
                <span class="demo-icon">➗</span>
                <div class="demo-info">
                    <div class="demo-expr">bagi(10, 2)</div>
                    <div class="demo-result"><?= Matematika::bagi(10, 2) ?></div>
                </div>
            </div>
            <div class="demo-item">
                <span class="demo-icon">➕</span>
                <div class="demo-info">
                    <div class="demo-expr">tambah(4, 5)</div>
                    <div class="demo-result"><?= Matematika::tambah(4, 5) ?></div>
                </div>
            </div>
            <div class="demo-item">
                <span class="demo-icon">➖</span>
                <div class="demo-info">
                    <div class="demo-expr">kurang(10, 4)</div>
                    <div class="demo-result"><?= Matematika::kurang(10, 4) ?></div>
                </div>
            </div>
            <div class="demo-item" style="grid-column: 1 / -1;">
                <span class="demo-icon">⬛</span>
                <div class="demo-info">
                    <div class="demo-expr">luasPersegi(sisi=7)</div>
                    <div class="demo-result"><?= Matematika::luasPersegi(7) ?> satuan²</div>
                </div>
            </div>
        </div>
    </div>

    <!-- FORM INPUT -->
    <div class="card">
        <div class="card-stripe"></div>
        <div class="card-title">🧮 Coba Sendiri!</div>
        <form method="POST" action="">
            <div class="form-grid">
                <div class="form-group">
                    <label>🔢 Angka Pertama</label>
                    <input type="number" name="angka1" step="any"
                        value="<?= htmlspecialchars($angka1 ?? '') ?>"
                        placeholder="misal: 12" required>
                </div>
                <div class="form-group">
                    <label>🔢 Angka Kedua</label>
                    <input type="number" name="angka2" step="any"
                        value="<?= htmlspecialchars($angka2 ?? '') ?>"
                        placeholder="misal: 4" required>
                </div>
                <div class="form-group full">
                    <label>⬛ Sisi Persegi (buat luas)</label>
                    <input type="number" name="sisi" step="any"
                        value="<?= htmlspecialchars($sisiInput ?? '') ?>"
                        placeholder="misal: 8" required>
                </div>
                <button class="btn-hitung" type="submit" name="hitung">
                    🚀 Hitung Sekarang!
                </button>
            </div>
        </form>

        <?php if ($submitted && $angka1 !== null && $angka2 !== null): ?>
        <div class="hasil-box">
            <div class="hasil-title">🎯 Hasil Perhitungan:</div>
            <div class="hasil-grid">
                <div class="hasil-item">
                    <div class="hasil-tag">TAMBAH</div>
                    <div class="hasil-expr"><?= $angka1 ?> + <?= $angka2 ?></div>
                    <div class="hasil-val"><?= Matematika::tambah($angka1, $angka2) ?></div>
                </div>
                <div class="hasil-item">
                    <div class="hasil-tag">KURANG</div>
                    <div class="hasil-expr"><?= $angka1 ?> - <?= $angka2 ?></div>
                    <div class="hasil-val"><?= Matematika::kurang($angka1, $angka2) ?></div>
                </div>
                <div class="hasil-item">
                    <div class="hasil-tag">KALI</div>
                    <div class="hasil-expr"><?= $angka1 ?> × <?= $angka2 ?></div>
                    <div class="hasil-val"><?= Matematika::kali($angka1, $angka2) ?></div>
                </div>
                <div class="hasil-item">
                    <div class="hasil-tag">BAGI</div>
                    <div class="hasil-expr"><?= $angka1 ?> ÷ <?= $angka2 ?></div>
                    <div class="hasil-val"><?= Matematika::bagi($angka1, $angka2) ?></div>
                </div>
                <?php if ($sisiInput !== null): ?>
                <div class="hasil-item" style="grid-column: 1 / -1;">
                    <div class="hasil-tag">LUAS PERSEGI</div>
                    <div class="hasil-expr">sisi <?= $sisiInput ?> × sisi <?= $sisiInput ?></div>
                    <div class="hasil-val"><?= Matematika::luasPersegi($sisiInput) ?> satuan²</div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <footer>🌱 Praktikum 2 — Gianoop | Static Method OOP PHP 🦎</footer>

</div>
</body>
</html>
