<?php

namespace App\Http\Controllers\Api;

use App\Domain\Models\Mobil;
use App\Domain\Models\Motor;
use App\Domain\Models\ValidasiPerawatanException;
use App\Domain\Storage\StorageManager;
use App\Http\Controllers\Controller;
use DateTime;
use Illuminate\Http\Request;
use Throwable;

class KendaraanApiController extends Controller
{
    public function index()
    {
        $storage = new StorageManager();
        $data = $storage->ambilSemuaData();

        return response()->json([
            'status' => 'sukses',
            'jumlah' => count($data),
            'data' => $data,
        ], 200);
    }

    public function store(Request $request)
    {
        try {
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
            $cekTanggal = DateTime::createFromFormat('Y-m-d', $tanggalAwal);
            if ($cekTanggal === false || $cekTanggal->format('Y-m-d') !== $tanggalAwal) {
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

            $storage = new StorageManager();
            $storage->simpanData($kendaraan);

            return response()->json([
                'status' => 'sukses',
                'pesan' => 'Kendaraan baru berhasil ditambahkan.',
                'data' => $storage->ambilSemuaData(),
            ], 201);
        } catch (ValidasiPerawatanException $e) {
            return response()->json([
                'status' => 'error',
                'pesan' => $e->getMessage(),
            ], 422);
        } catch (Throwable $e) {
            return response()->json([
                'status' => 'error',
                'pesan' => 'Terjadi kesalahan sistem: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            if (trim($id) === '') {
                throw new ValidasiPerawatanException('ID kendaraan tidak ditemukan.');
            }

            $storage = new StorageManager();
            $storage->hapusData($id);

            return response()->json([
                'status' => 'sukses',
                'pesan' => 'Data kendaraan berhasil dihapus.',
                'data' => $storage->ambilSemuaData(),
            ], 200);
        } catch (ValidasiPerawatanException $e) {
            return response()->json([
                'status' => 'error',
                'pesan' => $e->getMessage(),
            ], 422);
        } catch (Throwable $e) {
            return response()->json([
                'status' => 'error',
                'pesan' => 'Terjadi kesalahan sistem: ' . $e->getMessage(),
            ], 500);
        }
    }
}