<?php
session_start();

class Transaksi {
    private $id;
    private $jenis;
    private $kategori;
    private $keterangan;
    private $nominal;

    public function __construct($id, $jenis, $kategori, $keterangan, $nominal) {
        $this->id = $id;
        $this->jenis = $jenis;
        $this->kategori = $kategori;
        $this->keterangan = $keterangan;
        $this->nominal = (int) $nominal;
    }

    public function getId() { return $this->id; }
    public function getJenis() { return $this->jenis; }
    public function getKategori() { return $this->kategori; }
    public function getKeterangan() { return $this->keterangan; }
    public function getNominal() { return $this->nominal; }
}

class Pemasukan extends Transaksi {
    public function __construct($id, $kategori, $keterangan, $nominal) {
        parent::__construct($id, "Pemasukan", $kategori, $keterangan, $nominal);
    }
}

class Pengeluaran extends Transaksi {
    public function __construct($id, $kategori, $keterangan, $nominal) {
        parent::__construct($id, "Pengeluaran", $kategori, $keterangan, $nominal);
    }
}

class ManajerKeuangan {
    private $items = [];

    public function __construct() {
        if (!isset($_SESSION["keuangan_data"])) {
            $_SESSION["keuangan_data"] = [
                ["id" => "1", "jenis" => "Pemasukan", "kategori" => "Mingguan", "keterangan" => "Pemasukan mingguan", "nominal" => 200000],
                ["id" => "2", "jenis" => "Pengeluaran", "kategori" => "Makan", "keterangan" => "Kebutuhan 1 minggu", "nominal" => 60000],
                ["id" => "3", "jenis" => "Pengeluaran", "kategori" => "Bensin", "keterangan" => "Kebutuhan 1 minggu", "nominal" => 20000],
                ["id" => "4", "jenis" => "Pengeluaran", "kategori" => "Jajan dan minuman", "keterangan" => "Kebutuhan 3-4 hari", "nominal" => 25000],
                ["id" => "5", "jenis" => "Pengeluaran", "kategori" => "Kuota internet", "keterangan" => "Kebutuhan 1 minggu", "nominal" => 20000],
            ];
        }

        foreach ($_SESSION["keuangan_data"] as $d) {
            if ($d["jenis"] === "Pemasukan") {
                $this->items[] = new Pemasukan($d["id"], $d["kategori"], $d["keterangan"], $d["nominal"]);
            } else {
                $this->items[] = new Pengeluaran($d["id"], $d["kategori"], $d["keterangan"], $d["nominal"]);
            }
        }
    }

    public function semua() { return $this->items; }

    public function tambah($jenis, $kategori, $keterangan, $nominal) {
        $nominal = (int) $nominal;
        if ($nominal <= 0) return;
        $_SESSION["keuangan_data"][] = [
            "id" => (string) time() . rand(10, 99),
            "jenis" => ($jenis === "Pemasukan") ? "Pemasukan" : "Pengeluaran",
            "kategori" => $kategori,
            "keterangan" => $keterangan !== "" ? $keterangan : "-",
            "nominal" => $nominal
        ];
    }

    public function hapus($id) {
        $baru = [];
        foreach ($_SESSION["keuangan_data"] as $d) {
            if ($d["id"] !== $id) $baru[] = $d;
        }
        $_SESSION["keuangan_data"] = $baru;
    }

    public function resetData() {
        unset($_SESSION["keuangan_data"]);
    }

    public function totalMasuk() {
        $t = 0;
        foreach ($this->items as $x) {
            if ($x->getJenis() === "Pemasukan") $t += $x->getNominal();
        }
        return $t;
    }

    public function totalKeluar() {
        $t = 0;
        foreach ($this->items as $x) {
            if ($x->getJenis() === "Pengeluaran") $t += $x->getNominal();
        }
        return $t;
    }

    public function saldo() {
        return $this->totalMasuk() - $this->totalKeluar();
    }

    public function status() {
        $s = $this->saldo();
        if ($s < 0) return "Defisit";
        if ($s >= 75000) return "Aman (Dana Darurat Rp 30.000 & Tabung Rp 45.000 tercukupi)";
        return "Cukup";
    }
}

function rp($n) {
    return "Rp " . number_format((int) $n, 0, ",", ".");
}

$mgr = new ManajerKeuangan();

if (isset($_POST["simpan"])) {
    $mgr->tambah($_POST["jenis"], $_POST["kategori"], $_POST["keterangan"], $_POST["nominal"]);
    header("Location: index.php");
    exit;
}
if (isset($_GET["hapus"])) {
    $mgr->hapus($_GET["hapus"]);
    header("Location: index.php");
    exit;
}
if (isset($_POST["reset"])) {
    $mgr->resetData();
    header("Location: index.php");
    exit;
}

