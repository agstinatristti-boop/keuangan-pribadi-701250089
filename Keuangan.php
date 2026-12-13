<?php
session_start();

// Class Induk (Parent Class) - Enkapsulasi
class Transaksi {
    private $id;
    private $kategori;
    private $keterangan;
    private $nominal;

    public function __construct($id, $kategori, $keterangan, $nominal) {
        $this->id = $id;
        $this->kategori = $kategori;
        $this->keterangan = $keterangan;
        $this->nominal = (int) $nominal;
    }

    public function getId() {
        return $this->id;
    }

    public function getKategori() {
        return $this->kategori;
    }

    public function getKeterangan() {
        return $this->keterangan;
    }

    public function getNominal() {
        return $this->nominal;
    }

    public function getJenis() {
        return "Umum";
    }
}

// Class Turunan - Inheritance
class Pemasukan extends Transaksi {
    public function getJenis() {
        return "Pemasukan";
    }
}

class Pengeluaran extends Transaksi {
    public function getJenis() {
        return "Pengeluaran";
    }
}

// Class Pengelola - Logika Pemrograman & Perulangan
class ManajerKeuangan {
    private $daftarTransaksi = [];
    private $danaDarurat;
    private $tabungan;

    public function __construct($danaDarurat = 30000, $tabungan = 45000) {
        $this->danaDarurat = (int) $danaDarurat;
        $this->tabungan = (int) $tabungan;

        if (!isset($_SESSION['transaksi_keuangan_9'])) {
            $_SESSION['transaksi_keuangan_9'] = [
                [
                    'id' => 'TRX-1',
                    'jenis' => 'Pemasukan',
                    'kategori' => 'Mingguan',
                    'keterangan' => 'Pemasukan mingguan',
                    'nominal' => 200000
                ],
                [
                    'id' => 'TRX-2',
                    'jenis' => 'Pengeluaran',
                    'kategori' => 'Makan',
                    'keterangan' => 'Rp15.000 untuk 2 hari; estimasi 1 minggu',
                    'nominal' => 60000
                ],
                [
                    'id' => 'TRX-3',
                    'jenis' => 'Pengeluaran',
                    'kategori' => 'Bensin',
                    'keterangan' => 'Kebutuhan selama satu minggu',
                    'nominal' => 20000
                ],
                [
                    'id' => 'TRX-4',
                    'jenis' => 'Pengeluaran',
                    'kategori' => 'Jajan dan minuman',
                    'keterangan' => 'Kebutuhan selama 3–4 hari',
                    'nominal' => 25000
                ],
                [
                    'id' => 'TRX-5',
                    'jenis' => 'Pengeluaran',
                    'kategori' => 'Kuota internet',
                    'keterangan' => 'Kebutuhan selama satu minggu',
                    'nominal' => 20000
                ]
            ];
        }

        // Perulangan mengubah data session menjadi objek OOP
        foreach ($_SESSION['transaksi_keuangan_9'] as $row) {
            if ($row['jenis'] === 'Pemasukan') {
                $this->daftarTransaksi[] = new Pemasukan(
                    $row['id'],
                    $row['kategori'],
                    $row['keterangan'],
                    $row['nominal']
                );
            } else {
                $this->daftarTransaksi[] = new Pengeluaran(
                    $row['id'],
                    $row['kategori'],
                    $row['keterangan'],
                    $row['nominal']
                );
            }
        }
    }

    public function getSemuaTransaksi() {
        return $this->daftarTransaksi;
    }

    public function tambahTransaksi($jenis, $kategori, $keterangan, $nominal) {
        $nominal = (int) $nominal;
        if ($nominal <= 0) {
            return false;
        }

        $urutan = count($_SESSION['transaksi_keuangan_9']) + 1;
        $idBaru = "TRX-" . $urutan;

        $_SESSION['transaksi_keuangan_9'][] = [
            'id' => $idBaru,
            'jenis' => ($jenis === 'Pemasukan') ? 'Pemasukan' : 'Pengeluaran',
            'kategori' => $kategori,
            'keterangan' => $keterangan !== '' ? $keterangan : '-',
            'nominal' => $nominal
        ];

        return true;
    }

    public function hapusTransaksi($id) {
        $hasil = [];
        foreach ($_SESSION['transaksi_keuangan_9'] as $row) {
            if ($row['id'] !== $id) {
                $hasil[] = $row;
            }
        }
        $_SESSION['transaksi_keuangan_9'] = $hasil;
    }

    public function resetKeDataAwal() {
        unset($_SESSION['transaksi_keuangan_9']);
    }

    public function totalPemasukan() {
        $total = 0;
        foreach ($this->daftarTransaksi as $trx) {
            if ($trx->getJenis() === 'Pemasukan') {
                $total += $trx->getNominal();
            }
        }
        return $total;
    }

    public function totalPengeluaran() {
        $total = 0;
        foreach ($this->daftarTransaksi as $trx) {
            if ($trx->getJenis() === 'Pengeluaran') {
                $total += $trx->getNominal();
            }
        }
        return $total;
    }

    public function saldo() {
        return $this->totalPemasukan() - $this->totalPengeluaran();
    }

    public function getDanaDarurat() {
        return $this->danaDarurat;
    }

    public function getTabungan() {
        return $this->tabungan;
    }

    public function sisaSetelahAlokasi() {
        return $this->saldo() - ($this->danaDarurat + $this->tabungan);
    }

    // Logika kondisi status keuangan
    public function statusKeuangan() {
        $saldo = $this->saldo();
        $alokasi = $this->danaDarurat + $this->tabungan;

        if ($saldo < 0) {
            return "Defisit — Pengeluaran melebihi pemasukan!";
        } elseif ($saldo >= $alokasi) {
            return "Aman & Terencana — Dana darurat Rp 30.000 dan tabungan Rp 45.000 tercukupi.";
        } else {
            return "Perlu Penyesuaian — Sisa saldo belum mencukupi penuh alokasi darurat & tabungan.";
        }
    }
}

function rupiah($angka) {
    return "Rp " . number_format((int) $angka, 0, ',', '.');
}
?>