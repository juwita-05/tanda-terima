<?php
include 'includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Tangkap data teks
    $no_surat    = $_POST['nomor_surat'];
    $penerima    = $_POST['penerima'];
    $perihal     = $_POST['perihal'];
    $departmen   = $_POST['departmen'];
    $kompartmen  = $_POST['Kompartmen'];
    $direktorat  = $_POST['direktorat'];

    // 2. Proses Tanda Tangan (Base64)
    $ttd_base64 = $_POST['ttd_image'];
    $ttd_base64 = str_replace('data:image/png;base64,', '', $ttd_base64);
    $ttd_base64 = str_replace(' ', '+', $ttd_base64);
    $ttd_data   = base64_decode($ttd_base64);

    $folder_ttd = 'uploads_ttd/';
    if (!file_exists($folder_ttd)) mkdir($folder_ttd, 0777, true);
    $filename_ttd = $folder_ttd . 'ttd_' . uniqid() . '.png';
    file_put_contents($filename_ttd, $ttd_data);

    // 3. Proses Foto/Dokumen dengan Validasi Ekstensi
    $filename_dokumen = '';
    $allowed_ext = array('jpg', 'jpeg', 'png', 'pdf', 'heic'); // Daftar file yang diizinkan

    if (isset($_FILES['foto_dokumen']) && $_FILES['foto_dokumen']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['foto_dokumen']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed_ext)) {
            $folder_dokumen = 'uploads_dokumen/';
            if (!file_exists($folder_dokumen)) mkdir($folder_dokumen, 0777, true);
            $filename_dokumen = $folder_dokumen . 'dok_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['foto_dokumen']['tmp_name'], $filename_dokumen);
        } else {
            // Jika ekstensi tidak diizinkan, hapus file TTD dan beri peringatan
            unlink($filename_ttd);
            echo "<script>alert('Format file tidak didukung! Hanya JPG, PNG, PDF, atau HEIC.'); window.history.back();</script>";
            exit();
        }
    }

    // 4. Simpan ke Database
    $sql = "INSERT INTO tanda_terima (nomor_surat, penerima, departmen, kompartmen, direktorat, perihal, foto_ttd, foto_dokumen, waktu_terima) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $no_surat, $penerima, $departmen, $kompartmen, $direktorat, $perihal, $filename_ttd, $filename_dokumen);

    if ($stmt->execute()) {
        header("Location: index.php?status=sukses");
        exit();
    } else {
        // Hapus file jika gagal simpan ke DB
        if (file_exists($filename_ttd)) unlink($filename_ttd);
        if (!empty($filename_dokumen) && file_exists($filename_dokumen)) unlink($filename_dokumen);

        header("Location: index.php?status=gagal");
        exit();
    }

    $stmt->close();
    $conn->close();
}
