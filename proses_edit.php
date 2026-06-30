<?php
session_start();
include 'includes/koneksi.php';

if (isset($_POST['id'])) {
    $id          = $_POST['id'];
    $nomor_surat = $_POST['nomor_surat']; // Variabel yang benar
    $penerima    = $_POST['penerima'];
    $departmen   = $_POST['departmen'];
    $kompartmen  = $_POST['kompartmen'];
    $direktorat  = $_POST['direktorat'];
    $perihal     = $_POST['perihal'];

    // 1. Menggunakan Prepared Statements agar lebih aman dari SQL Injection
    $query = "UPDATE tanda_terima SET nomor_surat=?, penerima=?, departmen=?, kompartmen=?, direktorat=?, perihal=? WHERE id=?";
    $stmt = $conn->prepare($query);

    // "ssssssi" artinya 6 string dan 1 integer (untuk ID)
    $stmt->bind_param("ssssssi", $nomor_surat, $penerima, $departmen, $kompartmen, $direktorat, $perihal, $id);

    if ($stmt->execute()) {
        // 2. Berikan respon JSON agar bisa ditangkap oleh AJAX
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }

    $stmt->close();
    exit;
}