$saldo = $mgr->saldo();
$masuk = $mgr->totalMasuk();
$keluar = $mgr->totalKeluar();
$data = $mgr->semua();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Manajemen Keuangan Pribadi</title>
<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 24px 16px 40px;
    font-family: Arial, Helvetica, sans-serif;
    background-color: #fbf3e4;
    color: #3b2314;
    overflow-x: hidden;
}

@keyframes melayang {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-7px);
    }
}

@keyframes koinMelayang {
    0%, 100% {
        transform: translateY(0px) rotate(-2deg);
    }
    50% {
        transform: translateY(-9px) rotate(4deg);
    }
}

.box-utama {
    max-width: 1020px;
    margin: 0 auto;
}

.header-kartu {
    background: linear-gradient(135deg, #f7ebd7 0%, #ebd2ae 100%);
    border: 1px solid #d4b285;
    border-radius: 18px;
    padding: 18px 24px;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    box-shadow: 0 6px 16px rgba(59, 35, 20, 0.08);
}

.header-kiri {
    display: flex;
    align-items: center;
    gap: 14px;
}

.header-tengah {
    text-align: center;
    flex: 1;
}

.header-tengah h1 {
    margin: 0 0 6px;
    font-size: 30px;
    color: #2d180c;
}

.header-subjudul {
    margin: 0 0 4px;
    font-size: 16px;
    font-weight: bold;
    color: #4a2c18;
}

.header-status {
    margin: 0;
    font-size: 12.5px;
    color: #5c3820;
}

.header-kanan {
    display: flex;
    align-items: center;
    gap: 10px;
}

.anim-karakter {
    animation: melayang 3.5s ease-in-out infinite;
    display: flex;
    align-items: center;
}

.anim-koin {
    animation: koinMelayang 2.7s ease-in-out infinite;
    display: flex;
    align-items: center;
}

.anim-karung {
    animation: melayang 3.1s ease-in-out infinite;
    display: flex;
    align-items: center;
}

/* Kartu Ringkasan: Saldo (Coklat), Pemasukan (Krem), Pengeluaran (Merah) */
.kartu-baris {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 18px;
}

@media (max-width: 780px) {
    .header-kartu {
        flex-direction: column;
        text-align: center;
    }
    .kartu-baris {
        grid-template-columns: 1fr;
    }
}

.kartu {
    border-radius: 16px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    box-shadow: 0 6px 14px rgba(59, 35, 20, 0.1);
}

.kartu-saldo {
    background-color: #4b2b16;
    color: #fdf6e9;
    border: 1px solid #361d0e;
}
.kartu-saldo p, .kartu-saldo h2 {
    color: #fdf6e9;
    margin: 0;
}

.kartu-pemasukan {
    background-color: #f4e3c6;
    color: #3b2314;
    border: 1px solid #cfa978;
}
.kartu-pemasukan p, .kartu-pemasukan h2 {
    color: #3b2314;
    margin: 0;
}

.kartu-pengeluaran {
    background-color: #c62828;
    color: #fff7ed;
    border: 1px solid #991b1b;
}
.kartu-pengeluaran p, .kartu-pengeluaran h2 {
    color: #fff7ed;
    margin: 0;
}

.kartu p {
    font-size: 13.5px;
    margin-bottom: 6px;
}

.kartu h2 {
    font-size: 24px;
}

.badge-rp {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
    flex-shrink: 0;
    animation: koinMelayang 3s ease-in-out infinite;
}

.kartu-saldo .badge-rp {
    background-color: #f4e3c6;
    color: #4b2b16;
}

.kartu-pemasukan .badge-rp {
    background-color: #4b2b16;
    color: #fdf6e9;
}

.kartu-pengeluaran .badge-rp {
    background-color: #fff7ed;
    color: #c62828;
}

.panel {
    background-color: #f7ebd7;
    border: 1px solid #d7b78c;
    border-radius: 16px;
    padding: 18px 20px;
    margin-bottom: 18px;
    color: #3b2314;
    box-shadow: 0 4px 12px rgba(59, 35, 20, 0.06);
}

.panel h3 {
    margin: 0 0 12px;
    color: #2f1a0e;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 10px;
}

input, select {
    width: 100%;
    padding: 9px 11px;
    border-radius: 10px;
    border: 1px solid #b8905e;
    background-color: #fffaf0;
    color: #3b2314;
    font-size: 14px;
}

button.btn-utama {
    padding: 9px 14px;
    border-radius: 10px;
    border: none;
    background-color: #4b2b16;
    color: #fdf6e9;
    font-weight: bold;
    cursor: pointer;
}

button.btn-utama:hover {
    background-color: #361d0e;
}

button.btn-reset {
    padding: 8px 13px;
    border-radius: 10px;
    border: 1px solid #4b2b16;
    background-color: #ead3b1;
    color: #3b2314;
    font-weight: bold;
    cursor: pointer;
    font-size: 12px;
}

.tabel-wrap {
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #4b2b16;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background-color: #4b2b16;
    color: #fdf6e9;
    padding: 11px 12px;
    text-align: left;
    font-size: 14px;
}

td {
    background-color: #fff9ee;
    color: #3b2314;
    padding: 11px 12px;
    border-bottom: 1px solid #e3c8a2;
    font-size: 14px;
}

tr:nth-child(even) td {
    background-color: #f5e6cf;
}

tr:last-child td {
    border-bottom: none;
}

.teks-pengeluaran {
    color: #c62828;
    font-weight: bold;
}

.teks-pemasukan {
    background-color: #4b2b16;
    color: #fdf6e9;
    padding: 4px 9px;
    border-radius: 8px;
    font-weight: bold;
    display: inline-block;
}

a.btn-del {
    background-color: #c62828;
    color: #fff7ed;
    padding: 5px 10px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
}

a.btn-del:hover {
    background-color: #991b1b;
}

.grid-bawah {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 16px;
}

ul {
    margin: 6px 0 0;
    padding-left: 18px;
    color: #3b2314;
}

li {
    margin-bottom: 6px;
}
</style>
</head>
<body>
<div class="box-utama">
    <div class="header-kartu">
        <div class="header-kiri">
            <div class="anim-karakter" aria-hidden="true">
                <svg width="92" height="84" viewBox="0 0 100 90" fill="none">
                    <rect x="6" y="6" width="88" height="78" rx="16" fill="#fff8eb" stroke="#d4b285" stroke-width="2"/>
                    <circle cx="42" cy="31" r="11" fill="#f7c8a8"/>
                    <path d="M29 29C29 20 36 15 44 15C51 15 56 20 55 29C52 24 46 22 40 23C36 23 32 25 29 29Z" fill="#2d180c"/>
                    <circle cx="38" cy="31" r="1.7" fill="#2d180c"/>
                    <circle cx="46" cy="31" r="1.7" fill="#2d180c"/>
                    <path d="M39 36C41 38 43 38 45 36" stroke="#8c4a27" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M27 56C28 47 34 43 42 43C50 43 56 47 57 56" fill="#8fa3b8"/>
                    <rect x="38" y="47" width="8" height="10" rx="2" fill="#ffffff" stroke="#3b2314" stroke-width="1.3"/>
                    <rect x="28" y="57" width="38" height="17" rx="4" fill="#4b2b16"/>
                    <rect x="34" y="48" width="26" height="9" rx="2" fill="#d7b78c"/>
                    <rect x="24" y="74" width="52" height="5" rx="2.5" fill="#8d6e63"/>
                </svg>
            </div>
        </div>

        <div class="header-tengah">
            <h1>Sistem Manajemen Keuangan Pribadi</h1>
            <p class="header-subjudul">Agustina Triastuti - 701250089</p>
            <p class="header-status">Tema No. 9 | Status: <strong><?= htmlspecialchars($mgr->status()) ?></strong></p>
        </div>

        <div class="header-kanan">
            <div class="anim-koin" aria-hidden="true">
                <svg width="46" height="46" viewBox="0 0 50 50" fill="none">
                    <circle cx="25" cy="25" r="20" fill="#eab308" stroke="#854d0e" stroke-width="2.5"/>
                    <circle cx="25" cy="25" r="14.5" fill="#facc15" stroke="#ca8a04" stroke-width="1.2"/>
                    <text x="25" y="30" text-anchor="middle" fill="#4b2b16" font-family="Arial, sans-serif" font-size="13" font-weight="bold">Rp</text>
                </svg>
            </div>
            <div class="anim-karung" aria-hidden="true">
                <svg width="74" height="78" viewBox="0 0 80 84" fill="none">
                    <path d="M30 22C25 16 27 10 34 12L40 16L46 12C53 10 55 16 50 22" fill="#e7c492" stroke="#5c3820" stroke-width="2"/>
                    <path d="M22 68C16 54 22 30 40 24C58 30 64 54 58 68C55 74 25 74 22 68Z" fill="#f2d5a7" stroke="#5c3820" stroke-width="2.2"/>
                    <path d="M31 24H49" stroke="#854d0e" stroke-width="3.5" stroke-linecap="round"/>
                    <text x="40" y="55" text-anchor="middle" fill="#4b2b16" font-family="Arial, sans-serif" font-size="18" font-weight="bold">Rp</text>
                </svg>
            </div>
        </div>
    </div>

    <div class="kartu-baris">
        <div class="kartu kartu-saldo">
            <div>
                <p>Saldo</p>
                <h2><?= rp($saldo) ?></h2>
            </div>
            <span class="badge-rp">Rp</span>
        </div>

        <div class="kartu kartu-pemasukan">
            <div>
                <p>Pemasukan</p>
                <h2><?= rp($masuk) ?></h2>
            </div>
            <span class="badge-rp">+</span>
        </div>

        <div class="kartu kartu-pengeluaran">
            <div>
                <p>Pengeluaran</p>
                <h2><?= rp($keluar) ?></h2>
            </div>
            <span class="badge-rp">-</span>
        </div>
    </div>

    <div class="panel">
        <h3>Tambah Transaksi</h3>
        <form method="POST">
            <div class="form-grid">
                <input type="text" name="keterangan" placeholder="Keterangan" required>
                <select name="kategori">
                    <option value="Makan">Makan</option>
                    <option value="Bensin">Bensin</option>
                    <option value="Jajan dan minuman">Jajan dan minuman</option>
                    <option value="Kuota internet">Kuota internet</option>
                    <option value="Mingguan">Mingguan</option>
                </select>
                <select name="jenis">
                    <option value="Pengeluaran">Pengeluaran</option>
                    <option value="Pemasukan">Pemasukan</option>
                </select>
                <input type="number" name="nominal" placeholder="Jumlah Rp" min="1" required>
                <button type="submit" name="simpan" class="btn-utama">Simpan</button>
            </div>
        </form>
    </div>

    <div class="panel">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; margin-bottom:12px;">
            <h3 style="margin:0;">Daftar Transaksi</h3>
            <form method="POST" style="margin:0;">
                <button type="submit" name="reset" class="btn-reset">Reset Data Awal</button>
            </form>
        </div>

        <div class="tabel-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Keterangan</th>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < count($data); $i++): $row = $data[$i]; $isMasuk = ($row->getJenis() === "Pemasukan"); ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($row->getKeterangan()) ?></td>
                        <td><?= htmlspecialchars($row->getKategori()) ?></td>
                        <td>
                            <?php if ($isMasuk): ?>
                                <span class="teks-pemasukan"><?= htmlspecialchars($row->getJenis()) ?></span>
                            <?php else: ?>
                                <span class="teks-pengeluaran"><?= htmlspecialchars($row->getJenis()) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($isMasuk): ?>
                                <span class="teks-pemasukan"><?= rp($row->getNominal()) ?></span>
                            <?php else: ?>
                                <span class="teks-pengeluaran"><?= rp($row->getNominal()) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a class="btn-del" href="index.php?hapus=<?= urlencode($row->getId()) ?>">Hapus</a>
                        </td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <h3>Rincian &amp; Perhitungan Keuangan</h3>
        <div class="grid-bawah">
            <div>
                <strong>Rincian Pengeluaran:</strong>
                <ul>
                    <li>Makan: Kebutuhan 1 minggu (Rp60.000)</li>
                    <li>Bensin: Rp20.000 untuk kebutuhan 1 minggu</li>
                    <li>Jajan dan minuman: Rp25.000 untuk kebutuhan 3-4 hari</li>
                    <li>Kuota internet: Rp20.000 untuk kebutuhan 1 minggu</li>
                </ul>
            </div>
            <div>
                <strong>Perhitungan Keuangan:</strong>
                <ul>
                    <li>Pemasukan mingguan: <strong><?= rp(200000) ?></strong></li>
                    <li>Makan: <?= rp(60000) ?></li>
                    <li>Bensin: <?= rp(20000) ?></li>
                    <li>Jajan dan minuman: <?= rp(25000) ?></li>
                    <li>Kuota internet: <?= rp(20000) ?></li>
                    <li>Total pengeluaran: <strong><?= rp(125000) ?></strong></li>
                    <li>Dana Darurat: <strong><?= rp(30000) ?></strong></li>
                    <li>Tabung: <strong><?= rp(45000) ?></strong></li>
                </ul>
            </div>
        </div>
    </div>
</div>
</body>
</html>