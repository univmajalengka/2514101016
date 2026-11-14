<?php
// ===== PROSEDUR / FUNGSI HITUNG DISKON =====
function hitungDiskon($totalBelanja) {
    $diskon = 0;
    if ($totalBelanja >= 100000) {
        $diskon = 0.1 * $totalBelanja;   // Diskon 10%
    } elseif ($totalBelanja >= 50000) {
        $diskon = 0.05 * $totalBelanja;  // Diskon 5%
    }
    return $diskon;                      // Kurang dari 50.000 = 0
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// ===== PROSES FORM =====
$error = "";
$sudahHitung = false;
$totalBelanja = 0;
$diskon = 0;
$totalBayar = 0;
$persen = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input = $_POST["total_belanja"] ?? "";

    if ($input === "" || !is_numeric($input) || $input < 0) {
        $error = "Masukkan nominal belanja yang valid (angka, tidak negatif).";
    } else {
        $totalBelanja = (float) $input;
        $diskon       = hitungDiskon($totalBelanja);   // Panggil prosedur
        $totalBayar   = $totalBelanja - $diskon;
        $persen       = ($totalBelanja > 0) ? ($diskon / $totalBelanja) * 100 : 0;
        $sudahHitung  = true;
    }
}

// ===== DATA UNTUK BAR (hanya tampilan) =====
$level = ($persen == 10) ? 10 : (($persen == 5) ? 5 : 0);

// Progres bar: 100.000 = penuh
$progres = min(($totalBelanja / 100000) * 100, 100);

// Pesan "kurang berapa lagi"
if ($totalBelanja < 50000) {
    $pesan = "Kurang " . rupiah(50000 - $totalBelanja) . " lagi untuk diskon 5%";
} elseif ($totalBelanja < 100000) {
    $pesan = "Kurang " . rupiah(100000 - $totalBelanja) . " lagi untuk diskon 10%";
} else {
    $pesan = "Diskon maksimal 10% tercapai!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diskon Belanja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="struk-wrap">
    <div class="gerigi atas"></div>

    <main class="struk">

        <!-- HEADER STRUK -->
        <h1>DISKON BELANJA</h1>
        <p class="tengah kecil">Struk Perhitungan Diskon</p>
        <hr>

        <!-- BAR TINGKAT DISKON -->
        <p class="judul-seksi">TINGKAT DISKON</p>

        <div class="tier <?= ($level === 0 && $sudahHitung) ? 'aktif' : '' ?>">
            <div class="tier-label">
                <span>Rp 0 – 49.999</span><span>0%</span>
            </div>
            <div class="bar"><div class="isi abu" style="width: 6%"></div></div>
        </div>

        <div class="tier <?= $level === 5 ? 'aktif' : '' ?>">
            <div class="tier-label">
                <span>Rp 50.000 – 99.999</span><span>5%</span>
            </div>
            <div class="bar"><div class="isi oranye" style="width: 50%"></div></div>
        </div>

        <div class="tier <?= $level === 10 ? 'aktif' : '' ?>">
            <div class="tier-label">
                <span>≥ Rp 100.000</span><span>10%</span>
            </div>
            <div class="bar"><div class="isi hijau" style="width: 100%"></div></div>
        </div>

        <hr>

        <!-- BAR PROGRES -->
        <p class="judul-seksi">POSISI BELANJAMU</p>
        <div class="meter">
            <div class="meter-isi <?= $level === 10 ? 'hijau' : ($level === 5 ? 'oranye' : 'abu') ?>"
                 style="width: <?= $progres ?>%"></div>
            <span class="tanda t50"></span>
        </div>
        <div class="meter-skala">
            <span>Rp 0</span>
            <span>Rp 50.000</span>
            <span>Rp 100.000</span>
        </div>
        <?php if ($sudahHitung): ?>
            <p class="tengah pesan"><?= $pesan ?></p>
        <?php endif; ?>

        <hr>

        <!-- FORM -->
        <form method="post" action="">
            <label for="total_belanja">TOTAL BELANJA (Rp)</label>
            <input type="number" id="total_belanja" name="total_belanja"
                   min="0" step="any" placeholder="Contoh: 120000"
                   value="<?= $sudahHitung ? htmlspecialchars($totalBelanja) : '' ?>" required>

            <div class="chips">
                <button type="button" onclick="isi(30000)">30rb</button>
                <button type="button" onclick="isi(50000)">50rb</button>
                <button type="button" onclick="isi(75000)">75rb</button>
                <button type="button" onclick="isi(120000)">120rb</button>
            </div>

            <button type="submit" class="btn-hitung">HITUNG</button>
        </form>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <!-- HASIL -->
        <?php if ($sudahHitung): ?>
            <hr class="tebal">
            <div class="baris">
                <span>Total belanja</span>
                <span><?= rupiah($totalBelanja) ?></span>
            </div>
            <div class="baris diskon">
                <span>Diskon (<?= $persen ?>%)</span>
                <span>- <?= rupiah($diskon) ?></span>
            </div>
            <hr>
            <div class="baris total">
                <span>TOTAL BAYAR</span>
                <span><?= rupiah($totalBayar) ?></span>
            </div>
            <hr class="tebal">
            <?php if ($diskon > 0): ?>
                <p class="tengah hemat">*** HEMAT <?= rupiah($diskon) ?> ***</p>
            <?php endif; ?>
        <?php endif; ?>

        <p class="tengah kecil">TERIMA KASIH</p>
        <p class="tengah kecil">Selamat Berbelanja Kembali</p>
        <div class="barcode"></div>
    </main>

    <div class="gerigi bawah"></div>
</div>

<script>
    function isi(nominal) {
        document.getElementById('total_belanja').value = nominal;
    }
</script>
</body>
</html>