<?php

namespace App\Http\Controllers;

use App\Domain\Models\KomponenPerawatan;
use App\Domain\Models\Mobil;
use App\Domain\Models\Motor;
use App\Domain\Models\ValidasiPerawatanException;
use App\Domain\Storage\StorageManager;
use DateTime;
use Illuminate\Http\Request;
use Throwable;

class PerawatanController extends Controller
{
    public function index(Request $request)
    {
        $storage = new StorageManager();

        // Isi data contoh awal HANYA jika file JSON masih kosong
        if (empty($storage->ambilSemuaData())) {
            $motorAwal = new Motor('Honda', 'Vario 160', 2024, 'Matic');
            $motorAwal->inisialisasiKomponenDefault('2026-10-15');
            $storage->simpanData($motorAwal);

            $mobilAwal = new Mobil('Toyota', 'Avanza', 2023, '1500cc');
            $mobilAwal->inisialisasiKomponenDefault('2026-09-01');
            $storage->simpanData($mobilAwal);
        }

        $filterStatus = (string) $request->query('filter', 'semua');
        $filterJenis = (string) $request->query('filter_jenis', 'semua');
        $cariKendaraan = trim((string) $request->query('cari', ''));

        if (!in_array($filterStatus, ['semua', 'perlu_perhatian', 'aman'], true)) {
            $filterStatus = 'semua';
        }
        if (!in_array($filterJenis, ['semua', 'Motor', 'Mobil'], true)) {
            $filterJenis = 'semua';
        }

        $queryRedirect = [];
        if ($filterStatus !== 'semua') {
            $queryRedirect['filter'] = $filterStatus;
        }
        if ($filterJenis !== 'semua') {
            $queryRedirect['filter_jenis'] = $filterJenis;
        }
        if ($cariKendaraan !== '') {
            $queryRedirect['cari'] = $cariKendaraan;
        }

        if ($request->isMethod('post')) {
            $aksi = (string) $request->input('aksi', '');
            $pesan = '';
            $tipePesan = 'sukses';

            try {
                if ($aksi === 'tambah_kendaraan') {
                    $jenis = (string) $request->input('jenis', 'Motor');
                    $merk = trim((string) $request->input('merk', ''));
                    $tipe = trim((string) $request->input('tipe', ''));
                    $tahun = (int) $request->input('tahun', (int) date('Y'));
                    $detailKhusus = trim((string) $request->input('detail_khusus', ''));
                    $tanggalAwal = (string) $request->input('tanggal_awal', date('Y-m-d'));

                    if (!in_array($jenis, ['Motor', 'Mobil'], true)) {
                        throw new ValidasiPerawatanException('Jenis kendaraan tidak valid.');
                    }
                    if ($merk === '' || $tipe === '') {
                        throw new ValidasiPerawatanException('Merk dan tipe kendaraan wajib diisi.');
                    }
                    if ($tahun < 1980 || $tahun > ((int) date('Y') + 1)) {
                        throw new ValidasiPerawatanException('Tahun kendaraan tidak valid.');
                    }
                    $cekTanggalAwal = DateTime::createFromFormat('Y-m-d', $tanggalAwal);
                    if ($cekTanggalAwal === false || $cekTanggalAwal->format('Y-m-d') !== $tanggalAwal) {
                        throw new ValidasiPerawatanException('Format tanggal servis awal tidak valid.');
                    }

                    if ($jenis === 'Mobil') {
                        $kendaraan = new Mobil(
                            $merk,
                            $tipe,
                            $tahun,
                            $detailKhusus !== '' ? $detailKhusus : '1500cc'
                        );
                    } else {
                        $kendaraan = new Motor(
                            $merk,
                            $tipe,
                            $tahun,
                            $detailKhusus !== '' ? $detailKhusus : 'Matic'
                        );
                    }

                    $kendaraan->inisialisasiKomponenDefault($tanggalAwal);
                    $storage->simpanData($kendaraan);
                    $pesan = 'Kendaraan baru berhasil ditambahkan dan disimpan.';
                } elseif ($aksi === 'tambah_komponen') {
                    $idKendaraan = (string) $request->input('id_kendaraan', '');
                    $namaKomponen = trim((string) $request->input('nama_komponen', ''));
                    $intervalBulan = (int) $request->input('interval_bulan', 0);
                    $tanggalGanti = (string) $request->input('tanggal_ganti', date('Y-m-d'));
                    $estimasiBiaya = (int) $request->input('estimasi_biaya', 0);

                    if ($idKendaraan === '' || $namaKomponen === '') {
                        throw new ValidasiPerawatanException('Kendaraan dan nama komponen wajib diisi.');
                    }
                    if ($intervalBulan < 1 || $intervalBulan > 120) {
                        throw new ValidasiPerawatanException('Interval bulan harus antara 1 sampai 120 bulan.');
                    }
                    $cekTanggalGanti = DateTime::createFromFormat('Y-m-d', $tanggalGanti);
                    if ($cekTanggalGanti === false || $cekTanggalGanti->format('Y-m-d') !== $tanggalGanti) {
                        throw new ValidasiPerawatanException('Format tanggal ganti komponen tidak valid.');
                    }
                    if ($estimasiBiaya < 0) {
                        throw new ValidasiPerawatanException('Estimasi biaya tidak boleh bernilai negatif.');
                    }

                    $komponenBaru = new KomponenPerawatan(
                        $namaKomponen,
                        $intervalBulan,
                        $tanggalGanti,
                        $estimasiBiaya
                    );

                    if (!$storage->tambahKomponenKeData($idKendaraan, $komponenBaru)) {
                        throw new ValidasiPerawatanException('Kendaraan tujuan tidak ditemukan.');
                    }

                    $pesan = 'Komponen "' . $namaKomponen . '" berhasil ditambahkan.';
                } elseif ($aksi === 'hapus_komponen') {
                    $idKendaraan = (string) $request->input('id_kendaraan', '');
                    $idxKomponen = (int) $request->input('idx_komponen', -1);

                    if ($idKendaraan === '' || $idxKomponen < 0) {
                        throw new ValidasiPerawatanException('Data komponen yang akan dihapus tidak valid.');
                    }
                    if (!$storage->hapusKomponenDariData($idKendaraan, $idxKomponen)) {
                        throw new ValidasiPerawatanException('Komponen tidak ditemukan.');
                    }

                    $pesan = 'Komponen berhasil dihapus dan estimasi biaya diperbarui.';
                } elseif ($aksi === 'catat_ganti') {
                    $idKendaraan = (string) $request->input('id_kendaraan', '');
                    $idxKomponen = (int) $request->input('idx_komponen', -1);
                    $tanggalBaru = (string) $request->input('tanggal_baru', date('Y-m-d'));

                    if ($idKendaraan === '' || $idxKomponen < 0) {
                        throw new ValidasiPerawatanException('Data komponen untuk dicatat tidak valid.');
                    }
                    $cekTanggalBaru = DateTime::createFromFormat('Y-m-d', $tanggalBaru);
                    if ($cekTanggalBaru === false || $cekTanggalBaru->format('Y-m-d') !== $tanggalBaru) {
                        throw new ValidasiPerawatanException('Format tanggal penggantian tidak valid.');
                    }

                    if (!$storage->perbaruiTanggalKomponen($idKendaraan, $idxKomponen, $tanggalBaru)) {
                        throw new ValidasiPerawatanException('Gagal memperbarui tanggal ganti: data tidak ditemukan.');
                    }

                    $pesan = 'Tanggal penggantian komponen berhasil diperbarui ke ' . $tanggalBaru . '.';
                } elseif ($aksi === 'hapus_kendaraan') {
                    $idHapus = (string) $request->input('id_kendaraan', '');
                    if ($idHapus === '') {
                        throw new ValidasiPerawatanException('ID kendaraan tidak ditemukan.');
                    }

                    $storage->hapusData($idHapus);
                    $pesan = 'Data kendaraan berhasil dihapus.';
                }
            } catch (ValidasiPerawatanException $e) {
                $pesan = $e->getMessage();
                $tipePesan = 'error';
            } catch (Throwable $e) {
                $pesan = 'Terjadi kesalahan sistem: ' . $e->getMessage();
                $tipePesan = 'error';
            }

            if ($pesan !== '') {
                $queryRedirect['msg'] = $pesan;
                $queryRedirect['type'] = $tipePesan;
            }

            return redirect()->route('perawatan.index', $queryRedirect);
        }

        $pesan = (string) $request->query('msg', '');
        $tipePesan = $request->query('type') === 'error' ? 'error' : 'sukses';

        $dataTersimpan = $storage->ambilSemuaData();

        $totalBiayaSeluruhKendaraan = 0;
        $totalBiayaMendesakSemua = 0;
        $totalKomponenPerluPerhatian = 0;

        foreach ($dataTersimpan as $itemRekap) {
            $totalBiayaSeluruhKendaraan += (int) ($itemRekap['totalEstimasiBiaya'] ?? 0);
            foreach (($itemRekap['daftarKomponen'] ?? []) as $kompRekap) {
                $objRekap = new KomponenPerawatan(
                    (string) $kompRekap['namaKomponen'],
                    (int) $kompRekap['intervalBulan'],
                    (string) $kompRekap['tanggalGantiTerakhir'],
                    (int) $kompRekap['estimasiBiaya']
                );
                $st = $objRekap->cekStatusKelayakan();
                if (str_starts_with($st, 'Wajib Ganti') || str_starts_with($st, 'Mendekati Tenggat')) {
                    $totalKomponenPerluPerhatian++;
                    $totalBiayaMendesakSemua += $objRekap->getEstimasiBiaya();
                }
            }
        }

        return view('perawatan.index', [
            'pesan' => $pesan,
            'tipePesan' => $tipePesan,
            'filterStatus' => $filterStatus,
            'filterJenis' => $filterJenis,
            'cariKendaraan' => $cariKendaraan,
            'dataTersimpan' => $dataTersimpan,
            'totalBiayaSeluruhKendaraan' => $totalBiayaSeluruhKendaraan,
            'totalBiayaMendesakSemua' => $totalBiayaMendesakSemua,
            'totalKomponenPerluPerhatian' => $totalKomponenPerluPerhatian,
        ]);
    }

