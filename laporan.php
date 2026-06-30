<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include 'includes/koneksi.php';

$total_surat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tanda_terima"))['total'];
$surat_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tanda_terima WHERE DATE(waktu_terima) = CURDATE()"))['total'];
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard E-Receipt - PUSRI</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <style>
        body {
            background-color: #f4f7fc;
            font-family: 'Inter', sans-serif;
        }

        .card-stats {
            border: none;
            border-radius: 12px;
            transition: 0.3s;
        }

        .card-stats:hover {
            transform: translateY(-5px);
        }

        .table-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .img-ttd {
            border-radius: 4px;
            border: 1px solid #eee;
            transition: 0.2s;
            background: #fff;
            cursor: zoom-in;
        }

        .img-ttd:hover {
            transform: scale(2.5);
            z-index: 999;
            position: relative;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .table-container {
                box-shadow: none;
                border: 1px solid #000;
            }
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <img src="assets/img/logo.png" alt="Logo PUSRI" style="width: 60px; height: auto;" class="me-3">
                <div>
                    <h2 class="fw-bold mb-0">E-Receipt Dashboard</h2>
                    <p class="text-muted mb-0">Laporan serah terima dokumen internal PUSRI</p>
                </div>
            </div>
            <div class="no-print d-flex gap-2">
                <button onclick="window.print()" class="btn btn-outline-primary shadow-sm"><i class="bi bi-printer-fill me-1"></i> Cetak</button>
                <a href="export.php" class="btn btn-success shadow-sm"><i class="bi bi-file-earmark-excel me-1"></i> Export Excel</a>
                <a href="logout.php" class="btn btn-danger shadow-sm" onclick="return confirm('Apakah Anda yakin ingin keluar?')"><i class="bi bi-box-arrow-right me-1"></i> Logout</a>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card card-stats shadow-sm bg-white p-3">
                    <div class="d-flex align-items-center">
                        <div class="p-3 bg-primary bg-opacity-10 rounded-3 text-primary me-3"><i class="bi bi-file-earmark-text fs-3"></i></div>
                        <div><small class="text-muted d-block">Total Dokumen</small><span class="h4 fw-bold"><?= $total_surat; ?></span></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stats shadow-sm bg-white p-3">
                    <div class="d-flex align-items-center">
                        <div class="p-3 bg-success bg-opacity-10 rounded-3 text-success me-3"><i class="bi bi-calendar-check fs-3"></i></div>
                        <div><small class="text-muted d-block">Hari Ini</small><span class="h4 fw-bold"><?= $surat_hari_ini; ?></span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-container text-center">
            <table id="tabelData" class="table table-hover w-100 text-start align-middle">
                <thead>
                    <tr class="text-secondary">
                        <th>Waktu</th>
                        <th>Nomor Surat</th>
                        <th>Penerima</th>
                        <th>Perihal</th>
                        <th>Departmen</th>
                        <th>Kompartmen</th>
                        <th>Direktorat</th>
                        <th class="text-center no-print">Dokumen</th>
                        <th class="text-center no-print">Tanda Tangan</th>
                        <th class="text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM tanda_terima ORDER BY waktu_terima DESC");
                    while ($row = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td><span class="text-muted small"><?= date('d/m/Y H:i', strtotime($row['waktu_terima'])); ?></span></td>
                            <td><span class="fw-medium text-primary"><?= $row['nomor_surat']; ?></span></td>
                            <td class="fw-bold"><?= $row['penerima']; ?></td>
                            <td><?= $row['perihal']; ?></td>
                            <td><?= $row['departmen']; ?></td>
                            <td><?= $row['kompartmen']; ?></td>
                            <td><?= $row['direktorat']; ?></td>
                            <td class="text-center no-print">
                                <?php if (!empty($row['foto_dokumen'])): ?>
                                    <button type="button" class="btn btn-sm btn-primary btn-lihat" data-img="<?= $row['foto_dokumen']; ?>">
                                        <i class="bi bi-eye"></i> Lihat
                                    </button>
                                <?php else: ?> <span class="text-muted small">-</span> <?php endif; ?>
                            </td>

                            <td class="text-center no-print">
                                <?php if (!empty($row['foto_ttd'])): ?>
                                    <button type="button" class="btn btn-sm btn-info btn-lihat" data-img="<?= $row['foto_ttd']; ?>">
                                        <i class="bi bi-eye"></i> Lihat
                                    </button>
                                <?php else: ?> <span class="text-muted small">-</span> <?php endif; ?>
                            </td>
                            <td class="text-center no-print">
                                <button class="btn btn-sm btn-warning text-white" data-bs-toggle="modal" data-bs-target="#editModal"
                                    onclick="editData('<?= $row['id']; ?>', '<?= $row['nomor_surat']; ?>', '<?= $row['penerima']; ?>','<?= $row['perihal']; ?>', '<?= $row['departmen']; ?>', '<?= $row['kompartmen']; ?>', '<?= $row['direktorat']; ?>')">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger btn-hapus"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="formEdit" action="proses_edit.php" method="POST">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Data</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">
                        <div class="mb-3"><label>Nomor Surat</label><input type="text" name="nomor_surat" id="edit_nomor" class="form-control" required></div>
                        <div class="mb-3"><label>Nama Penerima</label><input type="text" name="penerima" id="edit_penerima" class="form-control" required></div>
                        <div class="mb-3"><label>Perihal</label><input type="text" name="perihal" id="edit_perihal" class="form-control" required></div>


                        <div class="mb-3"><label>departmen</label>
                            <select name="departmen" id="edit_departmen" class="form-select">
                                <option value="Dana Pensiun Pusri (Dapensri)">Dana Pensiun Pusri (Dapensri)</option>
                                <option value="Dapen PPIP">Dapen PPIP</option>
                                <option value="Dep. Akuntansi">Dep. Akuntansi</option>
                                <option value="Dep. Administrasi Pemasaran & Penjualan">Dep. Administrasi Pemasaran & Penjualan</option>
                                <option value="Dep. Anggaran">Dep. Anggaran</option>
                                <option value="Dep. Fabrikasi & Alat Berat">Dep. Fabrikasi & Alat Berat</option>
                                <option value="Dep. HSSE P-IIIB">Dep. HSSE P-IIIB</option>
                                <option value="Dep. Hukum">Dep. Hukum</option>
                                <option value="Dep. Inspeksi Teknik">Dep. Inspeksi Teknik</option>
                                <option value="Dep. Inspeksi Teknik I">Dep. Inspeksi Teknik I</option>
                                <option value="Dep. Inspeksi Teknik II">Dep. Inspeksi Teknik II</option>
                                <option value="Dep. Keamanan">Dep. Keamanan</option>
                                <option value="Dep. Keselamatan & Kesehatan Kerja">Dep. Keselamatan & Kesehatan Kerja</option>
                                <option value="Dep. Keuangan">Dep. Keuangan</option>
                                <option value="Dep. Komunikasi & Admin Korporat">Dep. Komunikasi & Admin Korporat</option>
                                <option value="Dep. Laboratorium">Dep. Laboratorium</option>
                                <option value="Dep. Lingkungan Hidup">Dep. Lingkungan Hidup</option>
                                <option value="Dep. Manajemen & Pengembangan SDM">Dep. Manajemen & Pengembangan SDM</option>
                                <option value="Dep. Manajemen Risiko">Dep. Manajemen Risiko</option>
                                <option value="Dep. Operasional SDM">Dep. Operasional SDM</option>
                                <option value="Dep. Operasi P-IB">Dep. Operasi P-IB</option>
                                <option value="Dep. Operasi P-IIB">Dep. Operasi P-IIB</option>
                                <option value="Dep. Operasi P-III">Dep. Operasi P-III</option>
                                <option value="Dep. Operasi P-IV">Dep. Operasi P-IV</option>
                                <option value="Dep. Operasi P-V">Dep. Operasi P-V</option>
                                <option value="Dep. Operasi P-VI">Dep. Operasi P-VI</option>
                                <option value="Dep. Operasi Pabrik I">Dep. Operasi Pabrik I</option>
                                <option value="Dep. Operasi Pabrik II">Dep. Operasi Pabrik II</option>
                                <option value="Dep. Operasi Pabrik III">Dep. Operasi Pabrik III</option>
                                <option value="Dep. Operasi Pabrik IV">Dep. Operasi Pabrik IV</option>
                                <option value="Dep. Operasi Pabrik V">Dep. Operasi Pabrik V</option>
                                <option value="Dep. Optimalisasi Aset">Dep. Optimalisasi Aset</option>
                                <option value="Dep. Pemeliharaan Instrumen">Dep. Pemeliharaan Instrumen</option>
                                <option value="Dep. Pemeliharaan Listrik">Dep.Pemeliharaan Listrik</option>
                                <option value="Dep. Pemeliharaan Mekanik II">Dep. Pemeliharaan Mekanik II</option>
                                <option value="Dep. Pengadaan Barang">Dep. Pengadaan Barang</option>
                                <option value="Dep. Pengadaan Jasa">Dep. Pengadaan Jasa</option>
                                <option value="Dep. Pengawasan Keuangan">Dep. Pengawasan Keuangan</option>
                                <option value="Dep. Pengawasan Operasional">Dep. Pengawasan Operasional</option>
                                <option value="Dep. Pengelolaan Pelanggan">Dep. Pengelolaan Pelanggan</option>
                                <option value="Dep. Pengelolaan Transformasi Bisnis">Dep. Pengelolaan Transformasi Bisnis</option>
                                <option value="Dep. Penjualan Wilayah 3B">Dep. Penjualan Wilayah 3B</option>
                                <option value="Dep. Perenc,Penerimaan&Pergudangan">Dep. Perenc,Penerimaan&Pergudangan</option>
                                <option value="Dep. Perencanaan&Pengendalian Aset">Dep. Perencanaan&Pengendalian Aset</option>
                                <option value="Dep. Project Control & Adm. P-IIIB">Dep. Project Control & Adm. P-IIIB</option>
                                <option value="Dep. Project Finance P-IIIB">Dep. Project Finance P-IIIB</option>
                                <option value="Dep. Rancang Bangun">Dep. Rancang Bangun</option>
                                <option value="Dep. Rancang Bangun & Perekayasaan">Dep. Rancang Bangun & Perekayasaan</option>
                                <option value="Dep. Rendal Produksi">Dep. Rendal Produksi</option>
                                <option value="Dep. Rendal Turn Around & Dal Pabrik">Dep. Rendal Turn Around & Dal Pabrik</option>
                                <option value="Dep. Riset">Dep. Riset</option>
                                <option value="Dep. Sarana & Umum">Dep. Sarana & Umum</option>
                                <option value="Dep. Sekuriti">Dep. Sekuriti</option>
                                <option value="Dep. Sisman Terpadu & Inovasi">Dep. Sisman Terpadu & Inovasi</option>
                                <option value="Dep. Tanggung Jawab Sosial & Lingkungan">Dep. Tanggung Jawab Sosial & Lingkungan</option>
                                <option value="Dep. Tata Kelola">Dep. Tata Kelola</option>
                                <option value="Dep. Tata Kelola & Kepatuhan">Dep. Tata Kelola & Kepatuhan</option>
                                <option value="Dep. Teknologi Informasi PSP">Dep. Teknologi Informasi PSP</option>
                                <option value="Dep Jasa Pelayanan Pabrik">Dep Jasa Pelayanan Pabrik</option>
                                <option value="Dep Keandalan">Dep Keandalan</option>
                                <option value="Dep Pemeliharaan Mekanik I">Dep Pemeliharaan Mekanik I</option>
                                <option value="Dep Pengembangan Bisnis">Dep Pengembangan Bisnis</option>
                                <option value="Dep Rendal Pemeliharaan">Dep Rendal Pemeliharaan</option>
                                <option value="Deputy Project Pusri-IIIB">Deputy Project Pusri-IIIB</option>
                                <option value="Fungs. Administrasi Keuangan">Fungs. Administrasi Keuangan</option>
                                <option value="Fungs. Board Support">Fungs. Board Support</option>
                                <option value="Fungs. Dapen & PKHT">Fungs. Dapen & PKHT</option>
                                <option value="Fungs. GB Bid. Pembebasan Lahan">Fungs. GB Bid. Pembebasan Lahan</option>
                                <option value="Fungs. Harga Perkiraan Sendiri">Fungs. Harga Perkiraan Sendiri</option>
                                <option value="Fungs. Jaminan Kualitas Pemeliharaan">Fungs. Jaminan Kualitas Pemeliharaan</option>
                                <option value="Fungs. Manajemen Logistik">Fungs. Manajemen Logistik</option>
                                <option value="Fungs. Manajemen Piutang">Fungs. Manajemen Piutang</option>
                                <option value="Fungs. Mitra Bisnis & Manajemen Aset">Fungs. Mitra Bisnis & Manajemen Aset</option>
                                <option value="Fungs. Operasi">Fungs. Operasi</option>
                                <option value="Fungs. Pemeliharaan">Fungs. Pemeliharaan</option>
                                <option value="Fungs. SDM">Fungs. SDM</option>
                                <option value="Fungs. Sekretaris Perusahaan">Fungs. Sekretaris Perusahaan</option>
                                <option value="Fungs. Tata Kelola & Manj Risiko">Fungs. Tata Kelola & Manj Risiko</option>
                                <option value="Fungs. Teknik & Pengembangan">Fungs. Teknik & Pengembangan</option>
                                <option value="Fungs. Teknologi & K3LH">Fungs. Teknologi & K3LH</option>
                                <option value="Fungs. Transformasi Bisnis">Fungs. Transformasi Bisnis</option>
                                <option value="Fungs. Umum">Fungs. Umum</option>
                                <option value="Kantor Perwakilan Jakarta">Kantor Perwakilan Jakarta</option>
                                <option value="Kel. VP Shift Operasi">Kel. VP Shift Operasi</option>
                                <option value="PT Pusri Agro Lestrari">PT Pusri Agro Lestrari</option>
                                <option value="PT Pupuk Indonesia (Persero)">PT Pupuk Indonesia (Persero)</option>
                                <option value="PT Pupuk Indonesia Logistik">PT Pupuk Indonesia Logistik</option>
                                <option value="PT Pupuk Indonesia Utilitas">PT Pupuk Indonesia Utilitas</option>
                                <option value="PT Pupuk Iskandar Muda">PT Pupuk Iskandar Muda</option>
                                <option value="PT Sri Aneka Karya Tama">PT Sri Aneka Karya Tama</option>
                                <option value="Rumah BUMN">Rumah BUMN</option>
                                <option value="YKKP">YKKP</option>
                                <option value="YSPP">YSPP</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Kompartmen</label>
                            <select name="kompartmen" id="edit_kompartmen" class="form-select">
                                <option value="Komp. Tata Kelola & Manajemen Risiko">Komp. Tata Kelola & Manajemen Risiko</option>
                                <option value="Proyek Dapen & PKHT">Proyek Dapen & PKHT</option>
                                <option value="Komp. Operasi">Komp. Operasi</option>
                                <option value="Komp. Pemeliharaan">Komp. Pemeliharaan</option>
                                <option value="Komp. Teknik & Pengembangan">Komp. Teknik & Pengembangan</option>
                                <option value="Komp. Jaminan Kualitas Pemeliharaan">Komp. Jaminan Kualitas Pemeliharaan</option>
                                <option value="Komp. Teknologi & K3LH">Komp. Teknologi & K3LH</option>
                                <option value="Fungs. Direktorat Operasi & Produksi">Fungs. Direktorat Operasi & Produksi</option>
                                <option value="Proyek Pusri-IIIB">Proyek Pusri-IIIB</option>
                                <option value="Komp. SDM">Komp. SDM</option>
                                <option value="Karyawan Penugasan">Karyawan Penugasan</option>
                                <option value="Komp. Umum">Komp. Umum</option>
                                <option value="Komp. Manajemen Logistik">Komp. Manajemen Logistik</option>
                                <option value="Komp. Mitra Bisnis & Manajemen Aset">Komp. Mitra Bisnis & Manajemen Aset</option>
                                <option value="Komp. Administrasi Keuangan">Komp. Administrasi Keuangan</option>
                                <option value="Komp. Manajemen Keuangan">Komp. Manajemen Keuangan</option>
                                <option value="Proyek Manajemen Piutang">Proyek Manajemen Piutang</option>
                                <option value="Fungs. Direktorat Keuangan & Umum">Fungs. Direktorat Keuangan & Umum</option>
                                <option value="Fungs. Direktorat Utama">Fungs. Direktorat Utama</option>
                                <option value="Komp. Satuan Pengawasan Intern">Komp. Satuan Pengawasan Intern</option>
                                <option value="Komp. Sekretaris Perusahaan">Komp. Sekretaris Perusahaan</option>
                                <option value="Komp. Transformasi Bisnis">Komp. Transformasi Bisnis</option>
                                <option value="Proyek Green Barrier">Proyek Green Barrier</option>
                            </select>
                        </div>
                        <div class="mb-3"><label>Direktorat</label>
                            <select name="direktorat" id="edit_direktorat" class="form-select">
                                <option value="Direktorat Utama">Direkorat Utama</option>
                                <option value="Manajemen Risiko">Manajemen Risiko</option>
                                <option value="Operasi Produksi">Operasi & Produksi</option>
                                <option value="SDM & Umum">SDM & Umum</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="modalPreview" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Dokumen/TTD</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center" id="modalBodyPreview">
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi Select2 di dalam Modal
            $('#edit_departmen, #edit_kompartmen, #edit_direktorat').select2({
                theme: 'bootstrap-5',
                dropdownParent: $('#editModal'), // PENTING: Agar dropdown muncul di atas modal
                width: '100%'
            });
            $('#tabelData').DataTable({
                "order": [
                    [0, "desc"]
                ],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                }
            });
        });
        // Script untuk membuka Modal Preview
        $(document).on('click', '.btn-lihat', function() {
            const filePath = $(this).data('img');
            const modalBody = $('#modalBodyPreview');

            // Cek ekstensi file
            const ext = filePath.split('.').pop().toLowerCase();

            // Bersihkan konten lama
            modalBody.empty();

            if (ext === 'pdf') {
                // Jika PDF, gunakan tag embed
                modalBody.html(`
            <embed src="${filePath}" width="100%" height="500px" type="application/pdf">
            <a href="${filePath}" target="_blank" class="btn btn-primary mt-3">Download / Buka di Tab Baru</a>
        `);
            } else {
                // Jika Gambar (JPG, PNG, HEIC - jika browser mendukung), gunakan tag img
                modalBody.html(`<img src="${filePath}" class="img-fluid" alt="Preview Dokumen">`);
            }

            $('#modalPreview').modal('show');
        });
        // Script Hapus dengan SweetAlert2
        $(document).on('click', '.btn-hapus', function(e) {
            e.preventDefault(); // Mencegah pindah halaman langsung
            const url = $(this).attr('href');

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Arahkan ke file hapus jika user klik 'Ya'
                    window.location.href = url;
                }
            });
        });
        // Script untuk Edit dengan AJAX & SweetAlert2
        $('#formEdit').on('submit', function(e) {
            e.preventDefault(); // Mencegah form melakukan submit biasa

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        // Tutup modal
                        $('#editModal').modal('hide');

                        // Tampilkan SweetAlert Sukses
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Data telah diupdate.',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            location.reload(); // Reload halaman untuk melihat perubahan
                        });
                    } else {
                        Swal.fire('Gagal!', 'Terjadi kesalahan saat update.', 'error');
                    }
                }
            });
        });

        function editData(id, nomor, penerima, perihal, departmen, kompartmen, direktorat) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nomor').value = nomor;
            document.getElementById('edit_penerima').value = penerima;
            document.getElementById('edit_perihal').value = perihal;

            // Untuk Select2, gunakan cara ini:
            $('#edit_departmen').val(departmen).trigger('change');
            $('#edit_kompartmen').val(kompartmen).trigger('change');
            $('#edit_direktorat').val(direktorat).trigger('change');
        }
    </script>
</body>

</html>