<?php include 'includes/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Kurir App - Internal Delivery</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f5;
            color: #1a1a1a;
        }

        .app-header {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            padding: 30px 20px 60px 20px;
            /* Ditambah padding bawah (60px) */
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            margin-bottom: 20px;
            /* Ubah margin-bottom jadi positif */
        }

        .main-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #4a5568;
        }

        .form-control,
        .form-select {
            padding: 12px 15px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
            border-color: #4e73df;
        }

        #sig-canvas {
            border: 2px dashed #cbd5e0;
            border-radius: 15px;
            background: #ffffff;
            width: 100%;
            height: 250px;
            touch-action: none;
        }

        .btn-submit {
            padding: 15px;
            border-radius: 15px;
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: 0.3s;
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        .instruction {
            font-size: 0.8rem;
            color: #718096;
            margin-top: 10px;
        }

        /* Opsional: Agar Select2 tidak terlalu lebar atau terlalu sempit */
        .select2-container .select2-selection--single {
            height: 45px !important;
            /* Menyamakan tinggi dengan form-control */
            padding: 8px !important;
        }

        .select2-container--bootstrap-5 .select2-selection {
            border-radius: 12px !important;
            /* Menyamakan border-radius dengan input kamu */
        }
    </style>
</head>

<body>

    <div class="app-header shadow-sm text-center">
        <img src="assets/img/logo.png" alt="Logo PUSRI" style="width: 80px; height: auto;" class="mb-2">

        <h4 class="fw-bold mb-0">E-Receipt</h4>
        <p class="small opacity-75">Digital Courier System - PUSRI</p>
    </div>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card main-card p-4">
                    <form id="formTTD" action="simpan.php" method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-hash me-2"></i>Nomor Dokumen</label>
                            <input type="text" name="nomor_surat" class="form-control" placeholder="Masukkan No. Surat" id="nomor_surat">
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-person me-2"></i>Nama Penerima</label>
                            <input type="text" name="penerima" class="form-control" placeholder="Nama Lengkap" id="penerima">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Perihal / Keterangan Surat</label>
                            <input type="text" name="perihal" class="form-control" placeholder="Contoh: Surat Undangan Rapat" id="perihal">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Dokumen (Opsional)</label>
                            <input type="file" name="foto_dokumen" accept="image/*, application/pdf, .heic" capture="environment" class="form-control" id="inputFoto" onchange="previewImage()">

                            <div style="margin-top: 10px; text-align: center;">
                                <img id="image-preview" src="" alt="Preview Foto" style="max-width: 100%; max-height: 200px; display: none; border-radius: 8px; border: 2px solid #ddd; padding: 5px;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label"><i class="bi bi-building me-2"></i>Tujuan</label>
                            <select name="direktorat" class="form-select select2" required>
                                <option value="" disabled selected>Pilih Direktorat...</option>
                                <option value="Direktorat Utama">Direkorat Utama</option>
                                <option value="Manajemen Risiko">Manajemen Risiko</option>
                                <option value="Operasi Produksi">Operasi & Produksi</option>
                                <option value="SDM & Umum">SDM & Umum</option>
                            </select><br>
                            <select name="Kompartmen" class="form-select select2" required>
                                <option value="" disabled selected>Pilih Kompartmen...</option>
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
                            </select><br>
                            <select name="departmen" class="form-select select2" required>
                                <option value="" disabled selected>Pilih Departmen...</option>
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
                                <option value="Dep. Pemeliharaan Listrik">Dep. Pemeliharaan Listrik</option>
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

                        <hr class="text-muted opacity-25">

                        <div class="mb-4 text-center">
                            <label class="form-label d-block text-start mb-2"><i class="bi bi-pencil-fill me-2"></i>Tanda Tangan Digital</label>
                            <canvas id="sig-canvas"></canvas>
                            <p class="instruction"><i class="bi bi-info-circle me-1"></i>Minta penerima untuk tanda tangan pada area di atas</p>
                            <input type="hidden" name="ttd_image" id="ttd_image">

                            <button type="button" class="btn btn-sm btn-outline-danger mt-2 rounded-pill px-3" onclick="clearCanvas()">
                                <i class="bi bi-eraser me-1"></i>Hapus Coretan
                            </button>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-submit shadow">
                                SIMPAN TANDA TERIMA <i class="bi bi-send-fill ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <p class="text-center mt-4 text-muted small">
                    Logistics Internal System &copy; 2026
                </p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%',
                allowClear: true
            });
        });
        const canvas = document.getElementById('sig-canvas');
        const signaturePad = new SignaturePad(canvas, {
            penColor: 'rgb(0, 0, 0)'
        });

        // Handle Resize (agar canvas tetap responsif)
        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear();
        }
        window.onresize = resizeCanvas;
        resizeCanvas();

        function clearCanvas() {
            signaturePad.clear();
        }

        function previewImage() {
            const input = document.getElementById('inputFoto');
            const preview = document.getElementById('image-preview');
            const file = input.files[0];

            if (file) {
                const fileType = file.type;
                const isPdf = fileType === 'application/pdf';
                const isImage = fileType.startsWith('image/'); // Meng-cover JPG, PNG, HEIC

                if (isImage) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                } else if (isPdf) {
                    // Tampilkan ikon PDF (kamu bisa ganti path-nya sesuai lokasi file icon mu)
                    // Jika tidak punya ikon, gunakan teks atau gambar placeholder
                    preview.src = "https://cdn-icons-png.flaticon.com/512/337/337946.png";
                    preview.style.display = 'block';
                } else {
                    alert("Format file tidak didukung!");
                    input.value = ""; // Reset input
                    preview.style.display = 'none';
                }
            } else {
                preview.src = "";
                preview.style.display = 'none';
            }
        }

        document.getElementById('formTTD').onsubmit = function(e) {
            e.preventDefault(); // Mencegah submit otomatis

            // 1. Ambil elemen yang akan dicek
            const nomorSurat = document.querySelector('input[name="nomor_surat"]').value;
            const penerima = document.querySelector('input[name="penerima"]').value;
            const perihal = document.querySelector('input[name="perihal"]').value;
            const ttdKosong = signaturePad.isEmpty();

            // 2. Cek apakah ada yang kosong
            if (!nomorSurat || !penerima || !perihal) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Lengkapi Data!',
                    text: 'Mohon isi semua field (Nomor Surat, Penerima, dan Perihal) sebelum menyimpan.',
                    confirmButtonColor: '#4e73df'
                });
                return false;
            }

            // 3. Cek Tanda Tangan
            if (ttdKosong) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tanda Tangan!',
                    text: 'Harap tanda tangan terlebih dahulu.',
                    confirmButtonColor: '#4e73df'
                });
                return false;
            }

            // 4. Jika lolos semua, lanjut submit
            const btnSubmit = document.querySelector('button[type="submit"]');
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
        Menyimpan Data...
    `;

            document.getElementById('ttd_image').value = signaturePad.toDataURL();

            // Submit form secara manual
            this.submit();
        };
    </script>
    <?php if (isset($_GET['status'])): ?>
        <script>
            <?php if ($_GET['status'] == 'sukses'): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Data Tersimpan!',
                    text: 'Tanda terima berhasil direkam.',
                    showConfirmButton: false,
                    timer: 2000
                });
            <?php elseif ($_GET['status'] == 'gagal'): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan saat menyimpan data.',
                });
            <?php endif; ?>

            // Membersihkan URL agar tidak muncul lagi saat di-refresh
            window.history.replaceState({}, document.title, window.location.pathname);
        </script>
    <?php endif; ?>
</body>

</html>