    public function exportCsv()
    {
        $storage = new StorageManager();
        $dataExport = $storage->ambilSemuaData();
        $filename = 'laporan_perawatan_kendaraan_' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($dataExport) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID Kendaraan', 'Jenis', 'Merk', 'Tipe', 'Tahun', 'Komponen', 'Interval (Bulan)', 'Ganti Terakhir', 'Tenggat Berikutnya', 'Status', 'Estimasi Biaya (Rp)']);

            foreach ($dataExport as $item) {
                foreach (($item['daftarKomponen'] ?? []) as $komp) {
                    $objKomp = new KomponenPerawatan(
                        (string) $komp['namaKomponen'],
                        (int) $komp['intervalBulan'],
                        (string) $komp['tanggalGantiTerakhir'],
                        (int) $komp['estimasiBiaya']
                    );
                    fputcsv($output, [
                        $item['id'] ?? '',
                        $item['jenis'] ?? '',
                        $item['merk'] ?? '',
                        $item['tipe'] ?? '',
                        $item['tahun'] ?? '',
                        $objKomp->getNamaKomponen(),
                        $objKomp->getIntervalBulan(),
                        $objKomp->getTanggalGantiTerakhir(),
                        $objKomp->hitungTenggatBerikutnya(),
                        $objKomp->cekStatusKelayakan(),
                        $objKomp->getEstimasiBiaya(),
                    ]);
                }
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=utf-8',
        ]);
    }
}