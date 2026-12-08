<?php

class KendaraanParkir
{
    private $platNomor;
    private $layanan;
    private $jamMasuk;
    private $jamKeluar;
    private $isMember;

    public function __construct(
        $platNomor,
        $layanan,
        $jamMasuk,
        $jamKeluar,
        $isMember = false
    ) {
        $this->setPlatNomor($platNomor);
        $this->setLayanan($layanan);
        $this->jamMasuk = $jamMasuk;
        $this->jamKeluar = $jamKeluar;
        $this->isMember = (bool) $isMember;
    }

    public function setPlatNomor($platNomor)
    {
        $this->platNomor = strtoupper(trim($platNomor));
    }

    public function getPlatNomor()
    {
        return $this->platNomor;
    }

    public function setLayanan($layanan)
    {
        $this->layanan = $layanan;
    }

    public function getLayanan()
    {
        return $this->layanan;
    }

    public function getJamMasuk()
    {
        return $this->jamMasuk;
    }

    public function getJamKeluar()
    {
        return $this->jamKeluar;
    }

    public function isMember()
    {
        return $this->isMember;
    }

    public function validasiData()
    {
        $errors = [];

        // Logika 1: Validasi plat nomor tidak boleh kosong
        if ($this->platNomor === '') {
            $errors[] = 'Plat nomor mobil wajib diisi.';
        }

        $masuk = strtotime($this->jamMasuk);
        $keluar = strtotime($this->jamKeluar);

        // Logika 2: Validasi waktu masuk & keluar
        if ($masuk === false || $keluar === false) {
            $errors[] = 'Format jam masuk atau jam keluar tidak valid.';
        } elseif ($keluar <= $masuk) {
            $errors[] = 'Jam keluar harus lebih besar dari jam masuk.';
        }

        return $errors;
    }

    public function hitungDurasiJam()
    {
        $masuk = strtotime($this->jamMasuk);
        $keluar = strtotime($this->jamKeluar);
        $selisihDetik = max(0, $keluar - $masuk);

        // Minimal terhitung 1 jam (pembulatan ke atas per jam)
        $jam = (int) ceil($selisihDetik / 3600);
        return max(1, $jam);
    }

    public function getTarifPerJam()
    {
        // Percabangan switch-case berdasarkan jenis layanan parkir
        switch ($this->layanan) {
            case 'VIP':
                return 10000;
            case 'Valet':
                return 15000;
            case 'Reguler':
            default:
                return 5000;
        }
    }

    public function hitungTotalBiaya()
    {
        $durasi = $this->hitungDurasiJam();
        $tarifDasar = $durasi * $this->getTarifPerJam();

        // Logika 3: Diskon 20% untuk member atau biaya inap tambahan jika >= 12 jam
        if ($this->isMember) {
            return (int) round($tarifDasar * 0.8);
        }

        if ($durasi >= 12) {
            return $tarifDasar + 20000;
        }

        return $tarifDasar;
    }

    public function getRingkasanBiaya()
{
    $durasi = $this->hitungDurasiJam();
    $tarifPerJam = $this->getTarifPerJam();
    $tarifDasar = $durasi * $tarifPerJam;
    $totalBiaya = $this->hitungTotalBiaya();

    return [
        'durasi_jam' => $durasi,
        'tarif_per_jam' => $tarifPerJam,
        'tarif_dasar' => $tarifDasar,
        'total_biaya' => $totalBiaya,
    ];
}


}