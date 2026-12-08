<?php
session_start();
require_once __DIR__ . '/classes/KendaraanParkir.php';

$kapasitasMaksimal = 20;

if (!isset($_SESSION['riwayat_parkir'])) {
    $_SESSION['riwayat_parkir'] = [];
}

$errors = [];
$suksesMsg = '';
$dataTerakhir = null;

// Tangani aksi reset data (baris 15-19)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'reset') {
    $_SESSION['riwayat_parkir'] = [];
    $suksesMsg = 'Seluruh data parkir berhasil direset.';
}

// Tangani hapus satu baris transaksi berdasarkan index (baris 21-29)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'hapus_baris') {
    $indexHapus = isset($_POST['index_baris']) ? (int) $_POST['index_baris'] : -1;
    if (isset($_SESSION['riwayat_parkir'][$indexHapus])) {
        unset($_SESSION['riwayat_parkir'][$indexHapus]);
        $_SESSION['riwayat_parkir'] = array_values($_SESSION['riwayat_parkir']);
        $suksesMsg = 'Satu data transaksi parkir berhasil dihapus.';
    }
}

// Tangani input data parkir baru (baris 31-72)
$aksiPost = isset($_POST['aksi']) ? (string) $_POST['aksi'] : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !in_array($aksiPost, ['reset', 'hapus_baris'], true)) {
    $platInput = isset($_POST['plat_nomor']) ? (string) $_POST['plat_nomor'] : '';
    $layananInput = isset($_POST['layanan']) ? (string) $_POST['layanan'] : 'Reguler';
    $jamMasukInput = isset($_POST['jam_masuk']) ? (string) $_POST['jam_masuk'] : '';
    $jamKeluarInput = isset($_POST['jam_keluar']) ? (string) $_POST['jam_keluar'] : '';
    $isMemberInput = isset($_POST['is_member']);

    // Logika 3 (kapasitas): Cek apakah kuota parkir masih tersedia
    if (count($_SESSION['riwayat_parkir']) >= $kapasitasMaksimal) {
        $errors[] = 'Kapasitas parkir penuh (' . $kapasitasMaksimal . ' mobil). Reset data terlebih dahulu untuk menambah kendaraan baru.';
    } else {
        $kendaraan = new KendaraanParkir(
            $platInput,
            $layananInput,
            $jamMasukInput,
            $jamKeluarInput,
            $isMemberInput
        );

        $errors = $kendaraan->validasiData();

        if (empty($errors)) {
            $durasi = $kendaraan->hitungDurasiJam();
            $tarifPerJam = $kendaraan->getTarifPerJam();
            $totalBiaya = $kendaraan->hitungTotalBiaya();

            $itemParkir = [
                'plat_nomor' => $kendaraan->getPlatNomor(),
                'layanan' => $kendaraan->getLayanan(),
                'jam_masuk' => $kendaraan->getJamMasuk(),
                'jam_keluar' => $kendaraan->getJamKeluar(),
                'is_member' => $kendaraan->isMember(),
                'durasi_jam' => $durasi,
                'tarif_per_jam' => $tarifPerJam,
                'total_biaya' => $totalBiaya,
            ];

            $_SESSION['riwayat_parkir'][] = $itemParkir;
            $dataTerakhir = $itemParkir;
            $suksesMsg = 'Data parkir untuk plat ' . htmlspecialchars($itemParkir['plat_nomor'], ENT_QUOTES, 'UTF-8') . ' berhasil diproses.';
        }
    }
}

// Hitung ringkasan menggunakan perulangan foreach
$jumlahKendaraan = 0;
$totalPendapatan = 0;
foreach ($_SESSION['riwayat_parkir'] as $row) {
    $jumlahKendaraan++;
    $totalPendapatan += $row['total_biaya'];
}
$sisaSlot = max(0, $kapasitasMaksimal - $jumlahKendaraan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengelolaan Parkir Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Sistem Pengelolaan Parkir Mobil</h1>
            <p class="text-muted mb-0">Pemrograman Web 2 &mdash; OOP PHP, Logika Percabangan &amp; Perulangan</p>
        </div>
        <form method="post" class="mt-2 mt-md-0">
            <input type="hidden" name="aksi" value="reset">
            <button type="submit" class="btn btn-outline-danger btn-sm">Reset Data</button>
        </form>
    </div>

    <!-- Ringkasan Output -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Mobil Tercatat</div>
                    <div class="h4 mb-0"><?= $jumlahKendaraan; ?> / <?= $kapasitasMaksimal; ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Sisa Slot Parkir</div>
                    <div class="h4 mb-0"><?= $sisaSlot; ?> Slot</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Total Pendapatan</div>
                    <div class="h4 mb-0">Rp <?= number_format($totalPendapatan, 0, ',', '.'); ?></div>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan input:</strong>
            <ul class="mb-0 mt-1">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($suksesMsg !== ''): ?>
        <div class="alert alert-success">
            <?= $suksesMsg; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Form Input -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <strong>Input Transaksi Parkir</strong>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="plat_nomor" class="form-label">Plat Nomor Mobil</label>
                            <input type="text" id="plat_nomor" name="plat_nomor" class="form-control" placeholder="Contoh: BH 1234 XY" required>
                        </div>

                        <div class="mb-3">
                            <label for="layanan" class="form-label">Jenis Layanan Parkir</label>
                            <select id="layanan" name="layanan" class="form-select">
                                <option value="Reguler">Reguler (Rp 5.000 / jam)</option>
                                <option value="VIP">VIP (Rp 10.000 / jam)</option>
                                <option value="Valet">Valet (Rp 15.000 / jam)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="jam_masuk" class="form-label">Waktu Masuk</label>
                            <input type="datetime-local" id="jam_masuk" name="jam_masuk" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="jam_keluar" class="form-label">Waktu Keluar</label>
                            <input type="datetime-local" id="jam_keluar" name="jam_keluar" class="form-control" required>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="is_member" name="is_member" value="1">
                            <label class="form-check-label" for="is_member">
                                Member Parkir (Diskon 20%)
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Hitung &amp; Simpan</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Output dengan Perulangan foreach -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <strong>Daftar &amp; Rekap Parkir Mobil</strong>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Plat Nomor</th>
                                <th>Layanan</th>
                                <th>Masuk</th>
                                <th>Keluar</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th>Total Biaya</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($_SESSION['riwayat_parkir'])): ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        Belum ada data kendaraan parkir. Silakan isi form di samping.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; ?>
                                <?php foreach ($_SESSION['riwayat_parkir'] as $idx => $item): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><strong><?= htmlspecialchars($item['plat_nomor'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                        <td><?= htmlspecialchars($item['layanan'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?= htmlspecialchars(str_replace('T', ' ', $item['jam_masuk']), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?= htmlspecialchars(str_replace('T', ' ', $item['jam_keluar']), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?= $item['durasi_jam']; ?> jam</td>
                                        <td>
                                            <?php if ($item['is_member']): ?>
                                                <span class="badge bg-success">Member (-20%)</span>
                                            <?php elseif ($item['durasi_jam'] >= 12): ?>
                                                <span class="badge bg-warning text-dark">Inap &ge;12j (+20rb)</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Umum</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><strong>Rp <?= number_format($item['total_biaya'], 0, ',', '.'); ?></strong></td>
                                        <td>
                                            <form method="post" class="d-inline">
                                                <input type="hidden" name="aksi" value="hapus_baris">
                                                <input type="hidden" name="index_baris" value="<?= $idx; ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>