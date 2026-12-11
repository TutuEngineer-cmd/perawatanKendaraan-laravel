@php
    use App\Domain\Models\KomponenPerawatan;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengingat Perawatan Kendaraan</title>
    <style>
        :root {
            --bg: #f1f5f9;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --primary: #0f766e;
            --primary-hover: #115e59;
            --accent: #2563eb;
            --accent-hover: #1d4ed8;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --radius: 14px;
            --shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        }

        * { box-sizing: border-box; }

        body {
            font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
            margin: 0;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 28px 20px 56px;
        }

        .hero {
            background: linear-gradient(135deg, #0f172a 0%, #0f766e 100%);
            color: #fff;
            padding: 24px 28px;
            border-radius: 18px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
        }

        .hero h1 {
            margin: 0 0 6px;
            font-size: 1.55rem;
            letter-spacing: -0.02em;
        }

        .hero p {
            margin: 0;
            color: #cbd5e1;
            font-size: 0.94rem;
        }

        .btn-csv {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            color: #0f172a;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 10px 16px;
            border-radius: 10px;
            transition: transform 0.15s ease, background 0.15s ease;
        }

        .btn-csv:hover {
            background: #f1f5f9;
            transform: translateY(-1px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .stat-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px 18px;
            box-shadow: var(--shadow);
        }

        .stat-label {
            font-size: 0.82rem;
            color: var(--muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .stat-value {
            margin-top: 6px;
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--text);
        }

        .stat-value.warn { color: var(--danger); }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 22px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
        }

        .card-title {
            margin: 0 0 14px;
            font-size: 1.08rem;
            font-weight: 700;
            color: var(--text);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 12px;
            align-items: end;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .field label {
            font-size: 0.83rem;
            font-weight: 600;
            color: #334155;
        }

        input, select {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: var(--surface);
            color: var(--text);
            font-size: 0.9rem;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
        }

        button {
            border: none;
            border-radius: 9px;
            padding: 9px 14px;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.1s ease;
        }

        button:active { transform: scale(0.99); }

        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-hover); }

        .btn-secondary { background: var(--accent); color: #fff; }
        .btn-secondary:hover { background: var(--accent-hover); }

        .btn-danger { background: #fee2e2; color: var(--danger); }
        .btn-danger:hover { background: #fecaca; }

        .btn-sm { padding: 6px 10px; font-size: 0.82rem; }

        .notif {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-weight: 500;
            font-size: 0.92rem;
        }

        .notif-sukses {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
        }

        .notif-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }

        .vehicle-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            flex-wrap: wrap;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .vehicle-title {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 700;
        }

        .vehicle-meta {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .chip {
            background: var(--surface-soft);
            border: 1px solid var(--border);
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 0.83rem;
            color: #334155;
        }

        .chip strong { color: var(--text); }

        .add-comp-box {
            background: var(--surface-soft);
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 14px;
            margin-top: 14px;
        }

        .add-comp-title {
            font-size: 0.86rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 10px;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            margin-top: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 780px;
        }

        th, td {
            padding: 11px 12px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 0.89rem;
            vertical-align: middle;
        }

        th {
            background: var(--surface-soft);
            color: #475569;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 700;
        }

        tbody tr:hover { background: #fafbfd; }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .badge-wajib { background: #fee2e2; color: #991b1b; }
        .badge-dekat { background: #fef3c7; color: #92400e; }
        .badge-aman { background: #dcfce7; color: #166534; }

        .aksi-cell {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .aksi-cell input[type="date"] {
            width: auto;
            padding: 5px 8px;
            font-size: 0.82rem;
        }

        .empty-state {
            text-align: center;
            color: var(--muted);
            padding: 28px 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero">
            <div>
                <h1>Sistem Pengingat Perawatan Kendaraan</h1>
                <p>Pemantauan jadwal servis, status kelayakan komponen, prioritas tenggat, dan estimasi biaya perawatan</p>
            </div>
            <a href="{{ route('perawatan.export') }}" class="btn-csv">Unduh Laporan CSV</a>
        </div>

        @if ($pesan !== '')
            <div class="notif {{ $tipePesan === 'error' ? 'notif-error' : 'notif-sukses' }}">
                {{ $pesan }}
            </div>
        @endif

        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-label">Total Kendaraan</div>
                <div class="stat-value">{{ count($dataTersimpan) }} Unit</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Komponen Perlu Perhatian</div>
                <div class="stat-value {{ $totalKomponenPerluPerhatian > 0 ? 'warn' : '' }}">
                    {{ $totalKomponenPerluPerhatian }} Item
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Estimasi Biaya Mendesak</div>
                <div class="stat-value {{ $totalBiayaMendesakSemua > 0 ? 'warn' : '' }}">
                    Rp {{ number_format($totalBiayaMendesakSemua, 0, ',', '.') }}
                </div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Total Biaya Siklus Penuh</div>
                <div class="stat-value">
                    Rp {{ number_format($totalBiayaSeluruhKendaraan, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="card">
            <h2 class="card-title">Tambah Kendaraan Baru</h2>
            <form method="POST" action="{{ route('perawatan.index') }}" class="form-grid">
                @csrf
                <input type="hidden" name="aksi" value="tambah_kendaraan">
                <div class="field">
                    <label>Jenis Kendaraan</label>
                    <select name="jenis">
                        <option value="Motor">Motor</option>
                        <option value="Mobil">Mobil</option>
                    </select>
                </div>
                <div class="field">
                    <label>Merk</label>
                    <input type="text" name="merk" placeholder="Contoh: Yamaha" required>
                </div>
                <div class="field">
                    <label>Tipe / Model</label>
                    <input type="text" name="tipe" placeholder="Contoh: NMAX" required>
                </div>
                <div class="field">
                    <label>Tahun</label>
                    <input type="number" name="tahun" value="2024" min="1980" max="{{ (int) date('Y') + 1 }}" required>
                </div>
                <div class="field">
                    <label>Transmisi / CC</label>
                    <input type="text" name="detail_khusus" placeholder="Matic / 1500cc">
                </div>
                <div class="field">
                    <label>Servis Terakhir</label>
                    <input type="date" name="tanggal_awal" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="field">
                    <button type="submit" class="btn-primary">Simpan Kendaraan</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2 class="card-title">Filter & Pencarian</h2>
            <form method="GET" action="{{ route('perawatan.index') }}" class="form-grid">
                <div class="field">
                    <label>Jenis Kendaraan</label>
                    <select name="filter_jenis" onchange="this.form.submit()">
                        <option value="semua" {{ $filterJenis === 'semua' ? 'selected' : '' }}>Semua Jenis</option>
                        <option value="Motor" {{ $filterJenis === 'Motor' ? 'selected' : '' }}>Motor</option>
                        <option value="Mobil" {{ $filterJenis === 'Mobil' ? 'selected' : '' }}>Mobil</option>
                    </select>
                </div>
                <div class="field">
                    <label>Status Komponen</label>
                    <select name="filter" onchange="this.form.submit()">
                        <option value="semua" {{ $filterStatus === 'semua' ? 'selected' : '' }}>Semua Komponen</option>
                        <option value="perlu_perhatian" {{ $filterStatus === 'perlu_perhatian' ? 'selected' : '' }}>Wajib Ganti / Mendekati Tenggat</option>
                        <option value="aman" {{ $filterStatus === 'aman' ? 'selected' : '' }}>Aman</option>
                    </select>
                </div>
                <div class="field">
                    <label>Cari Merk / Tipe</label>
                    <input type="text" name="cari" value="{{ $cariKendaraan }}" placeholder="Contoh: Vario atau Avanza">
                </div>
                <div class="field">
                    <button type="submit" class="btn-secondary">Terapkan Filter</button>
                </div>
            </form>
        </div>

        @php $adaKendaraanTampil = false; @endphp
        @foreach ($dataTersimpan as $item)
            @php
                if ($filterJenis !== 'semua' && ($item['jenis'] ?? '') !== $filterJenis) {
                    continue;
                }
                if ($cariKendaraan !== '') {
                    $teksCari = strtolower((string) (($item['merk'] ?? '') . ' ' . ($item['tipe'] ?? '') . ' ' . ($item['jenis'] ?? '')));
                    if (!str_contains($teksCari, strtolower($cariKendaraan))) {
                        continue;
                    }
                }
                $adaKendaraanTampil = true;

                $biayaMendesak = 0;
                $jumlahMendesak = 0;
                $barisKomponen = [];

                foreach (($item['daftarKomponen'] ?? []) as $idx => $komp) {
                    $objKomp = new KomponenPerawatan(
                        (string) $komp['namaKomponen'],
                        (int) $komp['intervalBulan'],
                        (string) $komp['tanggalGantiTerakhir'],
                        (int) $komp['estimasiBiaya']
                    );
                    $statusTerkini = $objKomp->cekStatusKelayakan();
                    $tenggatTerkini = $objKomp->hitungTenggatBerikutnya();
                    $isWajib = str_starts_with($statusTerkini, 'Wajib Ganti');
                    $isDekat = str_starts_with($statusTerkini, 'Mendekati Tenggat');
                    $isMendesak = $isWajib || $isDekat;

                    if ($isMendesak) {
                        $jumlahMendesak++;
                        $biayaMendesak += $objKomp->getEstimasiBiaya();
                    }

                    if ($filterStatus === 'perlu_perhatian' && !$isMendesak) {
                        continue;
                    }
                    if ($filterStatus === 'aman' && $isMendesak) {
                        continue;
                    }

                    $badgeClass = $isWajib ? 'badge-wajib' : ($isDekat ? 'badge-dekat' : 'badge-aman');

                    $barisKomponen[] = [
                        'idx' => $idx,
                        'obj' => $objKomp,
                        'tenggat' => $tenggatTerkini,
                        'status' => $statusTerkini,
                        'badge' => $badgeClass,
                    ];
                }

                usort($barisKomponen, static fn(array $a, array $b): int => strcmp($a['tenggat'], $b['tenggat']));
            @endphp
            <div class="card">
                <div class="vehicle-header">
                    <div>
                        <h3 class="vehicle-title">
                            {{ "{$item['jenis']} · {$item['merk']} {$item['tipe']} ({$item['tahun']})" }}
                        </h3>
                        <div class="vehicle-meta">
                            <span class="chip"><strong>Siklus Penuh:</strong> Rp {{ number_format((int) $item['totalEstimasiBiaya'], 0, ',', '.') }}</span>
                            <span class="chip"><strong>Perlu Perhatian:</strong> {{ $jumlahMendesak }} komponen</span>
                            <span class="chip"><strong>Biaya Mendesak:</strong> Rp {{ number_format($biayaMendesak, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('perawatan.index') }}" onsubmit="return confirm('Hapus kendaraan ini?');">
                        @csrf
                        <input type="hidden" name="aksi" value="hapus_kendaraan">
                        <input type="hidden" name="id_kendaraan" value="{{ (string) $item['id'] }}">
                        <button type="submit" class="btn-danger btn-sm">Hapus Kendaraan</button>
                    </form>
                </div>

                <div class="add-comp-box">
                    <div class="add-comp-title">Tambah Komponen Kustom</div>
                    <form method="POST" action="{{ route('perawatan.index') }}" class="form-grid">
                        @csrf
                        <input type="hidden" name="aksi" value="tambah_komponen">
                        <input type="hidden" name="id_kendaraan" value="{{ (string) $item['id'] }}">
                        <div class="field">
                            <label>Nama Komponen</label>
                            <input type="text" name="nama_komponen" placeholder="Mis. Kampas Rem" required>
                        </div>
                        <div class="field">
                            <label>Interval (Bulan)</label>
                            <input type="number" name="interval_bulan" placeholder="Mis. 6" min="1" max="120" required>
                        </div>
                        <div class="field">
                            <label>Tanggal Ganti</label>
                            <input type="date" name="tanggal_ganti" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="field">
                            <label>Estimasi Biaya (Rp)</label>
                            <input type="number" name="estimasi_biaya" placeholder="Mis. 85000" min="0" required>
                        </div>
                        <div class="field">
                            <button type="submit" class="btn-primary btn-sm">+ Tambah Komponen</button>
                        </div>
                    </form>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Komponen</th>
                                <th>Interval</th>
                                <th>Ganti Terakhir</th>
                                <th>Tenggat Berikutnya</th>
                                <th>Status</th>
                                <th>Est. Biaya</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (empty($barisKomponen))
                                <tr>
                                    <td colspan="7" class="empty-state">Tidak ada komponen yang sesuai dengan filter saat ini.</td>
                                </tr>
                            @else
                                @foreach ($barisKomponen as $row)
                                    @php $objKomp = $row['obj']; @endphp
                                    <tr>
                                        <td><strong>{{ $objKomp->getNamaKomponen() }}</strong></td>
                                        <td>{{ $objKomp->getIntervalBulan() }} bln</td>
                                        <td>{{ $objKomp->getTanggalGantiTerakhir() }}</td>
                                        <td>{{ $row['tenggat'] }}</td>
                                        <td><span class="badge {{ $row['badge'] }}">{{ $row['status'] }}</span></td>
                                        <td>Rp {{ number_format($objKomp->getEstimasiBiaya(), 0, ',', '.') }}</td>
                                        <td>
                                            <div class="aksi-cell">
                                                <form method="POST" action="{{ route('perawatan.index') }}" class="aksi-cell">
                                                    @csrf
                                                    <input type="hidden" name="aksi" value="catat_ganti">
                                                    <input type="hidden" name="id_kendaraan" value="{{ (string) $item['id'] }}">
                                                    <input type="hidden" name="idx_komponen" value="{{ $row['idx'] }}">
                                                    <input type="date" name="tanggal_baru" value="{{ date('Y-m-d') }}">
                                                    <button type="submit" class="btn-secondary btn-sm">Catat Ganti</button>
                                                </form>
                                                <form method="POST" action="{{ route('perawatan.index') }}" onsubmit="return confirm('Hapus komponen ini?');">
                                                    @csrf
                                                    <input type="hidden" name="aksi" value="hapus_komponen">
                                                    <input type="hidden" name="id_kendaraan" value="{{ (string) $item['id'] }}">
                                                    <input type="hidden" name="idx_komponen" value="{{ $row['idx'] }}">
                                                    <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

        @if (!$adaKendaraanTampil)
            <div class="card empty-state">Tidak ada kendaraan yang sesuai dengan filter atau pencarian saat ini.</div>
        @endif
    </div>
</body>
</html>