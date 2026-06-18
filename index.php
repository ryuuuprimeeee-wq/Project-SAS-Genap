<?php
date_default_timezone_set("Asia/Jakarta");
session_start();

if (!isset($_SESSION['riwayat'])) {
    $_SESSION['riwayat'] = [];
}

class Pesanan {
    public $daftarMenu;

    public function tambahPesanan($menu) {
        $this->daftarMenu = $menu;
    }

    public function gunakanVoucher($harga, $persenDiskon) {
        $potongan = $harga * ($persenDiskon / 100);
        return $harga - $potongan;
    }
}

if (isset($_POST['hapus'])) {
    $_SESSION['riwayat'] = [];
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

$nama = isset($_POST['nama']) ? $_POST['nama'] : "";
$jenis = isset($_POST['jenis']) ? $_POST['jenis'] : "Coffee";
$menu = "";
$hargaAwal = 0;
$totalBayar = 0;
$diskon_pake = "-";
$potongan = 0; 
$poin = 0;

if (isset($_POST['order'])) {
    $menu = $_POST['menu'];
    $voucher = strtoupper(trim($_POST['voucher']));

    $hargaList = [
        "Americano" => 30000,
        "Latte" => 29000,
        "Matcha" => 34000,
        "Chocolate" => 27000
    ];

    $hargaAwal = isset($hargaList[$menu]) ? $hargaList[$menu] : 0;
    
    $ukuran = $_POST['ukuran'];
    if ($ukuran == "Medium") {
        $hargaAwal += 3000;
    } elseif ($ukuran == "High") {
        $hargaAwal += 5000;
    }

    $pesanan = new Pesanan();
    $pesanan->tambahPesanan($menu);
    $totalBayar = $hargaAwal;

    if ($voucher == "DISKON30") {
        $totalBayar = $pesanan->gunakanVoucher($hargaAwal, 30);
        $potongan = $hargaAwal - $totalBayar;
        $diskon_pake = "DISKON30 (30%)";
    } elseif ($voucher == "DISKON40") {
        $totalBayar = $pesanan->gunakanVoucher($hargaAwal, 40);
        $potongan = $hargaAwal - $totalBayar;
        $diskon_pake = "DISKON40 (40%)";
    } elseif ($voucher == "DISKON50") {
        $totalBayar = $pesanan->gunakanVoucher($hargaAwal, 50);
        $potongan = $hargaAwal - $totalBayar;
        $diskon_pake = "DISKON50 (50%)";
    }

    if ($totalBayar > 10000 && $totalBayar < 20000) {
        $poin = 1;
    } elseif ($totalBayar >= 20000) {
        $poin = 2;
    }

    $_SESSION['riwayat'][] = [
        "tanggal" => date("d/m/Y H:i"),
        "menu" => $menu,
        "harga" => $totalBayar
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Coffee System Modern UI</title>xq
    <style>
        body {
            background: #e9ecef;
            padding: 30px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        .header-title {
            margin-bottom: 25px;
            font-weight: 600;
            font-size: 2rem;
        }

        .main-layout {
            display: flex;
            gap: 25px;
            align-items: flex-start;
        }

        .left-column, .right-column {
            flex: 1;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            box-sizing: border-box;
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            font-size: 1.5rem;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        input[type="text"], select {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 1rem;
        }

        .btn {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.2s;
            box-sizing: border-box;
        }

        .order {
            background: #000;
            color: #fff;
            border: none;
        }

        .order:hover {
            background: #222;
        }

        .cancel {
            background: #fff;
            color: #000;
            border: 2px solid #000;
            margin-top: 15px;
        }

        .cancel:hover {
            background: #f1f1f1;
        }

        .summary p {
            margin: 10px 0;
            font-size: 1.05rem;
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed #eee;
            padding-bottom: 5px;
        }

        .summary p b {
            color: #555;
        }

        .riwayat-container {
            max-height: 400px;
            overflow-y: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #000;
            color: #fff;
            position: sticky;
            top: 0;
        }

        table th, table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

<h1 class="header-title">Coffee System Modern UI</h1>

<div class="main-layout">
    
    <div class="left-column">
        <div class="card form-card">
            <form method="POST" id="coffeeForm">
                <label>Nama Customer</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>" placeholder="Masukkan nama customer...">

                <label>Jenis Minuman</label>
                <select name="jenis" onchange="this.form.submit()">
                    <option value="Coffee" <?= $jenis == 'Coffee' ? 'selected' : '' ?>>Coffee</option>
                    <option value="Non Coffee" <?= $jenis == 'Non Coffee' ? 'selected' : '' ?>>Non Coffee</option>
                </select>

                <label>Pilih Menu</label>
                <select name="menu">
                    <?php if ($jenis == "Coffee"): ?>
                        <option value="Americano">Americano</option>
                        <option value="Latte">Latte</option>
                    <?php else: ?>
                        <option value="Matcha">Matcha</option>
                        <option value="Chocolate">Chocolate</option>
                    <?php endif; ?>
                </select>

                <label>Ukuran</label>
                <select name="ukuran">
                    <option>Regular</option>
                    <option>Medium</option>
                    <option>High</option>
                </select>
                
                <label>Kode Voucher</label>
                <input type="text" name="voucher" placeholder="Contoh: DISKON30, DISKON40, DISKON50">
                
                <button type="submit" name="order" class="btn order">
                    Order Now
                </button>
            </form>
        </div>
    </div>

    <div class="right-column">
        <div class="card summary-card">
            <h2>Order Summary</h2>
            <div class="summary">
                <p><b>Nama :</b> <span><?= htmlspecialchars($nama) ?></span></p>
                <p><b>Menu :</b> <span><?= htmlspecialchars($menu) ?></span></p>
                <p><b>Harga Awal :</b> <span>Rp <?= number_format($hargaAwal,0,',','.') ?></span></p>
                <p style="color: #dc3545;"><b>Diskon :</b> <span>-Rp <?= number_format($potongan,0,',','.') ?></span></p>
                <p style="font-weight: bold; font-size: 1.2rem; border-bottom: 2px solid #000;"><b>Total Bayar :</b> <span>Rp <?= number_format($totalBayar,0,',','.') ?></span></p>
                <p><b>Voucher :</b> <span><?= htmlspecialchars($diskon_pake) ?></span></p>
                <p><b>Poin :</b> <span><?= $poin ?></span></p>
            </div>

            <form method="POST">
                <button type="submit" name="hapus" class="btn cancel">
                    Cancel
                </button>
            </form>
        </div>

        <div class="card history-card">
            <h2>Riwayat Transaksi</h2>
            <div class="riwayat-container">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Menu</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($_SESSION['riwayat']) > 0): ?>
                            <?php foreach($_SESSION['riwayat'] as $data): ?>
                                <tr>
                                    <td><?= $data['tanggal']; ?></td>
                                    <td><?= htmlspecialchars($data['menu']); ?></td>
                                    <td>Rp <?= number_format($data['harga'],0,',','.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center; color: #999;">Belum ada transaksi</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>